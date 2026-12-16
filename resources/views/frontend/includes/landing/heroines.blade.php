@php
    use App\Support\HeroineStories;
    use App\Support\SiteCopy;

    $stories = HeroineStories::items(3);

    $films = [];
    foreach ([1, 2] as $n) {
        $url = trim(SiteCopy::get('film_' . $n . '_url'));
        if ($url === '' || $url === '-') {
            continue;
        }
        $films[] = [
            'url' => $url,
            'thumb' => HeroineStories::youtubeThumb($url),
            'label' => SiteCopy::get('film_' . $n . '_label'),
            'title' => SiteCopy::get('film_' . $n . '_title'),
        ];
    }
@endphp

@if($stories !== [] || $films !== [])
<section class="lh-heroines" id="lh-heroines" aria-labelledby="lh-heroines-title">
    <div class="container">
        <header class="lh-heroines__head lh-reveal">
            <p class="lh-eyebrow">{{ SiteCopy::get('heroines_eyebrow') }}</p>
            <h2 id="lh-heroines-title" class="lh-heroines__title">{{ SiteCopy::get('heroines_title') }}</h2>
            <p class="lh-heroines__lead">{{ SiteCopy::get('heroines_lead') }}</p>
        </header>

        @if($films !== [])
            <div class="lh-films lh-films--{{ count($films) }}">
                @foreach($films as $i => $film)
                    <button
                        type="button"
                        class="lh-film lh-reveal"
                        style="transition-delay: {{ $i * 0.08 }}s"
                        data-lh-video-open
                        data-lh-video-src="{{ $film['url'] }}"
                        aria-label="{{ SiteCopy::get('film_play') }}: {{ $film['title'] }}"
                    >
                        @if($film['thumb'])
                            <img class="lh-film__img" src="{{ $film['thumb'] }}" alt="" loading="lazy" decoding="async">
                        @endif
                        <span class="lh-film__shade" aria-hidden="true"></span>
                        <span class="lh-film__play" aria-hidden="true"><i class="fas fa-play"></i></span>
                        <span class="lh-film__copy">
                            <span class="lh-film__label">{{ $film['label'] }}</span>
                            <span class="lh-film__title">{{ $film['title'] }}</span>
                        </span>
                    </button>
                @endforeach
            </div>
        @endif

        @if($stories !== [])
            <div class="lh-stories lh-stories--{{ count($stories) }}">
                @foreach($stories as $i => $story)
                    <article class="lh-story lh-reveal" style="transition-delay: {{ $i * 0.08 }}s">
                        <div class="lh-story__portrait{{ $story['image'] ? '' : ' lh-story__portrait--mono' }}">
                            @if($story['image'])
                                <img src="{{ $story['image'] }}" alt="{{ $story['name'] }}" loading="lazy" decoding="async">
                            @else
                                <span class="lh-story__mono" aria-hidden="true">{{ $story['initials'] }}</span>
                            @endif
                        </div>
                        <div class="lh-story__body">
                            <h3 class="lh-story__name">{{ $story['name'] }}</h3>
                            @if($story['role'] !== '')
                                <p class="lh-story__role">{{ $story['role'] }}</p>
                            @endif
                            @if($story['before'] && $story['now'])
                                <dl class="lh-story__shift">
                                    <div class="lh-story__shift-row">
                                        <dt>{{ __('site.heroines.before') }}</dt>
                                        <dd>{{ $story['before'] }}</dd>
                                    </div>
                                    <div class="lh-story__shift-row is-now">
                                        <dt>{{ __('site.heroines.now') }}</dt>
                                        <dd>{{ $story['now'] }}</dd>
                                    </div>
                                </dl>
                            @elseif($story['highlight'] !== '')
                                <blockquote class="lh-story__highlight{{ $story['is_quote'] ? ' is-quote' : '' }}">
                                    {{ $story['is_quote'] ? '“' . $story['highlight'] . '”' : $story['highlight'] }}
                                </blockquote>
                            @endif
                            @if($story['url'])
                                <a href="{{ $story['url'] }}" class="lh-story__link">
                                    {{ SiteCopy::get('heroines_cta') }} <span aria-hidden="true">→</span>
                                </a>
                            @elseif($story['body'])
                                <button type="button" class="lh-story__link" data-lh-story-open="lh-story-{{ $story['key'] }}" aria-haspopup="dialog">
                                    {{ SiteCopy::get('heroines_cta') }} <span aria-hidden="true">→</span>
                                </button>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @include('frontend.includes.landing.heroine-dialogs', ['stories' => $stories])
        @endif
    </div>
</section>
@endif
