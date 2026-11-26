@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')

<div class="card">
  <h2>Rekap Kehadiran</h2>
  <form method="GET" action="{{ route('absensi.dashboard') }}" style="display:flex; gap:8px; margin-bottom:4px;">
    <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()"
           style="flex:1; padding:9px; border:1px solid var(--line); border-radius:6px; font-size:13px;">
  </form>
</div>

<div class="card">
  <div class="status-row">
    <div class="status-box"><div class="label">Total ASN</div><div class="val mono">{{ $summary['total_asn'] }}</div></div>
    <div class="status-box done"><div class="label">Hadir</div><div class="val mono">{{ $summary['hadir'] }}</div></div>
  </div>
  <div class="status-row">
    <div class="status-box"><div class="label">Terlambat</div><div class="val mono">{{ $summary['terlambat'] }}</div></div>
    <div class="status-box"><div class="label">Belum Presensi</div><div class="val mono">{{ $summary['belum_presensi'] }}</div></div>
  </div>
  <div class="status-row">
    <div class="status-box"><div class="label">WFH</div><div class="val mono">{{ $summary['wfh'] }}</div></div>
    <div class="status-box"><div class="label">WFO</div><div class="val mono">{{ $summary['wfo'] }}</div></div>
  </div>
</div>

<div class="card">
  <h2>Rekap per Unit Kerja — {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</h2>

  @if($rekapUnit->isEmpty())
    <div class="empty-state">Belum ada yang presensi pada tanggal ini.</div>
  @else
    <div class="table-wrap">
      <table class="data-table tbl-scroll">
        <thead>
          <tr><th>Unit Kerja</th><th class="col-fit">Total</th><th class="col-fit">Hadir</th><th class="col-fit">Terlambat</th><th class="col-fit">WFH</th><th class="col-fit">WFO</th></tr>
        </thead>
        <tbody>
          @foreach($rekapUnit as $r)
            <tr>
              <td style="font-size:12px;">{{ $r['unit'] }}</td>
              <td class="col-fit mono">{{ $r['total'] }}</td>
              <td class="col-fit mono">{{ $r['hadir'] }}</td>
              <td class="col-fit mono">{{ $r['terlambat'] }}</td>
              <td class="col-fit mono">{{ $r['wfh'] }}</td>
              <td class="col-fit mono">{{ $r['wfo'] }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    @php
      // Kategori yang ditampilkan pada panel "lihat nama" di bawah tiap unit.
      $kategoriRekap = [
        ['key' => 'hadir', 'label' => 'Hadir', 'badge' => 'badge-hadir'],
        ['key' => 'terlambat', 'label' => 'Terlambat', 'badge' => 'badge-terlambat'],
        ['key' => 'wfh', 'label' => 'WFH', 'badge' => 'badge-wfh'],
        ['key' => 'wfo', 'label' => 'WFO', 'badge' => 'badge-wfo'],
      ];
    @endphp

    <details style="margin-top:14px;" id="detailRincianUnit">
      <summary style="cursor:pointer; font-size:13px; font-weight:600; color:var(--ink);">
        Lihat rincian nama per unit ({{ $rekapUnit->count() }} unit)
      </summary>
      <input type="text" id="cariUnitRincian" placeholder="Cari unit kerja..."
             style="width:100%; margin-top:12px; padding:9px 12px; border:1px solid var(--line); border-radius:10px; font-size:13px;">
      <div style="margin-top:12px; display:flex; flex-direction:column; gap:8px;" id="daftarRincianUnit">
        @foreach($rekapUnit as $r)
          <details class="item-rincian-unit" style="border:1px solid var(--line); border-radius:12px; padding:10px 14px;">
            <summary style="cursor:pointer; font-size:12.5px; font-weight:600; color:var(--ink);">
              {{ $r['unit'] }} <span style="color:var(--ink-soft); font-weight:400;">— lihat nama</span>
            </summary>
            <div style="margin-top:10px; display:flex; flex-direction:column; gap:10px;">
              @foreach($kategoriRekap as $kat)
                <div>
                  <div style="font-size:10.5px; text-transform:uppercase; letter-spacing:.05em; color:var(--ink-soft); font-family:'IBM Plex Mono',monospace; margin-bottom:4px;">
                    {{ $kat['label'] }} ({{ $r[$kat['key']] }})
                  </div>
                  @if($r['nama_' . $kat['key']]->isEmpty())
                    <div style="font-size:12px; color:var(--ink-soft);">—</div>
                  @else
                    <div style="display:flex; flex-wrap:wrap; gap:6px;">
                      @foreach($r['nama_' . $kat['key']] as $n)
                        <a href="{{ route('absensi.asn', $n['id']) }}" class="badge {{ $kat['badge'] }}" style="text-decoration:none;">{{ $n['name'] }}</a>
                      @endforeach
                    </div>
                  @endif
                </div>
              @endforeach
            </div>
          </details>
        @endforeach
      </div>
    </details>

    <script>
      document.getElementById('cariUnitRincian').addEventListener('input', function(e){
        var kata = e.target.value.trim().toLowerCase();
        document.querySelectorAll('#daftarRincianUnit .item-rincian-unit').forEach(function(item){
          var namaUnit = item.querySelector('summary').textContent.toLowerCase();
          item.style.display = namaUnit.includes(kata) ? '' : 'none';
        });
      });
    </script>
  @endif
</div>

<div class="card">
  <h2>Detail Kehadiran — {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</h2>

  @if($absensiHariItu->isEmpty())
    <div class="empty-state">Belum ada yang presensi pada tanggal ini.</div>
  @else
    <div class="table-wrap">
      <table class="data-table tbl-scroll">
        <thead>
          <tr><th class="col-fit">Nama</th><th>Unit</th><th class="col-fit">Masuk</th><th class="col-fit">Lokasi</th><th class="col-fit">Status</th><th class="col-fit"></th></tr>
        </thead>
        <tbody>
          @foreach($absensiHariItu as $a)
            <tr>
              <td><a href="{{ route('absensi.asn', $a->user) }}" style="color:var(--ink); font-weight:600; text-decoration:none;">{{ $a->user->name }}</a></td>
              <td style="font-size:11.5px; color:var(--ink-soft);">{{ $a->unit_kerja ?? '—' }}</td>
              <td class="col-fit mono">{{ $a->jam_masuk ? \Carbon\Carbon::parse($a->jam_masuk)->format('H:i') : '—' }}</td>
              <td class="col-fit"><span class="badge badge-{{ strtolower($a->lokasi_kerja) }}">{{ $a->lokasi_kerja }}</span></td>
              <td class="col-fit">@if($a->status)<span class="badge badge-{{ $a->status }}">{{ $a->status }}</span>@endif</td>
              <td class="col-fit"><a href="{{ route('absensi.detail', $a) }}" style="font-size:12px; color:var(--navy); font-weight:600;">Lihat →</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div style="margin-top:14px;">{{ $absensiHariItu->links() }}</div>
  @endif
</div>

@endsection
