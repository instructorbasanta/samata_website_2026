@extends('layouts.app')

@section('title', 'Courses')

@section('content')
@include('partials.page-hero', ['title' => 'Our Academic Programs', 'crumbs' => [['Courses']]])

<section class="section">
  <div class="container">
    <div class="section-head"><h2>Programs Offered</h2><p>From Early Childhood Development to +2 level, open a program to learn more.</p></div>

    @forelse($levels as $level)
      <h3 style="margin:28px 0 16px;">{{ $level->title }}</h3>
      <div class="grid grid-3">
        @foreach($level->courses as $course)
          @include('partials.course-card', ['course' => $course->setRelation('courseLevel', $level)])
        @endforeach
      </div>
    @empty
      <p>Programs will be listed here soon.</p>
    @endforelse
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="cta-banner">
      <h2>Have Questions About Admission?</h2>
      <p>Our admission team is happy to guide you through eligibility, fees and the enrolment process.</p>
      <div class="cta-actions">
        <a href="{{ route('contact') }}" class="btn" style="background:#fff; color:var(--red);">Apply / Enquire Now</a>
      </div>
    </div>
  </div>
</section>
@endsection
