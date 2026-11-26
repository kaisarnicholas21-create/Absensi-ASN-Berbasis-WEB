@extends('layouts.app')
@section('title', 'Edit Akun ASN')

@section('content')

<div class="card">
  <h2>Edit Akun — {{ $user->name }}</h2>

  <form class="stack" action="{{ route('admin.users.update', $user) }}" method="POST">
    @csrf @method('PUT')

    <label for="name">Nama Lengkap *</label>
    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}">
    @error('name') <div class="field-error">{{ $message }}</div> @enderror

    <label for="nip">NIP</label>
    <input type="text" id="nip" name="nip" value="{{ old('nip', $user->nip) }}">
    @error('nip') <div class="field-error">{{ $message }}</div> @enderror

    <label for="jabatan">Jabatan</label>
    <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}">
    @error('jabatan') <div class="field-error">{{ $message }}</div> @enderror

    <label for="unit_kerja">Unit Kerja *</label>
    <select id="unit_kerja" name="unit_kerja">
      <option value="">— Pilih unit kerja —</option>
      @foreach(\App\Support\OrganisasiKemhan::daftar() as $induk => $subUnit)
        <optgroup label="{{ $induk }}">
          @foreach($subUnit as $sub)
            <option value="{{ $sub }}" {{ old('unit_kerja', $user->unit_kerja)==$sub ? 'selected' : '' }}>{{ $sub }}</option>
          @endforeach
        </optgroup>
      @endforeach
    </select>
    <div style="font-size:11.5px; color:var(--ink-soft); margin-top:4px;">Unit kerja ini otomatis dipakai saat ASN presensi, tidak perlu dipilih lagi setiap hari.</div>
    @error('unit_kerja') <div class="field-error">{{ $message }}</div> @enderror

    <label for="email">Email *</label>
    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}">
    @error('email') <div class="field-error">{{ $message }}</div> @enderror

    <label for="password">Kata Sandi Baru</label>
    <input type="text" id="password" name="password" placeholder="Kosongkan kalau tidak ingin mengubah">
    @error('password') <div class="field-error">{{ $message }}</div> @enderror

    <label for="role">Role *</label>
    <select id="role" name="role">
      <option value="asn" {{ old('role', $user->role)=='asn' ? 'selected' : '' }}>ASN (staf biasa)</option>
      <option value="admin" {{ old('role', $user->role)=='admin' ? 'selected' : '' }}>Admin</option>
    </select>
    @error('role') <div class="field-error">{{ $message }}</div> @enderror

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

@endsection
