<div class="topbar">
  <div class="container">
    <div class="topbar-info">
      @if($site['school_phone'])<span>☎ {{ $site['school_phone'] }}</span>@endif
      @if($site['school_email'])<span>✉ {{ $site['school_email'] }}</span>@endif
      <span>📍 {{ $site['school_address'] }}</span>
    </div>
      <div class="topbar-social">
          @include('partials.social-icons')
      </div>
  </div>
</div>
