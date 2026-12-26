<?php

declare(strict_types=1);

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Pure-PHP DOMDocument allowlist HTML sanitizer for editorial article content.
 *
 * Strips executable elements (<script>, <style>, <object>, <form>, <svg>, etc.),
 * inline event handlers (on*), inline styles, and unsafe URI schemes while
 * preserving editorial formatting, heading IDs for TOC anchors, tables,
 * images, and vetted YouTube/Vimeo embeds.
 */
final class HtmlSanitizer
{
    /**
     * Tags whose entire subtree (including text content) must be removed.
     *
     * @var array<string, true>
     */
    private const DROP_SUBTREE_TAGS = [
        'script' => true,
        'style' => true,
        'noscript' => true,
        'template' => true,
        'object' => true,
        'embed' => true,
        'applet' => true,
        'form' => true,
        'input' => true,
        'textarea' => true,
        'select' => true,
        'option' => true,
        'button' => true,
        'meta' => true,
        'link' => true,
        'base' => true,
        'svg' => true,
        'math' => true,
        'head' => true,
        'title' => true,
    ];

    /**
     * Allowlisted HTML tags for editorial content.
     *
     * @var array<string, true>
     */
    private const ALLOWED_TAGS = [
        'p' => true,
        'br' => true,
        'h1' => true,
        'h2' => true,
        'h3' => true,
        'h4' => true,
        'h5' => true,
        'h6' => true,
        'ul' => true,
        'ol' => true,
        'li' => true,
        'strong' => true,
        'b' => true,
        'em' => true,
        'i' => true,
        'u' => true,
        's' => true,
        'del' => true,
        'ins' => true,
        'mark' => true,
        'small' => true,
        'blockquote' => true,
        'a' => true,
        'img' => true,
        'table' => true,
        'thead' => true,
        'tbody' => true,
        'tfoot' => true,
        'tr' => true,
        'th' => true,
        'td' => true,
        'caption' => true,
        'hr' => true,
        'figure' => true,
        'figcaption' => true,
        'code' => true,
        'pre' => true,
        'span' => true,
        'div' => true,
        'sup' => true,
        'sub' => true,
        'dl' => true,
        'dt' => true,
        'dd' => true,
        'abbr' => true,
        'cite' => true,
        'q' => true,
        'iframe' => true,
        'video' => true,
        'source' => true,
    ];

    /**
     * Global safe attributes allowed on any allowlisted element.
     *
     * @var array<string, true>
     */
    private const GLOBAL_ALLOWED_ATTRIBUTES = [
        'id' => true,
        'class' => true,
        'title' => true,
        'dir' => true,
        'lang' => true,
        'aria-label' => true,
        'aria-hidden' => true,
    ];

    /**
     * Element-specific allowlisted attributes.
     *
     * @var array<string, array<string, true>>
     */
    private const TAG_ALLOWED_ATTRIBUTES = [
        'a' => [
            'href' => true,
            'target' => true,
            'rel' => true,
        ],
        'img' => [
            'src' => true,
            'alt' => true,
            'width' => true,
            'height' => true,
            'loading' => true,
            'decoding' => true,
            'sizes' => true,
        ],
        'th' => [
            'colspan' => true,
            'rowspan' => true,
            'scope' => true,
        ],
        'td' => [
            'colspan' => true,
            'rowspan' => true,
        ],
        'ol' => [
            'start' => true,
            'type' => true,
        ],
        'iframe' => [
            'src' => true,
            'width' => true,
            'height' => true,
            'allow' => true,
            'allowfullscreen' => true,
            'frameborder' => true,
            'loading' => true,
            'referrerpolicy' => true,
        ],
        'video' => [
            'controls' => true,
            'preload' => true,
            'width' => true,
            'height' => true,
            'poster' => true,
        ],
        'source' => [
            'src' => true,
            'type' => true,
        ],
    ];

    /**
     * Allowed iframe embed hosts (HTTPS only).
     *
     * @var array<string, true>
     */
    private const ALLOWED_IFRAME_HOSTS = [
        'youtube.com' => true,
        'www.youtube.com' => true,
        'youtube-nocookie.com' => true,
        'www.youtube-nocookie.com' => true,
        'player.vimeo.com' => true,
    ];

    public static function sanitize(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $previousErrorState = libxml_use_internal_errors(true);

        try {
            $dom = new DOMDocument('1.0', 'UTF-8');
            $wrapped = '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body><div id="__drain_sanitizer_root__">'
                .$html
                .'</div></body></html>';

            $dom->loadHTML($wrapped, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
            $root = $dom->getElementById('__drain_sanitizer_root__');

            if (! $root instanceof DOMElement) {
                return e(strip_tags($html));
            }

            self::sanitizeChildren($root);

            $output = '';
            foreach ($root->childNodes as $child) {
                $output .= (string) $dom->saveHTML($child);
            }

            return $output;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorState);
        }
    }

    private static function sanitizeChildren(DOMNode $parent): void
    {
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child->nodeType === XML_COMMENT_NODE) {
                $parent->removeChild($child);

                continue;
            }

            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            if (isset(self::DROP_SUBTREE_TAGS[$tag])) {
                $parent->removeChild($child);

                continue;
            }

            if (! isset(self::ALLOWED_TAGS[$tag])) {
                // Sanitize nested children first, then unwrap the unknown tag while keeping safe inner text/elements.
                self::sanitizeChildren($child);
                while ($child->firstChild !== null) {
                    $parent->insertBefore($child->firstChild, $child);
                }
                $parent->removeChild($child);

                continue;
            }

            if ($tag === 'iframe' && ! self::isSafeIframe($child)) {
                $parent->removeChild($child);

                continue;
            }

            self::sanitizeAttributes($child, $tag);
            self::sanitizeChildren($child);
        }
    }

    private static function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $tagAllowed = self::TAG_ALLOWED_ATTRIBUTES[$tag] ?? [];
        $attributesToRemove = [];

        foreach ($element->attributes as $attr) {
            $name = strtolower($attr->name);
            $value = $attr->value;

            if (str_starts_with($name, 'on') || $name === 'style' || $name === 'srcdoc') {
                $attributesToRemove[] = $attr->name;

                continue;
            }

            if (! isset(self::GLOBAL_ALLOWED_ATTRIBUTES[$name]) && ! isset($tagAllowed[$name])) {
                $attributesToRemove[] = $attr->name;

                continue;
            }

            if ($name === 'href' && ! self::isSafeUrl($value, allowMailAndTel: true)) {
                $attributesToRemove[] = $attr->name;

                continue;
            }

            if (($name === 'src' || $name === 'poster') && ! self::isSafeUrl($value, allowMailAndTel: false)) {
                $attributesToRemove[] = $attr->name;

                continue;
            }

            if ($name === 'target' && ! in_array(strtolower(trim($value)), ['_blank', '_self'], true)) {
                $attributesToRemove[] = $attr->name;

                continue;
            }
        }

        foreach ($attributesToRemove as $attrName) {
            $element->removeAttribute($attrName);
        }

        if ($tag === 'a' && strtolower((string) $element->getAttribute('target')) === '_blank') {
            $existingRel = strtolower((string) $element->getAttribute('rel'));
            $relTokens = array_filter(preg_split('/\s+/', $existingRel) ?: []);
            foreach (['noopener', 'noreferrer'] as $requiredToken) {
                if (! in_array($requiredToken, $relTokens, true)) {
                    $relTokens[] = $requiredToken;
                }
            }
            $element->setAttribute('rel', implode(' ', $relTokens));
        }

        if ($tag === 'img' && ! $element->hasAttribute('alt')) {
            $element->setAttribute('alt', '');
        }

        if ($tag === 'iframe' && ! $element->hasAttribute('loading')) {
            $element->setAttribute('loading', 'lazy');
        }
    }

    private static function isSafeIframe(DOMElement $iframe): bool
    {
        $src = trim($iframe->getAttribute('src'));
        if ($src === '') {
            return false;
        }

        $parsed = parse_url($src);
        if (! is_array($parsed)) {
            return false;
        }

        $scheme = strtolower((string) ($parsed['scheme'] ?? ''));
        $host = strtolower((string) ($parsed['host'] ?? ''));

        return $scheme === 'https' && isset(self::ALLOWED_IFRAME_HOSTS[$host]);
    }

    private static function isSafeUrl(string $rawUrl, bool $allowMailAndTel): bool
    {
        // Strip ASCII control characters and whitespace that browsers ignore inside URI schemes.
        $cleaned = preg_replace('/[\x00-\x20\x7F]+/', '', trim($rawUrl)) ?? '';
        if ($cleaned === '') {
            return false;
        }

        // Allow safe fragment, query, and root-relative paths (but block protocol-relative //evil.com).
        if (str_starts_with($cleaned, '#') || str_starts_with($cleaned, '?')) {
            return true;
        }
        if (str_starts_with($cleaned, '/') && ! str_starts_with($cleaned, '//')) {
            return true;
        }

        if (preg_match('/^([a-z][a-z0-9+\-.]*):/i', $cleaned, $matches) === 1) {
            $scheme = strtolower($matches[1]);
            $allowedSchemes = $allowMailAndTel
                ? ['http', 'https', 'mailto', 'tel']
                : ['http', 'https'];

            return in_array($scheme, $allowedSchemes, true);
        }

        // Plain relative path without scheme (e.g., "images/foo.webp")
        return ! str_contains($cleaned, ':');
    }
}
