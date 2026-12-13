@extends('layouts.app')

@section('title', 'UrEnergy — Bisnis & Capaian')

@section('content')
<main id="main">

<section class="page-hero">
  <div class="wrap">
    <p class="kicker" style="color:#F0A052;">Bisnis &amp; Capaian</p>
    <h1>Energi dari hulu hingga sampai ke Anda.</h1>
    <p>Pelajari tiga jalur bisnis UrEnergy serta angka capaian yang menggambarkan skala layanan energi kami.</p>
  </div>
</section>

<section class="lines" id="lini-bisnis">
  <div class="wrap">
    <div class="lines-head">
      <p class="kicker">Bisnis</p>
      <h2>Tiga jalur, satu tujuan: energi yang sampai ke Anda.</h2>
    </div>
    <div class="lines-grid">
      <div class="line-item">
        <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 2v6M8 8h8l2 4v10H6V12l2-4Z"/><path d="M6 16h12"/></svg>
        <h3>Hulu</h3>
        <p>Eksplorasi dan produksi minyak serta gas bumi di darat dan lepas pantai, dari Sumatra hingga Papua, dengan standar keselamatan kelas dunia.</p>
      </div>
      <div class="line-item">
        <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 8h16v11a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V8Z"/><path d="M4 8 8 3h8l4 5"/><path d="M9 13h6M9 17h6"/></svg>
        <h3>Hilir</h3>
        <p>Pengolahan di kilang, distribusi bahan bakar, gas rumah tangga, dan pelumas — menjangkau lebih dari 7.000 titik layanan di seluruh Indonesia.</p>
      </div>
      <div class="line-item">
        <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M2 12h3M19 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1"/></svg>
        <h3>Energi Baru &amp; Terbarukan</h3>
        <p>Panas bumi, surya, dan bahan bakar nabati — membangun portofolio energi bersih yang tumbuh setiap tahun menuju target netral karbon.</p>
      </div>
    </div>
  </div>

  <section id="capaian">
    <div class="wrap">
      <p class="kicker">Capaian</p>
      <h2 style="font-size:clamp(26px,3.4vw,38px);color:var(--heading);margin-bottom:36px;">Angka yang bergerak setiap hari.</h2>
    </div>
    <div class="wrap stats">
      <div class="wrap" style="display:contents;">
        <div class="stat"><div class="num">7.400<span>+</span></div><div class="lbl">Titik distribusi di seluruh Indonesia</div></div>
        <div class="stat"><div class="num">120<span>rb</span></div><div class="lbl">Pekerja dan mitra kerja</div></div>
        <div class="stat"><div class="num">4.8<span>GW</span></div><div class="lbl">Kapasitas panas bumi terpasang</div></div>
        <div class="stat"><div class="num">2060</div><div class="lbl">Target netral karbon nasional</div></div>
      </div>
    </div>

    <section class="cta-band">
      <div class="wrap">
        <div>
          <h2>Energi hari ini, untuk masa depan yang lebih berkelanjutan.</h2>
          <p>Kenali komitmen UrEnergy terhadap lingkungan dan generasi berikutnya.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('keberlanjutan') }}">Lihat Keberlanjutan</a>
      </div>
    </section>
  </section>
</section>
</main>
@endsection
