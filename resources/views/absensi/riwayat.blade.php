@extends('layouts.app')
@section('title', 'Riwayat')

@section('content')

<div class="card">
  <h2>Riwayat Presensi</h2>
  <div class="sub">Riwayat Kehadiran Kamu</div>

  @if($riwayat->isEmpty())
    <div class="empty-state">Belum ada riwayat presensi.</div>
  @else
    <div class="table-scroll" style="margin-top:14px;">
      <table class="data-table">
        <thead>
          <tr><th class="col-fit">Tanggal</th><th class="col-fit">Masuk</th><th class="col-fit">Pulang</th><th class="col-fit">Lokasi</th><th>Unit</th><th class="col-fit">Status</th><th class="col-fit"></th></tr>
        </thead>
        <tbody>
          @foreach($riwayat as $r)
            <tr>
              <td class="mono" style="white-space:nowrap;">{{ $r->tanggal->format('d-m-Y') }}</td>
              <td class="mono">{{ $r->jam_masuk ? \Carbon\Carbon::parse($r->jam_masuk)->format('H:i') : '—' }}</td>
              <td class="mono">{{ $r->jam_pulang ? \Carbon\Carbon::parse($r->jam_pulang)->format('H:i') : '—' }}</td>
              <td><span class="badge badge-{{ strtolower($r->lokasi_kerja) }}">{{ $r->lokasi_kerja }}</span></td>
              <td style="font-size:11px; color:var(--ink-soft);">{{ $r->unit_kerja ?? '—' }}</td>
              <td>@if($r->status)<span class="badge badge-{{ $r->status }}">{{ $r->status }}</span>@endif</td>
              {{-- link buat liat detail (foto + lokasi) punya sendiri --}}
              <td class="col-fit"><a href="{{ route('absensi.riwayat.detail', $r) }}" style="font-size:12px; color:var(--navy); font-weight:600;">Lihat →</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div style="margin-top:14px;">{{ $riwayat->links() }}</div>
  @endif
</div>

@endsection
