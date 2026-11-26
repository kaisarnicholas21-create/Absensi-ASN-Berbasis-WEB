<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    const BATAS_TERLAMBAT = '08:00';

    protected $fillable = [
        'user_id',
        'tanggal',
        'lokasi_kerja',
        'unit_kerja',
        'jam_masuk',
        'foto_masuk',
        'lat_masuk',
        'lng_masuk',
        'alamat_masuk',
        'jam_pulang',
        'foto_pulang',
        'lat_pulang',
        'lng_pulang',
        'alamat_pulang',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getLinkMapsMasukAttribute(): ?string
    {
        if (!$this->lat_masuk || !$this->lng_masuk) {
            return null;
        }

        return "https://www.google.com/maps?q={$this->lat_masuk},{$this->lng_masuk}";
    }

    public function getLinkMapsPulangAttribute(): ?string
    {
        if (!$this->lat_pulang || !$this->lng_pulang) {
            return null;
        }

        return "https://www.google.com/maps?q={$this->lat_pulang},{$this->lng_pulang}";
    }
}
