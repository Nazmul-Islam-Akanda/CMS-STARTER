<?php

namespace App\Http\Controllers;

use App\Services\ErrorLogReader;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ErrorLogController extends Controller
{
    private const LEVELS = [
        'EMERGENCY',
        'ALERT',
        'CRITICAL',
        'ERROR',
        'WARNING',
        'NOTICE',
        'INFO',
        'DEBUG',
    ];

    public function index(Request $request, ErrorLogReader $reader)
    {
        $validated = $request->validate([
            'level' => ['nullable', Rule::in(self::LEVELS)],
            'from_date' => ['nullable', 'date_format:Y-m-d'],
            'to_date' => [
                'nullable',
                'date_format:Y-m-d',
                Rule::when($request->filled('from_date'), 'after_or_equal:from_date'),
            ],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $level = $validated['level'] ?? null;
        $fromDate = $validated['from_date'] ?? null;
        $toDate = $validated['to_date'] ?? null;
        $logs = $reader->paginate(
            (int) ($validated['page'] ?? 1),
            50,
            $level,
            $fromDate,
            $toDate,
        );

        return view('error-logs.index', [
            'logs' => $logs,
            'levels' => self::LEVELS,
            'selectedLevel' => $level,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
        ]);
    }

    public function destroy(ErrorLogReader $reader)
    {
        $clearedFiles = $reader->clear();

        Toastr::success(
            match ($clearedFiles) {
                0 => 'There were no error log files to clear.',
                1 => 'The error log has been cleared.',
                default => "{$clearedFiles} error log files have been cleared.",
            },
        );

        return redirect()->route('error-logs.index');
    }
}
