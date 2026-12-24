<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\WalletService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PublicSeeder extends Seeder
{
    protected WalletService $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    public function run(): void
    {
        $users = [
            ['name' => 'Budi Santoso', 'email' => 'budi@walletify.com'],
            ['name' => 'Siti Aminah', 'email' => 'siti@walletify.com'],
            ['name' => 'Andi Pratama', 'email' => 'andi@walletify.com'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi@walletify.com'],
            ['name' => 'Rizky Fauzan', 'email' => 'rizky@walletify.com'],
            ['name' => 'Putri Wulandari', 'email' => 'putri@walletify.com'],
            ['name' => 'Agus Setiawan', 'email' => 'agus@walletify.com'],
            ['name' => 'Nina Marlina', 'email' => 'nina@walletify.com'],
            ['name' => 'Hendra Gunawan', 'email' => 'hendra@walletify.com'],
            ['name' => 'Maya Sari', 'email' => 'maya@walletify.com'],
        ];

        foreach ($users as $userData) {
            if (!User::where('email', $userData['email'])->exists()) {
                $user = User::create([
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => Hash::make('password123'),
                    'role' => 'user',
                    'status' => 'active',
                    'phone' => '08' . rand(100000000, 999999999),
                    'email_verified_at' => now(),
                ]);

                // Auto-create wallet
                $this->walletService->createWallet($user);

                // Auto-create Rekening Bank Unik untuk Seeder
                $randomAcc = str_pad(mt_rand(0, 9999999999), 10, '0', STR_PAD_LEFT);
                
                $user->bankAccounts()->create([
                    'bank_name'      => 'Bank Central Asia',
                    'account_number' => $randomAcc, 
                    'account_holder' => $user->name,
                    'is_primary'     => true,
                ]);
                
                $this->command->info("✅ User {$userData['name']} created with wallet & bank account.");
            }
        }

        $this->command->warn('🔑 Password default semua user: password123');
    }
}