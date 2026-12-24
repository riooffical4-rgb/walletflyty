@extends('layouts.guest')

@section('content')
    <h4 class="fw-bold text-center mb-4">Selamat Datang Kembali</h4>
    
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold text-muted-custom">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                   class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror" placeholder="nama@email.com">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="password" class="form-label small fw-semibold text-muted-custom mb-0">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="small text-primary text-decoration-none">Lupa Password?</a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password" 
                   class="form-control form-control-lg rounded-3 @error('password') is-invalid @enderror" placeholder="••••••••">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
            <label class="form-check-label small text-muted-custom" for="remember_me">Ingat saya di perangkat ini</label>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 shadow-sm">
            Masuk ke Akun
        </button>
    </form>

    <div class="text-center mt-4 pt-3 border-top border-secondary border-opacity-25">
        <p class="small text-muted-custom mb-0">
            Belum punya akun Walletify? 
            <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none">Daftar Gratis</a>
        </p>
    </div>
@endsection