<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    /**
     * Allowlist-based HTML sanitizer for editorial article content.
     * Not regex-based. Uses DOM parsing and strips disallowed tags/attributes/URLs.
     */
    private const ALLOWED_TAGS = [
        'p', 'br', 'h2', 'h3', 'h4', 'strong', 'b', 'em', 'i', 'u',
        'ul', 'ol', 'li', 'blockquote', 'a', 'img', 'figure', 'figcaption', 'hr', 'sub', 'sup', 'span',
    ];

    private const ALLOWED_ATTRS = [
        'a' => ['href', 'title', 'rel', 'target'],
        'img' => ['src', 'alt', 'title', 'width', 'height', 'loading'],
        'p' => ['class'],
        'h2' => ['class'],
        'h3' => ['class'],
        'h4' => ['class'],
        'blockquote' => ['class'],
        'figure' => ['class'],
        'figcaption' => ['class'],
        'span' => ['class'],
        'ul' => ['class'],
        'ol' => ['class'],
        'li' => ['class'],
    ];

    private const DROP_TAGS = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'meta', 'link', 'base', 'svg', 'math', 'template'];

    public static function sanitize(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        // Plain text (no tags) -> safe paragraph/linebreak rendering
        if ($html === strip_tags($html)) {
            return self::plainTextToHtml($html);
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $wrapped = '<html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body><div id="__sanitizer_root__">' . $html . '</div></body></html>';
        $doc->loadHTML($wrapped, LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $doc->getElementById('__sanitizer_root__');
        if (!$root) {
            return e($html);
        }

        self::sanitizeNode($root);
        self::sanitizeNode($root); // second pass for nested unwrap/drop cases

        $out = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $out .= $doc->saveHTML($child);
        }

        $out = trim($out);
        // Remove empty wrappers
        $out = preg_replace('/<p>\s*(?:<br\s*\/?>\s*)*<\/p>/i', '', $out) ?? $out;
        return trim($out);
    }

    public static function plainTextToHtml(string $text): string
    {
        $text = trim($text);
        if ($text === '') return '';
        $parts = preg_split('/\n\s*\n/', $text) ?: [];
        $parts = array_values(array_filter(array_map('trim', $parts), fn ($p) => $p !== ''));
        if (empty($parts)) return '';
        return implode('', array_map(function ($p) {
            return '<p>' . nl2br(e($p), false) . '</p>';
        }, $parts));
    }

    private static function sanitizeNode(DOMNode $node): void
    {
        if ($node->hasChildNodes()) {
            $children = iterator_to_array($node->childNodes);
            foreach ($children as $child) {
                self::sanitizeNode($child);
            }
        }

        if (!$node instanceof DOMElement) {
            return;
        }

        $tag = strtolower($node->tagName);
        if ($tag === 'div' && $node->getAttribute('id') === '__sanitizer_root__') {
            return;
        }

        if (in_array($tag, self::DROP_TAGS, true)) {
            $node->parentNode?->removeChild($node);
            return;
        }

        if (!in_array($tag, self::ALLOWED_TAGS, true)) {
            self::unwrap($node);
            return;
        }

        // Remove disallowed/dangerous attributes
        $allowed = self::ALLOWED_ATTRS[$tag] ?? [];
        $attrs = [];
        if ($node->hasAttributes()) {
            foreach ($node->attributes as $attr) {
                $attrs[] = $attr->name;
            }
        }
        foreach ($attrs as $attrName) {
            $lower = strtolower($attrName);
            $value = $node->getAttribute($attrName);

            if (str_starts_with($lower, 'on') || $lower === 'style' || str_starts_with($lower, 'xmlns')) {
                $node->removeAttribute($attrName);
                continue;
            }

            if (!in_array($lower, $allowed, true)) {
                $node->removeAttribute($attrName);
                continue;
            }

            if (in_array($lower, ['href', 'src'], true)) {
                $clean = self::sanitizeUrl($value, $lower === 'src');
                if ($clean === null) {
                    $node->removeAttribute($attrName);
                } else {
                    $node->setAttribute($lower, $clean);
                }
                continue;
            }

            if ($lower === 'target') {
                if ($value !== '_blank') {
                    $node->removeAttribute($attrName);
                } else {
                    $node->setAttribute('rel', 'noopener noreferrer');
                }
                continue;
            }

            if ($lower === 'rel') {
                $node->setAttribute('rel', self::sanitizeRel($value));
                continue;
            }

            // basic attribute value hardening
            $node->setAttribute($lower, trim($value));
        }

        if ($tag === 'a') {
            $href = $node->getAttribute('href');
            if ($href === '') {
                // keep text but remove empty link
                self::unwrap($node);
                return;
            }
            $target = $node->getAttribute('target');
            if ($target === '_blank') {
                $node->setAttribute('rel', 'noopener noreferrer');
            }
        }

        if ($tag === 'img') {
            $src = $node->getAttribute('src');
            if ($src === '') {
                $node->parentNode?->removeChild($node);
                return;
            }
            if (!$node->hasAttribute('loading')) {
                $node->setAttribute('loading', 'lazy');
            }
        }
    }

    private static function unwrap(DOMElement $node): void
    {
        $parent = $node->parentNode;
        if (!$parent) {
            return;
        }
        while ($node->firstChild) {
            $parent->insertBefore($node->firstChild, $node);
        }
        $parent->removeChild($node);
    }

    private static function sanitizeUrl(string $url, bool $isImage): ?string
    {
        $url = html_entity_decode(trim($url), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $url = trim($url);
        if ($url === '') return null;

        // allow relative URLs
        if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
            return $url;
        }
        if (str_starts_with($url, '#') && !$isImage) {
            return $url;
        }

        $parts = parse_url($url);
        if ($parts === false) return null;
        $scheme = strtolower($parts['scheme'] ?? '');
        if ($scheme === '') {
            // relative like "images/x.jpg" or "mailto:" without scheme parsed oddly
            if (preg_match('/^[a-zA-Z0-9][a-zA-Z0-9+.-]*:/', $url)) {
                return null;
            }
            if (str_starts_with($url, '//')) {
                return null;
            }
            // For images, only allow relative paths that look safe
            if ($isImage) {
                return preg_match('#^(\/|storage\/|images\/|media\/)[A-Za-z0-9._~\/\-\%]+$#', $url) ? $url : null;
            }
            return $url;
        }

        if ($isImage) {
            return in_array($scheme, ['http', 'https'], true) ? $url : null;
        }

        return in_array($scheme, ['http', 'https', 'mailto', 'tel'], true) ? $url : null;
    }

    private static function sanitizeRel(string $rel): string
    {
        $allowed = ['nofollow', 'noopener', 'noreferrer', 'ugc', 'sponsored'];
        $parts = preg_split('/\s+/', strtolower(trim($rel))) ?: [];
        $parts = array_values(array_filter($parts, fn ($p) => in_array($p, $allowed, true)));
        return implode(' ', array_unique($parts));
    }

}
