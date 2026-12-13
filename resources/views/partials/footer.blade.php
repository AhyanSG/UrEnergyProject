<footer>
  <div class="wrap">
    <div class="foot-grid">
      <div>
        <a class="brand" href="{{ route('beranda') }}" style="color:var(--heading);margin-bottom:12px;display:flex;">
          <svg viewBox="0 0 24 24" fill="none" style="width:22px;height:22px;"><path d="M12 2 5 13h5.2L10 22l8-13h-5.4L12 2Z" fill="#E8871E"/></svg>
          UrEnergy
        </a>
        <p style="max-width:32ch;">Perusahaan energi nasional yang mengelola perjalanan energi dari hulu ke hilir, untuk seluruh Indonesia.</p>
      </div>
      <div>
        <h4>Perusahaan</h4>
        <ul>
          <li><a href="{{ route('beranda') }}">Beranda</a></li>
          <li><a href="{{ route('bisnis') }}">Bisnis</a></li>
          <li><a href="{{ route('bisnis') }}#capaian">Capaian</a></li>
        </ul>
      </div>
      <div>
        <h4>Program</h4>
        <ul>
          <li><a href="{{ route('keberlanjutan') }}">Keberlanjutan</a></li>
          <li><a href="{{ route('keberlanjutan') }}#karier">Karier</a></li>
          <li><a href="#">Riset &amp; Inovasi</a></li>
        </ul>
      </div>
      <div>
        <h4>Kontak</h4>
        <ul>
          <li><a href="#">layanan&#64;urenergy.co.id</a></li>
          <li><a href="#">Menara Energi, Jakarta</a></li>
          <li><a href="#">Layanan 24 Jam</a></li>
        </ul>
      </div>
    </div>
  </div>
<a href="{{ route('admin.login') }}" class="admin-access" aria-label="Admin login" title="Admin">Admin</a>
</footer>
