<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransferRequest;
use App\Notifications\TransferReceivedNotification;
use App\Notifications\TransferSentNotification;
use App\Services\TransferService;
use Illuminate\Support\Facades\Auth;

class TransferController extends Controller
{
    protected TransferService $transferService;

    public function __construct(TransferService $transferService)
    {
        $this->transferService = $transferService;
    }

    /**
     * Tampilkan form transfer
     */
    public function create()
    {
        return view('user.wallet.transfer.create');
    }

    /**
     * Proses transfer antar pengguna
     */
    public function store(TransferRequest $request)
    {
        try {
            // 1. Eksekusi logika bisnis transfer (ledger, validasi saldo, dll)
            $result = $this->transferService->transfer(
                sender: Auth::user(),
                destination: $request->destination,
                amount: $request->amount,
                note: $request->note ?? ''
            );

            // 2. Kirim notifikasi ke PENGIRIM (Transfer Berhasil)
            Auth::user()->notify(
                new TransferSentNotification($result['outgoing'], $result['receiver_name'])
            );

            // 3. Kirim notifikasi ke PENERIMA (Uang Masuk)
            $result['receiver_user']->notify(
                new TransferReceivedNotification($result['incoming'], Auth::user()->name)
            );

            // 4. Redirect ke halaman detail transaksi
            return redirect()
                ->route('wallet.transaction.show', $result['outgoing']->reference_code)
                ->with('success', "Transfer Rp " . number_format($request->amount, 0, ',', '.') . " ke {$result['receiver_name']} berhasil.");

        } catch (\InvalidArgumentException $e) {
            // Error validasi bisnis (saldo kurang, penerima tidak ditemukan, dll)
            return back()
                ->withErrors(['destination' => $e->getMessage()])
                ->withInput();

        } catch (\Exception $e) {
            // Error sistem/database yang tidak terduga
            return back()
                ->withErrors(['error' => 'Terjadi kesalahan sistem saat memproses transfer. Silakan coba lagi.']);
        }
    }
}