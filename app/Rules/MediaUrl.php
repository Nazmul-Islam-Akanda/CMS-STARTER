<?php

namespace App\Rules;

use App\Models\Media;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * The value must be the URL of a file in the media library (not in Trash).
 *
 * All uploads go through the media library, so forms only ever submit a chosen
 * file's URL. Values already saved on the record ($current) are accepted unchanged,
 * so files stored before the media library existed keep working until replaced.
 */
class MediaUrl implements ValidationRule
{
    /**
     * @param  string|null  $kind  'image' to allow images only, null for any file type
     * @param  string|array<int, string>|null  $current  value(s) already saved on the record
     */
    public function __construct(
        private ?string $kind = null,
        private string|array|null $current = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        if (! is_string($value)) {
            $fail('Please choose the :attribute from the media library.');

            return;
        }

        if (in_array($value, (array) $this->current, true)) {
            return;
        }

        $media = Media::query()->where('url', $value)->first();

        if (! $media) {
            $fail('Please choose the :attribute from the media library.');

            return;
        }

        if ($this->kind === 'image' && ! str_starts_with((string) $media->mime_type, 'image/')) {
            $fail('The :attribute must be an image.');
        }
    }
}
