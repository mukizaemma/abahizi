@php
    use App\Support\SiteCopy;

    $points = function (string $key): array {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', SiteCopy::get($key)) ?: [])));
    };

    $paths = [
        [
            'key' => 'brand',
            'icon' => 'fa-industry',
            'cta_url' => route('contacts', ['topic' => 'brand']) . '#contact-form',
            'link_url' => route('ourFactory'),
            'dark' => true,
        ],
        [
            'key' => 'partner',
            'icon' => 'fa-hand-holding-heart',
            'cta_url' => route('contacts', ['topic' => 'partner']) . '#contact-form',
            'link_url' => route('impactPage'),
            'dark' => false,
        ],
    ];
@endphp

<section class="lh-paths" id="lh-paths" aria-labelledby="lh-paths-title">
    <div class="container">
        <header class="lh-paths__head lh-reveal">
            <p class="lh-model__eyebrow">{{ SiteCopy::get('paths_eyebrow') }}</p>
            <h2 id="lh-paths-title" class="lh-model__title">{{ SiteCopy::get('paths_title') }}</h2>
        </header>

        <div class="lh-paths__grid">
            @foreach($paths as $i => $path)
                @php $k = $path['key']; @endphp
                <article class="lh-path{{ $path['dark'] ? ' lh-path--dark' : '' }} lh-reveal" style="transition-delay: {{ $i * 0.08 }}s">
                    <div class="lh-path__top">
                        <span class="lh-path__icon" aria-hidden="true"><i class="fas {{ $path['icon'] }}"></i></span>
                        <span class="lh-path__label">{{ SiteCopy::get('path_' . $k . '_label') }}</span>
                    </div>
                    <h3 class="lh-path__title">{{ SiteCopy::get('path_' . $k . '_title') }}</h3>
                    <ul class="lh-path__list">
                        @foreach($points('path_' . $k . '_points') as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                    <div class="lh-path__actions">
                        <a href="{{ $path['cta_url'] }}" class="lh-btn lh-btn--primary">{{ SiteCopy::get('path_' . $k . '_cta') }}</a>
                        <a href="{{ $path['link_url'] }}" class="lh-path__link">{{ SiteCopy::get('path_' . $k . '_link') }} <span aria-hidden="true">→</span></a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
