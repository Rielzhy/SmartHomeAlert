<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title') - Smart Home Alert</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header>
  <div class="wrap">
    <a class="brand" href="{{ route('home') }}">Smart Home Alert</a>
    <nav>
      @auth
        @if (auth()->user()->hasVerifiedEmail())
          <a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>Beranda</a>
          <a href="{{ route('history') }}" @if (request()->routeIs('history')) aria-current="page" @endif>Riwayat</a>
          <a href="{{ route('devices.index') }}" @if (request()->routeIs('devices.*')) aria-current="page" @endif>Alat</a>
        @endif
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn alt">Keluar</button></form>
      @else
        <a href="{{ route('login') }}">Masuk</a>
        <a href="{{ route('register') }}">Daftar</a>
      @endauth
    </nav>
  </div>
</header>
<main class="wrap">
  @if (session('status'))<div class="flash" role="status">{{ session('status') }}</div>@endif
  @if ($errors->any())<div class="errors" role="alert">{{ $errors->first() }}</div>@endif
  @yield('content')
</main>
@stack('scripts')
</body>
</html>
