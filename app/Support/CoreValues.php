<?php

namespace App\Support;

class CoreValues
{
    /**
     * Build a flat list of core value strings for grid display.
     * Priority: newline-separated list field, then &lt;li&gt; in HTML, then multi-line plain text.
     *
     * @return list<string>
     */
    public static function parseItems(?string $linesField, ?string $valuesHtml): array
    {
        if ($linesField !== null && trim($linesField) !== '') {
            $parts = preg_split('/\r\n|\r|\n/', $linesField);

            return array_values(array_filter(array_map(static function ($line) {
                return trim(html_entity_decode(strip_tags($line)));
            }, $parts), static fn (string $s): bool => $s !== ''));
        }

        if ($valuesHtml === null || trim($valuesHtml) === '') {
            return [];
        }

        if (preg_match_all('/<li[^>]*>(.*?)<\/li>/is', $valuesHtml, $m)) {
            return array_values(array_filter(array_map(static function ($raw) {
                return trim(html_entity_decode(strip_tags($raw)));
            }, $m[1]), static fn (string $s): bool => $s !== ''));
        }

        $plain = trim(html_entity_decode(strip_tags($valuesHtml)));
        $lines = preg_split('/\r\n|\r|\n/', $plain);
        $lines = array_values(array_filter(array_map('trim', $lines), static fn (string $s): bool => $s !== ''));

        return count($lines) > 1 ? $lines : [];
    }

    /**
     * Split each value into a title and an optional short line.
     * "Dignity — Every artisan is respected" or "Dignity: …" gives both parts;
     * a bare title borrows the matching homepage value text when there is one.
     *
     * @param  list<string>  $items
     * @return list<array{title: string, text: string}>
     */
    public static function withDescriptions(array $items): array
    {
        $homepage = [];
        foreach ([1, 2, 3] as $n) {
            $title = mb_strtolower(trim(SiteCopy::get('value_' . $n . '_title')));
            if ($title !== '') {
                $homepage[$title] = trim(SiteCopy::get('value_' . $n . '_text'));
            }
        }

        return array_map(static function (string $item) use ($homepage) {
            $parts = preg_split('/\s+[—–-]\s+|:\s+/u', $item, 2);
            $title = trim($parts[0] ?? $item);
            $text = trim($parts[1] ?? '');
            if ($text === '') {
                $text = $homepage[mb_strtolower($title)] ?? '';
            }

            return ['title' => $title, 'text' => $text];
        }, $items);
    }

    /**
     * Turn a one-value-per-line list into HTML for the Summernote editor.
     */
    public static function listToHtml(?string $linesField): string
    {
        $items = static::parseItems($linesField, '');
        if ($items === []) {
            return '';
        }

        return '<ul>' . implode('', array_map(static function (string $item) {
            return '<li>' . e($item) . '</li>';
        }, $items)) . '</ul>';
    }
}
