<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - {{ config('app.name', 'Walletify') }}</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        .sidebar { min-height: 100vh; background-color: #212529; }
        .sidebar .nav-link { color: rgba(255,255,255,.7); padding: 12px 20px; border-left: 3px solid transparent; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { 
            color: #fff; background-color: rgba(255,255,255,.1); border-left-color: #0d6efd; 
        }
        .sidebar .nav-link i { width: 24px; text-align: center; margin-right: 10px; }
        .main-content { min-height: 100vh; background-color: #f8f9fa; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        
        <!-- Sidebar Admin -->
        <aside class="sidebar d-flex flex-column flex-shrink-0 p-3 text-white" style="width: 260px;">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center mb-4 text-white text-decoration-none">
                <i class="bi bi-shield-lock-fill fs-3 me-2"></i>
                <span class="fs-4 fw-bold">Admin Panel</span>
            </a>
            
            <hr class="text-white-50">
            
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> Pengguna
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.wallets.index') }}" class="nav-link {{ request()->routeIs('admin.wallets.*') ? 'active' : '' }}">
                        <i class="bi bi-wallet2"></i> Wallet
                    </a>
                </li>
                
                <li class="mt-3 mb-2 px-3 text-uppercase small text-white-50">Verifikasi</li>
                <li>
                    <a href="{{ route('admin.top-ups.index') }}" class="nav-link {{ request()->routeIs('admin.top-ups.*') ? 'active' : '' }}">
                        <i class="bi bi-arrow-down-circle"></i> Top Up
                        @php $pendingTopUp = \App\Models\TopUp::where('status','pending')->count(); @endphp
                        @if($pendingTopUp > 0)
                            <span class="badge bg-warning text-dark float-end">{{ $pendingTopUp }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    
                </li>
                
                <li class="mt-3 mb-2 px-3 text-uppercase small text-white-50">Monitoring</li>
                <li>
                    <a href="{{ route('admin.transactions.index') }}" class="nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                        <i class="bi bi-list-ul"></i> Transaksi
                    </a>
                </li>
            </ul>
            
            <hr class="text-white-50">
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" 
                         style="width: 32px; height: 32px; font-weight: bold;">A</div>
                    <strong>Administrator</strong>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Sign out</button>
                        </form>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="main-content flex-grow-1 p-4">
            <!-- Header Mobile Toggle (Optional) & Breadcrumb bisa ditaruh sini -->
            
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Page Title Header -->
            @isset($header)
                <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                    {{ $header }}
                </div>
            @endisset

            <!-- Content Slot -->
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>