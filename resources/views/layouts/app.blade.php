<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Daishy Cake Bakery') }}</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <!-- Top Bar -->
    <div class="top-bar">
        <span>+6281383951949</span>
        <span>daishy@teknokrat.ac.id | daishy-cake bakery Indonesia</span>
    </div>

    <!-- Main Header -->
    <header class="main-header">
        <a href="{{ url('/') }}" class="logo">
            DAISHY-CAKE BAKERY
        </a>

        <nav class="nav-menu">
            <a href="{{ url('/') }}" class="nav-link">Home</a>
            <a href="{{ url('/products') }}" class="nav-link">Produk</a>
            <a href="{{ url('/about') }}" class="nav-link">Tentang Kami</a>
            <a href="{{ url('/manual') }}" class="nav-link">Manual Aplikasi</a>
        </nav>

        <div class="user-actions">
            <a href="{{ url('/cart') }}" class="cart-icon">
                <i class="fas fa-shopping-cart"></i> [{{ session('cart') ? count(session('cart')) : 0 }}]
            </a>
            
            <div class="dropdown">
                <button class="dropbtn"><i class="fas fa-user"></i> daishy <i class="fas fa-caret-down"></i></button>
                <div class="dropdown-content">
                    <a href="#">Profile</a>
                    <a href="#">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-left">
                <h3>DAISHY-CAKE BAKERY</h3>
                <p>LAMPUNG TENGAH</p>
                <p><i class="fas fa-phone"></i> +6281383951949</p>
                <p><i class="fas fa-envelope"></i> daishy@teknokrat.ac.id</p>
            </div>
            <div class="footer-right">
                <div class="footer-menu-item">
                    <h4>Menu</h4>
                    <p>Produk</p>
                    <p>Tentang kami</p>
                    <p>Hubungi Kami</p>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            Copyright© DAISHY
        </div>
    </footer>

</body>
</html>
