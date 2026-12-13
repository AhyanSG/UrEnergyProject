<nav class="nav navbar navbar-expand-lg">
  <div class="wrap">
    <a class="brand" href="{{ route('beranda') }}" aria-label="UrEnergy beranda">
      <svg viewBox="0 0 24 24" fill="none"><path d="M12 2 5 13h5.2L10 22l8-13h-5.4L12 2Z" fill="#E8871E"/></svg>
      UrEnergy
    </a>
    <button class="nav-toggle navbar-toggler" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="navLinks" data-bs-toggle="collapse" data-bs-target="#navLinks">
      <span></span><span></span><span></span>
    </button>
    <div class="nav-links collapse navbar-collapse" id="navLinks">
      <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>
      <a href="{{ route('bisnis') }}" class="{{ request()->routeIs('bisnis') ? 'active' : '' }}">Bisnis</a>
      <a href="{{ route('keberlanjutan') }}" class="{{ request()->routeIs('keberlanjutan') ? 'active' : '' }}">Keberlanjutan</a>
    </div>
    <div class="nav-right">
      <button class="theme-toggle" id="themeToggle" aria-label="Ganti mode gelap/terang">
        <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="4.2"/><path d="M12 2.5v2.4M12 19.1v2.4M4.2 4.2l1.7 1.7M18.1 18.1l1.7 1.7M2.5 12h2.4M19.1 12h2.4M4.2 19.8l1.7-1.7M18.1 5.9l1.7-1.7"/></svg>
        <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 14.5A8.5 8.5 0 1 1 9.5 4a6.8 6.8 0 0 0 10.5 10.5Z"/></svg>
      </button>
      <a class="nav-cta" href="{{ route('keberlanjutan') }}#karier">Gabung Bersama Kami</a>
    </div>
  </div>
</nav>
