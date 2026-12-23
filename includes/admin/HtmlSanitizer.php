<?php
/**
 * Cleans HTML from the article editor with an allowlist of tags and attributes (same code as the
 * PompaBW admin). Removes <script>, event handlers, styles (text alignment becomes a ta-* class)
 * and dangerous URLs, even when content is pasted from another site.
 */
declare(strict_types=1);

final class HtmlSanitizer
{
    /** tag => atribut yang diizinkan */
    private const ALLOWED = [
        'p' => [], 'br' => [], 'hr' => [], 'h2' => ['id'], 'h3' => ['id'], 'h4' => ['id'],
        'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 's' => [], 'mark' => [], 'small' => [],
        'a' => ['href', 'title', 'target', 'rel'],
        'ul' => [], 'ol' => [], 'li' => [], 'blockquote' => [], 'code' => [], 'pre' => [],
        'img' => ['src', 'alt', 'width', 'height', 'title'],
        'figure' => [], 'figcaption' => [],
        'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [], 'th' => ['colspan', 'rowspan', 'scope'], 'td' => ['colspan', 'rowspan'],
        'div' => [], 'span' => [], 'iframe' => ['src', 'title', 'width', 'height', 'allowfullscreen'],
    ];

    /** Blok yang boleh diberi perataan teks (disimpan sebagai class ta-center/ta-right/ta-justify). */
    private const ALIGNABLE = ['p', 'h2', 'h3', 'h4', 'li', 'blockquote', 'figure', 'th', 'td', 'div'];
    private const ALIGN_VALUES = ['center', 'right', 'justify'];

    /** Tag yang dibuang beserta isinya. */
    private const DROP_WITH_CONTENT = ['script', 'style', 'noscript', 'object', 'embed', 'form', 'input', 'button', 'select', 'textarea', 'svg', 'math', 'template'];

    /** Hanya embed video dari domain ini yang diizinkan di <iframe>. */
    private const IFRAME_HOSTS = ['www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com', 'player.vimeo.com', 'www.google.com'];

    public static function clean(string $html): string
    {
        $html = trim($html);
        if ($html === '') {
            return '';
        }
        $doc = new DOMDocument('1.0', 'UTF-8');
        $prev = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="__root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $doc->getElementById('__root');
        if (!$root) {
            return '';
        }
        self::walk($root);

        $out = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $out .= $doc->saveHTML($child);
        }
        // Rapikan paragraf kosong hasil editor
        $out = preg_replace('#<p>(\s|&nbsp;|<br>)*</p>#i', '', $out) ?? $out;
        return trim($out);
    }

    private static function walk(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child->nodeType === XML_COMMENT_NODE || $child->nodeType === XML_PI_NODE) {
                $node->removeChild($child);
                continue;
            }
            if (!$child instanceof DOMElement) {
                continue;
            }
            $tag = strtolower($child->tagName);

            if (in_array($tag, self::DROP_WITH_CONTENT, true)) {
                $node->removeChild($child);
                continue;
            }
            // Normalisasi h1 -> h2 (H1 halaman sudah dipakai judul)
            if ($tag === 'h1') {
                $child = self::rename($child, 'h2');
                $tag = 'h2';
            }
            if (!isset(self::ALLOWED[$tag])) {
                // Tag tak dikenal: buang tag-nya, pertahankan isinya
                self::walk($child);
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            $align = in_array($tag, self::ALIGNABLE, true) ? self::alignOf($child) : null;
            self::filterAttributes($child, self::ALLOWED[$tag]);
            if ($align !== null) {
                $child->setAttribute('class', 'ta-' . $align);
            }

            if ($tag === 'iframe' && !self::iframeAllowed($child->getAttribute('src'))) {
                $node->removeChild($child);
                continue;
            }
            if ($tag === 'img') {
                if ($child->getAttribute('src') === '') {
                    $node->removeChild($child);
                    continue;
                }
                $child->setAttribute('loading', 'lazy');
                $child->setAttribute('decoding', 'async');
            }
            if ($tag === 'iframe') {
                $child->setAttribute('loading', 'lazy');
            }
            if ($tag === 'a' && $child->getAttribute('target') === '_blank') {
                $child->setAttribute('rel', 'noopener');
            }
            self::walk($child);
        }
    }

    /**
     * Perataan dari class ta-*, style="text-align:…" atau atribut align (hasil tempel/editor lain).
     * Hanya nilai dari allowlist yang lolos; atribut style/class lainnya tetap dibuang.
     */
    private static function alignOf(DOMElement $el): ?string
    {
        if (preg_match('/text-align\s*:\s*([a-z]+)/i', $el->getAttribute('style'), $m)) {
            $val = strtolower($m[1]);
        } elseif ($el->hasAttribute('align')) {
            $val = strtolower(trim($el->getAttribute('align')));
        } elseif (preg_match('/(?:^|\s)ta-([a-z]+)(?:\s|$)/', $el->getAttribute('class'), $m)) {
            $val = $m[1];
        } else {
            return null;
        }
        return in_array($val, self::ALIGN_VALUES, true) ? $val : null;
    }

    private static function filterAttributes(DOMElement $el, array $allowed): void
    {
        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->name);
            if (!in_array($name, $allowed, true)) {
                $el->removeAttribute($attr->name);
                continue;
            }
            $value = trim($attr->value);
            if (in_array($name, ['href', 'src'], true) && !self::safeUrl($value, $name)) {
                $el->removeAttribute($attr->name);
            }
            if ($name === 'target' && $value !== '_blank') {
                $el->removeAttribute($attr->name);
            }
            if (in_array($name, ['width', 'height', 'colspan', 'rowspan'], true) && !ctype_digit($value)) {
                $el->removeAttribute($attr->name);
            }
        }
    }

    private static function safeUrl(string $url, string $attr): bool
    {
        // Hapus karakter kontrol/spasi yang dipakai untuk mengelabui (mis. "java\tscript:")
        $clean = strtolower(preg_replace('/[\x00-\x20]+/', '', $url) ?? '');
        if ($clean === '' || str_starts_with($clean, '#') || str_starts_with($clean, '/')) {
            return true;
        }
        if (preg_match('#^(https?:|mailto:|tel:)#', $clean)) {
            return $attr === 'href' || str_starts_with($clean, 'http');
        }
        // URL relatif tanpa skema (mis. "produk/pompa-bw-125") diizinkan
        return !preg_match('#^[a-z][a-z0-9+.\-]*:#', $clean);
    }

    private static function iframeAllowed(string $src): bool
    {
        $host = parse_url($src, PHP_URL_HOST);
        return str_starts_with($src, 'https://') && in_array($host, self::IFRAME_HOSTS, true);
    }

    private static function rename(DOMElement $el, string $newTag): DOMElement
    {
        $new = $el->ownerDocument->createElement($newTag);
        while ($el->firstChild) {
            $new->appendChild($el->firstChild);
        }
        $el->parentNode->replaceChild($new, $el);
        return $new;
    }
}
