<?php

namespace App\Support;

use App\Models\Setting;
use App\Models\Slide;
use Illuminate\Support\Str;

/**
 * Search descriptions, link-preview (Open Graph / Twitter) data and
 * Organization structured data for public pages.
 */
class SeoMeta
{
    /**
     * Page description: explicit page value → per-route text → page-header caption → site default.
     */
    public static function description(?string $explicit = null, ?string $caption = null): string
    {
        foreach ([$explicit, static::forRoute(), $caption, (string) __('site.seo.default')] as $candidate) {
            $text = static::clean($candidate);
            if ($text !== '') {
                return Str::limit($text, 160, '…');
            }
        }

        return '';
    }

    public static function forRoute(): ?string
    {
        $name = optional(request()->route())->getName();
        if (! $name) {
            return null;
        }
        $key = 'site.seo.routes.' . $name;
        $value = __($key);

        return $value === $key ? null : (string) $value;
    }

    /**
     * Absolute image URL for link previews.
     */
    public static function image(?string $explicit = null, ?string $headerImage = null, ?Setting $setting = null): ?string
    {
        foreach ([$explicit, $headerImage, static::defaultImage($setting)] as $candidate) {
            $url = trim((string) $candidate);
            // Skip template stock photos (public/assets/img) — they are not Abahizi's own.
            if ($url !== '' && ! SectionBackgroundService::isPlaceholderUrl($url) && ! str_contains($url, '/assets/img/')) {
                return static::absolute($url);
            }
        }

        return null;
    }

    public static function defaultImage(?Setting $setting = null): ?string
    {
        try {
            $poster = $setting && method_exists($setting, 'heroPosterPublicUrl') ? $setting->heroPosterPublicUrl() : null;
            if ($poster) {
                return $poster;
            }
            $slide = Slide::query()->whereNotNull('image')->where('image', '!=', '')->oldest()->first();
            if ($slide) {
                return Slide::publicImageUrl($slide->image);
            }
        } catch (\Throwable $e) {
            // fall through to the logo
        }

        return ! empty($setting->logo ?? null) ? asset('storage/images/' . ltrim($setting->logo, '/\\')) : null;
    }

    /**
     * schema.org Organization for the homepage and contact page.
     *
     * @return array<string, mixed>
     */
    public static function organization(?Setting $setting = null): array
    {
        $name = trim((string) ($setting->company ?? '')) ?: 'Abahizi Rwanda';
        $sameAs = [];
        foreach (['facebook', 'instagram', 'twitter', 'youtube'] as $field) {
            $url = trim((string) ($setting->{$field} ?? ''));
            if ($url !== '' && preg_match('#^https?://#i', $url)) {
                $sameAs[] = $url;
            }
        }

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $name,
            'url' => url('/'),
            'description' => static::clean((string) __('site.seo.default')),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Masoro',
                'addressRegion' => 'Rulindo District, Northern Province',
                'addressCountry' => 'RW',
            ],
        ];
        if (! empty($setting->logo ?? null)) {
            $data['logo'] = static::absolute(asset('storage/images/' . ltrim($setting->logo, '/\\')));
        }
        if (! empty($setting->email ?? null)) {
            $data['email'] = $setting->email;
        }
        if (! empty($setting->phone ?? null)) {
            $data['telephone'] = $setting->phone;
        }
        if ($sameAs !== []) {
            $data['sameAs'] = $sameAs;
        }

        return $data;
    }

    public static function clean(?string $text): string
    {
        $text = html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    public static function absolute(string $url): string
    {
        return preg_match('#^https?://#i', $url) ? $url : url($url);
    }
}
