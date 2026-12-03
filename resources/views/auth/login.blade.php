@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="card narrow">
  <h1>Masuk</h1>
  <form method="POST" action="{{ route('login') }}">
    @csrf
    <label>Email<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label>
    <label>Kata sandi<input type="password" name="password" required autocomplete="current-password"></label>
    <label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
    <button class="btn">Masuk</button>
  </form>
  <p class="mute">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
</div>
@endsection
