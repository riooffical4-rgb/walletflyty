<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    protected WalletService $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 1. Buat User
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', 
            'status' => 'active',
        ]);

        // 2. Auto-create Wallet
        $this->walletService->createWallet($user);

        // 3. Auto-create Rekening Bank Unik & Personal
        // Generate nomor rekening acak 10 digit (misal: 8372910456)
        $randomAccountNumber = str_pad(mt_rand(0, 9999999999), 10, '0', STR_PAD_LEFT);

        $user->bankAccounts()->create([
            'bank_name'      => 'Bank Central Asia', // Bank default sistem
            'account_number' => $randomAccountNumber, // Nomor unik per user
            'account_holder' => $user->name,          // Nama sesuai pendaftar
            'is_primary'     => true,                 // Langsung jadi rekening utama
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->intended(route('dashboard', absolute: false));
    }
}