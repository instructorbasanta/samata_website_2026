@extends('layouts.app')

@section('title', $site['school_name'] . ' — ' . $site['school_address'])
@section('meta_description', $site['school_name'] . ', ' . $site['school_address'] . ' — quality, equitable education from ECD to +2.')

@section('content')

{{-- Hero --}}
<section class="hero">
  <div class="container hero-inner">
    <div>
      <div class="hero-eyebrow">Welcome to {{ $site['school_name'] }}</div>
      <h1>Empowering Students for a Brighter Future</h1>
      <p class="lead">Quality education, strong values and equitable opportunity for every learner — from Early Childhood Development to +2 — right here in {{ $site['school_address'] }}.</p>
      <div class="hero-actions">
        <a href="{{ route('courses.index') }}" class="btn btn-primary">Explore Courses</a>
        <a href="{{ route('contact') }}" class="btn btn-outline">Contact Us</a>
      </div>
    </div>
    <div class="hero-badge">
      <div class="emblem">🎓</div>
      <div class="estd">Established {{ $site['school_established'] }} B.S.</div>
    </div>
  </div>
</section>

{{-- Welcome --}}
<section class="section section-alt">
  <div class="container welcome-grid">
    <div class="welcome-visual">🏫</div>
    <div>
      <h2>Welcome to {{ $site['school_name'] }}</h2>
      <p>{{ $site['about_intro'] }}</p>
      @if($site['about_vision'])<p><strong>Our Vision:</strong> {{ $site['about_vision'] }}</p>@endif
      <a href="{{ route('about') }}#about-school" class="btn btn-navy">Read More</a>
    </div>
  </div>
</section>

{{-- Stats --}}
<section class="section">
  <div class="container">
    <div class="section-head"><h2>{{ $site['school_name'] }} at a Glance</h2><p>Numbers that reflect our growing community.</p></div>
    <div class="stats-grid">
      @foreach([
        ['Students',          $site['stat_students']],
        ['Teachers & Staff',  $site['stat_teachers']],
        ['Courses Offered',   $site['stat_courses']],
        ['Years of Service',  $site['stat_years']],
      ] as [$label, $value])
        <div class="stat-card">
          <div class="num" data-counter="{{ (int) $value }}" data-suffix="+">0</div>
          <div class="lbl">{{ $label }}</div>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- Courses --}}
<section class="section section-alt">
  <div class="container">
    <div class="section-head"><h2>Our Academic Programs</h2><p>From playful early learning to focused +2 specialization.</p></div>
    <div class="grid grid-3">
      @forelse($courses as $course)
        @include('partials.course-card', ['course' => $course])
      @empty
        <p>Programs will be listed here soon.</p>
      @endforelse
    </div>
    <div class="text-center mt-lg"><a href="{{ route('courses.index') }}" class="btn btn-primary">View All Courses</a></div>
  </div>
</section>

{{-- Principal --}}
@if($principal)
<section class="section">
  <div class="container">
    <div class="section-head"><h2>From the Principal</h2></div>
    <div class="person-block">
      <div class="person-photo">
        @if($principal->feature_image)
          <img src="{{ asset('storage/'.$principal->feature_image) }}" alt="{{ $principal->name }}">
        @else 🎓 @endif
      </div>
      <div>
        <h3 class="person-name">{{ $principal->name }}</h3>
        <div class="person-role">{{ $principal->designation }}</div>
        <p>{{ $principal->short_description ?: \Illuminate\Support\Str::limit(strip_tags($principal->description), 260) }}</p>
        <a href="{{ route('about') }}#principal" class="btn btn-navy">Read Full Message</a>
      </div>
    </div>
  </div>
</section>
@endif

{{-- Events --}}
<section class="section section-alt">
  <div class="container">
    <div class="section-head"><h2>Upcoming Events</h2><p>Join us for our upcoming academic, sports and cultural events.</p></div>
    <div class="grid grid-3">
      @forelse($events as $event)
        @include('partials.event-card', ['event' => $event])
      @empty
        <p>No upcoming events at the moment.</p>
      @endforelse
    </div>
    <div class="text-center mt-lg"><a href="{{ route('events.index') }}" class="btn btn-primary">View All Events</a></div>
  </div>
</section>

{{-- Gallery preview --}}
<section class="section">
  <div class="container">
    <div class="section-head"><h2>Life at {{ $site['school_name'] }}</h2><p>A glimpse into our campus, classrooms and celebrations.</p></div>
    <div class="grid grid-4">
      @forelse($photos as $photo)
        <div class="photo-tile">
          <img src="{{ $photo->display_thumb_url }}" alt="{{ $photo->title }}" loading="lazy">
          <div class="cap">{{ optional($photo->galleryType)->title }} — {{ $photo->title }}</div>
        </div>
      @empty
        <p>Photos coming soon.</p>
      @endforelse
    </div>
    <div class="text-center mt-lg" style="display:flex; gap:14px; justify-content:center; flex-wrap:wrap;">
      <a href="{{ route('gallery') }}" class="btn btn-navy">View Photo Gallery</a>
      <a href="{{ route('gallery') }}#videos" class="btn btn-outline" style="border-color:var(--navy); color:var(--navy);">View Video Gallery</a>
    </div>
  </div>
</section>

{{-- CTA --}}
<section class="section">
  <div class="container">
    <div class="cta-banner">
      <h2>Start Your Educational Journey With Us</h2>
      <p>Discover our academic programs and learning opportunities designed to help every student thrive.</p>
      <div class="cta-actions">
        <a href="{{ route('courses.index') }}" class="btn" style="background:#fff; color:var(--red);">Explore Courses</a>
        <a href="{{ route('contact') }}" class="btn btn-outline">Contact School</a>
      </div>
    </div>
  </div>
</section>
@endsection
