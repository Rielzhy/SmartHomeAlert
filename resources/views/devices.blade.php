@extends('layouts.app')
@section('title', 'Alat')
@section('content')
<h1>Alat sensor</h1>

@if (session('token'))
  <div class="flash">
    <b>Token alat (hanya ditampilkan sekali):</b><br><code>{{ session('token') }}</code><br>
    Salin ke <code>DEVICE_TOKEN</code> di kode ESP.
  </div>
@endif

@foreach ($devices as $device)
  <div class="card">
    <form method="POST" action="{{ route('devices.update', $device->id) }}">
      @csrf @method('PUT')
      <div class="grid">
        <label>Nama alat<input name="name" value="{{ $device->name }}" required maxlength="100"></label>
        <label>Lokasi<input name="location" value="{{ $device->location }}" required maxlength="100"></label>
        <label>Batas suhu (°C)<input type="number" step="0.1" min="20" max="100" name="temp_threshold" value="{{ $device->temp_threshold }}" required></label>
        <label>Batas jarak (cm)<input type="number" step="1" min="2" max="400" name="distance_threshold" value="{{ $device->distance_threshold }}" required></label>
      </div>
      <label class="check"><input type="checkbox" name="motion_armed" value="1" @checked($device->motion_armed)> Aktifkan deteksi gerakan (saat rumah kosong)</label>
      <button class="btn">Simpan</button>
    </form>
    <div class="row" style="margin-top:10px">
      <form method="POST" action="{{ route('devices.token', $device->id) }}" onsubmit="return confirm('Token lama akan berhenti berfungsi. Lanjutkan?')">@csrf<button class="btn alt">Buat token baru</button></form>
      <form method="POST" action="{{ route('devices.destroy', $device->id) }}" onsubmit="return confirm('Hapus alat beserta seluruh datanya?')">@csrf @method('DELETE')<button class="btn alt">Hapus</button></form>
    </div>
  </div>
@endforeach

<div class="card">
  <h2>Tambah alat</h2>
  <form method="POST" action="{{ route('devices.store') }}">
    @csrf
    <div class="grid">
      <label>Nama alat<input name="name" required maxlength="100" placeholder="ESP32 Dapur"></label>
      <label>Lokasi<input name="location" required maxlength="100" placeholder="Dapur"></label>
      <label>Batas suhu (°C)<input type="number" step="0.1" min="20" max="100" name="temp_threshold" value="45" required></label>
      <label>Batas jarak (cm)<input type="number" step="1" min="2" max="400" name="distance_threshold" value="50" required></label>
    </div>
    <button class="btn">Tambah</button>
  </form>
</div>

<div class="card">
  <h2>Notifikasi ke ponsel lewat Telegram</h2>
  <p class="mute">Kirim pesan apa saja ke bot Telegram proyek ini, lalu isi Chat ID Anda. Kosongkan untuk mematikan.</p>
  <form method="POST" action="{{ route('telegram.update') }}">
    @csrf @method('PUT')
    <label>Chat ID<input name="telegram_chat_id" inputmode="numeric" value="{{ auth()->user()->telegram_chat_id }}"></label>
    <button class="btn">Simpan</button>
  </form>
</div>
@endsection
