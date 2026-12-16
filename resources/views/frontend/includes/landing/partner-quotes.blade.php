@php
    use App\Support\SiteCopy;

    $quotes = [];
    foreach ([1, 2, 3, 4] as $n) {
        $text = trim(SiteCopy::get('quote_' . $n . '_text'));
        if ($text === '' || $text === '-') {
            continue;
        }
        $name = SiteCopy::get('quote_' . $n . '_name');
        $quotes[] = [
            'text' => $text,
            'name' => $name,
            'role' => SiteCopy::get('quote_' . $n . '_role'),
            'initials' => \App\Support\HeroineStories::initials($name),
        ];
    }
    $quotesId = 'lh-quotes-' . ($variant ?? 'home');
@endphp

@if($quotes !== [])
<section class="lh-quotes" id="{{ $quotesId }}" aria-labelledby="{{ $quotesId }}-title" aria-roledescription="carousel" data-lh-quotes>
    <div class="container">
        <div class="lh-quotes__frame">
            <div class="lh-quotes__head">
                <p class="lh-model__eyebrow">{{ SiteCopy::get('quotes_eyebrow') }}</p>
                <h2 id="{{ $quotesId }}-title" class="lh-quotes__title">{{ SiteCopy::get('quotes_title') }}</h2>

                @if(count($quotes) > 1)
                    <div class="lh-quotes__nav">
                        <button type="button" class="lh-quotes__arrow" data-lh-quotes-prev aria-label="{{ __('site.landing.quotes_prev') }}" aria-controls="{{ $quotesId }}-track">
                            <i class="fas fa-chevron-left" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="lh-quotes__arrow" data-lh-quotes-next aria-label="{{ __('site.landing.quotes_next') }}" aria-controls="{{ $quotesId }}-track">
                            <i class="fas fa-chevron-right" aria-hidden="true"></i>
                        </button>
                    </div>
                @endif
            </div>

            <div class="lh-quotes__track" id="{{ $quotesId }}-track" data-lh-quotes-track aria-live="polite">
                @foreach($quotes as $i => $quote)
                    <figure class="lh-quote" role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} / {{ count($quotes) }}">
                        <span class="lh-quote__mark" aria-hidden="true">“</span>
                        <blockquote class="lh-quote__text">{{ $quote['text'] }}</blockquote>
                        <figcaption class="lh-quote__by">
                            <span class="lh-story__mono lh-story__mono--sm" aria-hidden="true">{{ $quote['initials'] }}</span>
                            <span>
                                <strong class="lh-quote__name">{{ $quote['name'] }}</strong>
                                <span class="lh-quote__role">{{ $quote['role'] }}</span>
                            </span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>

            @if(count($quotes) > 1)
                <div class="lh-quotes__dots">
                    @foreach($quotes as $i => $quote)
                        <button type="button" class="lh-quotes__dot{{ $i === 0 ? ' is-active' : '' }}" data-lh-quotes-dot aria-label="{{ $quote['name'] }}"></button>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
@endif
