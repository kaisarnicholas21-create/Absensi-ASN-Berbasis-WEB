@extends('layouts.app')
@section('title', 'Kelola ASN')

@section('content')

<div class="card">
  <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px;">
    <h2>Kelola Akun ASN</h2>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
  </div>
  <div class="sub">Total {{ $users->count() }} akun {{ ($cari !== '' || $unitKerjaTerpilih !== '') ? 'ditemukan' : 'terdaftar' }}</div>

  <form method="GET" action="{{ route('admin.users.index') }}" style="display:flex; gap:8px; flex-wrap:wrap; margin-top:14px;">
    <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama, email, atau NIP..."
           style="flex:2 1 200px; padding:9px 12px; border:1px solid var(--line); border-radius:10px; font-size:13px;">
    <select name="unit_kerja" onchange="this.form.submit()" style="flex:1 1 160px; padding:9px 12px; border:1px solid var(--line); border-radius:10px; font-size:13px; background:#fff;">
      <option value="">Semua unit kerja</option>
      @foreach($daftarUnitTerpakai as $unit)
        <option value="{{ $unit }}" {{ $unitKerjaTerpilih === $unit ? 'selected' : '' }}>{{ $unit }}</option>
      @endforeach
    </select>
    <button type="submit" class="btn btn-outline btn-sm" style="margin:0;">Cari</button>
    @if($cari !== '' || $unitKerjaTerpilih !== '')
      <a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm" style="margin:0;">Reset</a>
    @endif
  </form>

  <div class="table-wrap" style="margin-top:14px;">
    <table class="data-table tbl-scroll">
      <thead>
        <tr><th>Nama</th><th>Unit Kerja</th><th class="col-fit">NIP</th><th class="col-fit">Role</th><th class="col-fit"></th></tr>
      </thead>
      <tbody>
        @forelse($users as $u)
          <tr>
            <td>
              <div style="font-weight:600;">{{ $u->name }}</div>
              <div style="font-size:11px; color:var(--ink-soft);">{{ $u->email }}</div>
            </td>
            <td style="font-size:11.5px; color:var(--ink-soft);">{{ $u->unit_kerja ?? '—' }}</td>
            <td class="col-fit mono" style="font-size:11.5px;">{{ $u->nip ?? '—' }}</td>
            <td class="col-fit"><span class="badge badge-{{ $u->role }}">{{ $u->role }}</span></td>
            <td class="col-fit col-actions">
              <div style="display:flex; flex-wrap:wrap; gap:6px; align-items:center;">
                <a href="{{ route('absensi.asn', $u) }}" class="btn btn-outline btn-sm">Riwayat</a>
                <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-outline btn-sm">Edit</a>
                @if($u->id !== auth()->id())
                  <form action="{{ route('admin.users.destroy', $u) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus akun {{ $u->name }}?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger-sm">Hapus</button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5">
              <div class="empty-state">Tidak ada akun yang cocok dengan pencarian.</div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection
