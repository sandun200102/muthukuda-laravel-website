<section class="section contact-section">
    <div class="scroll-reveal contact-intro">
      <h2>Let’s discuss your project</h2>
      <p>Planning a new home, a commercial development or a renovation? Tell us where you’re building, what you have in mind and when you’d like to start. Our team can discuss the scope of work and what’s needed to prepare a quote.</p>
    </div>
    <div class="contact-luxury construction-contact">
      <div class="scroll-reveal contact-panel">
        <h3>Request a quote</h3>
        <p>Share a few details so we can understand your enquiry.</p>
        <form class="construction-form" data-recipient="info@muthukudaconstruction.lk">
          <label>Full name<input name="name" autocomplete="name" required /></label>
          <label>Email address<input name="email" type="email" autocomplete="email" required /></label>
          <label>Phone <small>(optional)</small><input name="phone" type="tel" autocomplete="tel" /></label>
          <label>Project location <small>(optional)</small><input name="location" placeholder="Town or district" /></label>
          <label class="wide">Service<select name="service" required>
            <option value="" disabled selected>Select a service</option>
            @foreach ($content['services'] as $service)<option>{{ $service['title'] }}</option>@endforeach
            <option>Other enquiry</option>
          </select></label>
          <label class="wide">Project details<textarea name="message" rows="5" placeholder="Tell us about the work, your intended timeline and any plans you already have." required></textarea></label>
          <button class="gold-btn" type="submit" disabled>Open Email Draft</button>
          <p class="wide contact-form-note">Review and send the draft from your email app.</p>
        </form>
      </div>
      <div class="scroll-reveal office contact-panel">
        <h3>Contact our team</h3>
        <dl>
          <dt>Call</dt><dd><a href="tel:+94717316892">+94 71 731 6892</a></dd>
          <dt>Email</dt><dd><a href="mailto:info@muthukudaconstruction.lk">info@muthukudaconstruction.lk</a><br /><a href="mailto:muthukudaconstruction@gmail.com">muthukudaconstruction@gmail.com</a></dd>
          <dt>Office address</dt><dd>No. 629, Halloluwa Road, Peradaniya</dd>
          <dt>Office hours</dt><dd>Monday–Saturday, 8:30 am–5:30 pm</dd>
        </dl>
        <a class="outline-btn" href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode('Muthukuda Engineering and Construction (Pvt) Ltd, No. 629, Halloluwa Road, Peradaniya, Sri Lanka') }}">Get Directions</a>
      </div>
    </div>
    <div class="scroll-reveal construction-map contact-map">
      <h3>Find our office</h3>
      <iframe title="Muthukuda Constructions office map" src="{{ $content['map'] }}" loading="lazy" allowfullscreen></iframe>
    </div>
  </section>
