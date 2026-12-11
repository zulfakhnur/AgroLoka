<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu siswa hanya boleh punya satu percobaan per evaluasi (mencegah klik ganda / permintaan bersamaan)
        Schema::table('percobaan_evaluasis', function (Blueprint $table) {
            $table->unique(['user_id', 'evaluasi_id'], 'percobaan_evaluasis_user_evaluasi_unique');
        });
    }

    public function down(): void
    {
        Schema::table('percobaan_evaluasis', function (Blueprint $table) {
            $table->dropUnique('percobaan_evaluasis_user_evaluasi_unique');
        });
    }
};
