<?php

namespace App\Services\HtmlSanitizer;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Cleans HTML from the rich-text editor (TinyMCE) before it is saved.
 *
 * Keeps formatting — headings, paragraphs, bold/italic/underline, lists, links, tables,
 * images, alignment, indentation and colours — and removes anything that could run code:
 * <script>, <iframe>, <style>, event handlers (onclick, onerror…), javascript: links and
 * unsafe inline CSS.
 */
class RichTextSanitizer
{
    private HtmlSanitizer $sanitizer;

    public function __construct()
    {
        $config = (new HtmlSanitizerConfig())
            ->allowSafeElements()
            ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
            ->allowMediaSchemes(['http', 'https'])
            ->allowRelativeLinks()
            ->allowRelativeMedias()
            ->allowAttribute('style', '*')
            ->allowAttribute('target', ['a'])
            ->forceAttribute('a', 'rel', 'noopener noreferrer')
            ->withAttributeSanitizer(new StyleAttributeSanitizer())
            // Policies can be long; the library's default limit is 20,000 characters.
            ->withMaxInputLength(500_000);

        $this->sanitizer = new HtmlSanitizer($config);
    }

    public function sanitize(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return null;
        }

        $clean = trim($this->sanitizer->sanitize($html));

        // Nothing visible left (e.g. an empty editor's "<p></p>"): store nothing.
        $hasText = trim(html_entity_decode(strip_tags($clean)), " \t\n\r\0\x0B\u{00A0}") !== '';
        $hasMedia = (bool) preg_match('/<(img|table|hr)\b/i', $clean);

        return $hasText || $hasMedia ? $clean : null;
    }
}
