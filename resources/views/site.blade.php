@extends('layout')

@section('body')
    @if ($page === 'home')
        @include('partials.hero')
        @include('partials.about', ['full' => false])
        @include('partials.showcase')
        @include('partials.services', ['full' => false])
        @include('partials.projects', ['full' => false])
        @include('partials.reviews')
    @else
        @include('partials.banner')
        @include('partials.'.$page, ['full' => true])
    @endif

    @unless ($page === 'contact')
        @include('partials.quote')
    @endunless
@endsection
