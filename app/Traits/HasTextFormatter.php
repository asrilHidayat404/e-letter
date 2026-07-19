<?php

namespace App\Traits;

trait HasTextFormatter
{
    /**
     * Ubah semua teks menjadi hitam
     */
    public function makeTextBlack($html)
    {
        // Hapus semua warna
        $html = preg_replace('/color\s*:\s*[^;]+;/i', '', $html);
        $html = preg_replace('/background-color\s*:\s*[^;]+;/i', '', $html);

        // Hapus class Tailwind warna
        $html = preg_replace('/\b(text|bg|border|ring|shadow)-(blue|red|green|yellow|purple|pink|indigo|gray|slate|zinc|neutral|stone|orange|amber|lime|emerald|teal|cyan|sky|violet|fuchsia|rose)-\d{1,3}\b/', '', $html);

        // Hapus class warna custom
        $html = preg_replace('/\b(color|background)-[a-zA-Z0-9-]+\b/', '', $html);

        // Tambahkan color black ke semua tag
        $html = preg_replace_callback(
            '/<([a-zA-Z0-9]+)([^>]*)>/i',
            function($matches) {
                $tag = $matches[1];
                $attributes = $matches[2];

                // Skip untuk tag yang tidak perlu (img, br, hr, dll)
                $skipTags = ['img', 'br', 'hr', 'input', 'meta', 'link', 'script', 'style'];
                if (in_array(strtolower($tag), $skipTags)) {
                    return '<' . $tag . $attributes . '>';
                }

                // Cek apakah ada style
                if (strpos($attributes, 'style=') !== false) {
                    // Tambahkan ke style yang sudah ada
                    $attributes = preg_replace(
                        '/style="([^"]*)"/i',
                        'style="$1; color:#000000;"',
                        $attributes
                    );
                } else {
                    // Tambahkan style baru
                    $attributes .= ' style="color:#000000;"';
                }

                return '<' . $tag . $attributes . '>';
            },
            $html
        );

        // Bersihkan duplikat style
        $html = preg_replace('/style="([^"]*);\s*;([^"]*)"/', 'style="$1;$2"', $html);
        $html = preg_replace('/style="([^"]*);\s*color:#000000;\s*color:#000000;([^"]*)"/', 'style="$1; color:#000000;$2"', $html);
        $html = preg_replace('/style="([^"]*);\s*;([^"]*)"/', 'style="$1;$2"', $html);

        return $html;
    }

    /**
     * Hapus semua styling warna
     */
    public function removeColorStyles($html)
    {
        $html = preg_replace('/color\s*:\s*[^;]+;/i', '', $html);
        $html = preg_replace('/background-color\s*:\s*[^;]+;/i', '', $html);
        $html = preg_replace('/\b(text|bg|border|ring|shadow)-(blue|red|green|yellow|purple|pink|indigo|gray|slate|zinc|neutral|stone|orange|amber|lime|emerald|teal|cyan|sky|violet|fuchsia|rose)-\d{1,3}\b/', '', $html);

        return $html;
    }

    /**
     * Tambahkan style ke semua tag
     */
    public function addStyleToAllTags($html, $style)
    {
        return preg_replace_callback(
            '/<([a-zA-Z0-9]+)([^>]*)>/i',
            function($matches) use ($style) {
                $tag = $matches[1];
                $attributes = $matches[2];

                $skipTags = ['img', 'br', 'hr', 'input', 'meta', 'link', 'script', 'style'];
                if (in_array(strtolower($tag), $skipTags)) {
                    return '<' . $tag . $attributes . '>';
                }

                if (strpos($attributes, 'style=') !== false) {
                    $attributes = preg_replace(
                        '/style="([^"]*)"/i',
                        'style="$1; ' . $style . '"',
                        $attributes
                    );
                } else {
                    $attributes .= ' style="' . $style . '"';
                }

                return '<' . $tag . $attributes . '>';
            },
            $html
        );
    }
}
