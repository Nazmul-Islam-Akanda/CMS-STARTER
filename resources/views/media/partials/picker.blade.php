@php
    // What this user's role may do in the picker. Buttons for anything else are hidden.
    $pickerMediaCan = [
        'destroy' => checkAdminPermission('media.destroy'),
        'forceDestroy' => checkAdminPermission('media.force-destroy'),
        'bulkDestroy' => checkAdminPermission('media.bulk-destroy'),
        'restore' => checkAdminPermission('media.restore'),
        'update' => checkAdminPermission('media.update'),
    ];
@endphp
<div class="modal fade" id="globalMediaPicker" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Insert Media</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="wp-media-tabs">
                    <button type="button" class="active" data-media-tab="upload">Upload Files</button>
                    <button type="button" data-media-tab="library">Media Library</button>
                </div>

                <div class="wp-media-upload" data-media-panel="upload">
                    <label class="wp-media-dropzone" id="mediaPickerDropzone">
                        <i class="fa-solid fa-cloud-arrow-up fs-1 mb-3 text-secondary"></i>
                        <strong>Drop files to upload</strong>
                        <span class="text-muted my-2">or</span>
                        <span class="btn btn-primary">Select Files</span>
                        <input type="file" id="mediaPickerFiles" multiple class="d-none" accept="{{ collect(config('media.allowed_extensions'))->map(fn ($ext) => '.'.$ext)->implode(',') }}">
                        <small class="text-muted mt-3 text-center px-3">Allowed: {{ implode(', ', config('media.allowed_extensions')) }}</small>
                        <small class="text-muted mt-1">Maximum file size: {{ rtrim(rtrim(number_format(config('media.max_size_kb') / 1024, 1), '0'), '.') }} MB</small>
                    </label>
                    <div class="wp-upload-queue d-none" id="mediaUploadQueue">
                        <div class="wp-upload-queue-header">
                            <strong id="mediaUploadSummary" data-upload-summary>Uploading…</strong>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-danger btn-sm" data-upload-cancel-all>Cancel all</button>
                                <button type="button" class="btn btn-primary btn-sm d-none" id="mediaUploadGoLibrary" data-upload-go>Go to Media Library</button>
                                <button type="button" class="btn btn-light btn-sm border d-none" id="mediaUploadClear" data-upload-clear>Clear</button>
                            </div>
                        </div>
                        <div class="wp-upload-overall progress" role="progressbar" aria-label="Overall upload progress">
                            <div class="progress-bar" id="mediaUploadOverallBar" data-upload-overall style="width:0%"></div>
                        </div>
                        <ul class="wp-upload-list" id="mediaUploadList" data-upload-list></ul>
                    </div>
                </div>

                <div class="wp-media-library d-none" data-media-panel="library">
                    <div class="wp-media-grid-side">
                        <div class="wp-media-toolbar">
                            <div class="btn-group btn-group-sm wp-media-layout-toggle" role="group" aria-label="Layout">
                                <button type="button" class="btn btn-light border" data-picker-layout="list" title="List view" aria-label="List view"><i class="fa-solid fa-list"></i></button>
                                <button type="button" class="btn btn-light border active" data-picker-layout="grid" title="Grid view" aria-label="Grid view"><i class="fa-solid fa-grip"></i></button>
                            </div>
                            <select id="mediaPickerView" class="form-select form-select-sm" aria-label="Filter by type">
                                <option value="">All media items</option>
                                <option value="image">Images</option>
                                <option value="audio">Audio</option>
                                <option value="video">Video</option>
                                <option value="application">Documents</option>
                                <option value="text">Spreadsheets</option>
                                <option value="mine">Mine</option>
                                <option value="trash">Trash</option>
                            </select>
                            <div class="media-date-range" data-date-range id="mediaPickerDateRange">
                                <i class="fa-regular fa-calendar media-date-icon" aria-hidden="true"></i>
                                <input type="text" class="form-control form-control-sm" placeholder="All dates" aria-label="Filter by date range" readonly>
                                <button type="button" class="media-date-clear d-none" title="Clear dates" aria-label="Clear dates"><i class="fa-solid fa-xmark"></i></button>
                                <input type="hidden"  data-date-from value="">
                                <input type="hidden"  data-date-to value="">
                                <input type="hidden" data-date-all value="">
                            </div>
                            <button type="button" id="mediaPickerBulkToggle" class="btn btn-outline-secondary btn-sm text-nowrap">Bulk select</button>
                            <div id="mediaPickerBulkBar" class="d-none align-items-center gap-2 flex-wrap">
                                <span id="mediaPickerBulkCount" class="text-muted small text-nowrap">0 selected</span>
                                <button type="button" id="mediaPickerSelectPage" class="btn btn-outline-primary btn-sm text-nowrap">Select all on this page</button>
                                <button type="button" id="mediaPickerBulkRestore" class="btn btn-primary btn-sm text-nowrap d-none" disabled>Restore</button>
                                <button type="button" id="mediaPickerBulkTrash" class="btn btn-danger btn-sm text-nowrap" disabled>Move to Trash</button>
                                <button type="button" id="mediaPickerBulkDelete" class="btn btn-outline-danger btn-sm text-nowrap" disabled>Delete permanently</button>
                            </div>
                            <input type="search" id="mediaPickerSearch" class="form-control form-control-sm" placeholder="Search media">
                        </div>
                        <div class="wp-media-grid" id="mediaPickerGrid"></div>
                        <nav class="wp-media-pagination d-none" id="mediaPickerPagination" aria-label="Media pages">
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <span class="wp-media-pagination-info" id="mediaPickerPageInfo"></span>
                                <label class="media-per-page">
                                    <span>Per page</span>
                                    <select class="form-select form-select-sm" id="mediaPickerPerPage" aria-label="Items per page">
                                        @foreach(\App\Http\Controllers\MediaController::PER_PAGE_OPTIONS as $option)
                                            <option value="{{ $option }}" @selected($option === \App\Http\Controllers\MediaController::DEFAULT_PER_PAGE)>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                </label>
                            </div>
                            <ul class="pagination pagination-sm mb-0" id="mediaPickerPages"></ul>
                        </nav>
                    </div>
                    <aside class="wp-media-details d-none" id="mediaPickerDetails">
                        <img id="mediaDetailPreview" src="{{ asset('images/default.svg') }}" alt="">
                        <div class="d-flex flex-wrap gap-3 mt-2">
                            <button type="button" class="btn btn-link text-primary p-0 d-none" id="mediaRestoreSelected">Restore</button>
                            <button type="button" class="btn btn-link text-danger p-0" id="mediaDeleteSelected">Move to Trash</button>
                        </div>
                        <div class="alert alert-warning py-2 px-3 small mt-3 mb-0 d-none" id="mediaTrashNotice">This file is in Trash. Restore it to use it.</div>
                        <label>Title<input type="text" id="mediaDetailTitle" class="form-control form-control-sm"></label>
                        <label>Alt Text<textarea id="mediaDetailAlt" rows="2" class="form-control form-control-sm"></textarea></label>
                        <label>Caption<textarea id="mediaDetailCaption" rows="2" class="form-control form-control-sm"></textarea></label>
                        <label>Description<textarea id="mediaDetailDescription" rows="3" class="form-control form-control-sm"></textarea></label>
                        <label>File URL<input type="text" id="mediaDetailUrl" readonly class="form-control form-control-sm"></label>
                        <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="mediaCopyUrl">Copy URL</button>
                        <button type="button" class="btn btn-primary btn-sm mt-2" id="mediaSaveMetadata">Save Details</button>
                    </aside>
                </div>
            </div>
            <div class="media-picker-drop-overlay d-none" id="mediaPickerDropOverlay" aria-hidden="true">
                <div class="media-picker-drop-card">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <strong>Drop files to upload</strong>
                    <span>Files will be added to the Media Library</span>
                </div>
            </div>
            <div class="media-picker-confirm d-none" id="mediaPickerConfirm" role="alertdialog" aria-modal="true" aria-labelledby="mediaPickerConfirmTitle">
                <div class="media-picker-confirm-card text-center">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger" style="width:64px;height:64px;font-size:28px">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <h5 id="mediaPickerConfirmTitle" class="fw-semibold mb-2">Move to Trash?</h5>
                    <p id="mediaPickerConfirmMessage" class="text-muted mb-4 mx-auto" style="line-height:1.55;max-width:360px;word-break:break-word"></p>
                    <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
                        <button type="button" class="btn btn-light px-3" id="mediaPickerConfirmCancel">Cancel</button>
                        <button type="button" class="btn btn-outline-danger px-3 text-nowrap" id="mediaPickerConfirmPermanent">Delete permanently</button>
                        <button type="button" class="btn btn-danger px-3 text-nowrap" id="mediaPickerConfirmOk">Move to Trash</button>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <span id="mediaSelectionCount" class="me-auto text-muted"></span>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="mediaPickerSelect" class="btn btn-primary" disabled>Select</button>
            </div>
        </div>
    </div>
</div>

<style>
#globalMediaPicker .modal-dialog { max-width: 1320px; }
#globalMediaPicker .modal-content { height: 78vh; }
#globalMediaPicker .modal-body { padding: 0; overflow: hidden; }
.wp-media-tabs { height:54px; display:flex; align-items:end; gap:4px; padding:0 18px; border-bottom:1px solid #dcdcde; }
.wp-media-tabs button { border:0; border-bottom:3px solid transparent; background:transparent; padding:14px 16px 11px; color:#1d2327; }
.wp-media-tabs button.active { border-bottom-color:#2271b1; }
.wp-media-upload { height:calc(100% - 54px); display:flex; flex-direction:column; align-items:center; justify-content:center; gap:16px; padding:30px; }
.wp-media-dropzone { width:100%; flex:1 1 auto; min-height:180px; border:2px dashed #c3c4c7; border-radius:8px; display:flex; flex-direction:column; align-items:center; justify-content:center; cursor:pointer; transition:border-color .15s, background-color .15s; }
.wp-media-dropzone:hover, .wp-media-dropzone.is-dragover { border-color:#2271b1; background:#f0f6fc; }
.media-picker-drop-overlay { position:absolute; inset:0; z-index:15; display:flex; align-items:center; justify-content:center; padding:24px; background:rgba(240,246,252,.92); border:3px dashed #2271b1; border-radius:inherit; pointer-events:none; }
.media-picker-drop-card { display:flex; flex-direction:column; align-items:center; gap:6px; color:#1d2327; text-align:center; }
.media-picker-drop-card i { font-size:48px; color:#2271b1; margin-bottom:6px; }
.media-picker-drop-card strong { font-size:20px; }
.media-picker-drop-card span { color:#64748b; }
.wp-upload-queue { width:100%; flex:0 1 auto; max-height:45%; display:flex; flex-direction:column; border:1px solid #dcdcde; border-radius:8px; background:#fff; overflow:hidden; }
.wp-upload-queue-header { display:flex; align-items:center; justify-content:space-between; gap:10px; padding:10px 14px; border-bottom:1px solid #f0f0f1; }
.wp-upload-overall { height:4px; border-radius:0; }
.wp-upload-list { list-style:none; margin:0; padding:0; overflow-y:auto; }
.wp-upload-row { display:grid; grid-template-columns:minmax(0,1fr) 160px 110px 28px; align-items:center; gap:12px; padding:8px 14px; border-bottom:1px solid #f6f7f7; font-size:13px; }
.wp-upload-row:last-child { border-bottom:0; }
.wp-upload-name { min-width:0; }
.wp-upload-name strong { display:block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; font-weight:600; color:#1d2327; }
.wp-upload-name small { color:#64748b; }
.wp-upload-row .progress { height:6px; }
.wp-upload-status { text-align:right; color:#64748b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.wp-upload-row.is-done .wp-upload-status { color:#15803d; }
.wp-upload-row.is-done .progress-bar { background:#16a34a; }
.wp-upload-row.is-failed .wp-upload-status { color:#b91c1c; white-space:normal; }
.wp-upload-row.is-failed .progress-bar { background:#dc2626; }
.wp-upload-error { grid-column:1/-1; color:#b91c1c; font-size:12px; margin-top:-4px; }
.wp-upload-cancel { width:28px; height:28px; border:0; border-radius:6px; background:transparent; color:#64748b; display:inline-flex; align-items:center; justify-content:center; }
.wp-upload-cancel:hover { background:#fee2e2; color:#b91c1c; }
.wp-upload-row.is-cancelled { opacity:.65; }
.wp-upload-row.is-cancelled .progress-bar { background:#94a3b8; }
@media(max-width:576px){ .wp-upload-row { grid-template-columns:minmax(0,1fr) 80px 28px; } .wp-upload-row .progress { display:none; } }
.wp-media-library { height:calc(100% - 54px); display:flex; }
.wp-media-grid-side { flex:1; min-width:0; display:flex; flex-direction:column; }
.wp-media-toolbar { min-height:64px; padding:12px 16px; border-bottom:1px solid #f0f0f1; display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
.wp-media-toolbar select { max-width:180px; }
.wp-media-toolbar input { max-width:260px; margin-left:auto; }
.wp-media-pagination { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; padding:10px 16px; border-top:1px solid #f0f0f1; }
.wp-media-pagination.d-none { display:none !important; }
.wp-media-pagination-info { color:#64748b; font-size:13px; }
.media-per-page { display:flex; align-items:center; gap:6px; margin:0; color:#64748b; font-size:13px; white-space:nowrap; }
.media-per-page .form-select { width:auto; padding-top:2px; padding-bottom:2px; }
.wp-media-pagination .page-link { min-width:32px; text-align:center; cursor:pointer; }
.wp-media-pagination .page-item.active .page-link { background:#2271b1; border-color:#2271b1; }
.wp-media-grid.is-loading { opacity:.5; pointer-events:none; transition:opacity .15s; }
.wp-media-empty { grid-column:1/-1; padding:48px 16px; text-align:center; color:#64748b; }
.wp-media-grid { flex:1; overflow:auto; display:grid; grid-template-columns:repeat(auto-fill,118px); align-content:start; gap:10px; padding:16px; }
.wp-media-item { height:118px; width:118px; border:0; padding:0; position:relative; background:#f0f0f1; overflow:hidden; display:flex; align-items:center; justify-content:center; }
.wp-media-item img { width:100%; height:100%; object-fit:cover; }
.wp-media-thumb { position:relative; width:100%; height:100%; display:flex; align-items:center; justify-content:center; overflow:hidden; }
.wp-media-info { display:none; }
.wp-media-layout-toggle .btn.active { background:#2271b1; border-color:#2271b1 !important; color:#fff; }
.wp-media-grid.is-list { grid-template-columns:1fr; gap:6px; }
.wp-media-grid.is-list .wp-media-item { width:100%; height:64px; justify-content:flex-start; gap:12px; padding:6px 44px 6px 6px; background:#fff; border:1px solid #e5e7eb; border-radius:6px; text-align:left; }
.wp-media-grid.is-list .wp-media-item:hover { background:#f6f7f7; }
.wp-media-grid.is-list .wp-media-thumb { flex:0 0 52px; width:52px; height:52px; background:#f0f0f1; border-radius:4px; }
.wp-media-grid.is-list .wp-media-thumb .fs-1 { font-size:1.4rem !important; }
.wp-media-grid.is-list .wp-media-extension,
.wp-media-grid.is-list .wp-media-document-name { display:none; }
.wp-media-grid.is-list .wp-media-info { display:flex; flex-direction:column; min-width:0; }
.wp-media-info-name { color:#1d2327; font-size:14px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.wp-media-info-meta { color:#64748b; font-size:12px; }
.wp-media-grid.is-list .wp-media-item .wp-media-check { top:50%; right:12px; transform:translateY(-50%); }
.wp-media-item.selected { outline:3px solid #2271b1; outline-offset:-3px; }
.wp-media-item .wp-media-check { position:absolute; top:6px; right:6px; z-index:2; width:22px; height:22px; border-radius:4px; background:#fff; border:1px solid #8c8f94; display:none; align-items:center; justify-content:center; color:#fff; font-size:12px; }
.wp-media-grid.is-bulk .wp-media-item .wp-media-check { display:flex; }
.wp-media-item.selected .wp-media-check { display:flex; background:#2271b1; border-color:#2271b1; }
#mediaPickerBulkBar:not(.d-none) { display:flex; }
.wp-media-extension { position:absolute; left:0; right:0; bottom:0; min-height:24px; padding:4px 6px; background:rgba(30,41,59,.88); color:#fff; font-size:11px; line-height:16px; text-align:center; text-transform:uppercase; }
.wp-media-document-name { position:absolute; left:7px; right:7px; bottom:29px; color:#334155; font-size:11px; text-align:center; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.wp-media-details { width:300px; border-left:1px solid #dcdcde; padding:16px; overflow-y:auto; }
.wp-media-details img { width:100%; max-height:170px; object-fit:contain; background:#f6f7f7; }
.wp-media-details label { display:block; font-weight:600; margin-top:12px; font-size:13px; }
.wp-media-details input, .wp-media-details textarea { width:100%; margin-top:5px; }
@media(max-width:768px){ #globalMediaPicker .wp-media-details{display:none;} }
#globalMediaPicker .modal-content { position:relative; }
.media-date-range { position:relative; width:250px; flex:0 0 auto; }
.media-date-range .form-control { padding-left:32px; padding-right:30px; background-color:#fff; cursor:pointer; }
.media-date-icon { position:absolute; left:11px; top:50%; transform:translateY(-50%); color:#64748b; pointer-events:none; z-index:2; }
.media-date-clear { position:absolute; right:6px; top:50%; transform:translateY(-50%); z-index:2; width:22px; height:22px; border:0; border-radius:4px; background:transparent; color:#64748b; display:flex; align-items:center; justify-content:center; font-size:12px; }
.media-date-clear:hover { background:#f0f0f1; color:#1d2327; }
.media-date-clear.d-none { display:none !important; }
/* Date Range Picker look */
.daterangepicker { z-index:3001; font-family:inherit; border-color:#dcdcde; box-shadow:0 12px 32px rgba(15,23,42,.15); }
.daterangepicker .ranges li { font-size:14px; padding:9px 14px; }
.daterangepicker .ranges li.active { background-color:#0d84cc; }
.daterangepicker td.active, .daterangepicker td.active:hover { background-color:#2f74b5; }
.daterangepicker td.in-range:not(.active) { background-color:#e6f0fa; }
.daterangepicker .drp-buttons { padding:10px 12px; }
.daterangepicker .drp-buttons .btn { font-weight:700; padding:6px 14px; font-size:14px; }
.daterangepicker .drp-buttons .cancelBtn { background:transparent; border:0; color:#1d2327; }
.daterangepicker .drp-selected { font-size:13px; padding-right:12px; }
@media(max-width:576px){ .media-date-range { width:100%; } }
.media-picker-confirm { position:absolute; inset:0; z-index:20; display:flex; align-items:center; justify-content:center; padding:16px; background:rgba(15,23,42,.45); border-radius:inherit; }
.media-picker-confirm-card { width:100%; max-width:480px; background:#fff; border-radius:12px; padding:24px; box-shadow:0 24px 70px rgba(15,23,42,.25); }
</style>

<script>
/**
 * Date range filter (Date Range Picker) shared by the Media Library page and the media picker.
 * `wrapper` is a [data-date-range] element holding hidden [data-date-from], [data-date-to] and
 * [data-date-all] inputs. The default selection is "This Month"; choosing "All" sets
 * data-date-all to "all" so the server doesn't apply its this-month default.
 * onChange(from, to) receives Y-m-d strings (both '' for "All").
 */
window.initMediaDateRange = function (wrapper, { onChange = () => {}, parentEl = 'body' } = {}) {
    const display = wrapper.querySelector('input[type="text"]');
    const fromInput = wrapper.querySelector('[data-date-from]');
    const toInput = wrapper.querySelector('[data-date-to]');
    const allInput = wrapper.querySelector('[data-date-all]');
    const clearButton = wrapper.querySelector('.media-date-clear');
    const FORMAT = 'YYYY-MM-DD';

    const pad = number => String(number).padStart(2, '0');
    const ymd = date => `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
    const thisMonth = () => {
        const now = new Date();
        return [ymd(new Date(now.getFullYear(), now.getMonth(), 1)), ymd(now)];
    };
    const isAll = () => allInput.value === 'all';
    const currentValue = () => (isAll() ? 'all' : `${fromInput.value}|${toInput.value}`);

    // Nothing chosen yet (and not "All"): start on this month.
    if (!fromInput.value && !isAll()) {
        [fromInput.value, toInput.value] = thisMonth();
    }

    let lastValue = currentValue();

    function render() {
        display.value = isAll() ? '' : `${fromInput.value} - ${toInput.value || fromInput.value}`;
        clearButton.classList.toggle('d-none', isAll());
    }

    // from/to empty = "All".
    function setRange(from, to, notify = true) {
        allInput.value = from ? '' : 'all';
        fromInput.value = from || '';
        toInput.value = from ? (to || from) : '';
        render();

        const value = currentValue();
        if (value === lastValue) return;
        lastValue = value;
        if (notify) onChange(fromInput.value, toInput.value);
    }

    // Fallback when the date range picker failed to load: a native single-date input.
    if (!window.jQuery?.fn?.daterangepicker || !window.moment) {
        const sync = () => { display.value = fromInput.value; clearButton.classList.toggle('d-none', isAll()); };
        display.type = 'date';
        display.readOnly = false;
        display.addEventListener('change', () => { setRange(display.value, display.value); sync(); });
        clearButton.addEventListener('click', () => { setRange('', ''); sync(); });
        sync();
        return {
            reset: (notify = false) => { setRange(...thisMonth(), notify); sync(); },
            clear: (notify = false) => { setRange('', '', notify); sync(); },
        };
    }

    const $display = jQuery(display);
    const today = () => moment().startOf('day');
    const allStart = () => moment('2000-01-01', FORMAT);

    $display.daterangepicker({
        autoUpdateInput: false,
        alwaysShowCalendars: true,
        showCustomRangeLabel: true,
        linkedCalendars: true,
        opens: 'right',
        drops: 'auto',
        parentEl,
        maxDate: moment().endOf('day'),
        startDate: isAll() ? allStart() : moment(fromInput.value, FORMAT),
        endDate: isAll() ? today() : moment(toInput.value || fromInput.value, FORMAT),
        buttonClasses: 'btn',
        applyButtonClasses: 'btn-primary',
        cancelButtonClasses: 'cancelBtn',
        locale: {
            format: FORMAT,
            separator: ' - ',
            applyLabel: 'Apply',
            cancelLabel: 'Cancel',
            customRangeLabel: 'Custom',
        },
        ranges: {
            'Today': [today(), today()],
            'This Week': [moment().startOf('week'), today()],
            'This Month': [moment().startOf('month'), today()],
            'Last 6 Months': [moment().subtract(6, 'months').startOf('day'), today()],
            'This Year': [moment().startOf('year'), today()],
            'All': [allStart(), today()],
        },
    });

    const picker = $display.data('daterangepicker');

    function selectInPicker(from, to) {
        picker.setStartDate(from);
        picker.setEndDate(to);
    }

    // The preset that was actually chosen. Several presets can cover the same dates
    // (on the 1st, "This Month" = "Today"; on a Sunday, "This Week" = "Today"), and the
    // library would highlight the first match, so we remember the real choice.
    const [monthStart, monthEnd] = thisMonth();
    let chosenLabel = isAll()
        ? 'All'
        : (fromInput.value === monthStart && toInput.value === monthEnd ? 'This Month' : null);

    function highlightChosenPreset() {
        const range = chosenLabel && picker.ranges[chosenLabel];
        if (!range) return;
        const matches = chosenLabel === 'All'
            || (range[0].isSame(picker.startDate, 'day') && range[1].isSame(picker.endDate, 'day'));
        if (!matches) return;

        picker.chosenLabel = chosenLabel;
        picker.container.find('.ranges li').each((index, li) => {
            li.classList.toggle('active', li.dataset.rangeKey === chosenLabel);
        });
    }

    $display.on('apply.daterangepicker', (event, drp) => {
        chosenLabel = drp.chosenLabel;
        if (drp.chosenLabel === 'All') {
            setRange('', '');
            return;
        }
        setRange(drp.startDate.format(FORMAT), drp.endDate.format(FORMAT));
    });

    // "All": keep that preset highlighted, but show last month and this month
    // instead of jumping back to the year 2000.
    $display.on('show.daterangepicker', () => {
        if (isAll()) {
            selectInPicker(allStart(), today());
            picker.leftCalendar.month = moment().startOf('month').subtract(1, 'month');
            picker.rightCalendar.month = moment().startOf('month');
            picker.updateCalendars();
            picker.container.find('.drp-selected').text('All dates');
        }
        highlightChosenPreset();
    });

    // The × removes the date filter (= "All").
    clearButton.addEventListener('click', event => {
        event.stopPropagation();
        picker.hide();
        chosenLabel = 'All';
        selectInPicker(allStart(), today());
        setRange('', '');
    });

    render();

    return {
        // Back to the default: this month.
        reset(notify = false) {
            picker.hide();
            const [from, to] = thisMonth();
            chosenLabel = 'This Month';
            selectInPicker(moment(from, FORMAT), moment(to, FORMAT));
            setRange(from, to, notify);
        },
        // No date filter ("All").
        clear(notify = false) {
            picker.hide();
            chosenLabel = 'All';
            selectInPicker(allStart(), today());
            setRange('', '', notify);
        },
    };
};
</script>

<script>
/**
 * Reusable multi-file upload queue with per-file progress.
 * Markup expected inside `queue`: [data-upload-summary], [data-upload-overall],
 * [data-upload-list], [data-upload-clear], [data-upload-go] (optional).
 */
window.mediaUploadMaxBytes = {{ (int) config('media.max_size_kb') * 1024 }};
// Chunk size: configured size, capped to 90% of what PHP accepts in one request (leaves room for form overhead).
window.mediaUploadChunkBytes = {{ (int) max(256 * 1024, min(config('media.chunk_size_kb') * 1024, floor(\Symfony\Component\HttpFoundation\File\UploadedFile::getMaxFilesize() * 0.9))) }};
window.mediaUploadAllowedExtensions = @json(array_values(config('media.allowed_extensions')));

window.createMediaUploadQueue = function ({ queue, concurrency = 3, maxBytes = window.mediaUploadMaxBytes, chunkBytes = window.mediaUploadChunkBytes, allowedExtensions = window.mediaUploadAllowedExtensions, onComplete = () => {}, onGoToLibrary = null }) {
    const list = queue.querySelector('[data-upload-list]');
    const summary = queue.querySelector('[data-upload-summary]');
    const overallBar = queue.querySelector('[data-upload-overall]');
    const clearButton = queue.querySelector('[data-upload-clear]');
    const goButton = queue.querySelector('[data-upload-go]');
    const cancelAllButton = queue.querySelector('[data-upload-cancel-all]');
    let jobs = [];
    let uploaded = [];
    let pending = [];
    let active = 0;

    function formatSize(bytes) {
        bytes = Number(bytes) || 0;
        if (!bytes) return '0 B';
        const units = ['B', 'KB', 'MB', 'GB'];
        const index = Math.min(Math.floor(Math.log(bytes) / Math.log(1024)), units.length - 1);
        return `${(bytes / 1024 ** index).toFixed(index ? 1 : 0)} ${units[index]}`;
    }

    function validateFile(file) {
        const extension = file.name.includes('.') ? file.name.split('.').pop().toLowerCase() : '';
        if (allowedExtensions?.length && !allowedExtensions.includes(extension)) {
            return extension
                ? `.${extension} files are not allowed.`
                : 'Files without an extension are not allowed.';
        }
        if (!file.size) return 'File is empty.';
        if (maxBytes && file.size > maxBytes) {
            return `File is too large (${formatSize(file.size)}). Maximum size is ${formatSize(maxBytes)}.`;
        }
        return '';
    }

    function errorMessage(status, message) {
        if (status === 413) return 'File is too large for the server.';
        if (status === 419) return 'Session expired. Reload the page and try again.';
        if (message && /failed to upload/i.test(message)) return 'File is too large or could not be uploaded.';
        if (status === 200) return 'File could not be saved.';
        return message || `Upload failed (${status || 'network error'}).`;
    }

    const isRunning = () => jobs.some(job => job.state === 'waiting' || job.state === 'uploading');

    function updateSummary() {
        const total = jobs.length;
        const done = jobs.filter(job => job.state === 'done').length;
        const failed = jobs.filter(job => job.state === 'failed').length;
        const cancelled = jobs.filter(job => job.state === 'cancelled').length;
        const finished = done + failed + cancelled;
        const overall = total ? jobs.reduce((sum, job) => sum + (job.percent || 0), 0) / total : 0;
        const running = finished < total;

        overallBar.style.width = `${overall}%`;
        summary.textContent = running
            ? `Uploading ${Math.min(finished + 1, total)} of ${total}…`
            : `${done} of ${total} uploaded${failed ? `, ${failed} failed` : ''}${cancelled ? `, ${cancelled} cancelled` : ''}`;
        clearButton?.classList.toggle('d-none', running);
        cancelAllButton?.classList.toggle('d-none', !running);
        goButton?.classList.toggle('d-none', running || !done);
    }

    function setProgress(job, percent, state, error = '') {
        job.percent = percent;
        job.state = state;
        job.row.classList.toggle('is-done', state === 'done');
        job.row.classList.toggle('is-failed', state === 'failed');
        job.row.classList.toggle('is-cancelled', state === 'cancelled');
        job.cancelButton.classList.toggle('invisible', state !== 'waiting' && state !== 'uploading');
        job.bar.style.width = `${percent}%`;
        job.status.textContent = state === 'done' ? 'Uploaded'
            : state === 'failed' ? 'Failed'
            : state === 'cancelled' ? 'Cancelled'
            : state === 'waiting' ? 'Waiting…'
            : percent >= 100 ? 'Processing…' : `${percent}%`;
        job.errorElement.textContent = error;
        job.errorElement.classList.toggle('d-none', !error);
        updateSummary();
    }

    function createJob(file) {
        const row = document.createElement('li');
        row.className = 'wp-upload-row';
        row.innerHTML = `<div class="wp-upload-name"><strong></strong><small></small></div>
            <div class="progress"><div class="progress-bar" style="width:0%"></div></div>
            <div class="wp-upload-status"></div>
            <button type="button" class="wp-upload-cancel" title="Cancel upload" aria-label="Cancel upload"><i class="fa-solid fa-xmark"></i></button>
            <div class="wp-upload-error d-none"></div>`;
        row.querySelector('strong').textContent = file.name;
        row.querySelector('strong').title = file.name;
        row.querySelector('small').textContent = formatSize(file.size);
        list.appendChild(row);

        const job = {
            file, row,
            bar: row.querySelector('.progress-bar'),
            status: row.querySelector('.wp-upload-status'),
            errorElement: row.querySelector('.wp-upload-error'),
            cancelButton: row.querySelector('.wp-upload-cancel'),
            percent: 0, state: 'waiting', xhr: null,
        };
        job.cancelButton.addEventListener('click', () => cancelJob(job));
        jobs.push(job);
        setProgress(job, 0, 'waiting');
        return job;
    }

    function newUploadId() {
        if (window.crypto?.randomUUID) return window.crypto.randomUUID();
        return `${Date.now().toString(36)}-${Math.random().toString(36).slice(2)}-${Math.random().toString(36).slice(2)}`;
    }

    // Send one chunk. Resolves with { ok, result, error, aborted }.
    function sendChunk(job, blob, index, total, offset) {
        return new Promise(resolve => {
            const form = new FormData();
            form.append('upload_id', job.uploadId);
            form.append('chunk_index', index);
            form.append('total_chunks', total);
            form.append('file_name', job.file.name);
            form.append('file_size', job.file.size);
            form.append('mime_type', job.file.type || '');
            form.append('chunk', blob, `${job.file.name}.part${index}`);

            const xhr = new XMLHttpRequest();
            xhr.open('POST', '{{ route('media.upload-chunk') }}');
            xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

            xhr.upload.addEventListener('progress', event => {
                if (!event.lengthComputable || job.state !== 'uploading') return;
                const sent = offset + Math.min(blob.size, (event.loaded / event.total) * blob.size);
                setProgress(job, Math.min(100, Math.round((sent / job.file.size) * 100)), 'uploading');
            });
            xhr.addEventListener('load', () => {
                let result = null;
                try { result = JSON.parse(xhr.responseText); } catch (error) {}

                if (xhr.status >= 200 && xhr.status < 300 && result?.success) {
                    resolve({ ok: true, result });
                } else {
                    const message = result?.errors ? Object.values(result.errors).flat()[0] : result?.message;
                    resolve({ ok: false, error: errorMessage(xhr.status, message) });
                }
            });
            xhr.addEventListener('error', () => resolve({ ok: false, error: 'Network error. Please try again.' }));
            xhr.addEventListener('abort', () => resolve({ ok: false, aborted: true }));

            job.xhr = xhr;
            xhr.send(form);
        });
    }

    // Tell the server to throw away the chunks of an upload that won't finish.
    function discardChunks(job) {
        if (!job.uploadId) return;
        fetch(`{{ url('/media/upload-chunk') }}/${encodeURIComponent(job.uploadId)}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', Accept: 'application/json' },
            keepalive: true,
        }).catch(() => {});
    }

    // Upload a file chunk by chunk so it isn't limited by PHP's upload_max_filesize.
    async function send(job) {
        const file = job.file;
        const total = Math.max(1, Math.ceil(file.size / chunkBytes));
        job.uploadId = newUploadId();
        setProgress(job, 0, 'uploading');

        for (let index = 0; index < total; index++) {
            if (job.state === 'cancelled') break;

            const offset = index * chunkBytes;
            const blob = file.slice(offset, Math.min(file.size, offset + chunkBytes));
            const response = await sendChunk(job, blob, index, total, offset);
            job.xhr = null;

            if (job.state === 'cancelled' || response.aborted) break;

            if (!response.ok) {
                setProgress(job, job.percent, 'failed', response.error);
                discardChunks(job);
                return;
            }

            if (response.result.complete) {
                uploaded.push(...(response.result.data || []));
                setProgress(job, 100, 'done');
                return;
            }
        }

        if (job.state === 'cancelled') {
            discardChunks(job);
        } else if (job.state === 'uploading') {
            setProgress(job, job.percent, 'failed', 'Upload did not complete. Please try again.');
            discardChunks(job);
        }
    }

    async function pump() {
        while (active < concurrency && pending.length) {
            const job = pending.shift();
            active++;
            job.inFlight = true;
            send(job).finally(() => {
                active--;
                job.inFlight = false;
                job.xhr = null;
                if (pending.length) pump();
                else finishIfIdle();
            });
        }
    }

    function finishIfIdle() {
        if (active > 0 || pending.length || isRunning() || !jobs.length) return;
        onComplete({
            uploaded: [...uploaded],
            failed: jobs.filter(item => item.state === 'failed').length,
            cancelled: jobs.filter(item => item.state === 'cancelled').length,
        });
    }

    function cancelJob(job) {
        if (job.state !== 'waiting' && job.state !== 'uploading') return;
        pending = pending.filter(item => item !== job);
        setProgress(job, job.percent, 'cancelled');
        if (job.xhr) {
            job.xhr.abort();
        } else if (!job.inFlight) {
            finishIfIdle();
        }
    }

    function cancelAll() {
        [...jobs].reverse().forEach(cancelJob);
    }

    function reset() {
        if (isRunning()) return;
        jobs = [];
        uploaded = [];
        list.innerHTML = '';
        queue.classList.add('d-none');
    }

    function add(files) {
        files = Array.from(files || []);
        if (!files.length) return;
        if (!isRunning()) reset();
        queue.classList.remove('d-none');

        files.forEach(file => {
            const job = createJob(file);
            const error = validateFile(file);
            if (error) {
                setProgress(job, 100, 'failed', error);
            } else {
                pending.push(job);
            }
        });

        if (pending.length) pump();
        else finishIfIdle();
    }

    clearButton?.addEventListener('click', reset);
    cancelAllButton?.addEventListener('click', cancelAll);
    goButton?.addEventListener('click', () => onGoToLibrary?.([...uploaded]));

    window.addEventListener('beforeunload', event => {
        if (isRunning()) {
            event.preventDefault();
            event.returnValue = '';
        }
    });

    return { add, reset, isRunning, cancelAll };
};
</script>

<script>
(() => {
    const modalElement = document.getElementById('globalMediaPicker');
    if (!modalElement) return;

    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
    const grid = document.getElementById('mediaPickerGrid');
    let selectedMedia = null;
    let selectionCallback = null;
    let currentPage = 1;
    let bulkMode = false;
    let loadToken = 0;
    const bulkSelected = new Map();

    const confirmOverlay = document.getElementById('mediaPickerConfirm');
    let confirmResolver = null;

    function closePickerConfirm(result) {
        confirmOverlay.classList.add('d-none');
        if (confirmResolver) {
            const resolve = confirmResolver;
            confirmResolver = null;
            resolve(result);
        }
    }

    function confirmInPicker({ title, message, okText = 'Move to Trash', showPermanent = true }) {
        document.getElementById('mediaPickerConfirmTitle').textContent = title;
        document.getElementById('mediaPickerConfirmMessage').textContent = message;
        document.getElementById('mediaPickerConfirmOk').textContent = okText;
        document.getElementById('mediaPickerConfirmPermanent').classList.toggle('d-none', !showPermanent);
        confirmOverlay.classList.remove('d-none');
        document.getElementById('mediaPickerConfirmOk').focus();
        return new Promise(resolve => { confirmResolver = resolve; });
    }

    document.getElementById('mediaPickerConfirmOk').addEventListener('click', () => closePickerConfirm('trash'));
    document.getElementById('mediaPickerConfirmPermanent').addEventListener('click', () => closePickerConfirm('permanent'));
    document.getElementById('mediaPickerConfirmCancel').addEventListener('click', () => closePickerConfirm(false));
    confirmOverlay.addEventListener('click', event => { if (event.target === confirmOverlay) closePickerConfirm(false); });
    modalElement.addEventListener('keydown', event => {
        if (event.key === 'Escape' && confirmResolver) {
            event.preventDefault();
            event.stopImmediatePropagation();
            closePickerConfirm(false);
        }
    }, true);
    modalElement.addEventListener('hidden.bs.modal', () => closePickerConfirm(false));

    // Options for the current opening of the picker:
    //   callback(url) — or callback(urls[]) when multiple is true
    //   accept: 'image' (only images can be chosen) | null (any file)
    //   multiple: allow choosing several files
    // What this user's role may do (hidden buttons are also refused by the server).
    const mediaCan = @json($pickerMediaCan);

    let pickAccept = null;
    let pickMultiple = false;
    const pickSelected = new Map();

    const isAcceptable = item => !pickAccept || (item.mime_type || '').startsWith(`${pickAccept}/`);

    window.openMediaPicker = function(options = {}) {
        selectionCallback = options.callback || null;
        pickAccept = options.accept || null;
        pickMultiple = Boolean(options.multiple);
        pickSelected.clear();
        selectedMedia = null;
        document.getElementById('mediaPickerSelect').disabled = true;
        document.getElementById('mediaPickerSelect').textContent = pickMultiple ? 'Select files' : 'Select';
        document.getElementById('mediaSelectionCount').textContent = '';
        const viewSelect = document.getElementById('mediaPickerView');
        viewSelect.value = pickAccept === 'image' ? 'image' : '';
        viewSelect.disabled = Boolean(pickAccept);
        pickerDateRange.reset();
        wasTrashView = false;
        document.getElementById('mediaPickerSearch').value = '';
        setBulkMode(false);
        clearSelection();
        modal.show();
        loadMedia(true);
    };

    // Load one page of media. `page` defaults to 1, so loadMedia(true) starts over.
    async function loadMedia(reset = false, page = 1) {

        const search = document.getElementById('mediaPickerSearch').value;
        const type = document.getElementById('mediaPickerView').value;
        const dateWrapper = document.getElementById('mediaPickerDateRange');
        const params = new URLSearchParams({
            json: 1,
            type,
            search,
            date_from: dateWrapper.querySelector('[data-date-from]').value,
            date_to: dateWrapper.querySelector('[data-date-to]').value,
            date_range: dateWrapper.querySelector('[data-date-all]').value,
            per_page: document.getElementById('mediaPickerPerPage').value,
            page,
        });
        const url = `{{ route('media.index') }}?${params}`;
        const token = ++loadToken;
        grid.classList.add('is-loading');
        const response = await fetch(url, { headers: { Accept: 'application/json' } }).catch(() => null);
        if (token !== loadToken) return;
        grid.classList.remove('is-loading');
        if (!response?.ok) return;

        const result = await response.json();
        if (token !== loadToken) return;

        // Asked for a page past the end (e.g. after deleting its last items): go to the last page.
        if (!result.data.length && result.total > 0 && page > result.last_page) {
            loadMedia(false, result.last_page);
            return;
        }

        currentPage = result.current_page;
        grid.innerHTML = '';
        grid.scrollTop = 0;

        if (!result.data.length) {
            grid.innerHTML = `<div class="wp-media-empty">${isTrashView() ? 'Trash is empty.' : 'No media found.'}</div>`;
        }

        result.data.forEach(item => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'wp-media-item';
            button.dataset.id = item.id;
            button.dataset.url = item.url;
            const extension = (item.file_name || '').includes('.')
                ? item.file_name.split('.').pop().toUpperCase()
                : 'FILE';
            const isImage = (item.mime_type || '').startsWith('image/');

            const thumb = isImage
                ? `<img src="${escapeHtml(item.url)}" alt="${escapeHtml(item.alt_text || item.name || '')}">`
                : `<i class="fa-solid fa-file fs-1 text-secondary"></i><span class="wp-media-document-name">${escapeHtml(item.name || item.file_name)}</span>`;
            const meta = [extension, formatSize(item.size), formatDate(item.created_at)].filter(Boolean).join(' · ');

            button.innerHTML = `<span class="wp-media-thumb">${thumb}<span class="wp-media-extension">${escapeHtml(extension)}</span></span>`
                + `<span class="wp-media-info"><span class="wp-media-info-name">${escapeHtml(item.file_name || item.name)}</span><span class="wp-media-info-meta">${escapeHtml(meta)}</span></span>`;
            button.title = item.file_name || item.name || '';

            button.insertAdjacentHTML('afterbegin', '<span class="wp-media-check" aria-hidden="true"><i class="fa-solid fa-check"></i></span>');
            if (bulkSelected.has(String(item.id)) || (pickMultiple && !bulkMode && pickSelected.has(String(item.id)))) button.classList.add('selected');
            button.mediaItem = item;
            button.addEventListener('click', () => bulkMode ? toggleBulkItem(item, button) : selectMedia(item, button));
            grid.appendChild(button);
        });

        if (selectedMedia && !result.data.some(item => item.id === selectedMedia.id)) clearSelection();
        renderPagination(result);
        updateSelectPageButton();
    }

    // Per-page selector, remembered in this browser.
    const perPageSelect = document.getElementById('mediaPickerPerPage');
    try {
        const savedPerPage = localStorage.getItem('mediaPickerPerPage');
        if ([...perPageSelect.options].some(option => option.value === savedPerPage)) perPageSelect.value = savedPerPage;
    } catch (error) {}
    perPageSelect.addEventListener('change', () => {
        try { localStorage.setItem('mediaPickerPerPage', perPageSelect.value); } catch (error) {}
        loadMedia(true);
    });

    // Page numbers to show: first, last, and two either side of the current page, with gaps as "…".
    function pageNumbers(current, last) {
        const pages = [];
        for (let page = 1; page <= last; page++) {
            if (page === 1 || page === last || Math.abs(page - current) <= 2) {
                pages.push(page);
            } else if (pages[pages.length - 1] !== '…') {
                pages.push('…');
            }
        }
        return pages;
    }

    function renderPagination(result) {
        const nav = document.getElementById('mediaPickerPagination');
        const list = document.getElementById('mediaPickerPages');
        const total = result.total || 0;

        nav.classList.toggle('d-none', total === 0);
        document.getElementById('mediaPickerPageInfo').textContent = total
            ? `Showing ${result.from}–${result.to} of ${total}`
            : '';

        const item = (label, page, { disabled = false, active = false, aria = '' } = {}) => {
            const li = document.createElement('li');
            li.className = `page-item${disabled ? ' disabled' : ''}${active ? ' active' : ''}`;
            const button = document.createElement(disabled || active ? 'span' : 'button');
            button.className = 'page-link';
            button.innerHTML = label;
            if (aria) button.setAttribute('aria-label', aria);
            if (active) button.setAttribute('aria-current', 'page');
            if (!disabled && !active) {
                button.type = 'button';
                button.addEventListener('click', () => loadMedia(false, page));
            }
            li.appendChild(button);
            return li;
        };

        list.replaceChildren();
        if (result.last_page <= 1) return;

        list.appendChild(item('&lsaquo;', result.current_page - 1, { disabled: result.current_page === 1, aria: 'Previous page' }));
        pageNumbers(result.current_page, result.last_page).forEach(page => {
            list.appendChild(page === '…'
                ? item('…', null, { disabled: true })
                : item(String(page), page, { active: page === result.current_page, aria: `Page ${page}` }));
        });
        list.appendChild(item('&rsaquo;', result.current_page + 1, { disabled: result.current_page === result.last_page, aria: 'Next page' }));
    }

    function formatSize(bytes) {
        bytes = Number(bytes) || 0;
        if (!bytes) return '';
        const units = ['B', 'KB', 'MB', 'GB'];
        const index = Math.min(Math.floor(Math.log(bytes) / Math.log(1024)), units.length - 1);
        return `${(bytes / 1024 ** index).toFixed(index ? 1 : 0)} ${units[index]}`;
    }

    function formatDate(value) {
        const date = value ? new Date(value) : null;
        return date && !isNaN(date) ? date.toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' }) : '';
    }

    function setLayout(layout) {
        grid.classList.toggle('is-list', layout === 'list');
        modalElement.querySelectorAll('[data-picker-layout]').forEach(button => {
            const active = button.dataset.pickerLayout === layout;
            button.classList.toggle('active', active);
            button.setAttribute('aria-pressed', active);
        });
        try { localStorage.setItem('mediaPickerLayout', layout); } catch (error) {}
    }

    let savedLayout = 'grid';
    try { savedLayout = localStorage.getItem('mediaPickerLayout') || 'grid'; } catch (error) {}
    setLayout(savedLayout === 'list' ? 'list' : 'grid');
    modalElement.querySelectorAll('[data-picker-layout]').forEach(button => {
        button.addEventListener('click', () => setLayout(button.dataset.pickerLayout));
    });

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char]));
    }

    function setBulkMode(enabled) {
        bulkMode = enabled;
        bulkSelected.clear();
        grid.classList.toggle('is-bulk', enabled);
        grid.querySelectorAll('.wp-media-item.selected').forEach(item => item.classList.remove('selected'));
        document.getElementById('mediaPickerBulkToggle').textContent = enabled ? 'Cancel' : 'Bulk select';
        document.getElementById('mediaPickerBulkBar').classList.toggle('d-none', !enabled);
        clearSelection();
        updateBulkBar();
    }

    function toggleBulkItem(item, button) {
        const id = String(item.id);
        if (bulkSelected.has(id)) {
            bulkSelected.delete(id);
            button.classList.remove('selected');
        } else {
            bulkSelected.set(id, item);
            button.classList.add('selected');
        }
        updateBulkBar();
    }

    function updateBulkBar() {
        const count = bulkSelected.size;
        const trashed = isTrashView();
        document.getElementById('mediaPickerBulkCount').textContent = `${count} selected`;
        document.getElementById('mediaPickerBulkRestore').classList.toggle('d-none', !trashed || !mediaCan.restore);
        document.getElementById('mediaPickerBulkTrash').classList.toggle('d-none', trashed || !mediaCan.bulkDestroy);
        document.getElementById('mediaPickerBulkDelete').classList.toggle('d-none', !mediaCan.forceDestroy);
        document.getElementById('mediaPickerBulkToggle').classList.toggle('d-none', trashed
            ? !(mediaCan.restore || mediaCan.forceDestroy)
            : !(mediaCan.bulkDestroy || mediaCan.forceDestroy));
        ['mediaPickerBulkRestore', 'mediaPickerBulkTrash', 'mediaPickerBulkDelete'].forEach(id => {
            document.getElementById(id).disabled = count === 0;
        });
        if (bulkMode) {
            document.getElementById('mediaSelectionCount').textContent = count ? `${count} file(s) selected` : '';
        }
        updateSelectPageButton();
    }

    // "Select all on this page" / "Deselect this page".
    const pageItemButtons = () => [...grid.querySelectorAll('.wp-media-item')].filter(button => button.mediaItem);

    function updateSelectPageButton() {
        const button = document.getElementById('mediaPickerSelectPage');
        const items = pageItemButtons();
        const allSelected = items.length > 0 && items.every(item => bulkSelected.has(String(item.mediaItem.id)));
        button.textContent = allSelected ? 'Deselect this page' : 'Select all on this page';
        button.disabled = items.length === 0;
    }

    document.getElementById('mediaPickerSelectPage').addEventListener('click', () => {
        const items = pageItemButtons();
        const selectAll = !items.every(item => bulkSelected.has(String(item.mediaItem.id)));
        items.forEach(button => {
            const id = String(button.mediaItem.id);
            if (selectAll) bulkSelected.set(id, button.mediaItem);
            else bulkSelected.delete(id);
            button.classList.toggle('selected', selectAll);
        });
        updateBulkBar();
    });

    async function runBulk(action) {
        const ids = [...bulkSelected.keys()];
        if (!ids.length) return;
        const headers = { 'X-CSRF-TOKEN': '{{ csrf_token() }}', Accept: 'application/json' };
        const safeFetch = (url, options) => fetch(url, options).catch(() => null);
        const labels = {
            trash: { done: 'moved to Trash', verb: 'move', permission: 'move files to Trash' },
            restore: { done: 'restored', verb: 'restore', permission: 'restore files' },
            permanent: { done: 'deleted permanently', verb: 'delete', permission: 'permanently delete files' },
        }[action];

        let succeeded = 0;
        let failures = [];

        if (action === 'trash') {
            const response = await safeFetch('{{ route('media.bulk-destroy') }}', {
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
            const failedCount = action === 'trash' ? ids.length : failures.length;
            const reason = await window.requestErrorMessage(failures[0], labels.permission);
            await window.showErrorAlert(
                succeeded ? `${failedCount} of ${ids.length} files could not be ${labels.done}` : `Could not ${labels.verb} the selected files`,
                succeeded ? `${doneText} ${reason}` : reason
            );
            if (!succeeded) return;
        } else {
            window.showSuccessToast(doneText);
        }

        bulkSelected.clear();
        updateBulkBar();
        loadMedia(false, currentPage);
    }

    function isTrashView() {
        return document.getElementById('mediaPickerView').value === 'trash';
    }

    function updatePickState() {
        const select = document.getElementById('mediaPickerSelect');
        const count = document.getElementById('mediaSelectionCount');

        if (pickMultiple) {
            select.disabled = pickSelected.size === 0;
            count.textContent = pickSelected.size ? `${pickSelected.size} file(s) selected` : '';
            return;
        }

        if (!selectedMedia) {
            select.disabled = true;
            count.textContent = '';
        } else if (isTrashView()) {
            select.disabled = true;
            count.textContent = '1 trashed file selected';
        } else if (!isAcceptable(selectedMedia)) {
            select.disabled = true;
            count.textContent = `Please choose ${pickAccept === 'image' ? 'an image' : 'a valid file'}.`;
        } else {
            select.disabled = false;
            count.textContent = '1 file selected';
        }
    }

    function clearSelection() {
        selectedMedia = null;
        document.getElementById('mediaPickerDetails').classList.add('d-none');
        updatePickState();
    }

    function selectMedia(item, button) {
        const trashed = isTrashView();

        if (pickMultiple && !trashed && isAcceptable(item)) {
            // Multiple mode: clicking toggles the file in the selection.
            const id = String(item.id);
            if (pickSelected.has(id)) pickSelected.delete(id);
            else pickSelected.set(id, item);
            button.classList.toggle('selected', pickSelected.has(id));
        } else {
            grid.querySelectorAll('.wp-media-item').forEach(itemButton => itemButton.classList.remove('selected'));
            button.classList.add('selected');
        }
        selectedMedia = item;
        updatePickState();
        const permanentOnly = trashed || !mediaCan.destroy;
        document.getElementById('mediaRestoreSelected').classList.toggle('d-none', !trashed || !mediaCan.restore);
        document.getElementById('mediaTrashNotice').classList.toggle('d-none', !trashed);
        document.getElementById('mediaDeleteSelected').textContent = permanentOnly ? 'Delete permanently' : 'Move to Trash';
        document.getElementById('mediaDeleteSelected').classList.toggle('d-none', permanentOnly ? !mediaCan.forceDestroy : false);
        document.getElementById('mediaSaveMetadata').classList.toggle('d-none', !mediaCan.update);
        document.getElementById('mediaSaveMetadata').disabled = trashed;
        ['mediaDetailTitle', 'mediaDetailAlt', 'mediaDetailCaption', 'mediaDetailDescription'].forEach(id => {
            document.getElementById(id).readOnly = trashed || !mediaCan.update;
        });
        document.getElementById('mediaPickerDetails').classList.remove('d-none');
        document.getElementById('mediaDetailPreview').src = (item.mime_type || '').startsWith('image/') ? item.url : '{{ asset('images/default.svg') }}';
        document.getElementById('mediaDetailTitle').value = item.title || item.name || '';
        document.getElementById('mediaDetailAlt').value = item.alt_text || '';
        document.getElementById('mediaDetailCaption').value = item.caption || '';
        document.getElementById('mediaDetailDescription').value = item.description || '';
        document.getElementById('mediaDetailUrl').value = item.url || '';
    }

    const pickerUploader = window.createMediaUploadQueue({
        queue: document.getElementById('mediaUploadQueue'),
        onComplete: ({ uploaded, failed }) => {
            if (!failed && uploaded.length) showUploadedInLibrary(uploaded);
        },
        onGoToLibrary: uploaded => showUploadedInLibrary(uploaded),
    });

    function uploadFiles(files) {
        pickerUploader.add(files);
        fileInput.value = '';
    }

    async function showUploadedInLibrary(uploaded) {
        const firstUploaded = uploaded[0];
        pickerUploader.reset();
        modalElement.querySelector('[data-media-tab="library"]').click();
        await loadMedia(true);
        if (!firstUploaded) return;
        const button = grid.querySelector(`[data-id="${firstUploaded.id}"]`);
        if (button) button.click();
    }

    const searchInput = document.getElementById('mediaPickerSearch');
    let searchTimer;
    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            bulkSelected.clear();
            updateBulkBar();
            clearSelection();
            loadMedia(true);
        }, 300);
    });

    const pickerDateRange = window.initMediaDateRange(document.getElementById('mediaPickerDateRange'), {
        parentEl: modalElement,
        onChange: () => {
            bulkSelected.clear();
            updateBulkBar();
            clearSelection();
            loadMedia(true);
        },
    });

    document.getElementById('mediaPickerBulkToggle').addEventListener('click', () => setBulkMode(!bulkMode));

    document.getElementById('mediaPickerBulkRestore').addEventListener('click', () => runBulk('restore'));

    document.getElementById('mediaPickerBulkTrash').addEventListener('click', async () => {
        const count = bulkSelected.size;
        const action = await confirmInPicker({
            title: 'Move to Trash?',
            message: `${count} selected file(s) will be moved to Trash. You can restore them later${mediaCan.forceDestroy ? ', or delete them permanently now' : ''}.`,
            showPermanent: mediaCan.forceDestroy,
        });
        if (action) runBulk(action === 'permanent' ? 'permanent' : 'trash');
    });

    document.getElementById('mediaPickerBulkDelete').addEventListener('click', async () => {
        const count = bulkSelected.size;
        const action = await confirmInPicker({
            title: 'Delete permanently?',
            message: `${count} selected file(s) will be permanently deleted. This action cannot be undone.`,
            okText: 'Delete permanently',
            showPermanent: false,
        });
        if (action) runBulk('permanent');
    });

    // Switching into or out of Trash resets the date filter to that view's default:
    // All in Trash, This Month elsewhere.
    let wasTrashView = false;
    document.getElementById('mediaPickerView').addEventListener('change', () => {
        if (isTrashView() !== wasTrashView) {
            wasTrashView = isTrashView();
            if (wasTrashView) pickerDateRange.clear();
            else pickerDateRange.reset();
        }
        bulkSelected.clear();
        updateBulkBar();
        clearSelection();
        loadMedia(true);
    });

    modalElement.querySelectorAll('[data-media-tab]').forEach(tab => {
        tab.addEventListener('click', () => {
            modalElement.querySelectorAll('[data-media-tab]').forEach(item => item.classList.remove('active'));
            tab.classList.add('active');
            modalElement.querySelectorAll('[data-media-panel]').forEach(panel => {
                panel.classList.toggle('d-none', panel.dataset.mediaPanel !== tab.dataset.mediaTab);
            });
            if (tab.dataset.mediaTab === 'library') loadMedia(true);
        });
    });

    const fileInput = document.getElementById('mediaPickerFiles');
    fileInput.addEventListener('change', () => uploadFiles(fileInput.files));

    // Drag & drop: files can be dropped anywhere inside the picker, on any tab.
    const dropzone = document.getElementById('mediaPickerDropzone');
    const dropOverlay = document.getElementById('mediaPickerDropOverlay');
    const modalContent = modalElement.querySelector('.modal-content');
    let dragDepth = 0;

    const isFileDrag = event => Array.from(event.dataTransfer?.types || []).includes('Files');
    const canAcceptDrop = () => !confirmResolver;

    function setDragState(active) {
        dropzone.classList.toggle('is-dragover', active);
        const onUploadTab = !modalElement.querySelector('[data-media-panel="upload"]').classList.contains('d-none');
        dropOverlay.classList.toggle('d-none', !active || onUploadTab);
    }

    modalContent.addEventListener('dragenter', event => {
        if (!isFileDrag(event) || !canAcceptDrop()) return;
        event.preventDefault();
        dragDepth++;
        setDragState(true);
    });
    modalContent.addEventListener('dragover', event => {
        if (!isFileDrag(event) || !canAcceptDrop()) return;
        event.preventDefault();
        event.dataTransfer.dropEffect = 'copy';
    });
    modalContent.addEventListener('dragleave', event => {
        if (!isFileDrag(event)) return;
        dragDepth = Math.max(0, dragDepth - 1);
        if (!dragDepth) setDragState(false);
    });
    modalContent.addEventListener('drop', event => {
        if (!isFileDrag(event)) return;
        event.preventDefault();
        dragDepth = 0;
        setDragState(false);
        if (!canAcceptDrop() || !event.dataTransfer.files.length) return;
        modalElement.querySelector('[data-media-tab="upload"]').click();
        uploadFiles(event.dataTransfer.files);
    });
    modalElement.addEventListener('hidden.bs.modal', () => {
        dragDepth = 0;
        setDragState(false);
    });

    // Stop the browser from opening a file dropped just outside the picker while it is open.
    ['dragover', 'drop'].forEach(type => {
        modalElement.addEventListener(type, event => {
            if (isFileDrag(event) && !modalContent.contains(event.target)) event.preventDefault();
        });
    });

    document.getElementById('mediaCopyUrl').addEventListener('click', async () => {
        await navigator.clipboard.writeText(document.getElementById('mediaDetailUrl').value);
    });

    document.getElementById('mediaSaveMetadata').addEventListener('click', async () => {
        if (!selectedMedia) return;
        const saveButton = document.getElementById('mediaSaveMetadata');
        saveButton.disabled = true;
        const response = await fetch(`{{ url('/media') }}/${selectedMedia.id}`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json', 'Content-Type': 'application/json' },
            body: JSON.stringify({
                title: document.getElementById('mediaDetailTitle').value,
                alt_text: document.getElementById('mediaDetailAlt').value,
                caption: document.getElementById('mediaDetailCaption').value,
                description: document.getElementById('mediaDetailDescription').value,
            })
        }).catch(() => null);
        saveButton.disabled = false;
        if (!response?.ok) {
            await window.showRequestError(response, 'Could not save the details', 'edit file details');
            return;
        }
        const result = await response.json();
        selectedMedia = result.data;
        window.showSuccessToast('File details saved.');
    });

    document.getElementById('mediaDeleteSelected').addEventListener('click', async () => {
        if (!selectedMedia) return;
        const fileName = selectedMedia.file_name || selectedMedia.title || selectedMedia.name || 'This file';
        const trashed = isTrashView();
        const permanentOnly = trashed || !mediaCan.destroy;
        let action = await confirmInPicker(permanentOnly
            ? {
                title: 'Delete permanently?',
                message: `"${fileName}" will be permanently deleted. This action cannot be undone.`,
                okText: 'Delete permanently',
                showPermanent: false,
            }
            : {
                title: 'Move to Trash?',
                message: `"${fileName}" will be moved to Trash. You can restore it later${mediaCan.forceDestroy ? ', or delete it permanently now' : ''}.`,
                showPermanent: mediaCan.forceDestroy,
            });
        if (!action) return;
        if (permanentOnly) action = 'permanent';
        const deleteUrl = action === 'permanent'
            ? `{{ url('/media') }}/${selectedMedia.id}/force`
            : `{{ url('/media') }}/${selectedMedia.id}`;
        const response = await fetch(deleteUrl, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', Accept: 'application/json' }
        }).catch(() => null);
        const permanent = action === 'permanent';
        if (!response?.ok) {
            await window.showRequestError(
                response,
                permanent ? 'Could not delete the file' : 'Could not move the file to Trash',
                permanent ? 'permanently delete files' : 'move files to Trash'
            );
            return;
        }
        window.showSuccessToast(permanent ? `"${fileName}" was deleted permanently.` : `"${fileName}" was moved to Trash.`);
        clearSelection();
        loadMedia(false, currentPage);
    });

    document.getElementById('mediaRestoreSelected').addEventListener('click', async () => {
        if (!selectedMedia) return;
        const fileName = selectedMedia.file_name || 'The file';
        const response = await fetch(`{{ url('/media') }}/${selectedMedia.id}/restore`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', Accept: 'application/json' }
        }).catch(() => null);
        if (!response?.ok) {
            await window.showRequestError(response, 'Could not restore the file', 'restore files');
            return;
        }
        window.showSuccessToast(`"${fileName}" was restored.`);
        clearSelection();
        loadMedia(false, currentPage);
    });

    document.getElementById('mediaPickerSelect').addEventListener('click', () => {
        if (pickMultiple) {
            if (!pickSelected.size) return;
            if (selectionCallback) selectionCallback([...pickSelected.values()].map(item => item.url));
        } else {
            if (!selectedMedia || !isAcceptable(selectedMedia) || isTrashView()) return;
            if (selectionCallback) selectionCallback(selectedMedia.url);
        }
        modal.hide();
    });

    // Any button with data-media-picker="<input id>" opens the picker and writes the chosen
    // file's URL into that input. data-media-accept="image" limits the choice to images.
    document.addEventListener('click', event => {
        const button = event.target.closest('[data-media-picker]');
        if (!button) return;
        event.preventDefault();
        const inputId = button.dataset.mediaPicker;
        window.openMediaPicker({
            accept: button.dataset.mediaAccept || null,
            callback: url => {
                const input = document.getElementById(inputId);
                if (input) {
                    input.value = url;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            },
        });
    });
})();
</script>
