{{-- Full-story pop-ups for stories without their own page. Expects $stories from HeroineStories::items(). --}}
@foreach($stories as $story)
    @if(! $story['url'] && $story['body'])
        <dialog class="lh-story-dialog" id="lh-story-{{ $story['key'] }}" aria-labelledby="lh-story-{{ $story['key'] }}-title">
            <div class="lh-story-dialog__inner">
                <button type="button" class="lh-story-dialog__close" data-lh-story-close aria-label="{{ __('site.heroines.close') }}">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
                <div class="lh-story-dialog__head">
                    <span class="lh-story__mono lh-story__mono--sm" aria-hidden="true">{{ $story['initials'] }}</span>
                    <div>
                        <h3 id="lh-story-{{ $story['key'] }}-title" class="lh-story-dialog__title">{{ $story['name'] }}</h3>
                        @if($story['role'] !== '')
                            <p class="lh-story__role mb-0">{{ $story['role'] }}</p>
                        @endif
                    </div>
                </div>
                <div class="lh-story-dialog__body">
                    @foreach(preg_split('/\n\s*\n/', $story['body']) as $para)
                        <p>{{ $para }}</p>
                    @endforeach
                    @if($story['source'])
                        <p class="lh-story-dialog__source">{{ __('site.heroines.source_label') }}: {{ $story['source'] }}</p>
                    @endif
                </div>
            </div>
        </dialog>
    @endif
@endforeach
