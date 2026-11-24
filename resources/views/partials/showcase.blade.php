<section class="room-showcase" aria-labelledby="room-showcase-title" style="--showcase-count: 3">
    <div class="room-showcase-frame">
        <div class="room-showcase-track" aria-hidden="true">
            @foreach (['hero-2', 'hero-3', 'hero-4'] as $photo)
                <img src="{{ asset('assets/'.$photo.'.webp') }}" alt="" decoding="async">
            @endforeach
        </div>
        <div class="room-showcase-copy">
            <h2 id="room-showcase-title">A Closer Look at Our Work</h2>
            <a href="{{ route('projects') }}">View Projects</a>
        </div>
        <div class="room-showcase-controls" role="group" aria-label="Showcase images">
            <button data-showcase-step="-1" type="button" aria-label="Previous image" disabled>@include('partials.icon', ['icon' => 'up', 'size' => 20])</button>
            <div class="room-showcase-indicator" aria-hidden="true"><span style="height: 33.333%; top: 0%"></span></div>
            <button data-showcase-step="1" type="button" aria-label="Next image">@include('partials.icon', ['icon' => 'down', 'size' => 20])</button>
        </div>
    </div>
</section>
