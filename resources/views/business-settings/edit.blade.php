@extends('master')

@section('contents')

<style>
    .business-settings-page {
        max-width: 1400px;
        margin: 0 auto;
    }

    .settings-card {
        overflow: hidden;
        margin-bottom: 24px;
        background: #fff;
        border: 1px solid #d2e9eb;
        border-radius: 16px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .07);
    }

    .settings-card-header {
        padding: 17px 22px;
        color: #1f6f74;
        background: linear-gradient(135deg, #f7fbfb 0%, #e8f6f7 100%);
        border-bottom: 1px solid #d2e9eb;
    }

    .settings-card-header h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
    }

    .settings-card-body {
        padding: 24px;
    }

    .settings-validation-summary {
        margin-bottom: 22px;
        padding: 16px 18px;
        color: #991b1b;
        background: #fff1f2;
        border: 1px solid #fda4af;
        border-left: 5px solid #dc3545;
        border-radius: 12px;
    }

    .settings-validation-summary h4 {
        margin: 0 0 7px;
        font-size: 15px;
        font-weight: 800;
    }

    .settings-validation-summary ul {
        margin: 0;
        padding-left: 20px;
    }

    .settings-card .form-label {
        color: #334155;
        font-weight: 700;
    }

    .settings-card .form-control.is-invalid {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 .2rem rgba(220, 53, 69, .10) !important;
    }

    .settings-upload-preview {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 200px;
        height: 150px;
        margin: 0 auto;
        overflow: hidden;
        background: #f8fafc;
        border: 1px solid #c8e3e5;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .06);
    }

    .settings-upload-preview.is-invalid {
        border: 2px solid #dc3545;
        box-shadow: 0 0 0 .2rem rgba(220, 53, 69, .10);
    }

    .settings-upload-preview img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 8px;
    }

    .settings-upload-button {
        min-width: 160px;
        border-radius: 10px;
        font-weight: 700;
    }

    .settings-file-hint {
        display: block;
        margin-top: 8px;
        color: #64748b;
        font-size: 12px;
    }

    .settings-actions {
        display: flex;
        justify-content: flex-start;
        padding-top: 20px;
        margin-top: 4px;
        border-top: 1px solid #edf4f1;
    }

    .settings-save-btn {
        width: auto !important;
        min-width: 125px;
        min-height: 42px;
        padding: 9px 18px;
        border-radius: 10px;
        font-weight: 700;
    }

    @media (max-width: 640px) {
        .settings-card-body {
            padding: 18px;
        }

        .settings-actions .settings-save-btn {
            width: 100% !important;
        }
    }
</style>

<div class="business-settings-page">
    @if($errors->any())
        <div class="settings-validation-summary" role="alert" aria-live="polite">
            <h4><i class="fa-solid fa-circle-exclamation me-2" aria-hidden="true"></i>We couldn’t save your changes</h4>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @hasPermission('business-settings.general')
    <div class="settings-card">
        <form action="{{ route('business-settings.general') }}" method="POST">
            @csrf    
        <div class="settings-card-header">
            <h3>General Information</h3>
        </div>
        
        <div class="row g-4 settings-card-body">

            <!-- Form Fields -->
            <div class="col-md-9">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Business name <span class="text-danger">*</span></label>
                        <input type="text" name="business_name" value="{{ old('business_name', optional($bsData)->business_name) }}" class="form-control @error('business_name') is-invalid @enderror" />
                        @error('business_name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="business_email" value="{{ old('business_email' , optional($bsData)->business_email) }}" class="form-control @error('business_email') is-invalid @enderror" />
                        @error('business_email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Phone <span class="text-danger">*</span></label>
                        <input type="tel" name="business_phone" value="{{ old('business_phone' , optional($bsData)->business_phone) }}"
                            class="form-control @error('business_phone') is-invalid @enderror"
                            inputmode="tel" autocomplete="tel" placeholder="01712345678" />
                        @error('business_phone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Use 01XXXXXXXXX or +8801XXXXXXXXX.</small>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Website URL</label>
                        <input type="url" name="website_url" value="{{ old('website_url' , optional($bsData)->website_url) }}" class="form-control @error('website_url') is-invalid @enderror" />
                        @error('website_url')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control @error('address') is-invalid @enderror">{{ old('address', optional($bsData)->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

              <!-- Image Upload -->
              <div class="col-md-3 text-center">
                <label class="form-label d-block">Business Logo</label>
                <div class="settings-upload-preview @error('logo') is-invalid @enderror">
                    <img id="imagePreview" src="{{ optional($bsData)->logo ?: placeholderImage() }}" alt="Business logo preview"/>
                </div>
                <input type="hidden" id="logoUrl" name="logo" value="{{ old('logo', optional($bsData)->logo) }}">
                <button type="button" class="btn btn-outline-primary settings-upload-button mt-3" data-media-picker="logoUrl" data-media-accept="image">
                    <i class="fa-solid fa-photo-film me-2"></i>Choose Logo from Media
                </button>
                <small class="settings-file-hint">Pick an image from the media library, or upload one there.</small>
                @error('logo')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
                <!-- Submit Button -->
                <div class="col-12 settings-actions">
                    <button type="submit" class="btn btn-primary settings-save-btn">
                        <i class="fa-solid fa-floppy-disk me-2" aria-hidden="true"></i>Save Changes
                    </button>
                </div>
         </div>
        </form>  
    </div>
    @endHasPermission
    {{-- @hasPermission('business-settings.legal')
    <div class="bg-white rounded mt-4" style="box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 0px 2px rgba(0, 0, 0, 0.1), 4px 0 6px rgba(0, 0, 0, 0.1), 0px 0 2px rgba(0, 0, 0, 0.1);">
        <form action="{{ route('business-settings.legal') }}" method="POST">
            @csrf
        <div class="text-dark p-3 rounded-top" style="background-color: hsla(197, 66%, 81%, 0.879);color:#04070a">
            <h3 class="fs-5">Legal Information</h3>
        </div>
        <div class="row g-4 p-4">
                <!-- Form Fields -->
                <div class="col-md-12">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">TIN Number</label>
                            <input type="text" name="tin_number" value="{{ old('tin_number', $bsData->tin_number) }}" class="form-control" />
                            @error('tin_number')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">BIN Number</label>
                            <input type="text" name="bin_number" value="{{ old('bin_number', $bsData->bin_number) }}" class="form-control" />
                            @error('bin_number')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Trade License</label>
                            <input type="text" name="trade_license" value="{{ old('trade_license', $bsData->trade_license) }}" class="form-control" />
                            @error('trade_license')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Certification Docs</label>
                            <input type="hidden" name="certification_docs" id="certificationDocsUrl" value="{{ old('certification_docs', $bsData->certification_docs) }}">
                            <div class="settings-doc-list" data-doc-display="certificationDocsUrl"></div>
                            <button type="button" class="btn btn-outline-primary btn-sm w-100" data-media-picker="certificationDocsUrl">
                                <i class="fa-solid fa-photo-film me-2"></i>Choose from Media
                            </button>
                            @error('certification_docs')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Authorized Docs</label>
                            <input type="hidden" name="authorized_docs" id="authorizedDocsUrl" value="{{ old('authorized_docs', $bsData->authorized_docs) }}">
                            <div class="settings-doc-list" data-doc-display="authorizedDocsUrl"></div>
                            <button type="button" class="btn btn-outline-primary btn-sm w-100" data-media-picker="authorizedDocsUrl">
                                <i class="fa-solid fa-photo-film me-2"></i>Choose from Media
                            </button>
                            @error('authorized_docs')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Legal Docs (choose multiple)</label>
                            <!-- Empty entry so removing every document still submits the field. -->
                            <input type="hidden" name="legal_docs[]" value="">
                            <div class="settings-doc-list" id="legalDocsList" data-legal-docs='@json(old('legal_docs', json_decode((string) $bsData->legal_docs, true) ?: []))'></div>
                            <button type="button" class="btn btn-outline-primary btn-sm w-100" id="legalDocsPick">
                                <i class="fa-solid fa-photo-film me-2"></i>Add from Media
                            </button>
                            @error('legal_docs.*')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                 <!-- Submit Button -->
                 <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary w-25">Save</button>
                </div>
                </div>
            </div>
        </div>
    </form>
    </div>
    @endHasPermission --}}
    @hasPermission('business-settings.social')
    <div class="settings-card">
        <form action="{{ route('business-settings.social') }}" method="POST">
            @csrf
        <div class="settings-card-header">
            <h3>Social Media &amp; Favicon</h3>
        </div>
        <div class="row g-4 settings-card-body">
    
                <!-- Form Fields -->
                <div class="col-md-9">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Facebook URL</label>
                            <input type="text" name="facebook_url" value="{{ old('facebook_url', optional($bsData)->facebook_url) }}" class="form-control @error('facebook_url') is-invalid @enderror" />
                            @error('facebook_url')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Twitter URL</label>
                            <input type="text" name="twitter_url" value="{{ old('twitter_url', optional($bsData)->twitter_url) }}" class="form-control @error('twitter_url') is-invalid @enderror" />
                            @error('twitter_url')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Linkedin URL</label>
                            <input type="text" name="linkedin_url" value="{{ old('linkedin_url', optional($bsData)->linkedin_url) }}" class="form-control @error('linkedin_url') is-invalid @enderror" />
                            @error('linkedin_url')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Youtube URL</label>
                            <input type="text" name="youtube_url" value="{{ old('youtube_url', optional($bsData)->youtube_url) }}" class="form-control @error('youtube_url') is-invalid @enderror" />
                            @error('youtube_url')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Instagram URL</label>
                            <input type="text" name="instagram_url" value="{{ old('instagram_url', optional($bsData)->instagram_url) }}" class="form-control @error('instagram_url') is-invalid @enderror"/>
                            @error('instagram_url')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
    
                <!-- Image Upload -->
                <div class="col-md-3 text-center">
                    <label class="form-label d-block">Favicon</label>
                    <div class="settings-upload-preview @error('favicon_icon') is-invalid @enderror">
                        <img id="imagePreviewicon" src="{{ optional($bsData)->favicon_icon ?: placeholderImage() }}" alt="Favicon preview"/>
                    </div>
                    <input type="hidden" id="faviconUrl" name="favicon_icon" value="{{ old('favicon_icon', optional($bsData)->favicon_icon) }}">
                    <button type="button" class="btn btn-outline-primary settings-upload-button mt-3" data-media-picker="faviconUrl" data-media-accept="image">
                        <i class="fa-solid fa-photo-film me-2"></i>Choose Favicon from Media
                    </button>
                    <small class="settings-file-hint">Pick an image from the media library, or upload one there.</small>
                    @error('favicon_icon')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <!-- Submit Button -->
                <div class="col-12 settings-actions">
                    <button type="submit" class="btn btn-primary settings-save-btn">
                        <i class="fa-solid fa-floppy-disk me-2" aria-hidden="true"></i>Save Changes
                    </button>
                </div>
            </div>
        </form>    
    </div>
    @endHasPermission
    @hasPermission('business-settings.policies')
    <div class="settings-card">
        <div class="settings-card-header">
            <h3>Policies</h3>
        </div>
        <div class="row g-4 settings-card-body">
            <form action="{{ route('business-settings.policies') }}" method="POST" >
                @csrf 
            
                <div class="form-group mb-4">
                    <label for="content" class="form-label">Privacy Policy</label>
                    <textarea id="content" name="privacy_policy" class="form-control @error('privacy_policy') is-invalid @enderror">{{ old('privacy_policy', optional($bsData)->privacy_policy ) }}</textarea>
                    @error('privacy_policy')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            
                <div class="form-group mb-4">
                    <label for="terms" class="form-label">Terms and Conditions</label>
                    <textarea id="terms" name="terms_and_conditions" class="form-control @error('terms_and_conditions') is-invalid @enderror">{{ old('terms_and_conditions', optional($bsData)->terms_and_conditions) }}</textarea>
                    @error('terms_and_conditions')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-4">
                    <label for="return" class="form-label">Return Policy</label>
                    <textarea id="return" name="return_policy" class="form-control @error('return_policy') is-invalid @enderror">{{ old('return_policy',  optional($bsData)->return_policy) }}</textarea>
                    @error('return_policy')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
           
              <!-- Submit Button -->
                <div class="settings-actions">
                    <button type="submit" class="btn btn-primary settings-save-btn">
                        <i class="fa-solid fa-floppy-disk me-2" aria-hidden="true"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>        
</div>
@endHasPermission
<!-- Files are chosen from the media library; hidden inputs hold the chosen file URLs. -->
<script>
    (() => {
        const placeholder = @json(placeholderImage());

        // Logo and favicon previews.
        [['logoUrl', 'imagePreview'], ['faviconUrl', 'imagePreviewicon']].forEach(([inputId, previewId]) => {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);
            if (!input || !preview) return;
            input.addEventListener('change', () => preview.src = input.value || placeholder);
        });

        const fileName = url => decodeURIComponent(String(url).split('/').pop().split('?')[0]);

        function docRow(url, onRemove) {
            const row = document.createElement('div');
            row.className = 'settings-doc-item';
            const link = document.createElement('a');
            link.href = url;
            link.target = '_blank';
            link.rel = 'noopener';
            link.textContent = fileName(url);
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'btn btn-link btn-sm text-danger p-0';
            remove.setAttribute('aria-label', `Remove ${fileName(url)}`);
            remove.innerHTML = '<i class="fa-solid fa-xmark"></i>';
            remove.addEventListener('click', onRemove);
            row.append(link, remove);
            return row;
        }

        // Single-document fields (certification / authorized docs).
        document.querySelectorAll('[data-doc-display]').forEach(display => {
            const input = document.getElementById(display.dataset.docDisplay);
            const render = () => {
                display.replaceChildren();
                if (input.value) display.appendChild(docRow(input.value, () => { input.value = ''; render(); }));
            };
            input.addEventListener('change', render);
            render();
        });

        // Legal docs: several documents.
        const legalList = document.getElementById('legalDocsList');
        if (legalList) {
            let docs = (JSON.parse(legalList.dataset.legalDocs || '[]') || []).filter(Boolean);
            const render = () => {
                legalList.replaceChildren();
                docs.forEach(url => {
                    const row = docRow(url, () => { docs = docs.filter(doc => doc !== url); render(); });
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'legal_docs[]';
                    hidden.value = url;
                    row.appendChild(hidden);
                    legalList.appendChild(row);
                });
            };
            document.getElementById('legalDocsPick').addEventListener('click', () => {
                window.openMediaPicker({
                    multiple: true,
                    callback: urls => {
                        urls.forEach(url => { if (!docs.includes(url)) docs.push(url); });
                        render();
                    },
                });
            });
            render();
        }
    })();
</script>
<style>
    .settings-doc-list { display: flex; flex-direction: column; gap: 4px; margin-bottom: 6px; }
    .settings-doc-item { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 4px 8px; border: 1px solid #e5e7eb; border-radius: 6px; font-size: 13px; }
    .settings-doc-item a { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
</style>


@endsection

@push('js')
    <script>
        tinymce.init({
            ...window.tinymceMediaOptions,
            selector: '#terms',
            height: 350,
            menubar: false,
            plugins: [
                'advlist autolink lists link image charmap preview anchor',
                'searchreplace visualblocks code fullscreen',
                'insertdatetime media table paste code help wordcount'
            ],
            toolbar: 'undo redo | formatselect | bold italic backcolor | \
                    alignleft aligncenter alignright alignjustify | \
                    bullist numlist outdent indent | removeformat | help',
            forced_root_block: false
        });
    </script>
        <script>
            tinymce.init({
                ...window.tinymceMediaOptions,
            selector: '#return',
                height: 350,
                menubar: false,
                plugins: [
                    'advlist autolink lists link image charmap preview anchor',
                    'searchreplace visualblocks code fullscreen',
                    'insertdatetime media table paste code help wordcount'
                ],
                toolbar: 'undo redo | formatselect | bold italic backcolor | \
                        alignleft aligncenter alignright alignjustify | \
                        bullist numlist outdent indent | removeformat | help',
                forced_root_block: false
            });
        </script>
@endpush
