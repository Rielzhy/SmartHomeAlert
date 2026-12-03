@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<div class="row" style="justify-content:space-between;margin-bottom:12px">
  <h1 style="margin:0">Beranda</h1>
  <button class="btn alt" id="enable" type="button">Aktifkan suara &amp; notifikasi</button>
</div>
<div id="status" class="warn" role="status">Memuat data…</div>
<div id="alerts" aria-live="assertive"></div>
<div id="devices" class="grid"></div>
@endsection
@push('scripts')
<script src="{{ asset('js/dashboard.js') }}" data-url="{{ route('dashboard.data') }}"
  data-resolve="{{ url('/peringatan') }}" data-devices="{{ route('devices.index') }}"></script>
@endpush
