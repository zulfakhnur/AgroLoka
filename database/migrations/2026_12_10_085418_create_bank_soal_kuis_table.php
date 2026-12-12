<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bank_soal_kuis', function (Blueprint $table) {
            $table->id();
            $table->string('bab', 2);
            $table->unsignedInteger('nomor_soal');
            $table->text('pertanyaan');
            $table->json('pilihan')->nullable();
            $table->tinyInteger('jawaban_benar')->nullable();
            $table->text('jawaban_essay')->nullable();
            $table->json('kata_kunci')->nullable();
            $table->text('pembahasan')->nullable();
            $table->timestamps();

            $table->unique(['bab', 'nomor_soal']);
        });

        foreach (config('agroloka_soal', []) as $bab => $data) {
            foreach ($data['soal'] ?? [] as $index => $soal) {
                DB::table('bank_soal_kuis')->insert([
                    'bab' => str_pad($bab, 2, '0', STR_PAD_LEFT),
                    'nomor_soal' => $index + 1,
                    'pertanyaan' => $soal['tanya'],
                    'pilihan' => isset($soal['pilihan'])
                        ? json_encode($soal['pilihan'])
                        : null,
                    'jawaban_benar' => $soal['jenis'] === 'pilihan_ganda'
                        ? $soal['jawaban']
                        : null,
                    'jawaban_essay' => $soal['jenis'] === 'essay'
                        ? $soal['kunci']
                        : null,
                    'kata_kunci' => isset($soal['kata_kunci'])
                        ? json_encode($soal['kata_kunci'])
                        : null,
                    'pembahasan' => $soal['pembahasan'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        Schema::create('hasil_kuis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('bab', 2);
            $table->string('kode_percobaan')->unique();
            $table->unsignedInteger('jumlah_benar')->default(0);
            $table->unsignedInteger('jumlah_soal')->default(0);
            $table->decimal('nilai', 5, 2)->default(0);
            $table->timestamp('waktu_mulai')->nullable();
            $table->timestamp('waktu_selesai')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'bab']);
        });

        Schema::create('detail_jawaban_kuis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hasil_kuis_id')->constrained('hasil_kuis')->cascadeOnDelete();
            $table->unsignedInteger('nomor_soal');
            $table->text('pertanyaan');
            $table->json('pilihan');
            $table->unsignedTinyInteger('jawaban_siswa')->nullable();
            $table->unsignedTinyInteger('jawaban_benar');
            $table->boolean('benar')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_jawaban_kuis');
        Schema::dropIfExists('hasil_kuis');
        Schema::dropIfExists('bank_soal_kuis');
    }
};