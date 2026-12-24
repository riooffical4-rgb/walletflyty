<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0 fw-bold text-dark">Top Up Saldo</h2>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    
                    <p class="text-muted mb-4 small">
                        Masukkan nominal yang ingin Anda tambahkan ke saldo wallet. 
                        Saldo akan bertambah secara instan.
                    </p>

                    <form method="POST" action="{{ route('wallet.top-up.store') }}">
                        @csrf

                        <!-- Input Nominal -->
                        <div class="mb-4">
                            <label for="amount" class="form-label fw-semibold text-dark small">Nominal Top Up</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0 fw-bold text-primary">Rp</span>
                                <input type="number" 
                                       name="amount" 
                                       id="amount"
                                       value="{{ old('amount') }}"
                                       class="form-control border-start-0 ps-0 fw-bold @error('amount') is-invalid @enderror" 
                                       placeholder="Min. Rp 10.000" 
                                       min="10000"
                                       required autofocus>
                            </div>
                            @error('amount')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Info Saldo Saat Ini -->
                        <div class="alert alert-light border d-flex align-items-center gap-2 mb-4 p-3 rounded-3">
                            <i class="bi bi-wallet2 text-primary fs-5"></i>
                            <div class="small">
                                <span class="text-muted d-block">Saldo Anda saat ini:</span>
                                <span class="fw-bold text-dark fs-6">
                                    Rp {{ number_format(auth()->user()->wallet->balance ?? 0, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('wallet.show') }}" class="btn btn-light px-4 py-2 fw-semibold">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-success px-5 py-2 fw-bold shadow-sm">
                                Top Up Sekarang <i class="bi bi-check-lg ms-1"></i>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>