<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#001734">
    <meta name="description" content="Muthukuda Engineering &amp; Construction, based in Kandy. Explore services, completed and ongoing projects, and request a quote.">
    <link rel="icon" href="{{ asset('mark.png') }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <script type="module" src="{{ asset('js/site.js') }}"></script>
    <title>Muthukuda Constructions | {{ $title }}</title>
</head>
<body>
    @include('partials.header')
    <main>@yield('body')</main>
    @include('partials.footer')
</body>
</html>
