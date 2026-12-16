@php
    use App\Support\HeroineStories;
    use App\Support\SiteCopy;

    // The original website's artisan stories, keyed by theme, open in a pop-up.
    $storiesByTheme = collect(HeroineStories::defaults())->keyBy('theme');

    $themes = [
        ['key' => 'family', 'icon' => 'fa-house-heart'],
        ['key' => 'education', 'icon' => 'fa-graduation-cap'],
        ['key' => 'home', 'icon' => 'fa-house-chimney'],
    ];
@endphp

<section class="lh-transform" id="lh-transform" aria-labelledby="lh-transform-title">
    <div class="container">
        <header class="lh-transform__head lh-reveal is-visible">
            <p class="lh-model__eyebrow">{{ SiteCopy::get('transform_eyebrow') }}</p>
            <h2 id="lh-transform-title" class="lh-model__title">{{ SiteCopy::get('transform_title') }}</h2>
            <p class="lh-model__lead mb-0">{{ SiteCopy::get('transform_lead') }}</p>
        </header>

        <div class="lh-transform__grid">
            @foreach($themes as $i => $theme)
                @php $story = $storiesByTheme->get($theme['key']); @endphp
                <article class="lh-transform__card">
                    <span class="lh-transform__num" aria-hidden="true">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="lh-transform__icon" aria-hidden="true"><i class="fas {{ $theme['icon'] }}"></i></span>
                    <h3 class="lh-transform__title">{{ SiteCopy::get('transform_' . $theme['key'] . '_title') }}</h3>
                    <p class="lh-transform__text">{{ SiteCopy::get('transform_' . $theme['key'] . '_text') }}</p>

                    @if($story)
                        <div class="lh-transform__story">
                            <span class="lh-story__mono lh-story__mono--sm" aria-hidden="true">{{ $story['initials'] }}</span>
                            <div class="lh-transform__story-copy">
                                @if($story['now'])
                                    <p class="lh-transform__now">{{ $story['now'] }}</p>
                                @endif
                                <button type="button" class="lh-story__link lh-story__link--dark" data-lh-story-open="lh-story-{{ $story['key'] }}" aria-haspopup="dialog">
                                    {{ __('site.landing.transform_meet', ['name' => $story['name']]) }} <span aria-hidden="true">→</span>
                                </button>
                            </div>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </div>

    @include('frontend.includes.landing.heroine-dialogs', ['stories' => $storiesByTheme->values()->all()])
</section>
