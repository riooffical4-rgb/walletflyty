<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TopUp;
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

    public function index(Request $request)
    {
        $query = TopUp::with(['user', 'wallet']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $topUps = $query->latest()->paginate(15)->withQueryString();
        return view('admin.top-ups.index', compact('topUps'));
    }

    public function approve(TopUp $topUp)
    {
        try {
            $this->topUpService->approve($topUp, Auth::user());
            return back()->with('success', 'Top up berhasil disetujui dan saldo telah ditambahkan.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function reject(Request $request, TopUp $topUp)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);
        
        try {
            $this->topUpService->reject($topUp, Auth::user(), $validated['rejection_reason']);
            return back()->with('success', 'Top up berhasil ditolak.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}