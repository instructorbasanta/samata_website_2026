@extends('layouts.app')

@section('title', 'About Us')

@section('content')
@include('partials.page-hero', ['title' => 'About '.$site['school_name'], 'crumbs' => [['About']]])

<section class="section">
  <div class="container" data-tabs>
    <div class="tabbar">
      <button type="button" class="tab-btn active" data-tab="about-school">About School</button>
      <button type="button" class="tab-btn" data-tab="academic-team">Academic Team</button>
      <button type="button" class="tab-btn" data-tab="non-academic-team">Non-Academic Team</button>
      <button type="button" class="tab-btn" data-tab="principal">From Principal</button>
      <button type="button" class="tab-btn" data-tab="committee">Management Committee</button>
    </div>

    {{-- About School --}}
    <div id="about-school" class="tab-panel active">
      <div class="welcome-grid">
        <div class="welcome-visual">🏫</div>
        <div>
          <h2>Our Story</h2>
          <p>{{ $site['about_intro'] }}</p>
          <p>{{ $site['about_history'] }}</p>
        </div>
      </div>
      <div class="grid grid-3 mt-lg">
        <div class="card"><div class="card-body"><h3>Vision</h3><p>{{ $site['about_vision'] }}</p></div></div>
        <div class="card"><div class="card-body"><h3>Mission</h3><p>{{ $site['about_mission'] }}</p></div></div>
        <div class="card"><div class="card-body">
          <h3>Facilities</h3>
          <ul class="chip-list">
            @foreach(array_filter(array_map('trim', preg_split('/\R/', $site['about_facilities']))) as $item)
              <li>{{ $item }}</li>
            @endforeach
          </ul>
        </div></div>
      </div>
      <div class="mt-lg">
        <h3>Our Core Values</h3>
        <ul class="chip-list">
          @foreach(array_filter(array_map('trim', preg_split('/\R/', $site['about_values']))) as $item)
            <li>{{ $item }}</li>
          @endforeach
        </ul>
      </div>
    </div>

    {{-- Academic Team --}}
    <div id="academic-team" class="tab-panel">
      <div class="section-head"><h2>Academic Team</h2><p>Meet the educators guiding our students every day.</p></div>
      <div class="grid grid-4">
        @forelse($academic as $member)
          @include('partials.team-card', ['member' => $member, 'showQualification' => true])
        @empty <p>No members added yet.</p> @endforelse
      </div>
    </div>

    {{-- Non-Academic Team --}}
    <div id="non-academic-team" class="tab-panel">
      <div class="section-head"><h2>Non-Academic Team</h2><p>The dedicated staff who keep our school running smoothly.</p></div>
      <div class="grid grid-4">
        @forelse($nonAcademic as $member)
          @include('partials.team-card', ['member' => $member])
        @empty <p>No members added yet.</p> @endforelse
      </div>
    </div>

    {{-- Principal --}}
    <div id="principal" class="tab-panel">
      <div class="section-head"><h2>From the Principal</h2></div>
      @if($principal)
        <div class="person-block">
          <div class="person-photo">
            @if($principal->feature_image)
              <img src="{{ asset('storage/'.$principal->feature_image) }}" alt="{{ $principal->name }}">
            @else 🎓 @endif
          </div>
          <div>
            <h3 class="person-name">{{ $principal->name }}</h3>
            <div class="person-role">{{ $principal->designation }}</div>
            <div class="person-msg prose">{!! nl2br(e($principal->description ?: $principal->short_description)) !!}</div>
          </div>
        </div>
      @else
        <p>Principal's message will be published soon.</p>
      @endif
    </div>

    {{-- Committee --}}
    <div id="committee" class="tab-panel">
      <div class="section-head"><h2>School Management Committee</h2><p>Guiding the school's policies and long-term direction.</p></div>
      <div class="grid grid-4">
        @forelse($committee as $member)
          @include('partials.team-card', ['member' => $member])
        @empty <p>No members added yet.</p> @endforelse
      </div>
    </div>
  </div>
</section>
@endsection
