<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subbabs', function (Blueprint $table) {
            if (!Schema::hasColumn('subbabs', 'judul')) {
                $table->string('judul')->nullable();
            }

            if (!Schema::hasColumn('subbabs', 'slug')) {
                $table->string('slug')->nullable()->unique();
            }

            if (!Schema::hasColumn('subbabs', 'urutan')) {
                $table->unsignedInteger('urutan')->default(1);
            }

            if (!Schema::hasColumn('subbabs', 'tujuan')) {
                $table->text('tujuan')->nullable();
            }

            if (!Schema::hasColumn('subbabs', 'ringkasan')) {
                $table->text('ringkasan')->nullable();
            }

            if (!Schema::hasColumn('subbabs', 'aktif')) {
                $table->boolean('aktif')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::table('subbabs', function (Blueprint $table) {
            if (Schema::hasColumn('subbabs', 'aktif')) {
                $table->dropColumn('aktif');
            }

            if (Schema::hasColumn('subbabs', 'ringkasan')) {
                $table->dropColumn('ringkasan');
            }

            if (Schema::hasColumn('subbabs', 'tujuan')) {
                $table->dropColumn('tujuan');
            }

            if (Schema::hasColumn('subbabs', 'urutan')) {
                $table->dropColumn('urutan');
            }

            if (Schema::hasColumn('subbabs', 'slug')) {
                $table->dropUnique(['slug']);
                $table->dropColumn('slug');
            }

            if (Schema::hasColumn('subbabs', 'judul')) {
                $table->dropColumn('judul');
            }
        });
    }
};
