<header class="site-header">
  <div class="container nav-wrap">
    <a href="{{ route('home') }}" class="brand">
      <img src="{{ asset('assets/images/logo.png') }}" alt="{{ $site['school_name'] }} logo">
      <div class="brand-text">
        <div class="school-name">{{ $site['school_name'] }}</div>
        <div class="school-tag">{{ $site['school_tagline'] }}</div>
      </div>
    </a>

    <nav class="main-nav" id="mainNav" aria-label="Main navigation">
      <ul>
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>

        <li class="dropdown">
          <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About ▾</a>
          <div class="dropdown-menu">
            <a href="{{ route('about') }}#about-school">About School</a>
            <a href="{{ route('about') }}#academic-team">Academic Team</a>
            <a href="{{ route('about') }}#non-academic-team">Non-Academic Team</a>
            <a href="{{ route('about') }}#principal">From Principal</a>
            <a href="{{ route('about') }}#committee">Management Committee</a>
          </div>
        </li>

        <li><a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a></li>
        <li><a href="{{ route('events.index') }}" class="{{ request()->routeIs('events.*') ? 'active' : '' }}">Events</a></li>
        <li><a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'active' : '' }}">Gallery</a></li>
        <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a></li>
      </ul>
    </nav>

    <div class="nav-actions">
      <a href="{{ route('contact') }}" class="btn btn-primary btn-sm">Admission Enquiry</a>
      <button class="hamburger" id="hamburgerBtn" type="button" aria-label="Toggle navigation menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
