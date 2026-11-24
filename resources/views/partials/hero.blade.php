<section class="hero construction-hero" style="background-image: url('{{ asset('assets/hero.webp') }}')">
    <video class="hero-video" src="{{ asset('vid1.mp4') }}" poster="{{ asset('assets/hero.webp') }}" muted loop playsinline preload="metadata" aria-hidden="true"></video>
    <div class="hero-shade"></div>
    <div class="hero-inner"><div class="hero-copy"><div class="eyebrow light"><span></span>Kandy, Sri Lanka<span></span></div>
      <h1>Your Dream<br />Home</h1><p>Residential and commercial construction, from the first design to the final finish.</p>
      <div class="construction-actions"><a class="hero-action hero-explore" href="{{ route('projects') }}">Explore Projects</a><a class="hero-action hero-quote" href="{{ route('contact') }}">Get a Quote</a></div>
    </div></div>
    <dl class="hero-stats" aria-label="Company highlights">
      <div><dt>Established</dt><dd>2018</dd></div>
      <div><dt>Completed projects</dt><dd>50+</dd></div>
      <div><dt>Construction services</dt><dd>Islandwide</dd></div>
    </dl>
  </section>
