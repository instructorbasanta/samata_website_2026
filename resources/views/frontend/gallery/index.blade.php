@extends('layouts.app')

@section('title', 'Gallery')

@section('content')
@include('partials.page-hero', ['title' => 'Gallery', 'crumbs' => [['Gallery']]])

<section class="section">
  <div class="container" data-tabs>
    <div class="tabbar">
      <button type="button" class="tab-btn active" data-tab="photos">Photo Gallery</button>
      <button type="button" class="tab-btn" data-tab="videos">Video Gallery</button>
    </div>

    {{-- Photos --}}
    <div id="photos" class="tab-panel active">
      <div class="filter-bar" id="photoFilterBar">
        <button type="button" class="filter-btn active" data-cat="all">All</button>
        @foreach($types as $type)
          <button type="button" class="filter-btn" data-cat="{{ $type->slug }}">{{ $type->title }}</button>
        @endforeach
      </div>

      <div class="grid grid-4" id="photoGrid">
        @forelse($photos as $photo)
          <div class="photo-tile"
               tabindex="0" role="button"
               data-cat="{{ optional($photo->galleryType)->slug }}"
               data-category="{{ optional($photo->galleryType)->title }}"
               data-full="{{ $photo->image_url }}"
               data-caption="{{ $photo->title }}">
            <img src="{{ $photo->display_thumb_url }}" alt="{{ $photo->title }}" loading="lazy">
            <div class="cap">{{ optional($photo->galleryType)->title }} — {{ $photo->title }}</div>
          </div>
        @empty
          <p>No photos yet.</p>
        @endforelse
      </div>
    </div>

    {{-- Videos --}}
    <div id="videos" class="tab-panel">
      <div class="grid grid-3">
        @forelse($videos as $video)
          <div class="card video-card">
            <div class="card-media" style="cursor:pointer;" data-vid="{{ $video->youtube_id }}" data-title="{{ $video->title }}">
              @if($video->display_image_url)
                <img src="{{ $video->display_image_url }}" alt="{{ $video->title }}" loading="lazy">
              @endif
              <div class="play-btn">▶</div>
            </div>
            <div class="card-body">
              <h3>{{ $video->title }}</h3>
              <p>{{ $video->short_description }}</p>
              <div class="card-actions">
                <button type="button" class="btn btn-navy btn-sm" data-vid="{{ $video->youtube_id }}" data-title="{{ $video->title }}">Watch Video</button>
              </div>
            </div>
          </div>
        @empty
          <p>No videos yet.</p>
        @endforelse
      </div>
    </div>
  </div>
</section>

{{-- Lightbox --}}
<div class="modal-overlay" id="lightboxOverlay">
  <div class="modal-box lightbox-box">
    <button type="button" class="modal-close" data-close aria-label="Close">✕</button>
    <div class="lightbox-media"><img id="lightboxImg" src="" alt=""></div>
    <p class="lightbox-cap"><strong id="lightboxCategory"></strong> — <span id="lightboxCaption"></span></p>
    <div class="lightbox-nav">
      <button type="button" id="lightboxPrev">← Previous</button>
      <button type="button" id="lightboxNext">Next →</button>
    </div>
  </div>
</div>

{{-- Video modal --}}
<div class="modal-overlay" id="videoOverlay">
  <div class="modal-box video-modal">
    <button type="button" class="modal-close" data-close aria-label="Close">✕</button>
    <h3 id="videoTitle"></h3>
    <iframe id="videoFrame" src="" title="YouTube video player" allow="autoplay; encrypted-media" allowfullscreen></iframe>
  </div>
</div>
@endsection
