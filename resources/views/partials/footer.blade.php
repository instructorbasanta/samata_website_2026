<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="footer-brand">
          <img src="{{ asset('assets/images/logo.png') }}" alt="{{ $site['school_name'] }} logo">
          <strong>{{ $site['school_name'] }}</strong>
        </div>
        <p style="color:#c8c9ee; font-size:.9rem;">{{ $site['school_tagline'] }} — serving the community since {{ $site['school_established'] }} B.S.</p>
        <p style="color:#c8c9ee; font-size:.9rem; margin-bottom:0;">
          {{ $site['school_address'] }}<br>{{ $site['school_phone'] }}<br>{{ $site['school_email'] }}
        </p>
      </div>
      <div>
        <h4>Quick Links</h4>
        <ul>
          <li><a href="{{ route('home') }}">Home</a></li>
          <li><a href="{{ route('about') }}">About</a></li>
          <li><a href="{{ route('courses.index') }}">Courses</a></li>
          <li><a href="{{ route('events.index') }}">Events</a></li>
          <li><a href="{{ route('gallery') }}">Gallery</a></li>
          <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
      </div>
      <div>
        <h4>Useful Links</h4>
        <ul>
          <li><a href="{{ route('contact') }}">Admission</a></li>
          <li><a href="{{ route('events.index') }}">Academic Calendar</a></li>
          <li><a href="{{ route('events.index') }}">Events &amp; Notices</a></li>
          <li><a href="{{ route('contact') }}">Enquiries</a></li>
        </ul>
      </div>
      <div>
        <h4>Follow Us</h4>
        <p style="color:#c8c9ee; font-size:.9rem;">Stay updated with school news and events.</p>
          <div class="footer-social">
              @include('partials.social-icons')
          </div>
      </div>
    </div>
    <div class="footer-bottom">
      © {{ date('Y') }} {{ $site['school_name'] }}. All Rights Reserved. Designed &amp; Developed by Samata Web Team.
    </div>
  </div>
</footer>
