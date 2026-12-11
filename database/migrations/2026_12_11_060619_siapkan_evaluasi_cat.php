<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Data tambahan untuk satu kali pengerjaan evaluasi
        Schema::table('percobaan_evaluasis', function (Blueprint $table) {
            $table->timestamp('batas_waktu')->nullable();       // waktu habis, dihitung di server
            $table->json('urutan_soal')->nullable();            // urutan soal acak untuk siswa ini
            $table->unsignedInteger('jumlah_benar')->default(0);
            $table->unsignedInteger('jumlah_soal')->default(0);
        });

        // Jawaban siswa per soal (disimpan otomatis setiap kali memilih)
        Schema::create('jawaban_evaluasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('percobaan_evaluasi_id')->constrained('percobaan_evaluasis')->cascadeOnDelete();
            $table->foreignId('pertanyaan_id')->constrained('pertanyaans')->cascadeOnDelete();
            $table->string('jawaban', 5)->nullable();
            $table->boolean('ragu')->default(false);
            $table->boolean('benar')->default(false);
            $table->timestamps();
            $table->unique(['percobaan_evaluasi_id', 'pertanyaan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jawaban_evaluasis');
        Schema::table('percobaan_evaluasis', function (Blueprint $table) {
            $table->dropColumn(['batas_waktu', 'urutan_soal', 'jumlah_benar', 'jumlah_soal']);
        });
    }
};
