<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'UrEnergy')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/styles.css') }}">
<script>
  try {
    var t = localStorage.getItem('urenergy-theme');
    if (!t && window.matchMedia('(prefers-color-scheme: dark)').matches) t = 'dark';
    document.documentElement.setAttribute('data-theme', t || 'light');
  } catch (e) {}
</script>
</head>
<body>
@hasSection('minimal')
  @include('partials.nav-simple')
@else
  <a class="skip-link" href="#main">Lewati ke konten utama</a>
  @include('partials.nav')
@endif

@yield('content')

@sectionMissing('minimal')
  @include('partials.footer')
@endif

<script src="{{ asset('js/site.js') }}"></script>
@stack('scripts')
</body>
</html>
