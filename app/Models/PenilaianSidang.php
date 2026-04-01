<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenilaianSidang extends Model
{
    use HasFactory;

    protected $table = 'penilaian_sidang';
    
    protected $fillable = [
        'mahasiswa_id',
        'penguji_id',
        'jenis_sidang',
        'nilai_matematika',
        'nilai_materi',
        'nilai_analisis',
        'nilai_implementasi',
        'nilai_kegunaan',
        'catatan'
    ];

    public function getNilaiRataRataAttribute()
    {
        $aspek = array_filter([
            $this->nilai_matematika,
            $this->nilai_materi,
            $this->nilai_analisis,
            $this->nilai_implementasi,
            $this->nilai_kegunaan,
        ], fn($v) => !is_null($v));

        return count($aspek) > 0 ? round(array_sum($aspek) / count($aspek), 1) : null;
    }

    public function getHurufMutuAttribute()
    {
        $nilai = $this->nilai_rata_rata;
        if (is_null($nilai)) return '-';
        if ($nilai >= 80) return 'A';
        if ($nilai >= 69) return 'B';
        if ($nilai >= 56) return 'C';
        if ($nilai >= 45) return 'D';
        return 'E';
    }

    public function getAngkaMutuAttribute()
    {
        $nilai = $this->nilai_rata_rata;
        if (is_null($nilai)) return '-';
        if ($nilai >= 80) return 4;
        if ($nilai >= 69) return 3;
        if ($nilai >= 56) return 2;
        if ($nilai >= 45) return 1;
        return 0;
    }

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function penguji()
    {
        return $this->belongsTo(User::class, 'penguji_id');
    }
}