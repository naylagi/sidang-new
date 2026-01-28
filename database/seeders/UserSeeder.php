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

        // Dosen IF
        User::create([
            'name' => 'Dr. Ahmad Fauzi, M.Kom',
            'nip' => '198501001',
            'fakultas' => 'IF',
            'role' => 'dosen',
            'password' => Hash::make('dosen123')
        ]);

        User::create([
            'name' => 'Dr. Budi Santoso, Ph.D',
            'nip' => '198503003',
            'fakultas' => 'IF',
            'role' => 'dosen',
            'password' => Hash::make('dosen123')
        ]);

        // Dosen SI
        User::create([
            'name' => 'Dr. Siti Nurhaliza, M.T',
            'nip' => '198502002',
            'fakultas' => 'SI',
            'role' => 'dosen',
            'password' => Hash::make('dosen123')
        ]);

        User::create([
            'name' => 'Prof. Maya Sari, Ph.D',
            'nip' => '198504004',
            'fakultas' => 'SI',
            'role' => 'dosen',
            'password' => Hash::make('dosen123')
        ]);

        // Mahasiswa
        $mahasiswa = [
            ['name' => 'Ahmad Rizki Pratama', 'nim' => '2021001'],
            ['name' => 'Siti Nurhaliza Putri', 'nim' => '2021002'],
            ['name' => 'Budi Santoso Wijaya', 'nim' => '2021003'],
            ['name' => 'Maya Sari Dewi', 'nim' => '2021004'],
            ['name' => 'Andi Firmansyah', 'nim' => '2021005'],
            ['name' => 'Dewi Lestari', 'nim' => '2020001'],
            ['name' => 'Reza Fahlevi', 'nim' => '2020002'],
            ['name' => 'Indira Kusuma', 'nim' => '2020003'],
            ['name' => 'Fajar Nugroho', 'nim' => '2019001'],
            ['name' => 'Rina Maharani', 'nim' => '2019002']
        ];

        foreach ($mahasiswa as $mhs) {
            User::create([
                'name' => $mhs['name'],
                'nim' => $mhs['nim'],
                'prodi' => 'Teknik Informatika',
                'semester' => 8,
                'no_hp' => '081234567890',
                'role' => 'mahasiswa',
                'password' => Hash::make('password123')
            ]);
        }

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