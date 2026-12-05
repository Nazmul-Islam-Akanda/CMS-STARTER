<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Maximum upload size (kilobytes)
    |--------------------------------------------------------------------------
    |
    | Total size of a single file. Uploads are chunked, so this is not limited
    | by PHP's upload_max_filesize / post_max_size.
    |
    */

    'max_size_kb' => (int) env('MEDIA_MAX_SIZE_KB', 524288), // 512 MB

    /*
    |--------------------------------------------------------------------------
    | Upload chunk size (kilobytes)
    |--------------------------------------------------------------------------
    |
    | Files are uploaded in chunks so they are not limited by PHP's
    | upload_max_filesize / post_max_size. The chunk size actually used is
    | capped to fit under those PHP limits. If a reverse proxy such as nginx
    | sits in front of PHP, its body limit (client_max_body_size) must be
    | larger than one chunk.
    |
    */

    'chunk_size_kb' => (int) env('MEDIA_CHUNK_SIZE_KB', 5120),

    /*
    |--------------------------------------------------------------------------
    | Allowed file extensions
    |--------------------------------------------------------------------------
    |
    | Files are stored with their original extension on the public disk, so
    | only list types that are safe to serve publicly. Never add executable
    | or browser-scriptable types such as php, phtml, html, htm, js or svg.
    |
    */

    'allowed_extensions' => [
        // Images
        'jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'bmp', 'ico',
        // Audio
        'mp3', 'wav', 'ogg', 'm4a', 'aac', 'flac',
        // Video
        'mp4', 'webm', 'mov', 'avi', 'mkv',
        // Documents
        'pdf', 'doc', 'docx', 'ppt', 'pptx', 'odt', 'odp', 'rtf', 'txt',
        // Spreadsheets
        'xls', 'xlsx', 'csv', 'ods',
    ],

    /*
    |--------------------------------------------------------------------------
    | WebP conversion
    |--------------------------------------------------------------------------
    |
    | Uploaded JPEG, PNG and BMP images are saved as WebP. PNG and BMP become
    | lossless WebP (identical pixels); JPEG uses the quality below (90 looks
    | the same as the original). GIF, WebP, AVIF and ICO are kept as they are.
    | The original is kept when WebP would not be smaller, when conversion
    | fails, or when the image is larger than max_pixels (to limit memory use).
    | Needs the PHP GD extension with WebP support.
    |
    */

    'webp' => [
        'enabled' => (bool) env('MEDIA_WEBP_ENABLED', true),
        'quality' => (int) env('MEDIA_WEBP_QUALITY', 90),
        'max_pixels' => (int) env('MEDIA_WEBP_MAX_PIXELS', 40_000_000),
    ],

];
