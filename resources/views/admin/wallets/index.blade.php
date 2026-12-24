@extends('layouts.admin')

@section('header')
    <h2 class="h4 mb-0 fw-bold text-dark">Monitoring Wallet</h2>
    <form method="GET" action="{{ route('admin.wallets.index') }}" class="d-flex gap-2">
        <input type="text" name="search" class="form-control form-control-sm rounded-pill" placeholder="Cari nomor wallet..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">Cari</button>
    </form>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Nomor Wallet</th>
                        <th>Pemilik</th>
                        <th>Saldo</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wallets as $wallet)
                    <tr>
                        <td class="ps-4 font-monospace fw-semibold">{{ $wallet->wallet_number }}</td>
                        <td>
                            <div class="fw-semibold">{{ $wallet->user->name }}</div>
                            <small class="text-muted">{{ $wallet->user->email }}</small>
                        </td>
                        <td class="fw-bold">Rp {{ number_format($wallet->balance, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $wallet->status === 'active' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                {{ ucfirst($wallet->status) }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <form method="POST" action="{{ route('admin.wallets.toggle-status', $wallet) }}">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-sm {{ $wallet->status === 'active' ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-pill px-3">
                                    {{ $wallet->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Tidak ada data wallet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 p-3">
            {{ $wallets->withQueryString()->links() }}
        </div>
    </div>
@endsection