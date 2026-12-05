@extends('master')

@section('contents')
@php
    // What this user's role may do here. Buttons for anything else are hidden.
    $isTrash = request('type') === 'trash';
    $mediaCan = [
        'destroy' => checkAdminPermission('media.destroy'),
        'forceDestroy' => checkAdminPermission('media.force-destroy'),
        'bulkDestroy' => checkAdminPermission('media.bulk-destroy'),
        'restore' => checkAdminPermission('media.restore'),
        'update' => checkAdminPermission('media.update'),
    ];
    $canDeleteHere = $isTrash ? $mediaCan['forceDestroy'] : ($mediaCan['destroy'] || $mediaCan['forceDestroy']);
    $canBulkHere = $isTrash
        ? ($mediaCan['restore'] || $mediaCan['forceDestroy'])
        : ($mediaCan['bulkDestroy'] || $mediaCan['forceDestroy']);
@endphp
<style>
.media-library {
    width: 100%;
    background: #fff;
    border: 1px solid #dcdcde;
    border-radius: 8px;
}

/* Toolbar (matches the media picker) */
.media-toolbar {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    min-height: 64px;
    padding: 12px 16px;
    border-bottom: 1px solid #f0f0f1;
}
.media-toolbar .media-filter { width: auto; min-width: 160px; max-width: 200px; }
.media-toolbar .media-search { max-width: 300px; margin-left: auto; }
.media-view-toggle .btn { width: 36px; }
.media-view-toggle .btn.active { background: #2271b1; border-color: #2271b1 !important; color: #fff; }
#mediaBulkBar:not(.d-none) { display: flex; }

.media-body { padding: 16px; }

/* Grid (matches the media picker) */
.media-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 10px; align-content: start; }
.media-card {
    position: relative;
    aspect-ratio: 1 / 1;
    background: #f0f0f1;
    overflow: hidden;
    cursor: default;
    display: flex;
    align-items: center;
    justify-content: center;
}
.media-grid.is-bulk .media-card { cursor: pointer; }
.media-thumb { position: relative; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; overflow: hidden; }
.media-thumb img { width: 100%; height: 100%; object-fit: cover; }
.media-thumb .file-icon { font-size: 2.5rem; color: #6c757d; }
.media-doc-name {
    position: absolute; left: 7px; right: 7px; bottom: 29px;
    color: #334155; font-size: 11px; text-align: center;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.media-extension {
    position: absolute; left: 0; right: 0; bottom: 0;
    min-height: 24px; padding: 4px 6px;
    background: rgba(30, 41, 59, .88); color: #fff;
    font-size: 11px; line-height: 16px; text-align: center; text-transform: uppercase;
}
.media-info { display: none; }

.media-card.selected { outline: 3px solid #2271b1; outline-offset: -3px; }
.media-check {
    position: absolute; top: 6px; right: 6px; z-index: 3;
    width: 22px; height: 22px; border-radius: 4px;
    background: #fff; border: 1px solid #8c8f94;
    display: none; align-items: center; justify-content: center;
    color: #fff; font-size: 12px;
}
.media-grid.is-bulk .media-check { display: flex; }
.media-card.selected .media-check { display: flex; background: #2271b1; border-color: #2271b1; }

.media-delete {
    position: absolute; top: 6px; right: 6px; z-index: 4;
    width: 28px; height: 28px; border: 0; border-radius: 4px;
    background: rgba(15, 23, 42, .78); color: #fff; font-size: 12px;
    display: none; align-items: center; justify-content: center;
}
.media-card:hover .media-delete, .media-delete:focus-visible { display: flex; }
.media-grid.is-bulk .media-delete { display: none !important; }

/* List view (matches the media picker) */
.media-grid.is-list { grid-template-columns: 1fr; gap: 6px; }
.media-grid.is-list .media-card {
    aspect-ratio: auto; height: 64px;
    justify-content: flex-start; gap: 12px;
    padding: 6px 48px 6px 6px;
    background: #fff; border: 1px solid #e5e7eb; border-radius: 6px;
}
.media-grid.is-list .media-card:hover { background: #f6f7f7; }
.media-grid.is-list .media-thumb { flex: 0 0 52px; width: 52px; height: 52px; background: #f0f0f1; border-radius: 4px; }
.media-grid.is-list .media-thumb .file-icon { font-size: 1.4rem; }
.media-grid.is-list .media-extension,
.media-grid.is-list .media-doc-name { display: none; }
.media-grid.is-list .media-info { display: flex; flex-direction: column; min-width: 0; }
.media-name { color: #1d2327; font-size: 14px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.media-meta { color: #64748b; font-size: 12px; }
.media-grid.is-list .media-check,
.media-grid.is-list .media-delete { top: 50%; right: 12px; transform: translateY(-50%); }

.media-empty { padding: 48px 16px; text-align: center; color: #64748b; }
.media-page-pagination { padding: 12px 0 0; border-top: 1px solid #f0f0f1; }
.media-per-page { display: flex; align-items: center; gap: 6px; margin: 0; color: #64748b; font-size: 13px; white-space: nowrap; }
.media-per-page .form-select { width: auto; padding-top: 2px; padding-bottom: 2px; }
.media-grid.is-loading { opacity: .5; pointer-events: none; transition: opacity .15s; }

/* Details panel */
.media-content { display: flex; align-items: flex-start; }
.media-main { flex: 1; min-width: 0; }
.media-details {
    width: 320px; flex: 0 0 320px;
    position: sticky; top: 16px;
    max-height: calc(100vh - 32px); overflow-y: auto;
    margin: -16px -16px -16px 16px; padding: 16px;
    border-left: 1px solid #dcdcde; background: #fff;
}
.media-details-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
.media-details-header h6 { margin: 0; font-weight: 700; }
.media-details-close { width: 30px; height: 30px; border: 1px solid #dcdcde; border-radius: 6px; background: #fff; color: #64748b; }
.media-details-close:hover { background: #f6f7f7; }
.media-details-preview { display: flex; align-items: center; justify-content: center; min-height: 140px; background: #f6f7f7; border-radius: 6px; overflow: hidden; }
.media-details-preview img, .media-details-preview video { width: 100%; max-height: 220px; object-fit: contain; }
.media-details-preview audio { width: 100%; padding: 12px; }
.media-details-preview .file-icon { font-size: 3rem; color: #6c757d; padding: 32px 0; }
.media-details-facts { margin: 12px 0 0; font-size: 12px; color: #475569; }
.media-details-facts div { display: flex; gap: 6px; padding: 2px 0; }
.media-details-facts dt { font-weight: 600; color: #1d2327; white-space: nowrap; }
.media-details-facts dd { margin: 0; min-width: 0; overflow-wrap: anywhere; }
.media-details-actions { display: flex; flex-wrap: wrap; gap: 4px 14px; margin-top: 10px; font-size: 13px; }
.media-details-actions .btn-link { font-size: 13px; text-decoration: none; }
.media-details label { display: block; font-weight: 600; margin-top: 12px; font-size: 13px; }
.media-details input, .media-details textarea { width: 100%; margin-top: 5px; }
.media-card.is-active { outline: 3px solid #2271b1; outline-offset: -3px; }
.media-grid:not(.is-bulk) .media-card { cursor: pointer; }

@media (max-width: 992px) {
    .media-content { flex-direction: column-reverse; }
    .media-details {
        width: 100%; flex: none; position: static; max-height: none;
        margin: 0 0 16px; border: 1px solid #dcdcde; border-radius: 8px;
    }
}

#mediaDropzone {
    border: 2px dashed #c3c4c7;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    background: #f8fbfb;
    cursor: pointer;
    transition: border-color .15s, background-color .15s;
}

#mediaDropzone:hover,
#mediaDropzone.is-dragover {
    border-color: #2271b1;
    background: #f0f6fc;
}

.media-page-drop-overlay {
    position: fixed;
    inset: 0;
    z-index: 1040;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background: rgba(238, 248, 248, .9);
    pointer-events: none;
}

.media-page-drop-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    width: min(560px, 100%);
    padding: 48px 24px;
    border: 3px dashed #2b898f;
    border-radius: 16px;
    background: #fff;
    text-align: center;
    color: #1d2327;
    box-shadow: 0 24px 70px rgba(15, 23, 42, .15);
}

.media-page-drop-card i { font-size: 52px; color: #2b898f; margin-bottom: 6px; }
.media-page-drop-card strong { font-size: 22px; }
.media-page-drop-card span { color: #64748b; }

@media (max-width: 768px) {
    .media-toolbar .media-filter { min-width: 0; flex: 1 1 140px; max-width: none; }
    .media-toolbar .media-search { max-width: none; margin-left: 0; flex: 1 1 100%; }
}
</style>

<div class="media-library">
    <form method="GET" class="media-toolbar" id="mediaToolbar">
        <div class="btn-group btn-group-sm media-view-toggle" role="group" aria-label="Layout">
            <button type="button" class="btn btn-light border" data-media-view="list" title="List view" aria-label="List view"><i class="fa-solid fa-list"></i></button>
            <button type="button" class="btn btn-light border active" data-media-view="grid" title="Grid view" aria-label="Grid view"><i class="fa-solid fa-grip"></i></button>
        </div>

        <select name="type" id="mediaTypeFilter" class="form-select form-select-sm media-filter" aria-label="Filter by type" data-initial="{{ request('type', '') }}">
            <option value="" @selected(request('type', '') === '')>All media items</option>
            <option value="image" @selected(request('type') === 'image')>Images</option>
            <option value="audio" @selected(request('type') === 'audio')>Audio</option>
            <option value="video" @selected(request('type') === 'video')>Video</option>
            <option value="application" @selected(request('type') === 'application')>Documents</option>
            <option value="text" @selected(request('type') === 'text')>Spreadsheets</option>
            <option value="mine" @selected(request('type') === 'mine')>Mine</option>
            <option value="trash" @selected(request('type') === 'trash')>Trash</option>
        </select>

        <div class="media-date-range" data-date-range id="mediaDateRange">
            <i class="fa-regular fa-calendar media-date-icon" aria-hidden="true"></i>
            <input type="text" class="form-control form-control-sm" placeholder="All dates" aria-label="Filter by date range" readonly>
            <button type="button" class="media-date-clear d-none" title="Clear dates" aria-label="Clear dates"><i class="fa-solid fa-xmark"></i></button>
            <input type="hidden" name="date_from" data-date-from value="{{ $dateFrom }}">
            <input type="hidden" name="date_to" data-date-to value="{{ $dateTo }}">
            <input type="hidden" name="date_range" data-date-all value="{{ $allDates ? 'all' : '' }}">
        </div>

        <button type="button" id="mediaBulkToggle" class="btn btn-outline-secondary btn-sm text-nowrap {{ $canBulkHere ? '' : 'd-none' }}">Bulk select</button>
        <div id="mediaBulkBar" class="d-none align-items-center gap-2 flex-wrap">
            <span id="mediaBulkCount" class="text-muted small text-nowrap">0 selected</span>
            <button type="button" id="mediaSelectPage" class="btn btn-outline-primary btn-sm text-nowrap">Select all on this page</button>
            @if($isTrash)
                @if($mediaCan['restore'])
                    <button type="button" class="btn btn-primary btn-sm text-nowrap" data-bulk-action="restore" disabled>Restore</button>
                @endif
            @elseif($mediaCan['bulkDestroy'])
                <button type="button" class="btn btn-danger btn-sm text-nowrap" data-bulk-action="delete" disabled>Move to Trash</button>
            @endif
            @if($mediaCan['forceDestroy'])
                <button type="button" class="btn btn-outline-danger btn-sm text-nowrap" data-bulk-action="permanent-delete" disabled>Delete permanently</button>
            @endif
        </div>

        <input type="hidden" name="per_page" id="mediaPerPageValue" value="{{ $perPage }}">
        <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm media-search" id="mediaSearch" placeholder="Search media" autocomplete="off">
    </form>

    <div class="media-body">
    <div class="media-content">
    <div class="media-main">
    <div id="mediaDropzone" class="mb-4">
        <i class="fa-solid fa-cloud-arrow-up fs-3 text-secondary"></i>
        <div class="fw-bold mt-2">Upload files</div>
        <small class="text-muted">Drag and drop or click to browse</small>
        <input id="mediaFiles" type="file" multiple class="d-none" accept="{{ collect(config('media.allowed_extensions'))->map(fn ($ext) => '.'.$ext)->implode(',') }}">
        <div class="small text-muted mt-1 px-3">Allowed: {{ implode(', ', config('media.allowed_extensions')) }}</div>
        <div class="small text-muted">Maximum file size: {{ rtrim(rtrim(number_format(config('media.max_size_kb') / 1024, 1), '0'), '.') }} MB</div>
    </div>

    <div class="wp-upload-queue d-none mb-4" id="mediaPageUploadQueue" style="max-height:none">
        <div class="wp-upload-queue-header">
            <strong data-upload-summary>Uploading…</strong>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-danger btn-sm" data-upload-cancel-all>Cancel all</button>
                <button type="button" class="btn btn-primary btn-sm d-none" data-upload-go>Show uploaded files</button>
                <button type="button" class="btn btn-light btn-sm border d-none" data-upload-clear>Clear</button>
            </div>
        </div>
        <div class="wp-upload-overall progress" role="progressbar" aria-label="Overall upload progress">
            <div class="progress-bar" data-upload-overall style="width:0%"></div>
        </div>
        <ul class="wp-upload-list" data-upload-list style="max-height:320px"></ul>
    </div>

    <div class="media-grid" id="mediaGrid">
        @forelse($media as $item)
            @php
                $isImage = str_starts_with((string) $item->mime_type, 'image/');
                $fileExtension = strtoupper(pathinfo((string) $item->file_name, PATHINFO_EXTENSION) ?: 'file');
                $sizeBytes = (int) $item->size;
                $sizeUnits = ['B', 'KB', 'MB', 'GB'];
                $sizeIndex = $sizeBytes > 0 ? min((int) floor(log($sizeBytes, 1024)), count($sizeUnits) - 1) : 0;
                $sizeLabel = $sizeBytes > 0 ? round($sizeBytes / (1024 ** $sizeIndex), $sizeIndex ? 1 : 0).' '.$sizeUnits[$sizeIndex] : null;
                $meta = collect([$fileExtension, $sizeLabel, $item->created_at?->format('M j, Y')])->filter()->implode(' · ');
                $details = [
                    'id' => $item->id,
                    'url' => $item->url,
                    'file_name' => $item->file_name,
                    'mime_type' => $item->mime_type,
                    'extension' => $fileExtension,
                    'size' => $sizeLabel,
                    'width' => $item->width,
                    'height' => $item->height,
                    'uploaded_at' => $item->created_at?->format('M j, Y \\a\\t g:i A'),
                    'uploaded_by' => $item->uploadedBy?->name,
                    'title' => $item->title,
                    'alt_text' => $item->alt_text,
                    'caption' => $item->caption,
                    'description' => $item->description,
                ];
            @endphp
            <article class="media-card" tabindex="0" data-media="{{ json_encode($details) }}" data-id="{{ $item->id }}" data-url="{{ $item->url }}" data-name="{{ $item->file_name }}" title="{{ $item->file_name }}">
                <span class="media-check" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                @if($canDeleteHere)
                <button type="button" class="media-delete" data-id="{{ $item->id }}" title="{{ request('type') === 'trash' ? 'Delete permanently' : 'Move to Trash' }}" aria-label="{{ request('type') === 'trash' ? 'Delete permanently' : 'Move to Trash' }}"><i class="fa-solid fa-trash"></i></button>
                @endif
                <div class="media-thumb">
                    @if($isImage)
                        <img src="{{ $item->url }}" alt="{{ $item->alt_text ?: $item->name }}" loading="lazy">
                    @else
                        <i class="fa-solid fa-file file-icon"></i>
                        <span class="media-doc-name">{{ $item->name ?: $item->file_name }}</span>
                    @endif
                    <span class="media-extension">{{ $fileExtension }}</span>
                </div>
                <div class="media-info">
                    <span class="media-name">{{ $item->file_name }}</span>
                    <span class="media-meta">{{ $meta }}</span>
                </div>
            </article>
        @empty
            <div class="media-empty" style="grid-column:1/-1">
                {{ request('type') === 'trash' ? 'Trash is empty.' : 'No media found.' }}
            </div>
        @endforelse
    </div>

    <div class="mt-3" id="mediaPagination">
        @if($media->total() > 0)
            @php
                $current = $media->currentPage();
                $last = $media->lastPage();
                $pageNumbers = [];
                for ($number = 1; $number <= $last; $number++) {
                    if ($number === 1 || $number === $last || abs($number - $current) <= 2) {
                        $pageNumbers[] = $number;
                    } elseif (end($pageNumbers) !== '…') {
                        $pageNumbers[] = '…';
                    }
                }
            @endphp
            <nav class="wp-media-pagination media-page-pagination" aria-label="Media pages">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <span class="wp-media-pagination-info">Showing {{ $media->firstItem() }}–{{ $media->lastItem() }} of {{ $media->total() }}</span>
                    <label class="media-per-page">
                        <span>Per page</span>
                        <select class="form-select form-select-sm" data-per-page aria-label="Items per page">
                            @foreach($perPageOptions as $option)
                                <option value="{{ $option }}" @selected($option === $perPage)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                @if($last > 1)
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item {{ $media->onFirstPage() ? 'disabled' : '' }}">
                            @if($media->onFirstPage())
                                <span class="page-link" aria-label="Previous page">&lsaquo;</span>
                            @else
                                <a class="page-link" href="{{ $media->previousPageUrl() }}" data-page-link aria-label="Previous page">&lsaquo;</a>
                            @endif
                        </li>
                        @foreach($pageNumbers as $number)
                            @if($number === '…')
                                <li class="page-item disabled"><span class="page-link">…</span></li>
                            @elseif($number === $current)
                                <li class="page-item active" aria-current="page"><span class="page-link">{{ $number }}</span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $media->url($number) }}" data-page-link aria-label="Page {{ $number }}">{{ $number }}</a></li>
                            @endif
                        @endforeach
                        <li class="page-item {{ $media->hasMorePages() ? '' : 'disabled' }}">
                            @if($media->hasMorePages())
                                <a class="page-link" href="{{ $media->nextPageUrl() }}" data-page-link aria-label="Next page">&rsaquo;</a>
                            @else
                                <span class="page-link" aria-label="Next page">&rsaquo;</span>
                            @endif
                        </li>
                    </ul>
                @endif
            </nav>
        @endif
    </div>
    </div>

    <aside class="media-details d-none" id="mediaDetails" aria-labelledby="mediaDetailsHeading">
        <div class="media-details-header">
            <h6 id="mediaDetailsHeading">Attachment details</h6>
            <button type="button" class="media-details-close" id="mediaDetailsClose" title="Close" aria-label="Close details"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="media-details-preview" id="mediaDetailsPreview"></div>
        <dl class="media-details-facts">
            <div><dt>File name:</dt><dd id="mediaDetailsFileName"></dd></div>
            <div><dt>File type:</dt><dd id="mediaDetailsType"></dd></div>
            <div><dt>File size:</dt><dd id="mediaDetailsSize"></dd></div>
            <div id="mediaDetailsDimensionsRow"><dt>Dimensions:</dt><dd id="mediaDetailsDimensions"></dd></div>
            <div><dt>Uploaded on:</dt><dd id="mediaDetailsDate"></dd></div>
            <div><dt>Uploaded by:</dt><dd id="mediaDetailsUploader"></dd></div>
        </dl>
        <div class="media-details-actions">
            <a href="#" target="_blank" rel="noopener" class="btn btn-link p-0" id="mediaDetailsView">View file</a>
            <a href="#" download class="btn btn-link p-0" id="mediaDetailsDownload">Download</a>
            @if($isTrash)
                @if($mediaCan['restore'])
                    <button type="button" class="btn btn-link text-primary p-0" id="mediaDetailsRestore">Restore</button>
                @endif
                @if($mediaCan['forceDestroy'])
                    <button type="button" class="btn btn-link text-danger p-0" id="mediaDetailsDelete">Delete permanently</button>
                @endif
            @elseif($canDeleteHere)
                <button type="button" class="btn btn-link text-danger p-0" id="mediaDetailsDelete">{{ $mediaCan['destroy'] ? 'Move to Trash' : 'Delete permanently' }}</button>
            @endif
        </div>
        @if(request('type') === 'trash')
            <div class="alert alert-warning py-2 px-3 small mt-3 mb-0">This file is in Trash. Restore it to edit its details.</div>
        @endif
        <form id="mediaDetailsForm">
            <fieldset @disabled($isTrash || ! $mediaCan['update'])>
                <label>Title<input type="text" name="title" id="mediaDetailsTitle" class="form-control form-control-sm" maxlength="255"></label>
                <label id="mediaDetailsAltRow">Alt Text<textarea name="alt_text" id="mediaDetailsAlt" rows="2" class="form-control form-control-sm" maxlength="255"></textarea></label>
                <label>Caption<textarea name="caption" id="mediaDetailsCaption" rows="2" class="form-control form-control-sm"></textarea></label>
                <label>Description<textarea name="description" id="mediaDetailsDescription" rows="3" class="form-control form-control-sm"></textarea></label>
            </fieldset>
            <label>File URL<input type="text" id="mediaDetailsUrl" readonly class="form-control form-control-sm"></label>
            <div class="d-flex align-items-center gap-2 mt-2 flex-wrap">
                <button type="button" class="btn btn-outline-secondary btn-sm" id="mediaDetailsCopy">Copy URL</button>
                @if(! $isTrash && $mediaCan['update'])
                    <button type="submit" class="btn btn-primary btn-sm" id="mediaDetailsSave">Save Details</button>
                @endif
                <span class="small text-success d-none" id="mediaDetailsStatus" role="status"></span>
            </div>
        </form>
    </aside>
    </div>
    </div>
</div>

<div class="media-page-drop-overlay d-none" id="mediaPageDropOverlay" aria-hidden="true">
    <div class="media-page-drop-card">
        <i class="fa-solid fa-cloud-arrow-up"></i>
        <strong>Drop files to upload</strong>
        <span>Release anywhere on the page to add them to the Media Library</span>
    </div>
</div>

<div class="modal fade" id="mediaConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px">
        <div class="modal-content text-center px-4 py-4 border-0 shadow">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger" style="width:64px;height:64px;font-size:28px">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h5 id="mediaConfirmTitle" class="fw-semibold mb-2">Are you sure?</h5>
            <p id="mediaConfirmMessage" class="text-muted mb-4 mx-auto" style="line-height:1.55;max-width:360px;word-break:break-word"></p>
            <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
                <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="mediaPermanentDeleteButton" class="btn btn-outline-danger px-3 text-nowrap d-none">Delete permanently</button>
                <button type="button" id="mediaConfirmButton" class="btn btn-danger px-3 text-nowrap">Move to Trash</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const dropzone = document.getElementById('mediaDropzone');
    const input = document.getElementById('mediaFiles');

    dropzone.addEventListener('click', () => input.click());
    input.addEventListener('change', () => uploadFiles(input.files));

    // Drag & drop: files can be dropped anywhere on the page.
    const pageDropOverlay = document.getElementById('mediaPageDropOverlay');
    let pageDragDepth = 0;

    const isFileDrag = event => Array.from(event.dataTransfer?.types || []).includes('Files');
    // Let open modals (media picker, confirm dialog) handle or block drops themselves.
    const pageAcceptsDrop = () => !document.querySelector('.modal.show');

    function setPageDragState(active) {
        dropzone.classList.toggle('is-dragover', active);
        pageDropOverlay.classList.toggle('d-none', !active);
    }

    document.addEventListener('dragenter', event => {
        if (!isFileDrag(event) || !pageAcceptsDrop()) return;
        event.preventDefault();
        pageDragDepth++;
        setPageDragState(true);
    });
    document.addEventListener('dragover', event => {
        if (!isFileDrag(event) || !pageAcceptsDrop()) return;
        event.preventDefault();
        event.dataTransfer.dropEffect = 'copy';
    });
    document.addEventListener('dragleave', event => {
        if (!isFileDrag(event) || !pageAcceptsDrop()) return;
        pageDragDepth = Math.max(0, pageDragDepth - 1);
        if (!pageDragDepth) setPageDragState(false);
    });
    document.addEventListener('drop', event => {
        if (!isFileDrag(event) || !pageAcceptsDrop()) return;
        event.preventDefault();
        pageDragDepth = 0;
        setPageDragState(false);
        if (event.dataTransfer.files.length) uploadFiles(event.dataTransfer.files);
    });
    // While a modal is open, block stray drops it doesn't handle so the browser doesn't open the file.
    ['dragover', 'drop'].forEach(type => {
        document.addEventListener(type, event => {
            if (!isFileDrag(event) || pageAcceptsDrop() || event.defaultPrevented) return;
            event.preventDefault();
            event.dataTransfer.dropEffect = 'none';
        });
    });
    // Reset if the drag is cancelled (Esc) or leaves the browser window.
    window.addEventListener('dragend', () => { pageDragDepth = 0; setPageDragState(false); });
    window.addEventListener('blur', () => { pageDragDepth = 0; setPageDragState(false); });

    let pageUploader = null;

    function uploadFiles(files) {
        if (!files?.length) return;
        pageUploader ??= window.createMediaUploadQueue({
            queue: document.getElementById('mediaPageUploadQueue'),
            onComplete: ({ uploaded, failed }) => {
                if (!failed && uploaded.length) window.location.reload();
            },
            onGoToLibrary: () => window.location.reload(),
        });
        pageUploader.add(files);
        input.value = '';
    }

    // What this user's role may do (hidden buttons are also refused by the server).
    const mediaCan = @json($mediaCan);

    async function deleteMedia(button) {
        const mediaCard = button.closest('.media-card');
        const mediaName = (mediaCard.dataset.name || 'this file').trim();
        const isTrashView = new URLSearchParams(window.location.search).get('type') === 'trash';
        // Only permanent delete is possible in Trash, or when the role can't move files to Trash.
        const permanentOnly = isTrashView || !mediaCan.destroy;

        const confirmedAction = await window.confirmMediaAction(
            permanentOnly ? 'Delete permanently?' : 'Move to Trash?',
            permanentOnly
                ? `"${mediaName}" will be permanently deleted. This action cannot be undone.`
                : `"${mediaName}" will be moved to Trash. You can restore it later${mediaCan.forceDestroy ? ', or delete it permanently now' : ''}.`,
            permanentOnly ? 'Delete permanently' : 'Move to Trash',
            'btn-danger',
            !permanentOnly && mediaCan.forceDestroy
        );

        if (!confirmedAction) return;

        const permanent = permanentOnly || confirmedAction === 'permanent';
        const url = permanent
            ? `{{ url('/media') }}/${button.dataset.id}/force`
            : `{{ url('/media') }}/${button.dataset.id}`;

        const response = await fetch(url, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json' },
        }).catch(() => null);

        if (!response?.ok) {
            await window.showRequestError(
                response,
                permanent ? 'Could not delete the file' : 'Could not move the file to Trash',
                permanent ? 'permanently delete files' : 'move files to Trash'
            );
            return;
        }

        window.showSuccessAfterReload(permanent
            ? `"${mediaName}" was deleted permanently.`
            : `"${mediaName}" was moved to Trash.`);
    }

    // Layout toggle (list / grid), remembered per browser.
    const mediaGrid = document.getElementById('mediaGrid');
    const mediaViewToggleButtons = document.querySelectorAll('.media-view-toggle [data-media-view]');

    function setMediaLayout(view) {
        mediaGrid.classList.toggle('is-list', view === 'list');
        mediaViewToggleButtons.forEach(button => {
            const active = button.dataset.mediaView === view;
            button.classList.toggle('active', active);
            button.setAttribute('aria-pressed', active);
        });
        try { localStorage.setItem('mediaLibraryView', view); } catch (error) {}
    }

    let savedView = 'grid';
    try { savedView = localStorage.getItem('mediaLibraryView') || 'grid'; } catch (error) {}
    setMediaLayout(savedView === 'list' ? 'list' : 'grid');
    mediaViewToggleButtons.forEach(button => button.addEventListener('click', () => setMediaLayout(button.dataset.mediaView)));

    // Bulk select (matches the media picker).
    const bulkToggle = document.getElementById('mediaBulkToggle');
    const bulkBar = document.getElementById('mediaBulkBar');
    const bulkCount = document.getElementById('mediaBulkCount');
    const bulkButtons = bulkBar.querySelectorAll('[data-bulk-action]');
    const bulkSelected = new Set();
    let bulkMode = false;

    function updateBulkBar() {
        bulkCount.textContent = `${bulkSelected.size} selected`;
        bulkButtons.forEach(button => button.disabled = bulkSelected.size === 0);
        updateSelectPageButton();
    }

    // "Select all on this page" / "Deselect this page".
    const selectPageButton = document.getElementById('mediaSelectPage');
    const pageCards = () => [...mediaGrid.querySelectorAll('.media-card')];

    function updateSelectPageButton() {
        const cards = pageCards();
        const allSelected = cards.length > 0 && cards.every(card => bulkSelected.has(card.dataset.id));
        selectPageButton.textContent = allSelected ? 'Deselect this page' : 'Select all on this page';
        selectPageButton.disabled = cards.length === 0;
    }

    selectPageButton.addEventListener('click', () => {
        const cards = pageCards();
        const selectAll = !cards.every(card => bulkSelected.has(card.dataset.id));
        cards.forEach(card => {
            if (selectAll) bulkSelected.add(card.dataset.id);
            else bulkSelected.delete(card.dataset.id);
            card.classList.toggle('selected', selectAll);
        });
        updateBulkBar();
    });

    function setBulkMode(enabled) {
        bulkMode = enabled;
        if (enabled) closeDetails();
        bulkSelected.clear();
        mediaGrid.classList.toggle('is-bulk', enabled);
        mediaGrid.querySelectorAll('.media-card.selected').forEach(card => card.classList.remove('selected'));
        bulkToggle.textContent = enabled ? 'Cancel' : 'Bulk select';
        bulkBar.classList.toggle('d-none', !enabled);
        updateBulkBar();
    }

    bulkToggle.addEventListener('click', () => setBulkMode(!bulkMode));

    // Card clicks are delegated so they keep working after live search replaces the grid.
    mediaGrid.addEventListener('keydown', event => {
        const card = event.target.closest('.media-card');
        if (card && event.target === card && (event.key === 'Enter' || event.key === ' ')) {
            event.preventDefault();
            card.click();
        }
    });
    mediaGrid.addEventListener('click', event => {
        const deleteButton = event.target.closest('.media-delete');
        if (deleteButton) {
            event.stopPropagation();
            deleteMedia(deleteButton);
            return;
        }

        const card = event.target.closest('.media-card');
        if (!card) return;

        if (!bulkMode) {
            openDetails(card);
            return;
        }
        const id = card.dataset.id;
        if (bulkSelected.has(id)) bulkSelected.delete(id);
        else bulkSelected.add(id);
        card.classList.toggle('selected', bulkSelected.has(id));
        updateBulkBar();
    });

    // Live search: refresh the grid as you type, without reloading the page.
    const toolbarForm = document.getElementById('mediaToolbar');
    const searchInput = document.getElementById('mediaSearch');
    const pagination = document.getElementById('mediaPagination');
    let searchTimer = null;
    let searchController = null;

    // Build the URL for the current toolbar filters (always page 1).
    function filtersUrl() {
        const params = new URLSearchParams(new FormData(toolbarForm));
        params.delete('page');
        [...params.keys()].forEach(key => { if (params.get(key) === '') params.delete(key); });
        const query = params.toString();
        return query ? `${window.location.pathname}?${query}` : window.location.pathname;
    }

    function runLiveSearch() {
        return loadMediaPage(filtersUrl());
    }

    // Fetch a media page and swap in its grid and pagination, without a full reload.
    // keepSelection: page/per-page changes keep bulk mode and the ticked files; filter changes clear them.
    async function loadMediaPage(url, { history: historyMode = 'replace', scroll = false, keepSelection = false } = {}) {

        searchController?.abort();
        const controller = new AbortController();
        searchController = controller;
        mediaGrid.classList.add('is-loading');

        try {
            const response = await fetch(url, {
                headers: { Accept: 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
                signal: controller.signal,
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const newGrid = page.getElementById('mediaGrid');
            const newPagination = page.getElementById('mediaPagination');
            if (!newGrid) throw new Error('Unexpected response');

            closeDetails();
            if (bulkMode && !keepSelection) setBulkMode(false);
            mediaGrid.innerHTML = newGrid.innerHTML;
            // Re-tick files selected on other pages when they show up again.
            mediaGrid.querySelectorAll('.media-card').forEach(card => {
                card.classList.toggle('selected', bulkMode && bulkSelected.has(card.dataset.id));
            });
            updateSelectPageButton();
            pagination.innerHTML = newPagination ? newPagination.innerHTML : '';
            if (historyMode === 'push') history.pushState({ mediaPage: true }, '', url);
            else if (historyMode === 'replace') history.replaceState({ mediaPage: true }, '', url);
            if (scroll) document.querySelector('.media-library').scrollIntoView({ behavior: 'smooth', block: 'start' });
        } catch (error) {
            if (error.name === 'AbortError') return;
            window.location.href = url; // Fall back to a normal page load.
        } finally {
            if (searchController === controller) mediaGrid.classList.remove('is-loading');
        }
    }

    // Per-page selector: reload from page 1 with the new size (the server remembers it).
    pagination.addEventListener('change', event => {
        const select = event.target.closest('[data-per-page]');
        if (!select) return;
        document.getElementById('mediaPerPageValue').value = select.value;
        loadMediaPage(filtersUrl(), { keepSelection: true });
    });

    // Pagination links load in place; Back/Forward restore earlier pages.
    pagination.addEventListener('click', event => {
        const link = event.target.closest('a[data-page-link]');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.button !== 0) return;
        event.preventDefault();
        loadMediaPage(link.href, { history: 'push', scroll: true, keepSelection: true });
    });
    window.addEventListener('popstate', () => {
        // The toolbar's filters come from the server render, so do a full reload when they differ.
        const params = new URLSearchParams(window.location.search);
        const form = new FormData(toolbarForm);
        const sameFilters = ['type', 'search', 'date_from', 'date_to', 'date_range', 'per_page'].every(key =>
            (params.get(key) || '') === (form.get(key) || ''));
        if (sameFilters) loadMediaPage(window.location.href, { history: 'none', keepSelection: true });
        else window.location.reload();
    });

    // Type filter. Switching into or out of Trash drops the date filter so that view's
    // default applies (All in Trash, This Month elsewhere); other type changes keep it.
    const typeFilter = document.getElementById('mediaTypeFilter');
    typeFilter.addEventListener('change', () => {
        const wasTrash = typeFilter.dataset.initial === 'trash';
        if ((typeFilter.value === 'trash') !== wasTrash) {
            toolbarForm.querySelectorAll('[data-date-from], [data-date-to], [data-date-all]').forEach(input => {
                input.disabled = true;
            });
        }
        toolbarForm.submit();
    });

    // Date range filter. The picker library and helper load later in the layout, so set it up once the page is ready.
    document.addEventListener('DOMContentLoaded', () => {
        window.initMediaDateRange(document.getElementById('mediaDateRange'), {
            onChange: () => runLiveSearch(),
        });
    });

    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(runLiveSearch, 300);
    });
    toolbarForm.addEventListener('submit', event => {
        if (document.activeElement !== searchInput) return;
        event.preventDefault();
        clearTimeout(searchTimer);
        runLiveSearch();
    });

    async function runBulkAction(action) {
        const ids = [...bulkSelected];
        if (!ids.length) return;

        const headers = { 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json' };
        const safeFetch = (url, options) => fetch(url, options).catch(() => null);
        const labels = {
            delete: { done: 'moved to Trash', verb: 'move', permission: 'move files to Trash' },
            restore: { done: 'restored', verb: 'restore', permission: 'restore files' },
            'permanent-delete': { done: 'deleted permanently', verb: 'delete', permission: 'permanently delete files' },
        }[action];

        // One request for "Move to Trash" (it covers every file); one per file otherwise.
        let succeeded = 0;
        let failures = [];

        if (action === 'delete') {
            const response = await safeFetch(@json(route('media.bulk-destroy')), {
                method: 'POST',
                headers: { ...headers, 'Content-Type': 'application/json' },
                body: JSON.stringify({ ids }),
            });
            if (response?.ok) succeeded = ids.length; else failures = [response];
        } else {
            const responses = await Promise.all(ids.map(id => action === 'restore'
                ? safeFetch(`{{ url('/media') }}/${id}/restore`, { method: 'POST', headers })
                : safeFetch(`{{ url('/media') }}/${id}/force`, { method: 'DELETE', headers })));
            succeeded = responses.filter(response => response?.ok).length;
            failures = responses.filter(response => !response?.ok);
        }

        const doneText = `${succeeded} file${succeeded === 1 ? '' : 's'} ${labels.done}.`;

        if (failures.length) {
            const failedCount = action === 'delete' ? ids.length : failures.length;
            const reason = await window.requestErrorMessage(failures[0], labels.permission);
            await window.showErrorAlert(
                succeeded
                    ? `${failedCount} of ${ids.length} files could not be ${labels.done}`
                    : `Could not ${labels.verb} the selected files`,
                succeeded ? `${doneText} ${reason}` : reason
            );
            if (succeeded) window.location.reload();
            return;
        }

        window.showSuccessAfterReload(doneText);
    }

    bulkButtons.forEach(button => {
        button.addEventListener('click', async () => {
            const action = button.dataset.bulkAction;
            const count = bulkSelected.size;
            if (!count) return;

            if (action === 'restore') {
                runBulkAction('restore');
                return;
            }

            if (action === 'delete') {
                const choice = await window.confirmMediaAction(
                    'Move to Trash?',
                    `${count} selected file(s) will be moved to Trash. You can restore them later${mediaCan.forceDestroy ? ', or delete them permanently now' : ''}.`,
                    'Move to Trash',
                    'btn-danger',
                    mediaCan.forceDestroy
                );
                if (choice) runBulkAction(choice === 'permanent' ? 'permanent-delete' : 'delete');
                return;
            }

            const confirmed = await window.confirmMediaAction(
                'Delete permanently?',
                `${count} selected file(s) will be permanently deleted. This action cannot be undone.`,
                'Delete permanently',
                'btn-danger'
            );
            if (confirmed) runBulkAction('permanent-delete');
        });
    });

    // Details panel.
    const detailsPanel = document.getElementById('mediaDetails');
    const detailsForm = document.getElementById('mediaDetailsForm');
    const detailsStatus = document.getElementById('mediaDetailsStatus');
    let activeCard = null;

    function setText(id, value) {
        document.getElementById(id).textContent = value || '—';
    }

    function renderPreview(item) {
        const preview = document.getElementById('mediaDetailsPreview');
        const type = item.mime_type || '';
        let element;

        if (type.startsWith('image/')) {
            element = document.createElement('img');
            element.alt = item.alt_text || item.title || '';
        } else if (type.startsWith('video/')) {
            element = document.createElement('video');
            element.controls = true;
            element.preload = 'metadata';
        } else if (type.startsWith('audio/')) {
            element = document.createElement('audio');
            element.controls = true;
            element.preload = 'metadata';
        }

        preview.replaceChildren();
        if (element) {
            element.src = item.url;
            preview.appendChild(element);
        } else {
            preview.innerHTML = '<i class="fa-solid fa-file file-icon"></i>';
        }
    }

    function openDetails(card) {
        const item = JSON.parse(card.dataset.media);
        activeCard?.classList.remove('is-active');
        activeCard = card;
        card.classList.add('is-active');

        renderPreview(item);
        setText('mediaDetailsFileName', item.file_name);
        setText('mediaDetailsType', item.mime_type || item.extension);
        setText('mediaDetailsSize', item.size);
        setText('mediaDetailsDimensions', item.width && item.height ? `${item.width} × ${item.height} px` : '');
        document.getElementById('mediaDetailsDimensionsRow').classList.toggle('d-none', !(item.width && item.height));
        setText('mediaDetailsDate', item.uploaded_at);
        setText('mediaDetailsUploader', item.uploaded_by);

        document.getElementById('mediaDetailsView').href = item.url;
        const download = document.getElementById('mediaDetailsDownload');
        download.href = item.url;
        download.setAttribute('download', item.file_name || '');

        document.getElementById('mediaDetailsTitle').value = item.title || '';
        document.getElementById('mediaDetailsAlt').value = item.alt_text || '';
        document.getElementById('mediaDetailsAltRow').classList.toggle('d-none', !(item.mime_type || '').startsWith('image/'));
        document.getElementById('mediaDetailsCaption').value = item.caption || '';
        document.getElementById('mediaDetailsDescription').value = item.description || '';
        document.getElementById('mediaDetailsUrl').value = item.url || '';
        showStatus('');

        detailsPanel.classList.remove('d-none');
        if (window.matchMedia('(max-width: 992px)').matches) {
            detailsPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function closeDetails() {
        activeCard?.classList.remove('is-active');
        activeCard = null;
        detailsPanel.classList.add('d-none');
        document.getElementById('mediaDetailsPreview').replaceChildren();
    }

    function showStatus(message, isError = false) {
        detailsStatus.textContent = message;
        detailsStatus.classList.toggle('d-none', !message);
        detailsStatus.classList.toggle('text-success', !isError);
        detailsStatus.classList.toggle('text-danger', isError);
    }

    document.getElementById('mediaDetailsClose').addEventListener('click', closeDetails);
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && activeCard && !document.querySelector('.modal.show')) closeDetails();
    });

    document.getElementById('mediaDetailsCopy').addEventListener('click', async () => {
        const url = document.getElementById('mediaDetailsUrl');
        try {
            await navigator.clipboard.writeText(url.value);
        } catch (error) {
            url.select();
            document.execCommand('copy');
        }
        window.showSuccessToast('URL copied to clipboard.');
    });

    detailsForm.addEventListener('submit', async event => {
        event.preventDefault();
        if (!activeCard) return;

        const saveButton = document.getElementById('mediaDetailsSave');
        if (!saveButton) return;
        saveButton.disabled = true;
        showStatus('');

        try {
            const response = await fetch(`{{ url('/media') }}/${activeCard.dataset.id}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json', 'Content-Type': 'application/json' },
                body: JSON.stringify(Object.fromEntries(new FormData(detailsForm))),
            });
            if (!response.ok) {
                await window.showRequestError(response, 'Could not save the details', 'edit file details');
                return;
            }
            const result = await response.json().catch(() => null);

            const item = JSON.parse(activeCard.dataset.media);
            ['title', 'alt_text', 'caption', 'description'].forEach(key => item[key] = result.data?.[key] ?? '');
            activeCard.dataset.media = JSON.stringify(item);
            const image = activeCard.querySelector('.media-thumb img');
            if (image) image.alt = item.alt_text || item.title || '';
            window.showSuccessToast('File details saved.');
        } catch (error) {
            await window.showRequestError(null, 'Could not save the details');
        } finally {
            saveButton.disabled = false;
        }
    });

    document.getElementById('mediaDetailsDelete')?.addEventListener('click', () => {
        activeCard?.querySelector('.media-delete')?.click();
    });

    document.getElementById('mediaDetailsRestore')?.addEventListener('click', async () => {
        if (!activeCard) return;
        const name = activeCard.dataset.name || 'The file';
        const response = await fetch(`{{ url('/media') }}/${activeCard.dataset.id}/restore`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json' },
        }).catch(() => null);
        if (!response?.ok) {
            await window.showRequestError(response, 'Could not restore the file', 'restore files');
            return;
        }
        window.showSuccessAfterReload(`"${name}" was restored.`);
    });

    const mediaConfirmModalElement = document.getElementById('mediaConfirmModal');
    const mediaConfirmModal = bootstrap.Modal.getOrCreateInstance(mediaConfirmModalElement);

    window.confirmMediaAction = function(title, message, buttonText = 'Delete', buttonClass = 'btn-danger', isTrashAction = false) {
        return new Promise(resolve => {
            document.getElementById('mediaConfirmTitle').textContent = title;
            document.getElementById('mediaConfirmMessage').textContent = message;

            const button = document.getElementById('mediaConfirmButton');
            const permanentButton = document.getElementById('mediaPermanentDeleteButton');
            button.textContent = buttonText;
            button.className = `btn ${buttonClass} px-3 text-nowrap`;
            permanentButton.classList.toggle('d-none', !isTrashAction);

            const confirmHandler = () => {
                permanentButton.removeEventListener('click', permanentHandler);
                mediaConfirmModal.hide();
                resolve('trash');
            };

            const permanentHandler = () => {
                button.removeEventListener('click', confirmHandler);
                mediaConfirmModal.hide();
                resolve('permanent');
            };

            button.addEventListener('click', confirmHandler, { once: true });
            permanentButton.addEventListener('click', permanentHandler, { once: true });
            mediaConfirmModalElement.addEventListener('hidden.bs.modal', () => {
                button.removeEventListener('click', confirmHandler);
                permanentButton.removeEventListener('click', permanentHandler);
                resolve(false);
            }, { once: true });
            mediaConfirmModal.show();
        });
    }
})();
</script>
@endsection
