<nav class="{{ $class }}" aria-label="{{ $label }}" @if ($class === 'mobile-menu mobile-liquid-menu') id="mobile-menu" hidden @endif>
    @foreach (['home' => 'Home', 'about' => 'About Us', 'services' => 'Services', 'projects' => 'Projects', 'contact' => 'Contact Us'] as $name => $text)
        <a href="{{ route($name) }}" @if (request()->routeIs($name)) aria-current="page" @endif>{{ $text }}</a>
    @endforeach
</nav>
