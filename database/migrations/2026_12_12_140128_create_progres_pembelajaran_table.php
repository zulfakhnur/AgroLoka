<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progres_pembelajaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('materi_slug');

            $table->timestamp('materi_selesai')->nullable();
            $table->timestamp('video_selesai')->nullable();
            $table->timestamp('simulasi_selesai')->nullable();
            $table->timestamp('kuis_selesai')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'materi_slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progres_pembelajaran');
    }
};