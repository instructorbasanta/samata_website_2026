@extends('layouts.app')

@section('title', $course->title)
@section('meta_description', $course->short_description)

@section('content')
@include('partials.page-hero', [
  'title'  => $course->title,
  'crumbs' => [['Courses', route('courses.index')], [$course->title]],
])

<section class="section">
  <div class="container welcome-grid">
    <div class="welcome-visual">
      @if($course->feature_image)
        <img src="{{ asset('storage/'.$course->feature_image) }}" alt="{{ $course->title }}" style="width:100%;height:100%;object-fit:cover;">
      @else 📘 @endif
    </div>
    <div>
      <span class="card-meta">{{ optional($course->courseLevel)->title }}</span>
      <h2>{{ $course->title }}</h2>
      <p><strong>{{ $course->short_description }}</strong></p>
      <div class="prose">{!! nl2br(e($course->description)) !!}</div>
      <a href="{{ route('contact') }}" class="btn btn-primary">Apply / Enquire Now</a>
      <a href="{{ route('courses.index') }}" class="btn btn-navy">All Courses</a>
    </div>
  </div>
</section>
@endsection
