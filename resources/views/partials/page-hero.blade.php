{{-- Usage: @include('partials.page-hero', ['title' => 'Courses', 'crumbs' => [['Courses']]]) --}}
<section class="page-hero">
  <div class="container">
    <h1>{{ $title }}</h1>
    <div class="breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      @foreach(($crumbs ?? []) as $crumb)
        / @if(!empty($crumb[1]))<a href="{{ $crumb[1] }}">{{ $crumb[0] }}</a>@else{{ $crumb[0] }}@endif
      @endforeach
    </div>
  </div>
</section>
