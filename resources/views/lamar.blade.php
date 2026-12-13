@extends('layouts.app')

@section('title', 'Lamar — ' . $lowongan->judul)
@section('minimal', '1')

@section('content')
<main class="lamar-page">
  <div class="wrap">
    <a class="lamar-back" href="{{ route('keberlanjutan') }}#lowongan">← Semua lowongan</a>

    <div class="lamar-layout">

      <div class="lamar-card lamar-detail">
        <p class="kicker">{{ $lowongan->divisi }}</p>
        <h2>{{ $lowongan->judul }}</h2>
        <p class="lamar-sub">{{ $lowongan->lokasi }}</p>

        <h3>Deskripsi Pekerjaan</h3>
        <p class="lamar-text">{{ $lowongan->deskripsi }}</p>

        <h3>Persyaratan</h3>
        @if (count($lowongan->daftar_syarat))
          <ul class="syarat">
            @foreach ($lowongan->daftar_syarat as $s)
              <li>{{ $s }}</li>
            @endforeach
          </ul>
        @else
          <p class="lamar-text">Belum ada persyaratan khusus.</p>
        @endif
      </div>

      <div class="lamar-card lamar-form">
        <h3>Form Lamaran</h3>

        @if (session('sukses'))
          <div class="lamar-ok">{{ session('sukses') }}</div>
        @endif

        <form method="post" action="{{ route('lamar.store', $lowongan) }}">
          @csrf
          <input class="form-control mb-3 @error('nama') is-invalid @enderror" type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama lengkap" required>
          @error('nama') <div class="invalid-feedback d-block mb-3">{{ $message }}</div> @enderror

          <input class="form-control mb-3 @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
          @error('email') <div class="invalid-feedback d-block mb-3">{{ $message }}</div> @enderror

          <input class="form-control mb-3 @error('link_cv') is-invalid @enderror" type="text" name="link_cv" value="{{ old('link_cv') }}" placeholder="Link CV (Google Drive)">
          @error('link_cv') <div class="invalid-feedback d-block mb-3">{{ $message }}</div> @enderror

          <div class="lamar-actions">
            <button class="btn btn-primary" type="submit">Kirim Lamaran</button>
          </div>
        </form>
      </div>

    </div>
  </div>
</main>
@endsection
