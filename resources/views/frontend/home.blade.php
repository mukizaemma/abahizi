@extends('layouts.frontbase')

@section('content')

    @include('frontend.includes.landing.hero')
    @include('frontend.includes.landing.credentials')
    @include('frontend.includes.landing.about')
    @include('frontend.includes.landing.products', [
        'showCraftCta' => ($setting->productsPageVisible() ?? true),
    ])
    @include('frontend.includes.landing.heroines')
    @include('frontend.includes.landing.ownership-model')
    @include('frontend.includes.landing.impact')
    @include('frontend.includes.landing.movement')
    @include('frontend.includes.landing.partner-quotes')
    @include('frontend.includes.landing.social')
    @include('frontend.includes.landing.audience-paths')
    @include('frontend.includes.landing.contact')

@endsection
