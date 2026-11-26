<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin TU Penyuratan',
            'nip' => '198501012010011001',
            'jabatan' => 'Admin Sistem',
            'unit_kerja' => 'Pusat Pelaporan dan Pembinaan Keuangan Pertahanan (Kapuslapbinkuhan)',
            'role' => 'admin',
            'email' => 'admin@kapuslapbinkuhan.mil.id',
            'password' => Hash::make('password'),
        ]);

        $asnList = [
            ['name' => 'Budi Santoso', 'nip' => '199001012015011002', 'jabatan' => 'Staf TU Penyuratan', 'unit_kerja' => 'Pusat Pelaporan dan Pembinaan Keuangan Pertahanan (Kapuslapbinkuhan)'],
            ['name' => 'Siti Aminah', 'nip' => '199203152016022003', 'jabatan' => 'Staf TU Penyuratan', 'unit_kerja' => 'Pusat Pelaporan dan Pembinaan Keuangan Pertahanan (Kapuslapbinkuhan)'],
            ['name' => 'Rahmat Hidayat', 'nip' => '198812102014011004', 'jabatan' => 'Staf Umum', 'unit_kerja' => 'Biro Umum'],
        ];

        foreach ($asnList as $asn) {
            User::create([
                'name' => $asn['name'],
                'nip' => $asn['nip'],
                'jabatan' => $asn['jabatan'],
                'unit_kerja' => $asn['unit_kerja'],
                'role' => 'asn',
                'email' => strtolower(explode(' ', $asn['name'])[0]) . '@kapuslapbinkuhan.mil.id',
                'password' => Hash::make('password'),
            ]);
        }
    }
}
