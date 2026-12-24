<x-app-layout>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <a href="{{ url()->previous() }}" class="btn btn-link text-decoration-none mb-3 ps-0">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>

                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <!-- Header Status -->
                    <div class="card-header text-center py-4 
                        {{ $transaction->status === 'success' ? 'bg-success text-white' : 'bg-danger text-white' }}">
                        <div class="mb-2">
                            <i class="bi {{ $transaction->status === 'success' ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}" style="font-size: 3rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-0">{{ ucfirst($transaction->status) }}</h4>
                        <small class="opacity-75">{{ $transaction->created_at->format('d M Y, H:i:s') }}</small>
                    </div>

                    <div class="card-body p-4">
                        <!-- Nominal Besar -->
                        <div class="text-center mb-4 pb-4 border-bottom">
                            <p class="text-muted small mb-1">NOMINAL TRANSAKSI</p>
                            <h2 class="fw-bold {{ $transaction->type === 'top_up' || $transaction->type === 'transfer_in' ? 'text-success' : 'text-danger' }}">
                                {{ $transaction->type === 'top_up' || $transaction->type === 'transfer_in' ? '+' : '-' }} Rp {{ number_format($transaction->amount, 2, ',', '.') }}
                            </h2>
                        </div>

                        <!-- Detail Grid -->
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <p class="text-muted small mb-1">Jenis Transaksi</p>
                                <p class="fw-semibold mb-0">{{ str_replace('_', ' ', ucfirst($transaction->type)) }}</p>
                            </div>
                            <div class="col-6 text-end">
                                <p class="text-muted small mb-1">Kode Referensi</p>
                                <p class="fw-semibold font-monospace mb-0">{{ $transaction->reference_code }}</p>
                            </div>
                            <div class="col-6">
                                <p class="text-muted small mb-1">Saldo Sebelum</p>
                                <p class="fw-semibold mb-0">Rp {{ number_format($transaction->balance_before, 2, ',', '.') }}</p>
                            </div>
                            <div class="col-6 text-end">
                                <p class="text-muted small mb-1">Saldo Sesudah</p>
                                <p class="fw-semibold mb-0">Rp {{ number_format($transaction->balance_after, 2, ',', '.') }}</p>
                            </div>
                        </div>

                        <!-- Deskripsi / Catatan -->
                        @if($transaction->description)
                        <div class="bg-light p-3 rounded-3 mb-4">
                            <p class="text-muted small mb-1">Keterangan</p>
                            <p class="mb-0">{{ $transaction->description }}</p>
                        </div>
                        @endif

                        <!-- Metadata Tambahan (jika ada) -->
                        @if($transaction->metadata)
                            @if(isset($transaction->metadata['top_up_id']))
                                <div class="alert alert-info small mb-0">
                                    <i class="bi bi-info-circle me-1"></i> ID Top Up: #{{ $transaction->metadata['top_up_id'] }}
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>