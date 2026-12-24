@extends('layouts.admin')

@section('header')
    <h2 class="h4 mb-0 fw-bold text-dark">Verifikasi Top Up</h2>
    <div class="btn-group rounded-pill shadow-sm">
        <a href="{{ route('admin.top-ups.index', ['status' => 'pending']) }}" class="btn btn-sm {{ request('status', 'pending') == 'pending' ? 'btn-warning text-dark' : 'btn-light' }}">Pending</a>
        <a href="{{ route('admin.top-ups.index', ['status' => 'approved']) }}" class="btn btn-sm {{ request('status') == 'approved' ? 'btn-success' : 'btn-light' }}">Disetujui</a>
        <a href="{{ route('admin.top-ups.index', ['status' => 'rejected']) }}" class="btn btn-sm {{ request('status') == 'rejected' ? 'btn-danger' : 'btn-light' }}">Ditolak</a>
    </div>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Tanggal</th>
                        <th>Pengguna</th>
                        <th>Nominal</th>
                        <th>Bukti Bayar</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topUps as $topUp)
                    <tr>
                        <td class="ps-4 small text-muted">{{ $topUp->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <div class="fw-semibold">{{ $topUp->user->name }}</div>
                            <small class="text-muted">{{ $topUp->wallet->wallet_number }}</small>
                        </td>
                        <td class="fw-bold text-primary">Rp {{ number_format($topUp->amount, 0, ',', '.') }}</td>
                        <td>
                            @if($topUp->payment_proof)
                                <a href="{{ Storage::url($topUp->payment_proof) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="bi bi-image me-1"></i> Lihat
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge rounded-pill 
                                {{ $topUp->status === 'approved' ? 'bg-success bg-opacity-10 text-success' : 
                                   ($topUp->status === 'rejected' ? 'bg-danger bg-opacity-10 text-danger' : 'bg-warning bg-opacity-10 text-warning') }}">
                                {{ ucfirst($topUp->status) }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            @if($topUp->status === 'pending')
                                <div class="d-flex gap-2 justify-content-end">
                                    <form method="POST" action="{{ route('admin.top-ups.approve', $topUp) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success rounded-pill px-3" onclick="return confirm('Setujui top up ini?')">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-danger rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $topUp->id }}">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>

                                <!-- Modal Reject -->
                                <div class="modal fade" id="rejectModal{{ $topUp->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content rounded-4 border-0">
                                            <form method="POST" action="{{ route('admin.top-ups.reject', $topUp) }}">
                                                @csrf
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title fw-bold">Tolak Top Up</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <label class="form-label small fw-semibold">Alasan Penolakan</label>
                                                    <textarea name="rejection_reason" class="form-control" rows="3" required placeholder="Jelaskan alasan penolakan..."></textarea>
                                                </div>
                                                <div class="modal-footer border-0 pt-0">
                                                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger rounded-pill px-4">Kirim Penolakan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted small">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Tidak ada data top up.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 p-3">
            {{ $topUps->withQueryString()->links() }}
        </div>
    </div>
@endsection