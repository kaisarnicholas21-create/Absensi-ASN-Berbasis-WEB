<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Ngisi data presensi dummy buat beberapa hari kerja terakhir (Senin-Jumat),
 * dengan lokasi kerja (WFH/WFO) dan jam masuk/pulang yang diacak, biar
 * Rekap Kehadiran sama Riwayat punya data yang variatif buat dicoba-coba.
 *
 * Foto masuk & pulangnya semua pake satu foto default yang sama
 * (storage/app/public/absensi/dummy_default.jpg) — bukan foto beneran
 * per orang ya.
 *
 * Gak nimpa presensi yang udah ada (dicek dulu sebelum bikin baris baru,
 * dan kalau kebetulan masih bentrok juga tetap dilewatin dengan aman),
 * jadi aman dijalanin kapan aja tanpa ngerusak data yang udah kamu buat
 * sendiri:
 *
 *   php artisan db:seed --class=DummyAbsensiSeeder
 */
class DummyAbsensiSeeder extends Seeder
{
    private const JUMLAH_HARI_KERJA = 7;
    private const PELUANG_HADIR = 0.85;
    private const FOTO_DEFAULT = 'absensi/dummy_default.jpg';

    private const DAFTAR_ALAMAT = [
        'Jl. Medan Merdeka Barat No.13-14, Jakarta Pusat',
        'Jl. Merdeka Utara, Gambir, Jakarta Pusat',
        'Perumahan Griya Asri, Depok, Jawa Barat',
        'Jl. Margonda Raya, Depok, Jawa Barat',
        'Perumahan Bumi Serpong, Tangerang Selatan',
        'Jl. Raya Bogor, Cibinong, Jawa Barat',
    ];

    public function run(): void
    {
        $hariKerja = $this->hariKerjaTerakhir(self::JUMLAH_HARI_KERJA);
        $users = User::where('role', 'asn')->get();

        foreach ($users as $user) {
            foreach ($hariKerja as $tanggal) {
                if (mt_rand() / mt_getrandmax() > self::PELUANG_HADIR) {
                    continue;
                }

                // Lewatin aja kalau presensi tanggal ini buat orang ini udah
                // ada (misalnya dari presensi beneran sebelumnya), biar
                // seeder-nya gak berhenti gara-gara bentrok data unik.
                $sudahAda = Absensi::where('user_id', $user->id)
                    ->whereDate('tanggal', $tanggal->format('Y-m-d'))
                    ->exists();

                if ($sudahAda) {
                    continue;
                }

                $this->buatPresensiSehari($user, $tanggal);
            }
        }
    }

    /**
     * Ambil N tanggal hari kerja (Senin-Jumat) terakhir, gak termasuk
     * hari ini.
     *
     * @return Carbon[]
     */
    private function hariKerjaTerakhir(int $jumlah): array
    {
        $tanggalList = [];
        $cursor = Carbon::yesterday();

        while (count($tanggalList) < $jumlah) {
            if (!$cursor->isWeekend()) {
                $tanggalList[] = $cursor->copy();
            }
            $cursor->subDay();
        }

        return $tanggalList;
    }

    private function buatPresensiSehari(User $user, Carbon $tanggal): void
    {
        $lokasiKerja = mt_rand(0, 1) === 0 ? 'WFH' : 'WFO';
        $alamat = self::DAFTAR_ALAMAT[array_rand(self::DAFTAR_ALAMAT)];
        [$lat, $lng] = $this->koordinatAcak();

        $jamMasuk = $this->jamAcak(6, 45, 8, 45);
        $status = substr($jamMasuk, 0, 5) > Absensi::BATAS_TERLAMBAT ? 'terlambat' : 'hadir';
        $jamPulang = $this->jamAcak(16, 0, 18, 15);

        try {
            Absensi::create([
                'user_id' => $user->id,
                'tanggal' => $tanggal->format('Y-m-d'),
                'lokasi_kerja' => $lokasiKerja,
                'unit_kerja' => $user->unit_kerja,
                'jam_masuk' => $jamMasuk,
                'foto_masuk' => self::FOTO_DEFAULT,
                'lat_masuk' => $lat,
                'lng_masuk' => $lng,
                'alamat_masuk' => $alamat,
                'jam_pulang' => $jamPulang,
                'foto_pulang' => self::FOTO_DEFAULT,
                'lat_pulang' => $lat,
                'lng_pulang' => $lng,
                'alamat_pulang' => $alamat,
                'status' => $status,
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            // Bentrok data unik (user_id + tanggal) yang lolos dari
            // pengecekan di atas — lewatin aja baris ini, jangan sampe
            // hentiin seluruh prosesnya.
        }
    }

    /**
     * Waktu acak format H:i:s, di antara jam:menit awal dan akhir.
     */
    private function jamAcak(int $jamAwal, int $menitAwal, int $jamAkhir, int $menitAkhir): string
    {
        $menitMulai = $jamAwal * 60 + $menitAwal;
        $menitSelesai = $jamAkhir * 60 + $menitAkhir;
        $menitAcak = random_int($menitMulai, $menitSelesai);

        return sprintf('%02d:%02d:00', intdiv($menitAcak, 60), $menitAcak % 60);
    }

    /**
     * Koordinat acak di sekitar area Jabodetabek, sekadar buat ngisi
     * data lat/lng dummy — bukan lokasi beneran.
     *
     * @return array{0: float, 1: float}
     */
    private function koordinatAcak(): array
    {
        $lat = -6.2 + (random_int(-500, 500) / 10000);
        $lng = 106.8 + (random_int(-500, 500) / 10000);

        return [round($lat, 6), round($lng, 6)];
    }
}
