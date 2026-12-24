<x-app-layout>
    <div class="py-5">
        <div class="container">
            
            <!-- Hero Section: Sambutan Personal -->
            <div class="row align-items-center mb-5">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold text-dark mb-3">
                        Halo, {{ Auth::user()->name }}! 👋
                    </h1>
                    <p class="lead text-muted mb-4">
                        Selamat datang kembali di Walletify. Kelola keuangan digital Anda dengan aman, cepat, dan transparan hari ini.
                    </p>
                    
                    <!-- Quick Actions Buttons -->
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('wallet.top-up.create') }}" class="btn btn-primary btn-lg px-4 rounded-pill shadow-sm d-flex align-items-center">
                            <i class="bi bi-plus-circle-fill me-2"></i> Top Up Saldo
                        </a>
                        <a href="{{ route('wallet.transfer.create') }}" class="btn btn-outline-primary btn-lg px-4 rounded-pill d-flex align-items-center">
                            <i class="bi bi-arrow-left-right me-2"></i> Transfer Dana
                        </a>
                    </div>
                </div>
                
                <!-- Mini Balance Card (Disembunyikan tapi tetap ada datanya) -->
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="card border-0 shadow-sm rounded-4 bg-gradient-primary text-white overflow-hidden position-relative">
                        <div class="card-body p-4">
                            <div class="position-absolute top-0 end-0 p-3 opacity-25">
                                <i class="bi bi-wallet2 fs-1"></i>
                            </div>
                            <p class="small opacity-75 mb-1">Total Saldo Aktif</p>
                            <h3 class="fw-bold mb-0">Rp {{ number_format($stats['balance'], 0, ',', '.') }}</h3>
                            <div class="mt-3 pt-3 border-top border-white border-opacity-25 d-flex justify-content-between small">
                                <span>Masuk: Rp {{ number_format($stats['total_in'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <style>.bg-gradient-primary { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); }</style>
                    </div>
                </div>
            </div>

            <!-- Fitur Unggulan & Aktivitas -->
            <div class="row g-4">
                <!-- Kolom Kiri: Info Fitur -->
                

                <!-- Kolom Kanan: Aktivitas Terbaru -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-white border-bottom-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0">Aktivitas Terakhir</h5>
                            <a href="{{ route('wallet.history') }}" class="btn btn-sm btn-link text-decoration-none">Lihat Semua</a>
                        </div>
                        <div class="card-body px-4 pb-4">
                            @if($recentTransactions->isEmpty())
                                <div class="text-center py-5 text-muted">
                                    <i class="bi bi-receipt fs-1 d-block mb-3 opacity-25"></i>
                                    <p>Belum ada riwayat transaksi.</p>
                                    <a href="{{ route('wallet.top-up.create') }}" class="btn btn-sm btn-outline-primary rounded-pill">Mulai Top Up</a>
                                </div>
                            @else
                                <div class="list-group list-group-flush">
                                    @foreach($recentTransactions as $tx)
                                    <a href="{{ route('wallet.transaction.show', $tx->reference_code) }}" class="list-group-item list-group-item-action px-0 py-3 border-bottom d-flex align-items-center">
                                        <div class="rounded-circle p-2 me-3 
                                            {{ in_array($tx->type, ['top_up', 'transfer_in']) ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                            <i class="bi {{ in_array($tx->type, ['top_up', 'transfer_in']) ? 'bi-arrow-down-left' : 'bi-arrow-up-right' }}"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 fw-semibold small">{{ str_replace('_', ' ', ucfirst($tx->type)) }}</h6>
                                            <small class="text-muted">{{ $tx->created_at->format('d M Y, H:i') }}</small>
                                        </div>
                                        <div class="text-end">
                                            <h6 class="mb-1 fw-bold small {{ in_array($tx->type, ['top_up', 'transfer_in']) ? 'text-success' : 'text-danger' }}">
                                                {{ in_array($tx->type, ['top_up', 'transfer_in']) ? '+' : '-' }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                            </h6>
                                        </div>
                                    </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>