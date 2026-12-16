@php
    use App\Support\FactoryPageContent;

    $about = $about ?? \App\Models\Background::firstOrEmpty();

    $fallbackSteps = collect(__('site.factory.process_steps'))->map(function ($step) {
        return [
            'title' => $step['title'] ?? '',
            'text' => $step['desc'] ?? ($step['text'] ?? ''),
        ];
    })->all();

    $steps = FactoryPageContent::processSteps($about->factory_process_steps ?? null, $fallbackSteps);

    // Illustrate each step with the factory gallery photos, in gallery order,
    // once there is at least one photo per step.
    $stepPhotos = collect($factoryGallery ?? [])->map(function ($g) {
        if ($g instanceof \App\Models\FactoryGalleryImage) {
            return $g->url();
        }
        $img = (string) ($g->image ?? '');

        return $img === '' ? null : (str_contains($img, '/') ? asset('storage/' . ltrim($img, '/')) : asset('storage/images/gallery/' . $img));
    })->filter()->values();
    $usePhotos = $steps !== [] && $stepPhotos->count() >= count($steps);
@endphp

@if($steps !== [])
<section class="lux-section lux-timeline grey-bg" id="lean" aria-labelledby="lux-timeline-heading">
    <div class="container">
        <div class="lux-section-head lux-section-head--solo text-center mb-0">
            <h2 id="lux-timeline-heading" class="lux-section-head__title">{{ __('site.manufacturing.lean_title') }}</h2>
        </div>
        @if($usePhotos)
        <ol class="lh-process" style="--process-steps: {{ count($steps) }}">
            @foreach($steps as $i => $step)
                <li class="lh-process__step wow tpfadeUp" data-wow-duration=".85s" data-wow-delay="{{ number_format($i * 0.08, 2) }}s">
                    <figure class="lh-process__media">
                        <img src="{{ $stepPhotos[$i] }}" alt="{{ $step['title'] }}" loading="lazy" decoding="async">
                        <span class="lh-process__num" aria-hidden="true">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    </figure>
                    <h3 class="lh-process__title">{{ $step['title'] }}</h3>
                    <p class="lh-process__text mb-0">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
        @else
        <ol class="lux-timeline__track{{ count($steps) < 5 ? ' lux-timeline__track--compact' : '' }}">
            @foreach($steps as $i => $step)
                <li class="lux-timeline__step wow tpfadeUp" data-wow-duration=".85s" data-wow-delay="{{ number_format($i * 0.08, 2) }}s">
                    <span class="lux-timeline__index">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <div class="lux-timeline__body">
                        <h3 class="lux-timeline__title">{{ $step['title'] }}</h3>
                        <p class="lux-timeline__desc mb-0">{{ $step['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
        @endif
    </div>
</section>
@endif
