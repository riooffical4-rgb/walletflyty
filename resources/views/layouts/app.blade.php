<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Walletify') }}</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --sidebar-bg: #0f172a; /* Slate 900 */
            --sidebar-hover: #1e293b; /* Slate 800 */
            --sidebar-active: #3b82f6; /* Blue 500 */
            --text-muted: #94a3b8;
        }

        body {
            background-color: #f1f5f9; /* Light gray background for content */
            font-family: 'Inter', sans-serif;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--sidebar-bg);
            color: white;
            z-index: 1000;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 24px rgba(0,0,0,0.1);
        }

        .sidebar-brand {
            padding: 1.5rem;
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .sidebar-menu {
            padding: 1rem 0;
            flex-grow: 1;
            overflow-y: auto;
        }

        .nav-link {
            color: var(--text-muted);
            padding: 0.8rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            transition: all 0.2s;
            border-left: 3px solid transparent;
            margin: 2px 0;
        }

        .nav-link:hover {
            color: white;
            background-color: rgba(255,255,255,0.03);
        }

        .nav-link.active {
            color: white;
            background-color: rgba(59, 130, 246, 0.1);
            border-left-color: var(--sidebar-active);
        }

        .nav-link i {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }

        .menu-label {
            padding: 1.5rem 1.5rem 0.5rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            font-weight: 700;
        }

        /* User Profile Section at Bottom */
        .sidebar-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.05);
            background-color: rgba(0,0,0,0.2);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }

        /* Main Content Area */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            padding: 2rem;
            transition: all 0.3s ease;
        }

        /* Responsive Mobile */
        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .mobile-toggle { display: block !important; }
        }
        
        .mobile-toggle { display: none; }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Mobile Toggle Button -->
    <button class="btn btn-dark mobile-toggle position-fixed top-0 start-0 m-3 z-3" onclick="toggleSidebar()">
        <i class="bi bi-list fs-4"></i>
    </button>

    <!-- SIDEBAR START -->
    <aside class="sidebar" id="sidebar">
        <!-- Brand -->
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <i class="bi bi-wallet2 text-primary"></i> Walletify
        </a>

        <!-- Menu Items -->
        <div class="sidebar-menu">
            <div class="menu-label">Menu Utama</div>
            
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i> Dashboard
            </a>
            
            

            <div class="menu-label">Transaksi</div>
            
            <a href="{{ route('wallet.top-up.create') }}" class="nav-link {{ request()->routeIs('wallet.top-up.*') ? 'active' : '' }}">
                <i class="bi bi-plus-circle-fill text-success"></i> Top Up
            </a>
            
            <a href="{{ route('wallet.transfer.create') }}" class="nav-link {{ request()->routeIs('wallet.transfer.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right text-primary"></i> Transfer
            </a>
            
            
            <div class="menu-label">Lainnya</div>
            
            <a href="{{ route('wallet.history') }}" class="nav-link {{ request()->routeIs('wallet.history') || request()->routeIs('wallet.transaction.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Riwayat
            </a>
            
            
            
            <a href="{{ route('notifications.index') }}" class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <i class="bi bi-bell-fill"></i> Notifikasi
                @php $unread = auth()->user()->unreadNotifications()->count(); @endphp
                @if($unread > 0)
                    <span class="badge bg-danger rounded-pill ms-auto">{{ $unread > 9 ? '9+' : $unread }}</span>
                @endif
            </a>
        </div>

        <!-- User Footer -->
        <div class="sidebar-footer">
            <div class="dropdown w-100">
                <a href="#" class="user-profile dropdown-toggle text-decoration-none" data-bs-toggle="dropdown">
                    <div class="user-avatar">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="text-truncate fw-semibold">{{ auth()->user()->name }}</div>
                        <div class="text-truncate small text-muted" style="font-size: 0.75rem;">{{ auth()->user()->email }}</div>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark shadow mt-2 w-100">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i> Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i> Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </aside>
    <!-- SIDEBAR END -->

    <!-- MAIN CONTENT START -->
    <main class="main-content">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Page Header (Optional) -->
        @isset($header)
            <div class="d-flex justify-content-between align-items-center mb-4">
                {{ $header }}
            </div>
        @endisset

        <!-- Content Slot -->
        {{ $slot }}
    </main>
    <!-- MAIN CONTENT END -->

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
    </script>
    @stack('scripts')
</body>
</html>