<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureWalletActiveMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Pastikan user punya wallet dan statusnya active
        if ($user && (!$user->wallet || $user->wallet->status !== 'active')) {
            return redirect()->route('dashboard')->with('error', 'Wallet Anda sedang dinonaktifkan. Tidak dapat melakukan transaksi.');
        }

        return $next($request);
    }
}