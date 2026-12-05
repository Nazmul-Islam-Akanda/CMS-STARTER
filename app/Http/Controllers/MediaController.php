<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Services\FileStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class MediaController extends Controller
{
    public const PER_PAGE_OPTIONS = [12, 24, 48, 96];

    public const DEFAULT_PER_PAGE = 24;

    public function __construct(private FileStorageService $fileStorageService) {}

    public function index(Request $request)
    {
        $search = trim((string) $request->string('search'));
        $type = trim((string) $request->string('type'));
        $type = in_array($type, ['image', 'audio', 'video', 'application', 'text', 'mine', 'trash'], true) ? $type : '';
        $dateFrom = $this->parseFilterDate($request->input('date_from'));
        $dateTo = $this->parseFilterDate($request->input('date_to'));

        if ($dateFrom && $dateTo && $dateFrom->gt($dateTo)) {
            [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
        }

        $trash = $type === 'trash';
        $perPage = $this->resolvePerPage($request);

        // Default date filter when none was given: all dates in Trash, this month everywhere else.
        $allDates = $request->input('date_range') === 'all';

        if (! $allDates && ! $dateFrom && ! $dateTo) {
            if ($trash) {
                $allDates = true;
            } else {
                $dateFrom = now()->startOfMonth();
                $dateTo = now()->startOfDay();
            }
        }

        if ($allDates) {
            $dateFrom = $dateTo = null;
        }
        $media = ($trash ? Media::onlyTrashed() : Media::query())
            ->with('uploadedBy:id,name')
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.addcslashes($search, '%_\\').'%';

                $query->where(function ($query) use ($term) {
                    $query->where('name', 'like', $term)
                        ->orWhere('file_name', 'like', $term)
                        ->orWhere('title', 'like', $term)
                        ->orWhere('caption', 'like', $term);
                });
            })
            ->when($type !== '' && $type !== 'mine' && $type !== 'trash', function ($query) use ($type) {
                return $query->where('mime_type', 'like', $type.'/%');
            })
            ->when($type === 'mine', fn ($query) => $query->where('uploaded_by', $request->user()?->id))
            ->when($dateFrom, fn ($query) => $query->where('created_at', '>=', $dateFrom->copy()->startOfDay()))
            ->when($dateTo, fn ($query) => $query->where('created_at', '<=', $dateTo->copy()->endOfDay()))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        if ($request->boolean('json')) {
            return response()->json([
                'data' => $media->items(),
                'next_page_url' => $media->nextPageUrl(),
                'current_page' => $media->currentPage(),
                'last_page' => $media->lastPage(),
                'per_page' => $media->perPage(),
                'total' => $media->total(),
                'from' => $media->firstItem(),
                'to' => $media->lastItem(),
            ]);
        }

        return view('media.index', [
            'media' => $media,
            'dateFrom' => $dateFrom?->format('Y-m-d'),
            'dateTo' => $dateTo?->format('Y-m-d'),
            'allDates' => $allDates,
            'perPage' => $perPage,
            'perPageOptions' => self::PER_PAGE_OPTIONS,
        ]);
    }

    /**
     * Items per page. The Media Library page remembers the choice in the session;
     * the media picker (JSON) uses the default unless it asks for a size.
     */
    private function resolvePerPage(Request $request): int
    {
        $requested = (int) $request->input('per_page');
        $valid = in_array($requested, self::PER_PAGE_OPTIONS, true);

        if ($request->boolean('json')) {
            return $valid ? $requested : self::DEFAULT_PER_PAGE;
        }

        if ($valid) {
            $request->session()->put('media.per_page', $requested);

            return $requested;
        }

        $remembered = (int) $request->session()->get('media.per_page');

        return in_array($remembered, self::PER_PAGE_OPTIONS, true) ? $remembered : self::DEFAULT_PER_PAGE;
    }

    /**
     * Parse a Y-m-d date filter value; anything else is ignored.
     */
    private function parseFilterDate(mixed $value): ?Carbon
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        try {
            $date = Carbon::createFromFormat('!Y-m-d', $value);
        } catch (\Throwable) {
            return null;
        }

        return $date && $date->format('Y-m-d') === $value ? $date : null;
    }

    /**
     * Receive one chunk of a file. Large files are split in the browser into chunks
     * smaller than PHP's upload_max_filesize, then joined here once the last chunk arrives.
     */
    public function uploadChunk(Request $request)
    {
        $allowedExtensions = config('media.allowed_extensions');
        $maxBytes = (int) config('media.max_size_kb') * 1024;

        $data = $request->validate([
            'upload_id' => ['required', 'string', 'regex:/^[A-Za-z0-9-]{16,64}$/'],
            'chunk_index' => ['required', 'integer', 'min:0'],
            'total_chunks' => ['required', 'integer', 'min:1', 'max:100000'],
            'file_name' => ['required', 'string', 'max:255'],
            'file_size' => ['required', 'integer', 'min:1', 'max:'.$maxBytes],
            'mime_type' => ['nullable', 'string', 'max:255'],
            'chunk' => ['required', 'file'],
        ], [
            'file_size.max' => 'The file may not be larger than '.$this->formatMegabytes($maxBytes).'.',
            'file_size.min' => 'The file is empty.',
            'chunk.required' => 'The upload chunk is missing or too large for the server.',
            'chunk.file' => 'The upload chunk failed to upload.',
        ]);

        $extension = strtolower(pathinfo($data['file_name'], PATHINFO_EXTENSION));

        if (! in_array($extension, $allowedExtensions, true)) {
            throw ValidationException::withMessages([
                'file_name' => 'This file type is not allowed. Allowed types: '.implode(', ', $allowedExtensions).'.',
            ]);
        }

        $index = (int) $data['chunk_index'];
        $total = (int) $data['total_chunks'];

        if ($index >= $total) {
            throw ValidationException::withMessages(['chunk_index' => 'Invalid chunk index.']);
        }

        $disk = Storage::disk('local');
        $directory = $this->chunkDirectory($data['upload_id']);

        if ($index === 0) {
            $this->pruneStaleChunks();
        }

        $request->file('chunk')->storeAs($directory, $index.'.part', 'local');

        $received = count($disk->files($directory));

        if ($received < $total) {
            return response()->json(['success' => true, 'complete' => false, 'received' => $received]);
        }

        // All chunks received: join them into one file.
        $assembledPath = $directory.'/assembled.'.$extension;
        $output = fopen($disk->path($assembledPath), 'wb');

        try {
            for ($part = 0; $part < $total; $part++) {
                $partPath = $disk->path($directory.'/'.$part.'.part');

                if (! is_file($partPath)) {
                    throw ValidationException::withMessages(['chunk' => 'A part of the file is missing. Please upload it again.']);
                }

                $input = fopen($partPath, 'rb');
                stream_copy_to_stream($input, $output);
                fclose($input);
            }
        } catch (\Throwable $exception) {
            fclose($output);
            $disk->deleteDirectory($directory);
            throw $exception;
        }

        fclose($output);

        if (filesize($disk->path($assembledPath)) !== (int) $data['file_size']) {
            $disk->deleteDirectory($directory);

            throw ValidationException::withMessages(['chunk' => 'The uploaded file is incomplete. Please try again.']);
        }

        $file = new UploadedFile(
            $disk->path($assembledPath),
            $data['file_name'],
            $data['mime_type'] ?: (mime_content_type($disk->path($assembledPath)) ?: 'application/octet-stream'),
            null,
            true
        );

        try {
            $media = $this->createMediaFromFile($file, $request);
        } finally {
            $disk->deleteDirectory($directory);
        }

        if (! $media) {
            return response()->json(['success' => false, 'message' => 'File could not be saved.'], 500);
        }

        return response()->json(['success' => true, 'complete' => true, 'data' => [$media]]);
    }

    /**
     * Discard the chunks of a cancelled upload.
     */
    public function cancelChunkUpload(string $uploadId)
    {
        abort_unless(preg_match('/^[A-Za-z0-9-]{16,64}$/', $uploadId), 404);

        Storage::disk('local')->deleteDirectory($this->chunkDirectory($uploadId));

        return response()->json(['success' => true]);
    }

    private function createMediaFromFile(UploadedFile $file, Request $request): ?Media
    {
        $upload = $this->fileStorageService->uploadFile($file, 'media');

        if (! $upload) {
            return null;
        }

        return Media::create([
            'name' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'file_name' => basename(parse_url($upload['public_path'], PHP_URL_PATH)),
            'disk' => $upload['disk'],
            'path' => $upload['storage_path'],
            'url' => $upload['public_path'],
            'mime_type' => $upload['mime'],
            'size' => $upload['size'],
            'uploaded_by' => $request->user()?->id,
            'width' => $upload['width'],
            'height' => $upload['height'],
            'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'alt_text' => '',
        ]);
    }

    private function chunkDirectory(string $uploadId): string
    {
        $userId = auth()->id() ?? 'guest';

        return "media-chunks/{$userId}/{$uploadId}";
    }

    /**
     * Remove chunk folders left behind by uploads that were abandoned more than a day ago.
     */
    private function pruneStaleChunks(): void
    {
        $disk = Storage::disk('local');
        $cutoff = now()->subDay()->getTimestamp();

        foreach ($disk->directories('media-chunks') as $userDirectory) {
            foreach ($disk->directories($userDirectory) as $uploadDirectory) {
                if (@filemtime($disk->path($uploadDirectory)) < $cutoff) {
                    $disk->deleteDirectory($uploadDirectory);
                }
            }
        }
    }

    private function formatMegabytes(int $bytes): string
    {
        return rtrim(rtrim(number_format($bytes / 1048576, 1), '0'), '.').' MB';
    }

    public function destroy(Media $media)
    {
        $media->delete();

        return response()->json(['success' => true, 'trashed' => true]);
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:media,id'],
        ])['ids'];

        Media::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'trashed' => true]);
    }

    public function restore(int $id)
    {
        $media = Media::onlyTrashed()->findOrFail($id);
        $media->restore();

        return response()->json(['success' => true, 'restored' => true]);
    }

    public function forceDestroy(int $id)
    {
        $media = Media::withTrashed()->findOrFail($id);
        $this->fileStorageService->deleteFromDisk($media->disk, $media->path);
        $media->forceDelete();

        return response()->json(['success' => true, 'deleted' => true]);
    }

    public function update(Request $request, Media $media)
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
        ]);

        $media->update($validated);

        return response()->json(['success' => true, 'data' => $media->fresh()]);
    }
}
