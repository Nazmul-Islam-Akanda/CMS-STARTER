<?php

namespace App\Services\HtmlSanitizer;

use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;
use Symfony\Component\HtmlSanitizer\Visitor\AttributeSanitizer\AttributeSanitizerInterface;

/**
 * Keeps only the inline CSS the rich-text editor produces (alignment, indent, colours,
 * text decoration) and drops everything else, such as url(), expression(), position
 * or display rules that could be used to hide or overlay content.
 */
class StyleAttributeSanitizer implements AttributeSanitizerInterface
{
    private const COLOR = '/^(#[0-9a-f]{3,8}|rgba?\(\s*[\d.\s,%]+\)|[a-z]{3,20})$/i';

    private const LENGTH = '/^\d{1,4}(\.\d{1,2})?(px|em|rem|%)?$/';

    /** @var array<string, string> allowed property => pattern for its value */
    private const ALLOWED = [
        'text-align' => '/^(left|right|center|justify|start|end)$/i',
        'padding-left' => self::LENGTH,
        'margin-left' => self::LENGTH,
        'color' => self::COLOR,
        'background-color' => self::COLOR,
        'text-decoration' => '/^(none|underline|line-through)$/i',
        'font-weight' => '/^(normal|bold|[1-9]00)$/i',
        'font-style' => '/^(normal|italic)$/i',
        'width' => self::LENGTH,
        'height' => self::LENGTH,
        'border-collapse' => '/^(collapse|separate)$/i',
    ];

    public function getSupportedElements(): ?array
    {
        return null;
    }

    public function getSupportedAttributes(): ?array
    {
        return ['style'];
    }

    public function sanitizeAttribute(string $element, string $attribute, string $value, HtmlSanitizerConfig $config): ?string
    {
        $kept = [];

        foreach (explode(';', $value) as $declaration) {
            if (! str_contains($declaration, ':')) {
                continue;
            }

            [$property, $propertyValue] = array_map('trim', explode(':', $declaration, 2));
            $property = strtolower($property);
            $pattern = self::ALLOWED[$property] ?? null;

            if ($pattern && preg_match($pattern, $propertyValue)) {
                $kept[] = "{$property}: {$propertyValue}";
            }
        }

        return $kept ? implode('; ', $kept).';' : null;
    }
}
