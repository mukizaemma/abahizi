@php
    use App\Support\SiteCopy;

    $credIcons = [1 => 'fa-award', 2 => 'fa-handshake', 3 => 'fa-earth-africa', 4 => 'fa-users'];
    $creds = [];
    foreach ([1, 2, 3, 4] as $n) {
        $title = SiteCopy::get('cred_' . $n . '_title');
        if ($title === '' || $title === '-') {
            continue;
        }
        $creds[] = [
            'icon' => $credIcons[$n],
            'title' => $title,
            'text' => SiteCopy::get('cred_' . $n . '_text'),
            'badge' => $n === 1,
        ];
    }
@endphp

@if($creds !== [])
<section class="lh-creds" aria-label="{{ __('site.landing.trust_aria') }}">
    <div class="container">
        <ul class="lh-creds__list" style="--creds: {{ count($creds) }}">
            @foreach($creds as $cred)
                <li class="lh-creds__item{{ $cred['badge'] ? ' lh-creds__item--badge' : '' }}">
                    <span class="lh-creds__icon" aria-hidden="true"><i class="fas {{ $cred['icon'] }}"></i></span>
                    <span class="lh-creds__copy">
                        <strong class="lh-creds__title">{{ $cred['title'] }}</strong>
                        @if($cred['text'] !== '' && $cred['text'] !== '-')
                            <span class="lh-creds__text">{{ $cred['text'] }}</span>
                        @endif
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
