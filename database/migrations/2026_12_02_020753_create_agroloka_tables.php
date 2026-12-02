<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['siswa', 'guru'])->default('siswa');
        });

        Schema::create('subbabs', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->unsignedInteger('urutan')->default(1);
            $table->text('tujuan')->nullable();
            $table->text('ringkasan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('materis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subbab_id')->constrained()->cascadeOnDelete();
            $table->string('judul');
            $table->longText('konten');
            $table->string('gambar')->nullable();
            $table->string('gif')->nullable();
            $table->string('youtube_url')->nullable();
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });

        Schema::create('latihans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subbab_id')->constrained()->cascadeOnDelete();
            $table->string('judul');
            $table->unsignedInteger('durasi_menit')->default(10);
            $table->unsignedInteger('batas_lulus')->default(70);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('evaluasis', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('petunjuk')->nullable();
            $table->unsignedInteger('durasi_menit')->default(30);
            $table->unsignedInteger('batas_lulus')->default(70);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('pertanyaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subbab_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('latihan_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('evaluasi_id')->nullable()->constrained()->cascadeOnDelete();
            $table->enum('kategori', ['kuis', 'latihan', 'evaluasi']);
            $table->enum('jenis', ['pilihan_ganda', 'uraian']);
            $table->longText('pertanyaan');
            $table->json('opsi')->nullable();
            $table->longText('kunci_jawaban')->nullable();
            $table->unsignedInteger('bobot')->default(10);
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });

        Schema::create('percobaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subbab_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('latihan_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('evaluasi_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('kategori', ['kuis', 'latihan', 'evaluasi']);
            $table->unsignedInteger('nomor_percobaan')->default(1);
            $table->decimal('nilai', 5, 2)->default(0);
            $table->unsignedInteger('durasi_detik')->default(0);
            $table->boolean('percobaan_resmi')->default(false);
            $table->timestamp('waktu_mulai')->nullable();
            $table->timestamp('waktu_selesai')->nullable();
            $table->timestamps();
        });

        Schema::create('jawaban_kuis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('percobaan_id')->constrained('percobaans')->cascadeOnDelete();
            $table->foreignId('pertanyaan_id')->constrained('pertanyaans')->cascadeOnDelete();
            $table->longText('jawaban')->nullable();
            $table->boolean('benar')->default(false);
            $table->decimal('nilai_diperoleh', 5, 2)->default(0);
            $table->timestamps();

            $table->unique(['percobaan_id', 'pertanyaan_id']);
        });

        Schema::create('sesi_permainans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('misi_1')->default(0);
            $table->unsignedInteger('misi_2')->default(0);
            $table->unsignedInteger('misi_3')->default(0);
            $table->unsignedInteger('total_poin')->default(0);
            $table->unsignedInteger('durasi_detik')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_permainans');
        Schema::dropIfExists('jawaban_kuis');
        Schema::dropIfExists('percobaans');
        Schema::dropIfExists('pertanyaans');
        Schema::dropIfExists('evaluasis');
        Schema::dropIfExists('latihans');
        Schema::dropIfExists('materis');
        Schema::dropIfExists('subbabs');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
