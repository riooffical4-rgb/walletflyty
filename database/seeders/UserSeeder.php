<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah admin sudah ada agar tidak duplikat saat seed berulang
        if (!User::where('email', 'admin@walletify.com')->exists()) {
            User::create([
                'name' => 'Administrator Walletify',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('1234567890'), // Password default
                'role' => 'admin',
                'status' => 'active',
                'phone' => '081234567890',
                'email_verified_at' => now(),
            ]);
        }

        $this->command->info('✅ Akun Admin berhasil dibuat!');
        $this->command->warn('Email: admin@gmail.com');
        $this->command->warn('Password: 1234567890');
    }
}