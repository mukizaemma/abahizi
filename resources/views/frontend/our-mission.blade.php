@extends('layouts.frontbase')

@section('title', 'Our Mission')

@section('content')

    @include('frontend.includes.page-header', [
        'pageKey' => 'mission',
        'title' => 'Our Mission',
    ])

    @php
        // Real photos for the mission / vision rows (Our Story images first, then factory photos).
        $missionPhotos = collect([
            \App\Support\SectionBackgroundService::urlFromFilename($about->image1 ?? null),
            \App\Support\SectionBackgroundService::urlFromFilename($about->image2 ?? null),
            \App\Support\SectionBackgroundService::craftFeatureImage($about ?? null),
        ]);
        if (\Illuminate\Support\Facades\Schema::hasTable('factory_gallery_images')) {
            foreach (\App\Models\FactoryGalleryImage::query()->orderBy('sort_order')->orderBy('id')->take(3)->get() as $g) {
                $missionPhotos->push($g->url());
            }
        }
        $missionPhotos = $missionPhotos
            ->filter(fn ($u) => $u && ! \App\Support\SectionBackgroundService::isPlaceholderUrl($u))
            ->unique()->values();

        $statements = [
            ['key' => 'mission', 'title' => \App\Support\SiteCopy::get('mission_card_title'), 'html' => $mission->mission ?? '', 'icon' => 'fa-bullseye-arrow'],
            ['key' => 'vision', 'title' => \App\Support\SiteCopy::get('vision_card_title'), 'html' => $mission->vision ?? '', 'icon' => 'fa-eye'],
        ];
    @endphp

    <section class="lh-mv" aria-label="{{ __('site.nav.mission') }}">
        <div class="container">
            @foreach($statements as $i => $st)
                @continue(trim(strip_tags((string) $st['html'])) === '')
                <article class="lh-mv__row{{ $i % 2 ? ' lh-mv__row--flip' : '' }}{{ isset($missionPhotos[$i]) ? '' : ' lh-mv__row--text' }} wow tpfadeUp" data-wow-duration=".9s">
                    @if(isset($missionPhotos[$i]))
                        <figure class="lh-mv__media">
                            <img src="{{ $missionPhotos[$i] }}" alt="" loading="lazy" decoding="async">
                        </figure>
                    @endif
                    <div class="lh-mv__body">
                        <span class="lh-mv__icon" aria-hidden="true"><i class="fas {{ $st['icon'] }}"></i></span>
                        <h2 class="lh-mv__title">{{ $st['title'] }}</h2>
                        <div class="lh-mv__text postbox__text">{!! $st['html'] !!}</div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    @include('frontend.includes.core-values-parallax', [
        'coreValuesParallaxTitle' => \App\Support\SiteCopy::get('values_page_heading'),
    ])

@endsection
