<section class="section reviews-section">
    <div class="scroll-reveal section-heading"><div class="section-label">Client feedback</div><h2>What Clients Say</h2></div>
    <div class="scroll-reveal review-card construction-review">
        <div data-reviews>
            <div aria-live="off">
                @foreach ($content['reviews'] as $review)
                    <div class="review-slide" @unless ($loop->first) hidden @endunless>
                        <span class="review-stars" aria-label="5 out of 5 stars">★★★★★</span>
                        @if ($review['text'])<p>{{ $review['text'] }}</p>@endif
                        <strong>{{ $review['name'] }}</strong>
                    </div>
                @endforeach
            </div>
            <div class="gallery-controls">
                <button type="button" data-review-step="-1" aria-label="Previous review">@include('partials.icon', ['icon' => 'left', 'size' => 24])</button>
                <div class="review-playback"><span>1 / {{ count($content['reviews']) }}</span><button type="button">Pause reviews</button></div>
                <button type="button" data-review-step="1" aria-label="Next review">@include('partials.icon', ['icon' => 'right', 'size' => 24])</button>
            </div>
        </div>
    </div>
</section>
