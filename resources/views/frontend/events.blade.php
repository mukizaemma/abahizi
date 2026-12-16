@extends('layouts.frontbase')

@section('title', 'Upcoming Events')

@section('content')


        @include('frontend.includes.page-header', [
            'pageKey' => 'events',
            'title' => 'Upcoming Events',
        ])

            @include('frontend.includes.events')

        <!-- cta-area-start -->
            @include('frontend.includes.backImage')
        <!-- cta-area-end -->


@endsection
