<?php

namespace App\Services;

use Generator;
use Illuminate\Pagination\Paginator;
use RuntimeException;

class ErrorLogReader
{
    private const ENTRY_PATTERN = '/^\[(?<timestamp>[^\]]+)]\s+(?<environment>[^.\s]+)\.(?<level>[A-Z]+):\s?(?<message>.*)$/i';

    public function __construct(private readonly ?string $logDirectory = null) {}

    public function paginate(
        int $page = 1,
        int $perPage = 50,
        ?string $level = null,
        ?string $fromDate = null,
        ?string $toDate = null,
    ): Paginator
    {
        $page = max(1, $page);
        $perPage = min(100, max(10, $perPage));
        $level = $level ? strtoupper($level) : null;
        $offset = ($page - 1) * $perPage;
        $entries = [];
        $matched = 0;

        foreach ($this->entries() as $entry) {
            if ($level && $entry['level'] !== $level) {
                continue;
            }

            $entryDate = substr($entry['timestamp'], 0, 10);

            if (($fromDate && $entryDate < $fromDate) || ($toDate && $entryDate > $toDate)) {
                continue;
            }

            if ($matched++ < $offset) {
                continue;
            }

            $entries[] = $entry;

            // One extra result lets the simple paginator determine whether a next page exists.
            if (count($entries) > $perPage) {
                break;
            }
        }

        return (new Paginator(
            $entries,
            $perPage,
            $page,
            [
                'path' => Paginator::resolveCurrentPath(),
                'pageName' => 'page',
            ],
        ))->withQueryString();
    }

    /**
     * Yield Laravel log entries newest-first without loading the complete log into memory.
     *
     * @return Generator<int, array{timestamp: string, environment: string, level: string, message: string, details: string, file: string}>
     */
    public function entries(): Generator
    {
        foreach ($this->logFiles() as $path) {
            $continuation = [];

            foreach ($this->linesFromEnd($path) as $line) {
                if (preg_match(self::ENTRY_PATTERN, $line, $matches) === 1) {
                    $details = implode("\n", array_reverse($continuation));

                    yield [
                        'timestamp' => $matches['timestamp'],
                        'environment' => $matches['environment'],
                        'level' => strtoupper($matches['level']),
                        'message' => $matches['message'],
                        'details' => trim($details),
                        'file' => basename($path),
                    ];

                    $continuation = [];

                    continue;
                }

                // Ignore whitespace after the final entry, but retain multiline traces and context.
                if ($continuation !== [] || trim($line) !== '') {
                    $continuation[] = $line;
                }
            }
        }
    }

    public function clear(): int
    {
        $cleared = 0;

        foreach ($this->logFiles() as $path) {
            $handle = fopen($path, 'c+b');

            if ($handle === false) {
                throw new RuntimeException("Unable to open log file: {$path}");
            }

            try {
                if (! flock($handle, LOCK_EX) || ! ftruncate($handle, 0)) {
                    throw new RuntimeException("Unable to clear log file: {$path}");
                }

                fflush($handle);
                $cleared++;
            } finally {
                flock($handle, LOCK_UN);
                fclose($handle);
            }
        }

        return $cleared;
    }

    /** @return list<string> */
    private function logFiles(): array
    {
        $directory = $this->logDirectory ?? storage_path('logs');
        $files = glob(rtrim($directory, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.'*.log') ?: [];

        usort($files, function (string $left, string $right): int {
            $modifiedComparison = (filemtime($right) ?: 0) <=> (filemtime($left) ?: 0);

            return $modifiedComparison !== 0
                ? $modifiedComparison
                : strnatcasecmp(basename($right), basename($left));
        });

        return $files;
    }

    /** @return Generator<int, string> */
    private function linesFromEnd(string $path): Generator
    {
        $handle = fopen($path, 'rb');

        if ($handle === false) {
            return;
        }

        try {
            $position = filesize($path);
            $buffer = '';
            $blockSize = 8192;

            while ($position > 0) {
                $readSize = min($blockSize, $position);
                $position -= $readSize;
                fseek($handle, $position);
                $buffer = fread($handle, $readSize).$buffer;
                $lines = explode("\n", $buffer);
                $buffer = array_shift($lines) ?? '';

                for ($index = count($lines) - 1; $index >= 0; $index--) {
                    yield rtrim($lines[$index], "\r");
                }
            }

            if ($buffer !== '') {
                yield rtrim($buffer, "\r");
            }
        } finally {
            fclose($handle);
        }
    }
}
