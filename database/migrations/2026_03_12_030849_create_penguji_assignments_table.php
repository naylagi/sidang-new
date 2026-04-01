<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penguji_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('penguji_id')->constrained('users')->onDelete('cascade');
            $table->enum('jenis_sidang', ['kp', 'proposal', 'skripsi']);
            $table->enum('posisi', ['penguji_1', 'penguji_2', 'ketua_penguji']);
            $table->foreignId('assigned_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            // Unique constraint: satu penguji tidak bisa dinilai 2x untuk mahasiswa & jenis sidang yang sama
            $table->unique(['mahasiswa_id', 'penguji_id', 'jenis_sidang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penguji_assignments');
    }
};
