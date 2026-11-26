<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Daftar akun ASN & admin, ada pencarian (nama/email/NIP) sama filter
     * unit kerja opsional lewat query string ?cari=...&unit_kerja=...
     */
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $unitKerja = $request->query('unit_kerja', '');

        $users = User::query()
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('name', 'like', "%{$cari}%")
                        ->orWhere('email', 'like', "%{$cari}%")
                        ->orWhere('nip', 'like', "%{$cari}%");
                });
            })
            ->when($unitKerja !== '', fn ($query) => $query->where('unit_kerja', $unitKerja))
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        // Daftar unit kerja yang beneran dipakai sama akun yang udah ada,
        // buat opsi dropdown filter (bukan semua struktur organisasi).
        $daftarUnitTerpakai = User::whereNotNull('unit_kerja')
            ->distinct()
            ->orderBy('unit_kerja')
            ->pluck('unit_kerja');

        return view('admin.users.index', [
            'users' => $users,
            'daftarUnitTerpakai' => $daftarUnitTerpakai,
            'cari' => $cari,
            'unitKerjaTerpilih' => $unitKerja,
        ]);
    }

    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Nyimpen akun ASN/admin baru. Unit kerja wajib diisi soalnya bakal
     * kepake otomatis pas ASN-nya presensi.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nip' => ['nullable', 'string', 'max:50', 'unique:users,nip'],
            'jabatan' => ['nullable', 'string', 'max:150'],
            'unit_kerja' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,asn'],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        User::create($validated);

        return redirect()->route('admin.users.index')->with('success', 'Akun baru berhasil dibuat.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update akun. Kata sandinya cuma diganti kalau diisi ulang.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nip' => ['nullable', 'string', 'max:50', Rule::unique('users', 'nip')->ignore($user->id)],
            'jabatan' => ['nullable', 'string', 'max:150'],
            'unit_kerja' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', 'in:admin,asn'],
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil diperbarui.');
    }

    /**
     * Hapus akun. Admin gak boleh hapus akunnya sendiri.
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil dihapus.');
    }
}
