<?php

namespace App\Http\Controllers;

use App\Http\Requests\TopUpRequest;
use App\Services\TopUpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TopUpController extends Controller
{
    protected TopUpService $topUpService;

    public function __construct(TopUpService $topUpService)
    {
        $this->topUpService = $topUpService;
    }

    /**
     * Tampilkan form top up instan
     */
    public function create()
    {
        return view('user.wallet.top-up.create');
    }

    /**
     * Proses top up instan (Saldo langsung bertambah)
     */
    public function store(TopUpRequest $request)
    {
        try {
            // Panggil service untuk memproses penambahan saldo secara atomic
            $this->topUpService->processInstantTopUp(
                user: Auth::user(),
                amount: $request->amount
            );
            
            return redirect()->route('wallet.show')
                ->with('success', 'Top up sebesar Rp ' . number_format($request->amount, 0, ',', '.') . ' berhasil ditambahkan!');
                
        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * ADMIN: Daftar riwayat top up (Untuk monitoring saja)
     */
    public function index(Request $request)
    {
        $query = \App\Models\TopUp::with(['user', 'wallet']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $topUps = $query->latest()->paginate(15)->withQueryString();
        return view('admin.top-ups.index', compact('topUps'));
    }
}