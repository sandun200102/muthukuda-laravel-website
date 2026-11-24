<header class="site-header">
    <div class="nav-inner">
        @include('partials.brand')
        @include('partials.nav', ['class' => 'desktop-nav', 'label' => 'Main'])
        <a class="gold-btn nav-book" href="{{ route('contact') }}">Get a Quote</a>
        <button type="button" class="mobile-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu">
            <span data-menu-open>@include('partials.icon', ['icon' => 'menu', 'size' => 24])</span>
            <span data-menu-close hidden>@include('partials.icon', ['icon' => 'x', 'size' => 24])</span>
        </button>
    </div>
    @include('partials.nav', ['class' => 'mobile-menu mobile-liquid-menu', 'label' => 'Mobile'])
</header>
