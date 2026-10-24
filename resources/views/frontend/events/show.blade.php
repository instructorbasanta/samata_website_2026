@extends('layouts.app')

@section('title', $event->title)
@section('meta_description', $event->short_description)

@section('content')
@include('partials.page-hero', [
  'title'  => $event->title,
  'crumbs' => [['Events', route('events.index')], [$event->title]],
])

<section class="section">
  <div class="container" style="max-width:860px;">
    @if($event->feature_image)
      <img src="{{ asset('storage/'.$event->feature_image) }}" alt="{{ $event->title }}" style="width:100%;border-radius:12px;margin-bottom:20px;">
    @endif
    <span class="card-meta">{{ optional($event->eventType)->title }}</span>
    <p><strong>📅 {{ $event->date_range }} &nbsp; 🕐 {{ $event->time_range }} &nbsp; 📍 {{ $event->location }}</strong></p>
    <div class="prose">{!! nl2br(e($event->description ?: $event->short_description)) !!}</div>
    <a href="{{ route('events.index') }}" class="btn btn-navy">← Back to Events</a>
  </div>
</section>
@endsection
