@extends('layouts.app')
@section('title', 'Verifikasi email')
@section('content')
<div class="card narrow">
  <h1>Cek email Anda</h1>
  <p>Kami mengirim tautan verifikasi ke <b>{{ auth()->user()->email }}</b>. Klik tautan itu untuk membuka dashboard.</p>
  <form method="POST" action="{{ route('verification.send') }}">@csrf<button class="btn">Kirim ulang tautan</button></form>
</div>
@endsection
