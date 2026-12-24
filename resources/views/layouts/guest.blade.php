<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Walletify') }} - Auth</title>

    <!-- Bootstrap 5 Dark CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body {
            background-color: #0f172a;
            background-image: radial-gradient(circle at top right, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .auth-card {
            background-color: #1e293b;
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .form-control, .form-select {
            background-color: #0f172a;
            border-color: #334155;
            color: #f8fafc;
        }

        .form-control:focus, .form-select:focus {
            background-color: #0f172a;
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
            color: #f8fafc;
        }

        .btn-primary {
            background-color: #3b82f6;
            border-color: #3b82f6;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .text-muted-custom { color: #94a3b8 !important; }
        
        .auth-brand {
            color: #f8fafc;
            text-decoration: none;
            font-weight: 800;
            font-size: 1.5rem;
        }
    </style>
    @stack('styles')
</head>
<body>
    
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5 col-xl-4">
                
                <!-- Brand Header -->
                <div class="text-center mb-4">
                    <a href="{{ route('login') }}" class="auth-brand d-inline-flex align-items-center gap-2">
                        <i class="bi bi-wallet2 text-primary"></i> Walletify
                    </a>
                    <p class="text-muted-custom mt-2 small">Kelola keuangan digital Anda dengan aman</p>
                </div>

                <!-- Flash Messages -->
                @if(session('status'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 bg-success bg-opacity-10 text-success">
                        {{ session('status') }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 bg-danger bg-opacity-10 text-danger">
                        <ul class="mb-0 small">
                            @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                        </ul>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Main Content Card -->
                <div class="card auth-card rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-md-5">
                        
                        <!-- !!! INI YANG TADI HILANG / KOSONG !!! -->
                        @yield('content') 
                        
                    </div>
                </div>

                <!-- Footer Links -->
                <div class="text-center mt-4">
                    @if(Route::has('register') && request()->routeIs('login'))
                        <p class="text-muted-custom small mb-0">
                            Belum punya akun? 
                            <a href="{{ route('register') }}" class="text-primary text-decoration-none fw-semibold">Daftar Sekarang</a>
                        </p>
                    @elseif(request()->routeIs('register'))
                        <p class="text-muted-custom small mb-0">
                            Sudah punya akun? 
                            <a href="{{ route('login') }}" class="text-primary text-decoration-none fw-semibold">Masuk</a>
                        </p>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>