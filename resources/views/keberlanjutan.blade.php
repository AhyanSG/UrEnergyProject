@extends('layouts.app')

@section('title', 'UrEnergy — Keberlanjutan & Karier')

@section('content')
<main id="main">

<section class="page-hero">
  <div class="wrap">
    <p class="kicker" style="color:#F0A052;">Keberlanjutan &amp; Karier</p>
    <h1>Membangun energi yang bertanggung jawab.</h1>
    <p>Komitmen lingkungan, pengembangan generasi muda, dan kesempatan berkarier bersama UrEnergy.</p>
  </div>
</section>

<section class="sustain" id="keberlanjutan">
  <div class="wrap">
    <div>
      <p class="kicker" style="color:#C9EAD2;">Keberlanjutan</p>
      <h2>Energi hari ini tidak boleh mengorbankan hari esok.</h2>
      <p>Kami menanam kembali apa yang kami ambil dari bumi — melalui rehabilitasi lahan, efisiensi emisi di setiap kilang, dan investasi jangka panjang pada energi bersih.</p>
    </div>
    <div class="sustain-list">
      <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg> Penurunan emisi karbon operasional setiap tahun</div>
      <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg> Rehabilitasi lahan bekas tambang dan eksplorasi</div>
      <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg> Beasiswa dan pelatihan vokasi energi untuk generasi muda</div>
      <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg> Kemitraan riset energi terbarukan dengan kampus di Indonesia</div>
    </div>
  </div>

  <section class="cta-band" id="karier">
    <div class="wrap">
      <div>
        <h2>Bangun kariermu di jantung energi Indonesia.</h2>
        <p>Dari insinyur lapangan hingga peneliti energi bersih — UrEnergy membuka jalan bagi generasi yang ingin ambil bagian.</p>
      </div>
      <a class="btn btn-primary" href="#lowongan">Lihat Lowongan</a>
    </div>
  </section>

  <section class="lowongan-list" id="lowongan">
    <div class="lowongan-grid">
      @foreach ($lowongan as $r)
        @php $buka = $r->isBuka(); @endphp
        <a class="lowongan-card {{ $buka ? '' : 'is-full' }}"
           @if ($buka) href="{{ route('lamar.show', $r) }}" @else aria-disabled="true" tabindex="-1" @endif>

          <span class="lowongan-divisi">{{ $r->divisi }}</span>
          <h3>{{ $r->judul }}</h3>

          <p class="lowongan-lokasi">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
            {{ $r->lokasi }}
          </p>

          <div class="lowongan-foot">
            <span class="lowongan-status {{ $buka ? 'buka' : 'penuh' }}">
              {{ $buka ? 'Dibuka' : 'Kuota Penuh' }}
            </span>
            @if ($buka)
              <span class="lowongan-arrow">Lihat detail →</span>
            @endif
          </div>
        </a>
      @endforeach
    </div>
  </section>
</section>

</main>
@endsection
