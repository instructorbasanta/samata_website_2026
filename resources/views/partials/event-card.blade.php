<div class="card">
  <div class="card-media">
    @if($event->feature_image)
      <img src="{{ asset('storage/'.$event->feature_image) }}" alt="{{ $event->title }}" loading="lazy">
    @else 📅 @endif
  </div>
  <div class="card-body">
    <span class="card-meta">{{ optional($event->eventType)->title }} · {{ $event->date_range }}</span>
    <h3>{{ $event->title }}</h3>
    <p>{{ $event->short_description }}</p>
    <p style="font-size:.85rem; color:var(--ink-soft); margin-bottom:0;">🕐 {{ $event->time_range }} &nbsp; 📍 {{ $event->location }}</p>
    <div class="card-actions">
      <a href="{{ route('events.show', $event->slug) }}" class="btn btn-navy btn-sm">View Details</a>
    </div>
  </div>
</div>
