<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('penilaian_sidang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('penguji_id')->constrained('users')->onDelete('cascade');
            $table->string('jenis_sidang');
            $table->integer('nilai_matematika')->nullable();
            $table->integer('nilai_materi')->nullable();
            $table->integer('nilai_analisis')->nullable();
            $table->integer('nilai_implementasi')->nullable();
            $table->integer('nilai_kegunaan')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['mahasiswa_id', 'penguji_id', 'jenis_sidang']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('penilaian_sidang');
    }
};
