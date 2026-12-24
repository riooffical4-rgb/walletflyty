<x-app-layout>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <!-- Kartu Wallet Virtual -->
                <div class="card bg-dark text-white shadow-lg border-0 rounded-4 mb-4 overflow-hidden position-relative">
                    <div class="card-body p-5">
                        <div class="d-flex justify-content-between align-items-start mb-5">
                            <div>
                                <p class="mb-1 opacity-75 small text-uppercase tracking-wider">Walletify Balance</p>
                                <h2 class="fw-bold mb-0">Rp {{ number_format($wallet->balance, 2, ',', '.') }}</h2>
                            </div>
                            <i class="bi bi-wallet2 fs-1 opacity-50"></i>
                        </div>
                        
                        <div class="mt-4">
                            <p class="small opacity-75 mb-1">Nomor Wallet</p>
                            <div class="d-flex align-items-center gap-3">
                                <h4 class="letter-spacing-2 mb-0 font-monospace">{{ $wallet->wallet_number }}</h4>
                                <button class="btn btn-sm btn-light btn-icon rounded-circle" onclick="navigator.clipboard.writeText('{{ $wallet->wallet_number }}')" title="Salin">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <span class="badge {{ $wallet->status === 'active' ? 'bg-success' : 'bg-danger' }} px-3 py-2 rounded-pill">
                                {{ ucfirst($wallet->status) }}
                            </span>
                        </div>
                    </div>
                    <!-- Decorative Circles -->
                    <div class="position-absolute top-0 end-0 translate-middle-y me-n5 opacity-10">
                        <i class="bi bi-circle-fill" style="font-size: 15rem;"></i>
                    </div>
                </div>

                <!-- Statistik Ringkas -->
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body text-center p-4">
                                <p class="text-muted small mb-2">Total Pemasukan</p>
                                <h5 class="fw-bold text-success mb-0">Rp {{ number_format($stats['total_in'], 0, ',', '.') }}</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body text-center p-4">
                                <p class="text-muted small mb-2">Total Pengeluaran</p>
                                <h5 class="fw-bold text-danger mb-0">Rp {{ number_format($stats['total_out'], 0, ',', '.') }}</h5>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">Aksi Cepat</h6>
                        <div class="d-grid gap-2 d-md-flex">
                            <a href="{{ route('wallet.top-up.create') }}" class="btn btn-success flex-fill"><i class="bi bi-plus-lg me-2"></i>Top Up</a>
                            <a href="{{ route('wallet.transfer.create') }}" class="btn btn-primary flex-fill"><i class="bi bi-send me-2"></i>Transfer</a>
                            
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>