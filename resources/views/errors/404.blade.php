@extends('layout', ['title' => 'Page not found'])

@section('body')
    @include('partials.banner', ['image' => 'hero', 'title' => 'Page not found'])
    <section class="section"><a class="gold-btn" href="{{ route('home') }}">Return Home</a></section>
@endsection
