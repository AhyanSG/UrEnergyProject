@extends('layouts.app')

@section('title', 'UrEnergy — Beranda')

@section('content')
<main id="main">
<header class="hero" id="top">
  <div class="wrap">
    <div>
      <span class="eyebrow-tag">Energi Nasional, Untuk Semua</span>
      <h1>Menyalakan <em>gerak Indonesia</em>, dari hulu sampai ke rumah Anda.</h1>
      <p class="lede">UrEnergy mengelola energi negeri — minyak, gas, dan energi baru terbarukan — agar rumah menyala, pabrik bergerak, dan masa depan tetap terang.</p>
      <div class="hero-ctas">
        <a class="btn btn-primary" href="{{ route('bisnis') }}">Jelajahi Bisnis</a>
        <a class="btn btn-ghost" href="{{ route('keberlanjutan') }}">Komitmen Keberlanjutan</a>
      </div>
    </div>
    <div class="hero-fig" aria-hidden="true">
      <svg viewBox="0 0 480 380" width="100%">
        <circle class="flow-node n1" cx="70" cy="70" r="26" fill="none" stroke="#E8871E" stroke-width="2.5"/>
        <path class="flow-node n1" d="M70 52v-10M70 98v-10M52 70h-10M98 70h-10M56 56l-7-7M84 56l7-7M56 84l-7 7M84 84l7 7" stroke="#E8871E" stroke-width="2" stroke-linecap="round"/>
        <g class="flow-node n2" transform="translate(55,190)">
          <line x1="15" y1="60" x2="15" y2="10" stroke="#9FD8B3" stroke-width="3"/>
          <line x1="15" y1="14" x2="-8" y2="26" stroke="#9FD8B3" stroke-width="3" stroke-linecap="round"/>
          <line x1="15" y1="14" x2="34" y2="30" stroke="#9FD8B3" stroke-width="3" stroke-linecap="round"/>
          <line x1="15" y1="14" x2="10" y2="40" stroke="#9FD8B3" stroke-width="3" stroke-linecap="round"/>
        </g>
        <g class="flow-node n1" transform="translate(48,300)">
          <rect x="0" y="14" width="46" height="22" rx="2" fill="none" stroke="#C9D3DC" stroke-width="2.5"/>
          <line x1="23" y1="14" x2="23" y2="0" stroke="#C9D3DC" stroke-width="2.5"/>
        </g>
        <path class="flow-line d1" d="M96 70C170 70 170 190 240 190" fill="none" stroke="#E8871E" stroke-width="2" opacity="0.75"/>
        <path class="flow-line d2" d="M85 210C170 220 170 200 240 200" fill="none" stroke="#9FD8B3" stroke-width="2" opacity="0.75"/>
        <path class="flow-line d3" d="M94 314C170 300 170 210 240 205" fill="none" stroke="#C9D3DC" stroke-width="2" opacity="0.6"/>
        <circle class="flow-node n3" cx="248" cy="198" r="14" fill="#16324C" stroke="#E8871E" stroke-width="2"/>
        <path class="flow-line d3" d="M262 198C320 198 320 130 380 130" fill="none" stroke="#E8871E" stroke-width="2"/>
        <path class="flow-line d3" d="M262 198C320 198 320 260 380 260" fill="none" stroke="#E8871E" stroke-width="2"/>
        <g class="flow-node n4" transform="translate(374,104)">
          <rect x="0" y="14" width="16" height="40" fill="none" stroke="#FFFFFF" stroke-width="2"/>
          <rect x="20" y="0" width="16" height="54" fill="none" stroke="#FFFFFF" stroke-width="2"/>
          <rect x="40" y="24" width="16" height="30" fill="none" stroke="#FFFFFF" stroke-width="2"/>
        </g>
        <g class="flow-node n4" transform="translate(378,240)">
          <circle cx="12" cy="12" r="12" fill="none" stroke="#FFFFFF" stroke-width="2"/>
          <path d="M12 6v6l4 4" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
        </g>
      </svg>
    </div>
  </div>
  <div class="strip">
    <div class="wrap">
      <div class="strip-item"><b>34</b>&nbsp;provinsi terlayani</div>
      <div class="strip-item"><b>1.2 juta</b>&nbsp;barel setara minyak / hari</div>
      <div class="strip-item"><b>18%</b>&nbsp;porsi energi baru terbarukan</div>
      <div class="strip-item"><b>Sejak 1957</b>&nbsp;melayani negeri</div>
    </div>
  </div>
</header>

<section class="about" id="tentang">
  <div class="wrap">
    <div>
      <p class="kicker">Tentang UrEnergy</p>
      <h2>Satu perusahaan, seluruh rantai energi bangsa.</h2>
    </div>
    <div class="about-copy">
      <p>UrEnergy hadir di setiap titik perjalanan energi: mengangkat minyak dan gas dari perut bumi, mengolahnya di kilang, mendistribusikannya ke seluruh penjuru negeri, dan kini membangun sumber energi baru yang lebih bersih untuk generasi berikutnya.</p>
      <p>Sebagai perusahaan energi nasional, tanggung jawab kami bukan hanya pada laba, tetapi pada nyala lampu di rumah warga, roda pabrik yang terus berputar, dan udara yang tetap layak diwariskan.</p>
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="wrap">
    <div>
      <h2>Kenali lebih dekat perjalanan energi UrEnergy.</h2>
      <p>Lihat bisnis, capaian, dan kontribusi kami untuk masa depan energi Indonesia.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('bisnis') }}">Lihat Bisnis</a>
  </div>
</section>
</main>
@endsection

@push('scripts')
<script src="{{ asset('js/Logo3D.js') }}" defer></script>
@endpush
