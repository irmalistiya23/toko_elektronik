<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Toko Elektronik</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Bootstrap JS & DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    
    <!-- CSS Sidebar -->
    <link rel="stylesheet" href="{{ asset('assets/css/sidebar.css') }}">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h5 class="sidebar-title">Toko Elektronik</h5>

        {{-- Untuk admin --}}
        @if(Session::get('is_admin'))
            <a href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i>
                <span class="menu-text">Dashboard</span>
            </a>
            <a href="{{ route('home') }}">
                <i class="bi bi-box-seam"></i>
                <span class="menu-text">Daftar Barang</span>
            </a>
            <a href="{{ route('kategori') }}">
                <i class="bi bi-tags"></i>
                <span class="menu-text">Kategori Barang</span>
            </a>
            <a href="{{ route('transaksi') }}">
                <i class="bi bi-currency-dollar"></i>
                <span class="menu-text">Transaksi</span>
            </a>
        @endif

        {{-- Untuk user --}}
        @if(Session::get('is_user'))
            <a href="{{ route('user.barang') }}">
                <i class="bi bi-box-seam"></i>
                <span class="menu-text">Daftar Barang</span>
            </a>
        @endif

        {{-- Tombol Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout">
                <i class="bi bi-box-arrow-right"></i>
                <span class="menu-text">Logout</span>
            </button>
        </form> 
    </div>

    <!-- Konten utama -->
    <div class="content">
        @yield('content')
    </div>

    <!-- JS Toggle Sidebar -->
    <script>
        const sidebar = document.getElementById('sidebar');

        // Klik apa saja di sidebar → toggle collapsed
        sidebar.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });
    </script>
</body>
</html>
