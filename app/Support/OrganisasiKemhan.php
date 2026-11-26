<?php

namespace App\Support;

class OrganisasiKemhan
{
    /**
     * Struktur organisasi dikelompokin per unit utama, dipake buat dropdown
     * <optgroup> di form presensi. Tinggal sesuaikan/tambah aja kalau ada
     * perubahan struktur.
     */
    public static function daftar(): array
    {
        return [
            'Sekretariat Jenderal (Setjen)' => [
                'Biro Perencanaan dan Keuangan',
                'Biro Kepegawaian',
                'Biro Hukum',
                'Biro Tata Usaha dan Protokol',
                'Biro Umum',
                'Biro Hubungan Masyarakat',
                'Biro Organisasi dan Tata Laksana',
                'Biro Peraturan Perundang-Undangan',
            ],
            'Inspektorat Jenderal (Itjen)' => [
                'Sekretariat Itjen',
                'Inspektorat I',
                'Inspektorat II',
                'Inspektorat III',
                'Inspektorat IV',
                'Inspektorat V',
            ],
            'Ditjen Strategi Pertahanan (Strahan)' => [
                'Direktorat Kebijakan Strategi Pertahanan',
                'Direktorat Pengerahan Komponen Pertahanan',
                'Direktorat Kerjasama Internasional Pertahanan',
                'Direktorat Wilayah Pertahanan',
            ],
            'Ditjen Perencanaan Pertahanan (Renhan)' => [
                'Direktorat Perencanaan Pembangunan Pertahanan',
                'Direktorat Perencanaan Program dan Anggaran',
                'Direktorat Administrasi Pelaksanaan Anggaran',
                'Direktorat Pengendalian Program dan Anggaran',
            ],
            'Ditjen Potensi Pertahanan (Pothan)' => [
                'Direktorat Bela Negara',
                'Direktorat Sumber Daya Pertahanan',
                'Direktorat Teknologi dan Industri Pertahanan',
                'Direktorat Veteran',
            ],
            'Ditjen Kekuatan Pertahanan (Kuathan)' => [
                'Direktorat SDM',
                'Direktorat Materiil',
                'Direktorat Fasilitas dan Jasa',
                'Direktorat Kesehatan',
            ],
            'Badan Sarana Pertahanan (Baranahan)' => [
                'Pusat Alat Peralatan Pertahanan',
                'Pusat Konstruksi',
                'Pusat Kodifikasi',
                'Pusat Barang Milik Negara',
            ],
            'Badan Pengembangan Kebijakan dan Teknologi Pertahanan (BKTP)' => [
                'Puslitbang Strategi',
                'Puslitbang SDM',
                'Puslitbang Iptek',
                'Puslitbang Alpalhan',
            ],
            'Badan Pendidikan dan Pelatihan (Badiklat)' => [
                'Pusdiklat Manajemen Pertahanan',
                'Pusdiklat Bahasa',
                'Pusdiklat Teknis Fungsional',
                'Pusdiklat Bela Negara',
            ],
            'Badan Teknologi Informasi dan Komunikasi Pertahanan (BTIKP)' => [
                'Pusat Pengelolaan Kawasan',
                'Pusat Pertahanan Siber',
                'Pusat Informasi Strategis Pertahanan',
            ],
            'Staf Ahli' => [
                'Bidang Politik',
                'Bidang Ekonomi',
                'Bidang Sosial',
                'Bidang Keamanan',
            ],
            'Pusat (di bawah langsung Menhan)' => [
                'Pusat Kelaikan',
                'Pusat Data dan Informasi (Pusdatin)',
                'Pusat Rehabilitasi',
                'Pusat Pelaporan dan Pembinaan Keuangan Pertahanan (Kapuslapbinkuhan)',
            ],
        ];
    }
}
