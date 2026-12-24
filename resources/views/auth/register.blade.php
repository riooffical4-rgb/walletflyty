@extends('layouts.guest')

@section('content')
    <h4 class="fw-bold text-center mb-4 text-white">Buat Akun Baru</h4>
    
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-3">
            <label class="form-label text-white-50 small">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus 
                   class="form-control bg-dark text-white border-secondary @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label text-white-50 small">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required 
                   class="form-control bg-dark text-white border-secondary @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label class="form-label text-white-50 small">Password</label>
            <input type="password" name="password" required 
                   class="form-control bg-dark text-white border-secondary @error('password') is-invalid @enderror">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <label class="form-label text-white-50 small">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required 
                   class="form-control bg-dark text-white border-secondary">
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Daftar Sekarang</button>
    </form>
@endsection