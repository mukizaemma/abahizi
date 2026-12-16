@extends('layouts.frontbase')

@section('title', __('site.nav.testimonials'))

@section('content')


        @include('frontend.includes.page-header', [
            'pageKey' => 'testimonials',
            'title' => 'Our Testimonials',
        ])

    @include('frontend.includes.landing.partner-quotes', ['variant' => 'page'])

    <!-- testimonial-area-start -->
    @include('frontend.includes.testimonials')
    <!-- testimonial-area-end -->

        <!-- cta-area-start -->
            @include('frontend.includes.backImage')
        <!-- cta-area-end -->


@endsection
