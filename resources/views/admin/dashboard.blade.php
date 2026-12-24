@extends('layouts.admin')

@section('header')
    <h2 class="h4 mb-0 fw-bold text-dark">Dashboard Administrator</h2>
    <span class="badge bg-primary rounded-pill px-3 py-2">{{ now()->format('d M Y') }}</span>
@endsection

@section('content')
    <!-- Statistik Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small fw-semibold mb-1">Total Pengguna</p>
                            <h3 class="fw-bold mb-0">{{ number_format($stats['total_users']) }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-2 rounded-3 text-primary">
                            <i class="bi bi-people-fill fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small fw-semibold mb-1">Total Saldo Sistem</p>
                            <h3 class="fw-bold mb-0 text-success">Rp {{ number_format($stats['total_balance'], 0, ',', '.') }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-2 rounded-3 text-success">
                            <i class="bi bi-wallet2 fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small fw-semibold mb-1">Top Up Pending</p>
                            <h3 class="fw-bold mb-0 text-warning">{{ $stats['pending_top_ups'] }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-2 rounded-3 text-warning">
                            <i class="bi bi-arrow-down-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small fw-semibold mb-1">Withdraw Pending</p>
                            <h3 class="fw-bold mb-0 text-danger">{{ $stats['pending_withdrawals'] }}</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-2 rounded-3 text-danger">
                            <i class="bi bi-arrow-up-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Aktivitas Terbaru -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom-0 pt-4 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">Aktivitas Transaksi Terbaru</h5>
            <a href="{{ route('admin.transactions.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
        </div>
        <div class="card-body px-4 pb-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-0">Waktu</th>
                            <th>Pengguna</th>
                            <th>Tipe</th>
                            <th>Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentActivities as $act)
                        <tr>
                            <td class="ps-0 small text-muted">{{ $act['created_at']->diffForHumans() }}</td>
                            <td class="fw-semibold">{{ $act['user_name'] }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $act['type'] === 'top_up' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                    {{ ucfirst($act['type']) }}
                                </span>
                            </td>
                            <td class="fw-bold">Rp {{ number_format($act['amount'], 0, ',', '.') }}</td>
                            <td>
                                @if($act['status'] === 'approved' || $act['status'] === 'success')
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Disetujui</span>
                                @elseif($act['status'] === 'rejected')
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill">Ditolak</span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill">Pending</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada aktivitas transaksi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection