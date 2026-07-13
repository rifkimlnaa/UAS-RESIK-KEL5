<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LaporanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Petugas Kebersihan',
            'email' => 'petugas@resik.com',
            'password' => bcrypt('password'),
            'role' => 'petugas',
            'poin' => 0
        ]);

        // Buat 1 User Warga
        $warga = \App\Models\User::create([
            'name' => 'Hadi Shiddiq',
            'email' => 'hadi@resik.com',
            'password' => bcrypt('password'),
            'role' => 'warga',
            'poin' => 1250
        ]);

        // Buat Contoh Laporan
        \App\Models\Laporan::create([
            'user_id' => $warga->id,
            'judul_laporan' => 'Tumpukan Sampah di Irigasi',
            'deskripsi' => 'Sampah plastik menyumbat saluran air.',
            'foto' => 'sampah/dummy.jpg', // Pastikan ada file di storage jika ingin tampil
            'latitude' => '-7.4244',
            'longitude' => '109.2302',
            'alamat_lokasi' => 'Jl. Melati No. 10, Purwokerto',
            'status' => 'menunggu'
        ]);
    }
}
