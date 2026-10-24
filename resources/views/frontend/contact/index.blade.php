@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
@include('partials.page-hero', ['title' => 'Contact Us', 'crumbs' => [['Contact Us']]])

<section class="section">
  <div class="container">
    <div class="contact-grid">
      <div class="contact-info-card">
        <h3>Get in Touch</h3>
        <div class="item"><span class="ic">📍</span><div><small>Address</small>{{ $site['school_address'] }}</div></div>
        <div class="item"><span class="ic">☎</span><div><small>Phone</small>{{ $site['school_phone'] }}@if($site['school_alt_phone']) / {{ $site['school_alt_phone'] }}@endif</div></div>
        <div class="item"><span class="ic">✉</span><div><small>Email</small>{{ $site['school_email'] }}</div></div>
        <div class="item"><span class="ic">🕐</span><div><small>Office Hours</small>{{ $site['school_hours'] }}</div></div>
          <div class="footer-social" style="margin-top:20px;">
              <a href="{{ $site['facebook_url'] }}" aria-label="Facebook" target="_blank" rel="noopener">FB</a>
              <a href="{{ $site['youtube_url'] }}" aria-label="YouTube" target="_blank" rel="noopener">YT</a>
              <a href="{{ $site['instagram_url'] }}" aria-label="Instagram" target="_blank" rel="noopener">IG</a>
          </div>
      </div>

      <div class="contact-form">
        <h3>Send Us a Message</h3>

        @if(session('success'))
          <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if($errors->any())
          <div class="alert alert-danger" role="alert">Please correct the highlighted fields and try again.</div>
        @endif

        <form id="contactForm" method="POST" action="{{ route('contact.store') }}" novalidate>
          @csrf
          <div class="hp-field" aria-hidden="true">
            <label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
          </div>

          <div class="form-row">
            @foreach([
              ['name',  'Full Name', 'text',  'Your full name'],
              ['email', 'Email',     'email', 'you@example.com'],
            ] as [$f, $label, $type, $ph])
              <div class="field {{ $errors->has($f) ? 'invalid' : '' }}">
                <label for="{{ $f }}">{{ $label }}</label>
                <input type="{{ $type }}" id="{{ $f }}" name="{{ $f }}" value="{{ old($f) }}" placeholder="{{ $ph }}">
                <div class="error">{{ $errors->first($f) }}</div>
              </div>
            @endforeach
          </div>

          <div class="form-row">
            @foreach([
              ['phone',   'Phone',   'tel',  '98XXXXXXXX'],
              ['subject', 'Subject', 'text', 'e.g. Admission enquiry'],
            ] as [$f, $label, $type, $ph])
              <div class="field {{ $errors->has($f) ? 'invalid' : '' }}">
                <label for="{{ $f }}">{{ $label }}</label>
                <input type="{{ $type }}" id="{{ $f }}" name="{{ $f }}" value="{{ old($f) }}" placeholder="{{ $ph }}">
                <div class="error">{{ $errors->first($f) }}</div>
              </div>
            @endforeach
          </div>

          <div class="field {{ $errors->has('message') ? 'invalid' : '' }}">
            <label for="message">Message</label>
            <textarea id="message" name="message" placeholder="Write your message here...">{{ old('message') }}</textarea>
            <div class="error">{{ $errors->first('message') }}</div>
          </div>

          <button type="submit" class="btn btn-primary">Send Message</button>
        </form>
      </div>
    </div>

    <div class="map-frame">
      <iframe src="https://www.google.com/maps?q={{ urlencode($site['map_query']) }}&output=embed" loading="lazy" title="{{ $site['school_name'] }} location map"></iframe>
    </div>
  </div>
</section>
@endsection
