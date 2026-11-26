<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\OrganisasiKemhan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Ngisi 5 akun ASN dummy buat tiap unit kerja di OrganisasiKemhan, biar
 * fitur pencarian, filter unit kerja, sama rekap per unit punya data
 * yang cukup banyak buat dicoba-coba.
 *
 * Dijalanin terpisah dari UserSeeder (gak otomatis lewat DatabaseSeeder)
 * biar bisa dipake kapan aja tanpa ngehapus data presensi yang udah ada:
 *
 *   php artisan db:seed --class=DummyAsnSeeder
 *
 * Aman dijalanin berkali-kali — akun dengan email yang sama gak bakal
 * dibuat ulang (pake firstOrCreate).
 */
class DummyAsnSeeder extends Seeder
{
    private const JUMLAH_PER_UNIT = 5;

    private const NAMA_DEPAN = [
        'Ahmad', 'Bambang', 'Cahyo', 'Dedi', 'Eko', 'Fajar', 'Gunawan', 'Hendra',
        'Indra', 'Joko', 'Kurniawan', 'Lukman', 'Muhammad', 'Nugroho', 'Oktavian',
        'Prasetyo', 'Rudi', 'Slamet', 'Taufik', 'Wahyu', 'Yusuf', 'Zainal',
        'Ayu', 'Bella', 'Citra', 'Dewi', 'Endah', 'Fitri', 'Gita', 'Hesti',
        'Indah', 'Kartika', 'Lestari', 'Maya', 'Nurul', 'Oktavia', 'Putri',
        'Ratna', 'Sari', 'Tri', 'Utami', 'Wulan', 'Yuni', 'Zahra',
    ];

    private const NAMA_BELAKANG = [
        'Wibowo', 'Santoso', 'Kurniawan', 'Setiawan', 'Nugroho', 'Saputra',
        'Purnomo', 'Hidayat', 'Susanto', 'Firmansyah', 'Gunawan', 'Rahmawati',
        'Puspita', 'Handayani', 'Lestari', 'Wijaya', 'Pratama', 'Kusuma',
        'Permata', 'Anggraini', 'Maharani', 'Utomo', 'Suryani', 'Ramadhan',
    ];

    private const JABATAN = [
        'Staf', 'Analis Kebijakan', 'Pengadministrasi Umum', 'Pengelola Data dan Informasi',
        'Verifikator Keuangan', 'Penyusun Program dan Anggaran', 'Pranata Komputer',
        'Arsiparis', 'Pengelola Barang Milik Negara', 'Penata Kelola Kepegawaian',
    ];

    public function run(): void
    {
        $counter = 0;

        foreach (OrganisasiKemhan::daftar() as $unitList) {
            foreach ($unitList as $unitKerja) {
                for ($i = 0; $i < self::JUMLAH_PER_UNIT; $i++) {
                    $counter++;

                    $namaDepan = self::NAMA_DEPAN[array_rand(self::NAMA_DEPAN)];
                    $namaBelakang = self::NAMA_BELAKANG[array_rand(self::NAMA_BELAKANG)];
                    $nama = "{$namaDepan} {$namaBelakang}";

                    $email = Str::slug("{$namaDepan} {$namaBelakang}", '.') . $counter . '@kapuslapbinkuhan.mil.id';

                    User::firstOrCreate(
                        ['email' => $email],
                        [
                            'name' => $nama,
                            'nip' => $this->buatNip($counter),
                            'jabatan' => self::JABATAN[array_rand(self::JABATAN)],
                            'unit_kerja' => $unitKerja,
                            'role' => 'asn',
                            'password' => Hash::make('password'),
                        ]
                    );
                }
            }
        }
    }

    /**
     * Bikin NIP 18 digit dengan format mirip NIP ASN beneran: tanggal
     * lahir (8) + tahun-bulan TMT CPNS (6) + kode jenis kelamin (1) +
     * nomor urut (3). Nomor urutnya dijamin unik lewat parameter $urutan.
     */
    private function buatNip(int $urutan): string
    {
        $tahunLahir = random_int(1970, 1998);
        $bulanLahir = str_pad((string) random_int(1, 12), 2, '0', STR_PAD_LEFT);
        $tanggalLahir = str_pad((string) random_int(1, 28), 2, '0', STR_PAD_LEFT);

        $tahunTmt = random_int($tahunLahir + 22, 2023);
        $bulanTmt = str_pad((string) random_int(1, 12), 2, '0', STR_PAD_LEFT);

        $kodeGender = random_int(1, 2);
        $nomorUrut = str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);

        return "{$tahunLahir}{$bulanLahir}{$tanggalLahir}{$tahunTmt}{$bulanTmt}{$kodeGender}{$nomorUrut}";
    }
}
