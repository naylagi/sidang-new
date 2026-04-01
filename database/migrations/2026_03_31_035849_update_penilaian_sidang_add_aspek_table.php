<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penilaian_sidang', function (Blueprint $table) {
            if (Schema::hasColumn('penilaian_sidang', 'nilai')) {
                $table->dropColumn('nilai');
            }
            if (!Schema::hasColumn('penilaian_sidang', 'nilai_matematika')) {
                $table->integer('nilai_matematika')->nullable();
            }
            if (!Schema::hasColumn('penilaian_sidang', 'nilai_materi')) {
                $table->integer('nilai_materi')->nullable();
            }
            if (!Schema::hasColumn('penilaian_sidang', 'nilai_analisis')) {
                $table->integer('nilai_analisis')->nullable();
            }
            if (!Schema::hasColumn('penilaian_sidang', 'nilai_implementasi')) {
                $table->integer('nilai_implementasi')->nullable();
            }
            if (!Schema::hasColumn('penilaian_sidang', 'nilai_kegunaan')) {
                $table->integer('nilai_kegunaan')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('penilaian_sidang', function (Blueprint $table) {
            $cols = ['nilai_matematika', 'nilai_materi', 'nilai_analisis', 'nilai_implementasi', 'nilai_kegunaan'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('penilaian_sidang', $col)) {
                    $table->dropColumn($col);
                }
            }
            if (!Schema::hasColumn('penilaian_sidang', 'nilai')) {
                $table->integer('nilai')->default(0);
            }
        });
    }
};
