<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengujiAssignment extends Model
{
    protected $table = 'penguji_assignments';

    protected $fillable = [
        'mahasiswa_id',
        'penguji_id',
        'jenis_sidang',
        'posisi',
        'assigned_by',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function penguji()
    {
        return $this->belongsTo(User::class, 'penguji_id');
    }
}
