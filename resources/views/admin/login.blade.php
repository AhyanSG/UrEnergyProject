
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — UrEnergy Admin</title>
    <link rel="stylesheet" href="{{ asset('admin-assets/admin.css') }}">
</head>
<body class="auth">
    <form class="auth-card" method="POST" action="{{ route('admin.login.store') }}">
        @csrf

        <div class="brand solo">
            <span>UrEnergy<small>Panel HRD</small></span>
        </div>

        <h1>Masuk Admin</h1>

        @if(session('success'))<div class="flash ok">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="flash err">{{ $errors->first() }}</div>@endif

        <label>
            Username
            <input name="username" value="{{ old('username') }}" required autofocus>
        </label>

        <label>
            Password
            <input type="password" name="password" required>
        </label>

        <button class="btn primary" type="submit">Masuk</button>
    </form>
</body>
</html>
