<?php

namespace App\Support;

use App\Models\Testimony;
use Illuminate\Support\Str;

/**
 * "Meet the Heroines" — artisan stories for the homepage.
 *
 * Source of truth is Admin → Testimonies (published entries). Until any are
 * published, two stories from the original Abahizi Rwanda website are shown.
 */
class HeroineStories
{
    /**
     * @return array<int, array{
     *     key: string,
     *     name: string,
     *     initials: string,
     *     role: string,
     *     highlight: string,
     *     is_quote: bool,
     *     image: ?string,
     *     url: ?string,
     *     video: ?string,
     *     body: ?string,
     *     source: ?string,
     *     before: ?string,
     *     now: ?string,
     *     theme: ?string
     * }>
     */
    public static function items(int $limit = 3): array
    {
        $published = static::fromTestimonies($limit);

        return $published !== [] ? $published : static::defaults();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected static function fromTestimonies(int $limit): array
    {
        try {
            $rows = Testimony::query()
                ->where(function ($q) {
                    $q->whereNull('status')->orWhere('status', 'Publish')->orWhere('status', 'Active');
                })
                ->latest()
                ->take($limit)
                ->get();
        } catch (\Throwable $e) {
            return [];
        }

        return $rows->map(function (Testimony $row) {
            $plain = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $row->testimony))));
            $firstSentence = preg_split('/(?<=[.!?])\s+/u', $plain)[0] ?? $plain;
            $name = trim((string) $row->names);

            return [
                'key' => 'testimony-' . $row->id,
                'name' => $name,
                'initials' => static::initials($name),
                'role' => trim((string) $row->title),
                'highlight' => Str::limit($firstSentence, 170, '…'),
                'is_quote' => false,
                'image' => ! empty($row->image) ? asset('storage/' . ltrim($row->image, '/')) : null,
                'url' => route('testimony', ['id' => $row->id]),
                'video' => ! empty($row->video_url) ? (string) $row->video_url : null,
                'body' => null,
                'source' => null,
                'before' => null,
                'now' => null,
                'theme' => null,
            ];
        })->values()->all();
    }

    /**
     * Stories published on the original abahizirwanda.com site.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaults(): array
    {
        $stories = (array) __('site.heroines.defaults');
        $items = [];
        foreach ($stories as $key => $story) {
            if (! is_array($story)) {
                continue;
            }
            $name = (string) ($story['name'] ?? '');
            $items[] = [
                'key' => 'default-' . $key,
                'name' => $name,
                'initials' => static::initials($name),
                'role' => (string) ($story['role'] ?? ''),
                'highlight' => (string) ($story['highlight'] ?? ''),
                'is_quote' => (bool) ($story['is_quote'] ?? false),
                'image' => null,
                'url' => null,
                'video' => null,
                'body' => (string) ($story['body'] ?? ''),
                'source' => ($story['source'] ?? '') !== '' ? (string) $story['source'] : null,
                'before' => ($story['before'] ?? '') !== '' ? (string) $story['before'] : null,
                'now' => ($story['now'] ?? '') !== '' ? (string) $story['now'] : null,
                'theme' => ($story['theme'] ?? '') !== '' ? (string) $story['theme'] : null,
            ];
        }

        return $items;
    }

    public static function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $letters = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $letters .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $letters !== '' ? $letters : 'A';
    }

    /**
     * YouTube thumbnail for a film URL or ID (falls back to null).
     */
    public static function youtubeThumb(string $url): ?string
    {
        $id = static::youtubeId($url);

        return $id ? 'https://i.ytimg.com/vi/' . $id . '/hqdefault.jpg' : null;
    }

    public static function youtubeId(string $url): ?string
    {
        $url = trim($url);
        if (preg_match('/^[\w-]{11}$/', $url)) {
            return $url;
        }
        if (preg_match('~(?:youtu\.be/|youtube\.com/(?:embed/|watch\?(?:.*&)?v=|shorts/))([\w-]{11})~', $url, $m)) {
            return $m[1];
        }

        return null;
    }
}
