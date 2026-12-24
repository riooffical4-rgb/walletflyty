<x-app-layout>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Rekening Bank</h4>
            <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#addBankModal">
                <i class="bi bi-plus-lg me-2"></i>Tambah Rekening
            </button>
        </div>

        @if($accounts->isEmpty())
            <div class="card border-0 shadow-sm rounded-4 text-center p-5">
                <i class="bi bi-bank fs-1 text-muted mb-3 d-block"></i>
                <h5 class="text-muted">Belum ada rekening bank</h5>
                <p class="text-muted small">Tambahkan rekening untuk melakukan penarikan saldo.</p>
            </div>
        @else
            <div class="row g-3">
                @foreach($accounts as $acc)
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 {{ $acc->is_primary ? 'border-primary border-2' : '' }}">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-light p-2 rounded-3">
                                    <i class="bi bi-bank fs-4 text-primary"></i>
                                </div>
                                @if($acc->is_primary)
                                    <span class="badge bg-primary rounded-pill">Utama</span>
                                @endif
                            </div>
                            
                            <h5 class="fw-bold mb-1">{{ $acc->bank_name }}</h5>
                            <p class="text-muted mb-1 font-monospace">{{ $acc->account_number }}</p>
                            <p class="small text-muted mb-3">a.n {{ $acc->account_holder }}</p>
                            
                            <div class="d-flex gap-2">
                                @if(!$acc->is_primary)
                                    <form action="{{ route('wallet.bank-accounts.set-primary', $acc) }}" method="POST" class="flex-fill">
                                        @csrf @method('PUT')
                                        <button type="submit" class="btn btn-outline-primary btn-sm w-100 rounded-pill">Jadikan Utama</button>
                                    </form>
                                @endif
                                <form action="{{ route('wallet.bank-accounts.destroy', $acc) }}" method="POST" onsubmit="return confirm('Hapus rekening ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Modal Tambah Rekening -->
    <div class="modal fade" id="addBankModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0">
                <form action="{{ route('wallet.bank-accounts.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Tambah Rekening Bank</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Bank</label>
                            <input type="text" name="bank_name" class="form-control" placeholder="Contoh: BCA, Mandiri" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor Rekening</label>
                            <input type="text" name="account_number" class="form-control" placeholder="Contoh: 1234567890" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Pemilik Rekening</label>
                            <input type="text" name="account_holder" class="form-control" placeholder="Sesuai buku tabungan" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>