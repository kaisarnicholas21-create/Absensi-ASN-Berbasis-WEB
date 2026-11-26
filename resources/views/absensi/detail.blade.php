@extends('layouts.app')
@section('title', 'Detail Absensi')

@section('content')

<div class="card">
  <h2>{{ $absensi->user->name }}</h2>
  <div class="sub">{{ $absensi->tanggal->translatedFormat('l, d F Y') }}</div>
  <div style="margin-top:8px; display:flex; gap:6px; flex-wrap:wrap;">
    <span class="badge badge-{{ strtolower($absensi->lokasi_kerja) }}">{{ $absensi->lokasi_kerja }}</span>
    @if($absensi->unit_kerja)
      <span class="badge" style="background:#f1ede0; color:#5b6472;">{{ $absensi->unit_kerja }}</span>
    @endif
  </div>
</div>

<div class="card">
  <h2>Presensi Masuk</h2>
  @if($absensi->foto_masuk)
    <img src="{{ Storage::url($absensi->foto_masuk) }}" style="width:100%; border-radius:8px; margin-bottom:10px;">
  @endif
  <div class="sub">Jam: {{ $absensi->jam_masuk ? \Carbon\Carbon::parse($absensi->jam_masuk)->format('H:i:s') : '—' }}</div>
  @if($absensi->link_maps_masuk)
    <a href="{{ $absensi->link_maps_masuk }}" target="_blank" class="btn btn-outline">📍 Lihat Lokasi di Maps</a>
  @endif
</div>

@if($absensi->foto_pulang)
<div class="card">
  <h2>Presensi Pulang</h2>
  <img src="{{ Storage::url($absensi->foto_pulang) }}" style="width:100%; border-radius:8px; margin-bottom:10px;">
  <div class="sub">Jam: {{ \Carbon\Carbon::parse($absensi->jam_pulang)->format('H:i:s') }}</div>
  @if($absensi->link_maps_pulang)
    <a href="{{ $absensi->link_maps_pulang }}" target="_blank" class="btn btn-outline">📍 Lihat Lokasi di Maps</a>
  @endif
</div>
@endif

{{-- halaman ini sekarang dibuka dari 2 tempat: admin sama ASN sendiri,
     jadi tombol "kembali"-nya disesuaikan biar ASN gak nyasar ke
     halaman admin yang emang gak bisa dia akses --}}
@if(Auth::user()->isAdmin())
  <a href="{{ route('absensi.dashboard') }}" class="btn btn-outline">← Kembali ke Dashboard</a>
@else
  <a href="{{ route('absensi.riwayat') }}" class="btn btn-outline">← Kembali ke Riwayat</a>
@endif

@endsection
