@extends('layouts.admin')

@section('header')
    <h2 class="h4 mb-0 fw-bold text-dark">Monitoring Transaksi</h2>
    <form method="GET" action="{{ route('admin.transactions.index') }}" class="row g-2 align-items-end">
        <div class="col-auto">
            <select name="type" class="form-select form-select-sm rounded-pill">
                <option value="">Semua Jenis</option>
                <option value="top_up" {{ request('type')=='top_up'?'selected':'' }}>Top Up</option>
                <option value="transfer_in" {{ request('type')=='transfer_in'?'selected':'' }}>Transfer Masuk</option>
                <option value="transfer_out" {{ request('type')=='transfer_out'?'selected':'' }}>Transfer Keluar</option>
                <option value="withdraw" {{ request('type')=='withdraw'?'selected':'' }}>Withdraw</option>
            </select>
        </div>
        <div class="col-auto">
            <input type="date" name="start_date" class="form-control form-control-sm rounded-pill" value="{{ request('start_date') }}">
        </div>
        <div class="col-auto">
            <input type="date" name="end_date" class="form-control form-control-sm rounded-pill" value="{{ request('end_date') }}">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">Filter</button>
        </div>
    </form>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Referensi</th>
                        <th>Wallet</th>
                        <th>Jenis</th>
                        <th>Nominal</th>
                        <th>Saldo Akhir</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $tx)
                    <tr>
                        <td class="ps-4 font-monospace small text-muted">{{ $tx->reference_code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $tx->wallet->user->name ?? 'Unknown' }}</div>
                            <small class="text-muted">{{ $tx->wallet->wallet_number ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge rounded-pill 
                                {{ in_array($tx->type, ['top_up', 'transfer_in']) ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                {{ str_replace('_', ' ', ucfirst($tx->type)) }}
                            </span>
                        </td>
                        <td class="fw-bold {{ in_array($tx->type, ['top_up', 'transfer_in']) ? 'text-success' : 'text-danger' }}">
                            {{ in_array($tx->type, ['top_up', 'transfer_in']) ? '+' : '-' }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                        </td>
                        <td class="text-muted small">Rp {{ number_format($tx->balance_after, 0, ',', '.') }}</td>
                        <td class="small text-muted">{{ $tx->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Tidak ada transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 p-3">
            {{ $transactions->withQueryString()->links() }}
        </div>
    </div>
@endsection