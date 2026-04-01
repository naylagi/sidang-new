<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@sipesma.com',
            'nip' => '123456',
            'role' => 'admin',
            'password' => Hash::make('admin123')
        ]);
        
        // Panitia Sidang
        User::create([
            'name' => 'Panitia Sidang',
            'email' => 'panitia@sipesma.com',
            'nip' => 'PNT001',
            'role' => 'panitia',
            'password' => Hash::make('panitia123')
        ]);

        // Dosen IF
        User::create([
            'name' => 'Dr. Ahmad Fauzi, M.Kom',
            'email' => 'ahmad.fauzi@sipesma.com',
            'nip' => '198501001',
            'fakultas' => 'IF',
            'role' => 'dosen',
            'password' => Hash::make('dosen123')
        ]);

        User::create([
            'name' => 'Dr. Budi Santoso, Ph.D',
            'email' => 'budi.santoso@sipesma.com',
            'nip' => '198503003',
            'fakultas' => 'IF',
            'role' => 'dosen',
            'password' => Hash::make('dosen123')
        ]);

        // Dosen SI
        User::create([
            'name' => 'Dr. Siti Nurhaliza, M.T',
            'email' => 'siti.nurhaliza@sipesma.com',
            'nip' => '198502002',
            'fakultas' => 'SI',
            'role' => 'dosen',
            'password' => Hash::make('dosen123')
        ]);

        User::create([
            'name' => 'Prof. Maya Sari, Ph.D',
            'email' => 'maya.sari@sipesma.com',
            'nip' => '198504004',
            'fakultas' => 'SI',
            'role' => 'dosen',
            'password' => Hash::make('dosen123')
        ]);

        // Penguji IF
        User::create([
            'name' => 'Dr. Andi Wijaya, M.Kom (Penguji 1)',
            'email' => 'andi.wijaya@sipesma.com',
            'nip' => '198505005',
            'fakultas' => 'IF',
            'role' => 'dosen',
            'password' => Hash::make('dosen123')
        ]);

        User::create([
            'name' => 'Dr. Citra Dewi, M.T (Penguji 2)',
            'email' => 'citra.dewi@sipesma.com',
            'nip' => '198506006',
            'fakultas' => 'IF',
            'role' => 'dosen',
            'password' => Hash::make('dosen123')
        ]);

        User::create([
            'name' => 'Prof. Dedi Hartono, Ph.D (Ketua Penguji)',
            'email' => 'dedi.hartono@sipesma.com',
            'nip' => '198507007',
            'fakultas' => 'IF',
            'role' => 'dosen',
            'password' => Hash::make('dosen123')
        ]);

        // Penguji SI
        User::create([
            'name' => 'Dr. Eka Putri, M.Kom (Penguji 1)',
            'email' => 'eka.putri@sipesma.com',
            'nip' => '198508008',
            'fakultas' => 'SI',
            'role' => 'dosen',
            'password' => Hash::make('dosen123')
        ]);

        User::create([
            'name' => 'Dr. Fajar Rahman, M.T (Penguji 2)',
            'email' => 'fajar.rahman@sipesma.com',
            'nip' => '198509009',
            'fakultas' => 'SI',
            'role' => 'dosen',
            'password' => Hash::make('dosen123')
        ]);

        User::create([
            'name' => 'Prof. Gita Sari, Ph.D (Ketua Penguji)',
            'email' => 'gita.sari@sipesma.com',
            'nip' => '198510010',
            'fakultas' => 'SI',
            'role' => 'dosen',
            'password' => Hash::make('dosen123')
        ]);

        // Mahasiswa akan didaftarkan oleh admin, tidak perlu seed dummy data
        // Data mahasiswa akan dibuat saat admin menambahkan user baru

        // Sample Announcements
        \App\Models\Announcement::create([
            'title' => 'Pengumuman Jadwal Sidang',
            'content' => 'Jadwal sidang periode ini telah tersedia. Silakan cek jadwal masing-masing di menu sidang.',
            'type' => 'info',
            'is_active' => true
        ]);

        \App\Models\Announcement::create([
            'title' => 'Batas Waktu Pendaftaran',
            'content' => 'Batas waktu pendaftaran sidang adalah tanggal 31 Januari 2026. Pastikan semua berkas sudah lengkap.',
            'type' => 'warning',
            'is_active' => true
        ]);
    }
}