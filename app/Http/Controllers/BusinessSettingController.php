<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateBusinessSettingsRequest;
use App\Models\BusinessSettings;
use App\Services\FileStorageService;
use App\Services\HtmlSanitizer\RichTextSanitizer;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BusinessSettingController extends Controller
{
    protected FileStorageService $fileStorageService;

    /** @var array<int, string> */
    private array $filesToCleanUp = [];

    public function __construct(
        FileStorageService $fileStorageService,
        private RichTextSanitizer $richTextSanitizer,
    ) {
        $this->fileStorageService = $fileStorageService;
    }

    public function showEditPage()
    {
        $bsData = $this->resolveBusinessSettings();

        return view('business-settings.edit', compact('bsData'));
    }

    /**
    * Basic Info
    */
    public function updateGeneralInfo(UpdateBusinessSettingsRequest $request)
    {
        try {
            $setting = $this->resolveBusinessSettings();
            $data = $request->validated();

            $sanitizeNumber = sanitizePhoneNumber($data['business_phone']);
            if (!$sanitizeNumber) {
                Toastr::error('Invalid phone number.');
                return redirect()->back()
                    ->withErrors(['business_phone' => 'Please enter a valid business phone number.'])
                    ->withInput();
            }
            $data['business_phone'] = $sanitizeNumber;

            $this->replaceMediaFile($setting, $data, 'logo');

            $setting->fill($data);
            $setting->updated_by = auth()->id();
            $setting->save();
            $this->cleanUpReplacedFiles();

            Toastr::success('Basic Information updated.');
            return redirect()->back();

        } catch (\Throwable $e) {
            Log::error('updateGeneralInfo failed: ' . $e->getMessage());
            Toastr::error('Something went wrong while updating basic information.');
            return redirect()->back()->withInput();
        }
    }

    /**
    * Legal Info
    */
    public function updateLegalInfo(UpdateBusinessSettingsRequest $request)
    {
        try {
            $setting = $this->resolveBusinessSettings();
            $data = $request->validated();

            $this->replaceMediaFile($setting, $data, 'certification_docs');
            $this->replaceMediaFile($setting, $data, 'authorized_docs');

            if (array_key_exists('legal_docs', $data)) {
                $oldDocs = json_decode((string) $setting->legal_docs, true) ?: [];
                $newDocs = array_values(array_filter($data['legal_docs'] ?? []));
                $data['legal_docs'] = $newDocs ? json_encode($newDocs) : null;

                array_push($this->filesToCleanUp, ...array_diff($oldDocs, $newDocs));
            }

            $setting->fill($data);
            $setting->updated_by = auth()->id();
            $setting->save();
            $this->cleanUpReplacedFiles();

            Toastr::success('Legal Information updated.');
            return redirect()->back();

        } catch (\Throwable $e) {
            Log::error('updateLegalInfo failed: ' . $e->getMessage());
            Toastr::error('Something went wrong while updating legal information.');
            return redirect()->back()->withInput();
        }
    }

    /**
    * Social Media Links
    */
    public function updateSocialLinks(UpdateBusinessSettingsRequest $request)
    {
        try {
            $setting = $this->resolveBusinessSettings();
            $data = $request->validated();

            $this->replaceMediaFile($setting, $data, 'favicon_icon');

            $setting->fill($data);
            $setting->updated_by = auth()->id();
            $setting->save();
            $this->cleanUpReplacedFiles();

            Toastr::success('Social Information updated.');
            return redirect()->back();

        } catch (\Throwable $e) {
            Log::error('updateSocialLinks failed: ' . $e->getMessage());
            Toastr::error('Something went wrong while updating social information.');
            return redirect()->back()->withInput();
        }
    }

    /**
    * Policies
    */
    public function updatePolicies(UpdateBusinessSettingsRequest $request)
    {
        try {
            $setting = $this->resolveBusinessSettings();
            $data = $request->validated();
            // Keep the editor's formatting, but strip anything that could run code.
            foreach (['privacy_policy', 'terms_and_conditions', 'return_policy'] as $field) {
                $data[$field] = $this->richTextSanitizer->sanitize($request->input($field));
            }

            $setting->fill($data);
            $setting->updated_by = auth()->id();
            $setting->save();
            $this->cleanUpReplacedFiles();

            Toastr::success('Policy Information updated.');
            return redirect()->back();

        } catch (\Throwable $e) {
            Log::error('updatePolicies failed: ' . $e->getMessage());
            Toastr::error('Something went wrong while updating policies.');
            return redirect()->back()->withInput();
        }
    }

    /**
     * Return the single business-settings record or an unsaved default model
     * when the table has not been initialized yet.
     */
    /**
     * Files are chosen from the media library, so the form sends a URL. When the value
     * changes, clean up the old file only if it predates the media library.
     */
    private function replaceMediaFile(BusinessSettings $setting, array &$data, string $field): void
    {
        if (! array_key_exists($field, $data)) {
            return;
        }

        $data[$field] = $data[$field] ?: null;
        $old = $setting->{$field};

        if ($old && $old !== $data[$field]) {
            $this->filesToCleanUp[] = $old;
        }
    }

    /**
     * Run after a successful save so nothing is removed if saving fails.
     */
    private function cleanUpReplacedFiles(): void
    {
        foreach ($this->filesToCleanUp as $file) {
            $this->fileStorageService->deleteUnlessMedia($file);
        }

        $this->filesToCleanUp = [];
    }

    private function resolveBusinessSettings(): BusinessSettings
    {
        return BusinessSettings::query()->first()
            ?? new BusinessSettings([
                'business_name' => config('app.name', 'JUAAB'),
            ]);
    }
}
