<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;

/**
 * Membersihkan HTML dari editor surat sebelum disimpan atau dirender.
 *
 * Editor hanya boleh menghasilkan format dasar (tebal, miring, perataan,
 * daftar, tabel). Semua tag berbahaya, atribut event, dan gaya CSS yang tidak
 * dikenal dibuang agar isi template tetap aman ditampilkan.
 */
class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'div', 'br', 'span', 'font',
        'strong', 'b', 'em', 'i', 'u', 's', 'strike', 'del', 'sub', 'sup',
        'ul', 'ol', 'li',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'td', 'th',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'blockquote', 'hr',
    ];

    private const DANGEROUS_TAGS = [
        'script', 'style', 'head', 'title', 'iframe', 'object', 'embed',
        'img', 'svg', 'math', 'form', 'input', 'button', 'textarea', 'select',
        'option', 'link', 'meta', 'base', 'video', 'audio', 'canvas',
        'noscript', 'template',
    ];

    private const ALLOWED_STYLES = [
        'text-align', 'font-weight', 'font-style', 'text-decoration',
        'text-decoration-line', 'font-size', 'font-family', 'color',
        'background-color', 'margin', 'margin-left', 'margin-top',
        'margin-bottom', 'text-indent', 'line-height', 'vertical-align',
        'width', 'height', 'border', 'border-collapse', 'border-width',
        'border-style', 'border-color', 'padding', 'white-space',
        'letter-spacing', 'page-break-inside',
    ];

    private const FONT_SIZES = [
        1 => '10pt',
        2 => '12pt',
        3 => '14pt',
        4 => '16pt',
        5 => '18pt',
        6 => '24pt',
        7 => '36pt',
    ];

    public static function sanitize(string $html): string
    {
        $html = trim($html);

        if ($html === '') {
            return '';
        }

        $html = preg_replace('/<\?xml[\s\S]*?\?>/i', '', $html) ?? $html;
        $html = preg_replace('/<!--[\s\S]*?-->/', '', $html) ?? $html;

        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $loaded = $document->loadHTML(
            '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>'
            .'<body><div id="sanitizer-root">'.$html.'</div></body></html>',
            LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $loaded) {
            return '';
        }

        $root = null;

        foreach ($document->getElementsByTagName('div') as $div) {
            if ($div->getAttribute('id') === 'sanitizer-root') {
                $root = $div;
                break;
            }
        }

        if (! $root instanceof DOMElement) {
            return '';
        }

        self::cleanChildren($root);

        $output = '';

        foreach ($root->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }

        return trim($output);
    }

    private static function cleanChildren(DOMNode $parent): void
    {
        $child = $parent->firstChild;

        while ($child !== null) {
            $next = $child->nextSibling;

            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);

                if (in_array($tag, self::DANGEROUS_TAGS, true)) {
                    $parent->removeChild($child);
                } elseif (! in_array($tag, self::ALLOWED_TAGS, true)) {
                    self::cleanChildren($child);

                    while ($child->firstChild !== null) {
                        $parent->insertBefore($child->firstChild, $child);
                    }

                    $parent->removeChild($child);
                } else {
                    self::cleanAttributes($child);
                    self::cleanChildren($child);
                }
            } elseif (! $child instanceof DOMText) {
                $parent->removeChild($child);
            }

            $child = $next;
        }
    }

    private static function cleanAttributes(DOMElement $element): void
    {
        $tag = strtolower($element->tagName);
        $styles = [];
        $extraStyles = [];
        $attributes = [];

        foreach ($element->attributes as $attribute) {
            $attributes[] = $attribute;
        }

        foreach ($attributes as $attribute) {
            $name = strtolower($attribute->name);
            $value = trim($attribute->value);

            if ($name === 'style') {
                foreach (self::sanitizeStyle($value) as $declaration) {
                    $styles[] = $declaration;
                }

                continue;
            }

            if ($name === 'align' && $value !== '') {
                $align = strtolower($value);

                if (in_array($align, ['left', 'center', 'right', 'justify'], true)) {
                    $extraStyles[] = 'text-align: '.$align;
                }

                continue;
            }

            if ($tag === 'font') {
                if ($name === 'size' && isset(self::FONT_SIZES[(int) $value])) {
                    $extraStyles[] = 'font-size: '.self::FONT_SIZES[(int) $value];
                    $element->removeAttribute($attribute->name);

                    continue;
                }

                if ($name === 'color' && preg_match('/^#?[a-zA-Z0-9]+$/', $value) === 1) {
                    $extraStyles[] = 'color: '.$value;
                    $element->removeAttribute($attribute->name);

                    continue;
                }

                if ($name === 'face' && preg_match('/^[a-zA-Z0-9\s,\-\'"]+$/', $value) === 1) {
                    $extraStyles[] = 'font-family: '.$value;
                    $element->removeAttribute($attribute->name);

                    continue;
                }
            }

            if (in_array($tag, ['td', 'th'], true) && in_array($name, ['colspan', 'rowspan'], true)) {
                $number = (int) $value;

                if ($number >= 1 && $number <= 100) {
                    $element->setAttribute($name, (string) $number);

                    continue;
                }
            }

            $element->removeAttribute($attribute->name);
        }

        $styles = array_merge($styles, $extraStyles);

        if ($styles === []) {
            $element->removeAttribute('style');

            return;
        }

        $element->setAttribute('style', implode('; ', $styles));
    }

    /**
     * @return array<int, string>
     */
    private static function sanitizeStyle(string $style): array
    {
        $declarations = [];

        foreach (explode(';', $style) as $declaration) {
            if (! str_contains($declaration, ':')) {
                continue;
            }

            [$property, $value] = explode(':', $declaration, 2);
            $property = strtolower(trim($property));
            $value = trim($value);

            if (! in_array($property, self::ALLOWED_STYLES, true)) {
                continue;
            }

            if ($value === '' || strlen($value) > 200) {
                continue;
            }

            if (preg_match('/(url\s*\(|expression\s*\(|javascript\s*:|@import|behavior\s*:)/i', $value) === 1) {
                continue;
            }

            if (preg_match('/[<>\\\\]/', $value) === 1) {
                continue;
            }

            if ($property === 'font-family' && preg_match('/^[a-zA-Z0-9\s,\-\'"]+$/', $value) !== 1) {
                continue;
            }

            $declarations[] = $property.': '.$value;
        }

        return $declarations;
    }
}
