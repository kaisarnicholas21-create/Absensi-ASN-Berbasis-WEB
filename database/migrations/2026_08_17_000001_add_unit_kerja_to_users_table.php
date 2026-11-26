<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Unit kerja sekarang nempel ke akun ASN (diatur admin pas
     * bikin/edit akun), bukan lagi dipilih manual tiap kali ASN mau
     * presensi di beranda.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('unit_kerja', 150)->nullable()->after('jabatan');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('unit_kerja');
        });
    }
};
