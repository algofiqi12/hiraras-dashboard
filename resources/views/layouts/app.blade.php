<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Hirara\'s Coffee') — Hirara's Coffee POS</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Custom Neo-Espresso Theme -->
    <link rel="stylesheet" href="{{ asset('css/neo-espresso.css') }}">
    
    @stack('styles')
</head>
<body>

    <!-- Sidebar Navigation -->
    <aside class="app-sidebar" id="appSidebar">
        <div>
            <!-- Brand Logo -->
            <div class="d-flex align-items-center gap-3 px-2 py-3 mb-4 border-bottom border-secondary border-opacity-25">
                <div class="bg-warning bg-gradient text-dark rounded-3 d-flex align-items-center justify-content-center shadow-lg" style="width: 44px; height: 44px;">
                    <i class="fa-solid fa-mug-hot fa-xl"></i>
                </div>
                <div>
                    <h5 class="m-0 font-heading text-amber-glow fw-bold text-uppercase tracking-wider">Hirara's Coffee</h5>
                    <small class="text-dim fs-7">POS System</small>
                </div>
            </div>

            <!-- User Info Badge -->
            <div class="glass-card glass-card-sm mb-4 d-flex align-items-center gap-3">
                <div class="position-relative">
                    <img src="{{ auth()->user()->foto ? asset('storage/'.auth()->user()->foto) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=F59E0B&color=000' }}" 
                         alt="Avatar" 
                         class="rounded-circle border border-warning border-opacity-50" 
                         style="width: 42px; height: 42px; object-fit: cover;">
                    <span class="position-absolute bottom-0 end-0 bg-success rounded-circle p-1 border border-dark"></span>
                </div>
                <div class="overflow-hidden">
                    <h6 class="m-0 text-truncate text-main fw-semibold fs-6">{{ auth()->user()->name }}</h6>
                    @if(auth()->user()->role === 'admin')
                        <span class="badge badge-role-admin mt-1">⚡ Admin</span>
                    @else
                        <span class="badge badge-role-kasir mt-1">☕ Kasir</span>
                    @endif
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="nav-menu">
                <div class="text-uppercase text-dim fs-7 fw-bold mb-2 px-2">Menu Utama</div>

                <a href="{{ route('dashboard') }}" class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-pie fa-fw"></i>
                    <span>Dashboard</span>
                </a>

                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'kasir')
                    <a href="{{ route('kasir.index') }}" class="nav-link-custom {{ request()->routeIs('kasir.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-cash-register fa-fw"></i>
                        <span>Kasir POS</span>
                    </a>
                @endif

                @if(auth()->user()->role === 'admin')
                    <div class="text-uppercase text-dim fs-7 fw-bold mt-4 mb-2 px-2">Master Data</div>

                    <a href="{{ route('kategori.index') }}" class="nav-link-custom {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-tags fa-fw"></i>
                        <span>Kategori Produk</span>
                    </a>

                    <a href="{{ route('produk.index') }}" class="nav-link-custom {{ request()->routeIs('produk.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-box-open fa-fw"></i>
                        <span>Kelola Produk</span>
                    </a>

                    <a href="{{ route('users.index') }}" class="nav-link-custom {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-users-gear fa-fw"></i>
                        <span>Kelola Kasir / User</span>
                    </a>

                    <div class="text-uppercase text-dim fs-7 fw-bold mt-4 mb-2 px-2">Laporan & Analytic</div>

                    <a href="{{ route('laporan.index') }}" class="nav-link-custom {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-invoice-dollar fa-fw"></i>
                        <span>Laporan Penjualan</span>
                    </a>
                @endif
            </nav>
        </div>

        <!-- Sidebar Footer & Logout -->
        <div>
            <a href="{{ route('pengaturan.index') }}" class="nav-link-custom {{ request()->routeIs('pengaturan.*') ? 'active' : '' }} mb-2">
                <i class="fa-solid fa-user-pen fa-fw"></i>
                <span>Pengaturan Profil</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-glass text-rose w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <main class="main-content">
        <!-- Header Bar -->
        <header class="d-flex align-items-center justify-content-between mb-4 glass-card p-3">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-glass d-lg-none" id="sidebarToggle">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h4 class="m-0 fw-bold text-main">@yield('page_title', 'Dashboard')</h4>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-dim fs-6 d-none d-md-block">
                    <i class="fa-regular fa-clock me-1 text-amber-glow"></i>
                    <span id="liveClock">--:--:--</span>
                </div>
            </div>
        </header>

        <!-- Dynamic Content -->
        @yield('content')
    </main>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Live Clock
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            document.getElementById('liveClock').textContent = timeString + ' WIB';
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Sidebar Toggle Mobile
        $('#sidebarToggle').on('click', function() {
            $('#appSidebar').toggleClass('show');
        });

        // Flash Notifications
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                background: '#120E0B',
                color: '#F3F4F6',
                confirmButtonColor: '#F59E0B'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{{ session('error') }}",
                background: '#120E0B',
                color: '#F3F4F6',
                confirmButtonColor: '#F43F5E'
            });
        @endif
    </script>
    
    @stack('scripts')
</body>
</html>
