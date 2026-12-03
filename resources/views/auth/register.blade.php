@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="card narrow">
  <h1>Buat akun</h1>
  <form method="POST" action="{{ route('register') }}">
    @csrf
    <label>Nama<input name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name"></label>
    <label>Email<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label>
    <label>Kata sandi (min. 8 karakter)<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
    <label>Ulangi kata sandi<input type="password" name="password_confirmation" required autocomplete="new-password"></label>
    <button class="btn">Daftar</button>
  </form>
  <p class="mute">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
