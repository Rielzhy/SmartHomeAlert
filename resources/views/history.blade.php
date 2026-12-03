@extends('layouts.app')
@section('title', 'Riwayat')
@section('content')
<h1>Riwayat kejadian</h1>
<div class="card scroll">
  <table>
    <thead><tr><th>Waktu</th><th>Kejadian</th><th>Lokasi</th><th>Keterangan</th><th>Status</th></tr></thead>
    <tbody>
    @forelse ($alerts as $alert)
      <tr>
        <td>{{ $alert->created_at->timezone(config('app.display_timezone'))->format('d/m/Y H:i') }}</td>
        <td>{{ $alert->title() }}</td>
        <td>{{ $alert->device->location }}</td>
        <td>{{ $alert->detail() }}</td>
        <td>{{ $alert->statusLabel() }}</td>
      </tr>
    @empty
      <tr><td colspan="5">Belum ada kejadian.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
<div class="row">
  @if ($alerts->previousPageUrl())<a class="btn alt" href="{{ $alerts->previousPageUrl() }}">Lebih baru</a>@endif
  @if ($alerts->nextPageUrl())<a class="btn alt" href="{{ $alerts->nextPageUrl() }}">Lebih lama</a>@endif
</div>
@endsection
