@extends('layouts.app')

@section('title', 'Events')

@section('content')
@include('partials.page-hero', ['title' => 'School Events', 'crumbs' => [['Events']]])

<section class="section">
  <div class="container">
    <div class="filter-bar">
      <a href="{{ route('events.index') }}" class="filter-btn {{ $active ? '' : 'active' }}">All</a>
      @foreach($types as $type)
        <a href="{{ route('events.index', ['type' => $type->slug]) }}"
           class="filter-btn {{ $active === $type->slug ? 'active' : '' }}">{{ $type->title }}</a>
      @endforeach
    </div>

    <div class="grid grid-3">
      @forelse($events as $event)
        @include('partials.event-card', ['event' => $event])
      @empty
        <p>No events found.</p>
      @endforelse
    </div>

    @if($events->hasPages())
      <div class="pagination-wrap">{{ $events->links() }}</div>
    @endif
  </div>
</section>
@endsection
