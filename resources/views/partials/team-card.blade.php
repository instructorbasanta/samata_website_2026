{{-- Usage: @include('partials.team-card', ['member' => $m, 'showQualification' => true]) --}}
<div class="card team-card">
  <div class="avatar">
    @if($member->feature_image)
      <img src="{{ asset('storage/'.$member->feature_image) }}" alt="{{ $member->name }}" loading="lazy">
    @else
      {{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}
    @endif
  </div>
  <h4>{{ $member->name }}</h4>
  <div class="role">{{ $member->designation }}</div>
  <div class="dept">
    {{ $member->short_description }}
    @if(!empty($showQualification) && $member->academic_qualification)
      {{ $member->short_description ? ' · ' : '' }}{{ $member->academic_qualification }}
    @endif
  </div>
</div>
