<div class="card">
  <div class="card-media">
    @if($course->feature_image)
      <img src="{{ asset('storage/'.$course->feature_image) }}" alt="{{ $course->title }}" loading="lazy">
    @else 📘 @endif
  </div>
  <div class="card-body">
    <span class="card-meta">{{ optional($course->courseLevel)->title }}</span>
    <h3>{{ $course->title }}</h3>
    <p>{{ $course->short_description }}</p>
    <div class="card-actions">
      <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-navy btn-sm">Learn More</a>
    </div>
  </div>
</div>
