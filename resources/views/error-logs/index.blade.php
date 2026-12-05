@extends('master')

@section('contents')
<div class="error-log-page">
    <div class="error-log-heading">
        <div>
            <span class="error-log-eyebrow">System diagnostics</span>
            <h1>Error Log</h1>
            <p>Application log entries are shown with the most recent first.</p>
            <form method="POST" action="{{ route('error-logs.destroy') }}" class="error-log-clear-form">
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    class="btn btn-outline-danger"
                    data-confirm-dialog="clearErrorLogsDialog"
                    data-confirm-title="Clear Error Logs"
                    data-confirm-message="Are you sure you want to clear all error logs? This permanently erases the current log history and cannot be undone."
                    data-confirm-text="Yes, Clear Logs"
                    data-confirm-button-class="btn btn-danger">
                    <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                    Clear error logs
                </button>
            </form>
        </div>

        <form method="GET" action="{{ route('error-logs.index') }}" class="error-log-filter">
            <div class="error-log-filter-field">
                <label for="level">Log level</label>
                <select id="level" name="level" class="form-select">
                    <option value="">All levels</option>
                    @foreach($levels as $level)
                        <option value="{{ $level }}" @selected($selectedLevel === $level)>{{ ucfirst(strtolower($level)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="error-log-filter-field">
                <label for="from_date">From date</label>
                <input id="from_date" name="from_date" type="date" class="form-control @error('from_date') is-invalid @enderror" value="{{ old('from_date', $fromDate) }}">
                @error('from_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="error-log-filter-field">
                <label for="to_date">To date</label>
                <input id="to_date" name="to_date" type="date" class="form-control @error('to_date') is-invalid @enderror" value="{{ old('to_date', $toDate) }}">
                @error('to_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="error-log-filter-actions">
                <button type="submit" class="btn btn-primary">Filter</button>
                @if($selectedLevel || $fromDate || $toDate)
                    <a href="{{ route('error-logs.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <div class="error-log-list">
        @forelse($logs as $log)
            @php
                $levelClass = match($log['level']) {
                    'EMERGENCY', 'ALERT', 'CRITICAL', 'ERROR' => 'danger',
                    'WARNING' => 'warning',
                    'NOTICE', 'INFO' => 'info',
                    default => 'secondary',
                };
            @endphp
            <article class="error-log-entry">
                <div class="error-log-meta">
                    <span class="badge text-bg-{{ $levelClass }}">{{ $log['level'] }}</span>
                    <time>{{ $log['timestamp'] }}</time>
                    <span>{{ $log['environment'] }}</span>
                    <span class="error-log-file"><i class="fa-regular fa-file-lines"></i> {{ $log['file'] }}</span>
                </div>

                <pre class="error-log-message">{{ $log['message'] }}</pre>

                @if($log['details'] !== '')
                    <details>
                        <summary>View stack trace and context</summary>
                        <pre>{{ $log['details'] }}</pre>
                    </details>
                @endif
            </article>
        @empty
            <div class="error-log-empty">
                <i class="fa-regular fa-circle-check"></i>
                <h2>No log entries found</h2>
                <p>{{ ($selectedLevel || $fromDate || $toDate) ? 'There are no entries matching the selected filters.' : 'The application has not written any log entries yet.' }}</p>
            </div>
        @endforelse
    </div>

    @if($logs->hasPages())
        <nav class="error-log-pagination" aria-label="Error log pagination">
            @if($logs->onFirstPage())
                <span class="error-log-page-button is-disabled" aria-disabled="true">
                    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    Previous
                </span>
            @else
                <a class="error-log-page-button" href="{{ $logs->previousPageUrl() }}" rel="prev">
                    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    Previous
                </a>
            @endif

            <span class="error-log-page-number">Page {{ $logs->currentPage() }}</span>

            @if($logs->hasMorePages())
                <a class="error-log-page-button" href="{{ $logs->nextPageUrl() }}" rel="next">
                    Next
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                </a>
            @else
                <span class="error-log-page-button is-disabled" aria-disabled="true">
                    Next
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                </span>
            @endif
        </nav>
    @endif
</div>

<x-confirm-dialog id="clearErrorLogsDialog" />
@endsection

@push('css')
<style>
    .error-log-page { max-width: 1400px; margin: 0 auto; }
    .error-log-heading { align-items: end; background: linear-gradient(135deg, #fff1f2, #fff); border: 1px solid #fecdd3; border-radius: 18px; display: flex; gap: 24px; justify-content: space-between; margin-bottom: 18px; padding: 22px; }
    .error-log-eyebrow { color: #be123c; font-size: 11px; font-weight: 900; letter-spacing: .11em; text-transform: uppercase; }
    .error-log-heading h1 { color: #18181b; font-size: 26px; font-weight: 900; margin: 4px 0; }
    .error-log-heading p { color: #64748b; margin: 0; }
    .error-log-clear-form { margin-top: 14px; }
    .error-log-filter { align-items: end; display: flex; flex-wrap: wrap; gap: 10px; justify-content: flex-end; }
    .error-log-filter-field { min-width: 150px; }
    .error-log-filter label { color: #475569; display: block; font-size: 12px; font-weight: 800; margin-bottom: 6px; }
    .error-log-filter-actions { display: flex; gap: 8px; }
    .error-log-list { display: grid; gap: 12px; }
    .error-log-entry { background: #fff; border: 1px solid #e2e8f0; border-left: 4px solid #fb7185; border-radius: 13px; box-shadow: 0 5px 18px rgba(15, 23, 42, .04); overflow: hidden; padding: 16px; }
    .error-log-meta { align-items: center; color: #64748b; display: flex; flex-wrap: wrap; font-size: 12px; gap: 8px 14px; margin-bottom: 12px; }
    .error-log-file { margin-left: auto; }
    .error-log-message, .error-log-entry details pre { background: #0f172a; border-radius: 9px; color: #e2e8f0; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 12px; line-height: 1.6; margin: 0; overflow-x: auto; padding: 13px; white-space: pre-wrap; word-break: break-word; }
    .error-log-entry details { margin-top: 10px; }
    .error-log-entry summary { color: #475569; cursor: pointer; font-size: 12px; font-weight: 800; margin-bottom: 8px; }
    .error-log-empty { background: #fff; border: 1px dashed #cbd5e1; border-radius: 16px; color: #64748b; padding: 60px 20px; text-align: center; }
    .error-log-empty i { color: #2b898f; font-size: 32px; }
    .error-log-empty h2 { color: #334155; font-size: 18px; font-weight: 800; margin: 12px 0 5px; }
    .error-log-pagination { align-items: center; display: grid; grid-template-columns: 1fr auto 1fr; margin-top: 18px; }
    .error-log-page-button { align-items: center; background: linear-gradient(135deg, #00a97a, #007b5b); border: 1px solid #007b5b; border-radius: 11px; box-shadow: 0 7px 16px rgba(0, 123, 91, .18); color: #fff !important; display: inline-flex; font-size: 13px; font-weight: 800; gap: 8px; min-height: 44px; padding: 9px 16px; text-decoration: none !important; transition: transform .2s ease, box-shadow .2s ease, background .2s ease; width: max-content; }
    .error-log-page-button:last-child { justify-self: end; }
    .error-log-page-button:hover { background: linear-gradient(135deg, #008d68, #00664c); box-shadow: 0 9px 20px rgba(0, 123, 91, .26); color: #fff !important; transform: translateY(-1px); }
    .error-log-page-button:focus-visible { outline: 3px solid rgba(0, 169, 122, .28); outline-offset: 3px; }
    .error-log-page-button.is-disabled { background: #eef2f6; border-color: #d6dee8; box-shadow: none; color: #8794a5 !important; cursor: not-allowed; }
    .error-log-page-number { color: #475569; font-size: 12px; font-weight: 800; padding: 0 16px; }
    @media (max-width: 900px) { .error-log-heading { align-items: stretch; flex-direction: column; } .error-log-filter { justify-content: flex-start; } }
    @media (max-width: 700px) { .error-log-filter-field { min-width: 100%; } .error-log-file { margin-left: 0; } .error-log-page-number { display: none; } .error-log-pagination { grid-template-columns: 1fr 1fr; } }
</style>
@endpush
