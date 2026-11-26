@extends('layouts.app')
@section('title', 'Tambah Akun ASN')

@section('content')

<div class="card">
  <h2>Tambah Akun ASN Baru</h2>

  <form class="stack" action="{{ route('admin.users.store') }}" method="POST">
    @csrf

    <label for="name">Nama Lengkap *</label>
    <input type="text" id="name" name="name" value="{{ old('name') }}">
    @error('name') <div class="field-error">{{ $message }}</div> @enderror

    <label for="nip">NIP</label>
    <input type="text" id="nip" name="nip" value="{{ old('nip') }}" placeholder="mis. 199001012015011002">
    @error('nip') <div class="field-error">{{ $message }}</div> @enderror

    <label for="jabatan">Jabatan</label>
    <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan') }}" placeholder="mis. Staf TU Penyuratan">
    @error('jabatan') <div class="field-error">{{ $message }}</div> @enderror

    <label for="unit_kerja">Unit Kerja *</label>
    <select id="unit_kerja" name="unit_kerja">
      <option value="">— Pilih unit kerja —</option>
      @foreach(\App\Support\OrganisasiKemhan::daftar() as $induk => $subUnit)
        <optgroup label="{{ $induk }}">
          @foreach($subUnit as $sub)
            <option value="{{ $sub }}" {{ old('unit_kerja')==$sub ? 'selected' : '' }}>{{ $sub }}</option>
          @endforeach
        </optgroup>
      @endforeach
    </select>
    <div style="font-size:11.5px; color:var(--ink-soft); margin-top:4px;">Unit kerja ini otomatis dipakai saat ASN presensi, tidak perlu dipilih lagi setiap hari.</div>
    @error('unit_kerja') <div class="field-error">{{ $message }}</div> @enderror

    <label for="email">Email *</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="mis. nama@kapuslapbinkuhan.mil.id">
    @error('email') <div class="field-error">{{ $message }}</div> @enderror

    <label for="password">Kata Sandi Awal *</label>
    <input type="text" id="password" name="password" placeholder="minimal 6 karakter">
    <div style="font-size:11.5px; color:var(--ink-soft); margin-top:4px;">ASN bisa memakai kata sandi ini untuk login pertama kali.</div>
    @error('password') <div class="field-error">{{ $message }}</div> @enderror

    <label for="role">Role *</label>
    <select id="role" name="role">
      <option value="asn" {{ old('role')=='asn' ? 'selected' : '' }}>ASN (staf biasa)</option>
      <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Admin</option>
    </select>
    @error('role') <div class="field-error">{{ $message }}</div> @enderror

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

@endsection
