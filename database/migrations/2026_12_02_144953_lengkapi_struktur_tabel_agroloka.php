<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materis', function (Blueprint $table) {
            $table->foreignId('subbab_id')->nullable()->constrained('subbabs')->cascadeOnDelete();
            $table->string('judul')->nullable();
            $table->longText('konten')->nullable();
            $table->string('gambar')->nullable();
            $table->string('gif')->nullable();
            $table->string('youtube_url')->nullable();
            $table->unsignedInteger('urutan')->default(1);
        });

        Schema::table('latihans', function (Blueprint $table) {
            $table->foreignId('subbab_id')->nullable()->constrained('subbabs')->cascadeOnDelete();
            $table->string('judul')->nullable();
            $table->unsignedInteger('durasi_menit')->default(10);
            $table->unsignedInteger('batas_lulus')->default(70);
            $table->boolean('aktif')->default(true);
        });

        Schema::table('evaluasis', function (Blueprint $table) {
            $table->string('judul')->nullable();
            $table->text('petunjuk')->nullable();
            $table->unsignedInteger('durasi_menit')->default(30);
            $table->unsignedInteger('batas_lulus')->default(70);
            $table->boolean('aktif')->default(true);
        });

        Schema::table('pertanyaans', function (Blueprint $table) {
            $table->foreignId('subbab_id')->nullable()->constrained('subbabs')->nullOnDelete();
            $table->foreignId('latihan_id')->nullable()->constrained('latihans')->cascadeOnDelete();
            $table->foreignId('evaluasi_id')->nullable()->constrained('evaluasis')->cascadeOnDelete();
            $table->enum('kategori', ['kuis', 'latihan', 'evaluasi'])->default('kuis');
            $table->enum('jenis', ['pilihan_ganda', 'uraian'])->default('pilihan_ganda');
            $table->longText('pertanyaan')->nullable();
            $table->json('opsi')->nullable();
            $table->longText('kunci_jawaban')->nullable();
            $table->unsignedInteger('bobot')->default(10);
            $table->unsignedInteger('urutan')->default(1);
        });

        Schema::table('percobaan_kuis', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('subbab_id')->nullable()->constrained('subbabs')->nullOnDelete();
            $table->unsignedInteger('nomor_percobaan')->default(1);
            $table->decimal('nilai', 5, 2)->default(0);
            $table->unsignedInteger('durasi_detik')->default(0);
            $table->boolean('percobaan_resmi')->default(false);
            $table->timestamp('waktu_mulai')->nullable();
            $table->timestamp('waktu_selesai')->nullable();
        });

        Schema::table('percobaan_latihans', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('latihan_id')->nullable()->constrained('latihans')->nullOnDelete();
            $table->unsignedInteger('nomor_percobaan')->default(1);
            $table->decimal('nilai', 5, 2)->default(0);
            $table->unsignedInteger('durasi_detik')->default(0);
            $table->boolean('percobaan_resmi')->default(false);
            $table->timestamp('waktu_mulai')->nullable();
            $table->timestamp('waktu_selesai')->nullable();
        });

        Schema::table('percobaan_evaluasis', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('evaluasi_id')->nullable()->constrained('evaluasis')->nullOnDelete();
            $table->unsignedInteger('nomor_percobaan')->default(1);
            $table->decimal('nilai', 5, 2)->default(0);
            $table->unsignedInteger('durasi_detik')->default(0);
            $table->boolean('percobaan_resmi')->default(false);
            $table->timestamp('waktu_mulai')->nullable();
            $table->timestamp('waktu_selesai')->nullable();
        });

        Schema::table('jawaban_kuis', function (Blueprint $table) {
            $table->foreignId('percobaan_kuis_id')->nullable()->constrained('percobaan_kuis')->cascadeOnDelete();
            $table->foreignId('pertanyaan_id')->nullable()->constrained('pertanyaans')->cascadeOnDelete();
            $table->longText('jawaban')->nullable();
            $table->boolean('benar')->default(false);
            $table->decimal('nilai_diperoleh', 5, 2)->default(0);
        });

        Schema::table('sesi_permainans', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('misi_1')->default(0);
            $table->unsignedInteger('misi_2')->default(0);
            $table->unsignedInteger('misi_3')->default(0);
            $table->unsignedInteger('total_poin')->default(0);
            $table->unsignedInteger('durasi_detik')->default(0);
        });
    }

    public function down(): void
    {
        // Tidak menghapus kolom agar data tetap aman.
    }
};
