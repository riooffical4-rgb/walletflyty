<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0 fw-bold text-dark">Transfer Dana</h2>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            
            <!-- Kartu Form Transfer -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    
                    <p class="text-muted mb-4 small">
                        Kirim uang ke sesama pengguna Walletify secara instan dan aman. 
                        Pastikan tujuan transfer sudah benar sebelum melanjutkan.
                    </p>

                    <form method="POST" action="{{ route('wallet.transfer.store') }}">
                        @csrf

                        <!-- Input Tujuan (Email / Wallet Number) -->
                        <div class="mb-4">
                            <label for="destination" class="form-label fw-semibold text-dark small">
                                Tujuan Transfer
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0 text-muted">
                                    <i class="bi bi-person-badge"></i>
                                </span>
                                <input type="text" 
                                       name="destination" 
                                       id="destination"
                                       value="{{ old('destination') }}"
                                       class="form-control border-start-0 ps-0 @error('destination') is-invalid @enderror" 
                                       placeholder="Email atau Nomor Wallet (WF-XXXX)" 
                                       required autofocus>
                            </div>
                            <div class="form-text text-muted mt-1">
                                Contoh: user@example.com atau WF-NPVU43AF
                            </div>
                            @error('destination')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Input Nominal -->
                        <div class="mb-4">
                            <label for="amount" class="form-label fw-semibold text-dark small">
                                Nominal Transfer
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0 fw-bold text-primary">Rp</span>
                                <input type="number" 
                                       name="amount" 
                                       id="amount"
                                       value="{{ old('amount') }}"
                                       class="form-control border-start-0 ps-0 fw-bold @error('amount') is-invalid @enderror" 
                                       placeholder="0" 
                                       min="1000"
                                       required>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <small class="text-muted">Minimal Rp 1.000</small>
                                <small class="text-primary fw-semibold cursor-pointer" onclick="document.getElementById('amount').value = {{ auth()->user()->wallet->balance ?? 0 }}">
                                    Gunakan Saldo Penuh
                                </small>
                            </div>
                            @error('amount')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Input Catatan -->
                        <div class="mb-4">
                            <label for="note" class="form-label fw-semibold text-dark small">
                                Berita Transfer (Opsional)
                            </label>
                            <textarea name="note" 
                                      id="note"
                                      rows="3"
                                      class="form-control @error('note') is-invalid @enderror" 
                                      placeholder="Tulis pesan singkat untuk penerima...">{{ old('note') }}</textarea>
                            @error('note')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Info Saldo Tersedia -->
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
                            <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow-sm">
                                Lanjutkan Transfer <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <!-- Tips Keamanan -->
            <div class="mt-4 p-3 bg-white border rounded-3 d-flex align-items-start gap-3">
                <div class="bg-info bg-opacity-10 p-2 rounded-circle text-info flex-shrink-0">
                    <i class="bi bi-shield-check fs-5"></i>
                </div>
                <div class="small text-muted">
                    <strong class="text-dark d-block mb-1">Keamanan Transaksi</strong>
                    Sistem kami menggunakan enkripsi end-to-end. Transaksi yang telah berhasil diproses tidak dapat dibatalkan. Harap verifikasi kembali data penerima.
                </div>
            </div>

        </div>
    </div>
</x-app-layout>