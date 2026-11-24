@php($projects = $full ? $content['projects'] : array_slice($content['projects'], 0, 6))
<section class="section rooms-section" data-projects>
    <div class="scroll-reveal section-heading"><div class="section-label">Portfolio</div><h2>Our Projects</h2></div>
    @if ($full)
        <div class="project-filters">
            @foreach (['All', 'Ongoing', 'Completed'] as $label)
                <button class="outline-btn" type="button" data-filter="{{ $label }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $label }} Projects</button>
            @endforeach
            <span role="status">{{ count($projects) }} projects</span>
        </div>
    @endif
    <div class="room-grid">
        @foreach ($projects as $project)
            <div class="scroll-reveal" data-project-status="{{ $project['status'] }}">
                <article class="room-card construction-card">
                    <button type="button" class="project-open"
                        data-images="{{ json_encode(array_map(fn ($path) => asset($path), $project['images']), JSON_THROW_ON_ERROR) }}">
                        <span class="room-image"><img src="{{ asset($project['images'][0]) }}" alt="" loading="lazy"></span>
                        <span class="room-info">
                            <small class="section-label">{{ $project['status'] }}</small>
                            <span class="project-name">{{ $project['name'] }}</span>
                            <span class="project-label">View Photos</span>
                        </span>
                    </button>
                </article>
            </div>
        @endforeach
    </div>
    @unless ($full)
        <div class="projects-more"><a class="gold-btn" href="{{ route('projects') }}">View All Projects</a></div>
    @endunless
    <dialog class="construction-dialog" aria-labelledby="project-title">
        <header>
            <div><div class="section-label"></div><h2 id="project-title"></h2></div>
            <form method="dialog"><button type="submit" aria-label="Close gallery">@include('partials.icon', ['icon' => 'x', 'size' => 24])</button></form>
        </header>
        <img alt="">
        <div class="gallery-controls">
            <button type="button" data-gallery-step="-1" aria-label="Previous photograph">@include('partials.icon', ['icon' => 'left', 'size' => 24])</button>
            <span aria-live="polite"></span>
            <button type="button" data-gallery-step="1" aria-label="Next photograph">@include('partials.icon', ['icon' => 'right', 'size' => 24])</button>
        </div>
    </dialog>
</section>
