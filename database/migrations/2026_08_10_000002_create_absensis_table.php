<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('lokasi_kerja', ['WFO', 'WFH'])->default('WFH');

            $table->time('jam_masuk')->nullable();
            $table->string('foto_masuk')->nullable(); // path file
            $table->decimal('lat_masuk', 10, 7)->nullable();
            $table->decimal('lng_masuk', 10, 7)->nullable();

            $table->time('jam_pulang')->nullable();
            $table->string('foto_pulang')->nullable();
            $table->decimal('lat_pulang', 10, 7)->nullable();
            $table->decimal('lng_pulang', 10, 7)->nullable();

            $table->enum('status', ['hadir', 'terlambat'])->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'tanggal']); // satu ASN cuma boleh 1 baris absensi per hari
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
