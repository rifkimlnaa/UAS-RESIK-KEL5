<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Menggunakan metode instansiasi langsung untuk melewati proteksi $fillable
        $user = new User();
        $user->name = 'Administrator Resik';
        $user->email = 'admin@resik.com';
        $user->password = Hash::make('passwordadmin123');
        $user->role = 'admin';
        $user->poin = 0; // Dipastikan terisi langsung ke database
        $user->save();
    }
}