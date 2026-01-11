<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah admin sudah ada, kalau belum buat
        User::firstOrCreate(
            ['email' => 'admin@kantor.com'], // kondisi unik
            [
                'name'     => 'Admin',
                'password' => bcrypt('password'),
                'role'     => 'admin',
            ]
        );

        $this->command->info('Seeder Admin berhasil dijalankan.');
    }
}
