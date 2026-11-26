<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->string('alamat_masuk', 255)->nullable()->after('lng_masuk');
            $table->string('alamat_pulang', 255)->nullable()->after('lng_pulang');
        });
    }

    public function down(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->dropColumn(['alamat_masuk', 'alamat_pulang']);
        });
    }
};
