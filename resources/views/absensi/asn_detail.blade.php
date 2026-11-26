@extends('layouts.app')
@section('title', 'Detail ASN — ' . $asn->name)

@section('content')

<div class="card">
  <h2>{{ $asn->name }}</h2>
  <div class="sub">{{ $asn->jabatan ?? '—' }}</div>
  <div class="sub" style="margin-top:2px;">{{ $asn->email }}@if($asn->nip) &middot; NIP {{ $asn->nip }}@endif</div>
  <div class="sub" style="margin-top:2px;">Unit Kerja: <strong>{{ $asn->unit_kerja ?? 'Belum diatur' }}</strong></div>
</div>

<div class="card">
  <h2>Rekap Sepanjang Waktu</h2>
  <div class="status-row">
    <div class="status-box"><div class="label">Total Presensi</div><div class="val mono">{{ $statAsn['total_presensi'] }}</div></div>
    <div class="status-box done"><div class="label">Hadir</div><div class="val mono">{{ $statAsn['hadir'] }}</div></div>
  </div>
  <div class="status-row">
    <div class="status-box"><div class="label">Terlambat</div><div class="val mono">{{ $statAsn['terlambat'] }}</div></div>
  </div>
  <div class="status-row">
    <div class="status-box"><div class="label">WFH</div><div class="val mono">{{ $statAsn['wfh'] }}</div></div>
    <div class="status-box"><div class="label">WFO</div><div class="val mono">{{ $statAsn['wfo'] }}</div></div>
  </div>
</div>

<div class="card">
  <h2>Riwayat Presensi</h2>

  @if($riwayat->isEmpty())
    <div class="empty-state">Belum ada riwayat presensi untuk ASN ini.</div>
  @else
    <div class="table-wrap">
      <table class="data-table tbl-scroll">
        <thead>
          <tr><th class="col-fit">Tanggal</th><th class="col-fit">Masuk</th><th class="col-fit">Pulang</th><th class="col-fit">Lokasi</th><th>Unit</th><th class="col-fit">Status</th><th class="col-fit">Peta</th><th class="col-fit"></th></tr>
        </thead>
        <tbody>
          @foreach($riwayat as $r)
            <tr>
              <td class="col-fit mono">{{ $r->tanggal->format('d-m-Y') }}</td>
              <td class="col-fit mono">{{ $r->jam_masuk ? \Carbon\Carbon::parse($r->jam_masuk)->format('H:i') : '—' }}</td>
              <td class="col-fit mono">{{ $r->jam_pulang ? \Carbon\Carbon::parse($r->jam_pulang)->format('H:i') : '—' }}</td>
              <td class="col-fit"><span class="badge badge-{{ strtolower($r->lokasi_kerja) }}">{{ $r->lokasi_kerja }}</span></td>
              <td style="font-size:11.5px; color:var(--ink-soft);">{{ $r->unit_kerja ?? '—' }}</td>
              <td class="col-fit">@if($r->status)<span class="badge badge-{{ $r->status }}">{{ $r->status }}</span>@endif</td>
              <td class="col-fit">
                @if($r->lat_masuk || $r->lat_pulang)
                  <details>
                    <summary style="cursor:pointer; font-size:12px; color:var(--navy); font-weight:600;">Lihat peta</summary>
                    <div style="margin-top:10px; display:flex; flex-direction:column; gap:12px; min-width:260px; max-width:340px;">
                      @foreach(['masuk' => 'Lokasi Masuk', 'pulang' => 'Lokasi Pulang'] as $tipe => $labelLokasi)
                        @if($r->{"lat_$tipe"} && $r->{"lng_$tipe"})
                          <div>
                            <div style="font-size:11px; font-weight:600; color:var(--ink-soft); margin-bottom:4px;">
                              {{ $labelLokasi }} @if($r->{"alamat_$tipe"}) &middot; {{ $r->{"alamat_$tipe"} }} @endif
                            </div>
                            <iframe src="https://www.google.com/maps?q={{ $r->{"lat_$tipe"} }},{{ $r->{"lng_$tipe"} }}&output=embed" style="width:100%; height:200px; border:0; border-radius:10px;" loading="lazy"></iframe>
                            <a href="{{ $r->{"link_maps_$tipe"} }}" target="_blank" style="font-size:11.5px; color:var(--navy);">Buka di Google Maps ↗</a>
                          </div>
                        @endif
                      @endforeach
                    </div>
                  </details>
                @else
                  <span style="font-size:11.5px; color:var(--ink-soft);">—</span>
                @endif
              </td>
              <td class="col-fit"><a href="{{ route('absensi.detail', $r) }}" style="font-size:12px; color:var(--navy); font-weight:600;">Lihat →</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div style="margin-top:14px;">{{ $riwayat->links() }}</div>
  @endif
</div>

<a href="{{ route('admin.users.index') }}" class="btn btn-outline">← Kembali ke Kelola ASN</a>

@endsection
