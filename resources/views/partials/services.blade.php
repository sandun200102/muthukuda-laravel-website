<section class="section rooms-section construction-services">
    <div class="scroll-reveal section-heading"><div class="section-label">Design and construction</div><h2>Our Services</h2></div>
    <div class="room-grid">
        @foreach ($content['services'] as $service)
            @continue(!$full && !in_array($service['id'], ['service-1', 'service-2', 'service-3', 'service-4', 'service-5', 'service-6'], true))
            <div class="scroll-reveal"><article id="{{ $service['id'] }}" class="room-card construction-card">
                <div class="room-image"><img src="{{ asset($service['image']) }}" alt="" loading="lazy"></div>
                <div class="room-info">
                    <h3>{{ $service['title'] }}</h3><p>{{ $service['text'] }}</p>
                    @unless ($full)
                        <a class="outline-btn" href="{{ route('services') }}#{{ $service['id'] }}">View Service</a>
                    @endunless
                </div>
            </article></div>
        @endforeach
    </div>
    @if ($full)
        <div class="scroll-reveal technical"><h3>Technical and approval support</h3><p>Structural design, bills of quantities (BOQ), cost estimates and council approvals.</p></div>
    @endif
</section>
