@extends('layouts.admin')

@section('header')
    <h2 class="h4 mb-0 fw-bold text-dark">Manajemen Pengguna</h2>
    <div class="d-flex gap-2">
        <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm rounded-pill" placeholder="Cari nama/email..." value="{{ request('search') }}">
            <select name="status" class="form-select form-select-sm rounded-pill" style="width: auto;">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">Filter</button>
        </form>
    </div>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Nama</th>
                        <th>Email</th>
                        <th>No. Wallet</th>
                        <th>Saldo</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px;">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <span class="fw-semibold">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="text-muted small">{{ $user->email }}</td>
                        <td class="font-monospace small">{{ $user->wallet?->wallet_number ?? '-' }}</td>
                        <td class="fw-bold">Rp {{ number_format($user->wallet?->balance ?? 0, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $user->status === 'active' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-light rounded-pill px-3">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Tidak ada data pengguna.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 p-3">
            {{ $users->withQueryString()->links() }}
        </div>
    </div>
@endsection