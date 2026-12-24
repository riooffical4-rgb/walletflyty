<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0 fw-bold text-dark">Pengaturan Profil</h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="row g-4">
                
                <!-- KOLOM KIRI: INFO PROFIL & KEAMANAN -->
                <div class="col-lg-4 space-y-4">
                    
                    <!-- Kartu Info Profil -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold mb-0"><i class="bi bi-person-circle me-2 text-primary"></i> Informasi Pribadi</h5>
                        </div>
                        <div class="card-body p-4">
                            <form method="post" action="{{ route('profile.update') }}">
                                @csrf @method('patch')
                                
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control form-control-sm" value="{{ old('name', $user->name) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Email</label>
                                    <input type="email" name="email" class="form-control form-control-sm" value="{{ old('email', $user->email) }}" required>
                                </div>

                                <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill">Simpan Perubahan</button>
                            </form>
                        </div>
                    </div>

                    <!-- Kartu Keamanan -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold mb-0"><i class="bi bi-shield-lock me-2 text-warning"></i> Keamanan</h5>
                        </div>
                        <div class="card-body p-4">
                            <form method="post" action="{{ route('password.update') }}">
                                @csrf @method('put')
                                
                                <div class="mb-2">
                                    <input type="password" name="current_password" class="form-control form-control-sm" placeholder="Password Lama" required>
                                </div>
                                <div class="mb-2">
                                    <input type="password" name="password" class="form-control form-control-sm" placeholder="Password Baru" required>
                                </div>
                                <div class="mb-3">
                                    <input type="password" name="password_confirmation" class="form-control form-control-sm" placeholder="Konfirmasi Password" required>
                                </div>

                                <button type="submit" class="btn btn-warning text-dark btn-sm w-100 rounded-pill">Update Password</button>
                            </form>
                        </div>
                    </div>

                </div>

                <!-- KOLOM KANAN: MANAJEMEN REKENING BANK -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                        <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="fw-bold mb-0"><i class="bi bi-credit-card-2-front me-2 text-info"></i> Rekening Bank Saya</h5>
                                <p class="text-muted small mb-0">Kelola rekening tujuan penarikan dana Anda.</p>
                            </div>
                            <button class="btn btn-outline-primary btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addBankModal">
                                <i class="bi bi-plus-lg"></i> Tambah Rekening
                            </button>
                        </div>
                        
                        <div class="card-body p-4">
                            @if($bankAccounts->isEmpty())
                                <div class="text-center py-5 bg-light rounded-3 border border-dashed">
                                    <i class="bi bi-bank fs-1 text-muted opacity-50"></i>
                                    <p class="text-muted mt-2 mb-0">Belum ada rekening bank terdaftar.</p>
                                </div>
                            @else
                                <div class="row g-3">
                                    @foreach($bankAccounts as $account)
                                    <div class="col-md-6">
                                        <div class="card h-100 border {{ $account->is_primary ? 'border-primary' : 'border-light' }} shadow-sm rounded-3 position-relative">
                                            @if($account->is_primary)
                                                <span class="position-absolute top-0 end-0 m-3 badge bg-primary rounded-pill">Utama</span>
                                            @endif
                                            
                                            <div class="card-body">
                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="bg-light p-2 rounded-circle me-3">
                                                        <i class="bi bi-bank text-primary fs-4"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="fw-bold mb-0">{{ $account->bank_name }}</h6>
                                                        <small class="text-muted font-monospace">{{ $account->account_number }}</small>
                                                    </div>
                                                </div>
                                                
                                                <p class="small text-muted mb-3">a.n {{ $account->account_holder }}</p>
                                                
                                                <div class="d-flex gap-2">
                                                    @if(!$account->is_primary)
                                                        <form action="{{ route('wallet.bank-accounts.set-primary', $account) }}" method="POST">
                                                            @csrf @method('PUT')
                                                            <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill">Jadikan Utama</button>
                                                        </form>
                                                    @endif
                                                    
                                                    <form action="{{ route('wallet.bank-accounts.destroy', $account) }}" method="POST" onsubmit="return confirm('Hapus rekening ini?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH REKENING -->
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
                            <label class="form-label fw-semibold small">Nama Bank</label>
                            <input type="text" name="bank_name" class="form-control" placeholder="Contoh: BCA, Mandiri" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Nomor Rekening</label>
                            <input type="text" name="account_number" class="form-control" placeholder="Contoh: 1234567890" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Nama Pemilik Rekening</label>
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