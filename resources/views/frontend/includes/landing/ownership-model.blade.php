@php
    use App\Support\SiteCopy;

    $icons = [1 => 'fa-user-group', 2 => 'fa-handshake', 3 => 'fa-industry', 4 => 'fa-hand-holding-heart'];
    $steps = [];
    foreach ([1, 2, 3, 4] as $n) {
        $title = SiteCopy::get('model_' . $n . '_title');
        if ($title === '' || $title === '-') {
            continue;
        }
        $steps[] = [
            'n' => $n,
            'icon' => $icons[$n],
            'value' => SiteCopy::get('model_' . $n . '_value'),
            'title' => $title,
            'text' => SiteCopy::get('model_' . $n . '_text'),
        ];
    }
@endphp

@if($steps !== [])
<section class="lh-model" id="lh-model" aria-labelledby="lh-model-title">
    <div class="container">
        <div class="lh-model__head lh-reveal">
            <div>
                <p class="lh-model__eyebrow">{{ SiteCopy::get('model_eyebrow') }}</p>
                <h2 id="lh-model-title" class="lh-model__title">{{ SiteCopy::get('model_title') }}</h2>
            </div>
            <div>
                <p class="lh-model__lead">{{ SiteCopy::get('model_lead') }}</p>
                <a href="{{ route('impactPage') }}" class="lh-btn lh-btn--primary">{{ SiteCopy::get('model_cta') }}</a>
            </div>
        </div>

        <ol class="lh-model__flow" style="--model-steps: {{ count($steps) }}">
            @foreach($steps as $i => $step)
                <li class="lh-model__step lh-reveal" style="transition-delay: {{ $i * 0.1 }}s">
                    <span class="lh-model__node" aria-hidden="true">
                        <i class="fas {{ $step['icon'] }}"></i>
                    </span>
                    @if($step['value'] !== '' && $step['value'] !== '-')
                        <span class="lh-model__value">{{ $step['value'] }}</span>
                    @endif
                    <h3 class="lh-model__step-title">{{ $step['title'] }}</h3>
                    <p class="lh-model__step-text">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
@endif
