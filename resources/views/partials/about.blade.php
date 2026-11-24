<section class="section about-section">
    <div class="scroll-reveal about-photo">
        <div class="story-slideshow" role="img" aria-label="Muthukuda construction portfolio">
            @foreach (['story', 'hero-2', 'hero-3', 'hero-4'] as $photo)
                <img @class(['is-current' => $loop->first]) src="{{ asset('assets/'.$photo.'.webp') }}" alt="">
            @endforeach
        </div>
        <div class="photo-caption">Since 2018</div>
    </div>
    <div class="scroll-reveal about-copy">
        <div class="section-label">Our story</div>
        <h2>Building across Sri Lanka</h2>
        @foreach ($full ? [$content['story'], ...$content['intro']] : $content['intro'] as $text)
            <p>{{ $text }}</p>
        @endforeach
        @if ($full)
            <ul class="construction-list"><li>Construction specialists</li><li>Attention to detail on site</li><li>Design and planning support</li><li>24/7 assistance</li></ul>
        @else
            <a class="outline-btn" href="{{ route('about') }}">About Muthukuda</a>
        @endif
    </div>
</section>
@if ($full)
    <section class="section">
        <div class="scroll-reveal section-heading"><h2>Supply Chain</h2></div>
        <div class="scroll-reveal"><ul class="supplier-list">
            @foreach ($content['brands'] as $brand)<li>{{ $brand }}</li>@endforeach
        </ul></div>
    </section>
@endif
