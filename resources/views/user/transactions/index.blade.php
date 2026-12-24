<x-app-layout>
    <div class="container py-4">
        <h4 class="fw-bold mb-4">Riwayat Transaksi</h4>
        
        <!-- Filter Bar -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3">
                <form action="{{ route('wallet.history') }}" method="GET" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Jenis</label>
                        <select name="type" class="form-select form-select-sm">
                            <option value="">Semua Jenis</option>
                            <option value="top_up" {{ request('type')=='top_up'?'selected':'' }}>Top Up</option>
                            <option value="transfer_in" {{ request('type')=='transfer_in'?'selected':'' }}>Transfer Masuk</option>
                            <option value="transfer_out" {{ request('type')=='transfer_out'?'selected':'' }}>Transfer Keluar</option>
                            <option value="withdraw" {{ request('type')=='withdraw'?'selected':'' }}>Withdraw</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Dari Tanggal</label>
                        <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table Transaksi -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Tanggal</th>
                            <th>Referensi</th>
                            <th>Jenis</th>
                            <th>Keterangan</th>
                            <th class="text-end">Nominal</th>
                            <th class="text-end pe-4">Saldo Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $tx)
                        <tr class="cursor-pointer" onclick="window.location='{{ route('wallet.transaction.show', $tx->reference_code) }}'">
                            <td class="ps-4">
                                <div class="fw-semibold">{{ $tx->created_at->format('d M Y') }}</div>
                                <small class="text-muted">{{ $tx->created_at->format('H:i') }}</small>
                            </td>
                            <td><small class="font-monospace text-muted">{{ $tx->reference_code }}</small></td>
                            <td>
                                <span class="badge rounded-pill 
                                    {{ $tx->type === 'top_up' || $tx->type === 'transfer_in' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                    {{ str_replace('_', ' ', ucfirst($tx->type)) }}
                                </span>
                            </td>
                            <td class="text-muted small">{{ Str::limit($tx->description, 30) }}</td>
                            <td class="text-end fw-bold {{ $tx->type === 'top_up' || $tx->type === 'transfer_in' ? 'text-success' : 'text-danger' }}">
                                {{ $tx->type === 'top_up' || $tx->type === 'transfer_in' ? '+' : '-' }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                            </td>
                            <td class="text-end pe-4 text-muted small">Rp {{ number_format($tx->balance_after, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Tidak ada transaksi yang sesuai filter.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white border-0 p-3">
                {{ $transactions->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-app-layout>