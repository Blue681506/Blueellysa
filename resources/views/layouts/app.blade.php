<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bluellysia Luxury Hotel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #03172f, #061f3f);
            position: fixed;
            left: 0;
            top: 0;
            color: white;
            padding: 25px 18px;
        }

        .brand-logo {
            width: 78px;
            height: 78px;
            border: 2px solid #d4af37;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            color: #d4af37;
            font-size: 36px;
            font-weight: bold;
        }

        .brand-title {
            letter-spacing: 3px;
            font-family: Georgia, serif;
            margin-top: 12px;
        }

        .brand-subtitle {
            color: #d4af37;
            font-size: 11px;
            letter-spacing: 2px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
            padding: 13px 16px;
            border-radius: 12px;
            margin-bottom: 8px;
            font-size: 15px;
        }

        .menu-link:hover,
        .menu-link.active {
            background: linear-gradient(90deg, #d4af37, #b88a1d);
            color: white;
        }

        .hotel-card {
            position: absolute;
            bottom: 20px;
            left: 18px;
            right: 18px;
            height: 115px;
            border-radius: 18px;
            overflow: hidden;
            background: linear-gradient(rgba(0,0,0,.15), rgba(0,0,0,.65)),
            url('https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=600&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: end;
            justify-content: center;
            padding-bottom: 16px;
            font-family: Georgia, serif;
            letter-spacing: 2px;
        }

        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
        }

        .topbar {
            height: 72px;
            background: #03172f;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }

        .admin-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #d4af37;
        }

        .content-area {
            padding: 28px;
        }

        .gold-btn {
            background: linear-gradient(90deg, #d4af37, #b88a1d);
            border: none;
            color: white;
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: 600;
            text-decoration: none;
        }

        .gold-btn:hover {
            color: white;
            opacity: .9;
        }

        .lux-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(15, 23, 42, .08);
            background: white;
        }

        .page-title {
            font-weight: 800;
            color: #0f172a;
        }

        .text-gold {
            color: #d4af37;
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="text-center mb-5">
        <div class="brand-logo">B</div>
        <h4 class="brand-title">BLUELLYSIA</h4>
        <div class="brand-subtitle">LUXURY HOTEL</div>
    </div>

    <nav>
        <a href="/dashboard" class="menu-link {{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door"></i> Dashboard
        </a>

        <a href="/rooms" class="menu-link {{ request()->is('rooms*') ? 'active' : '' }}">
            <i class="bi bi-building"></i> Kamar
        </a>

        <a href="/guests" class="menu-link {{ request()->is('guests*') ? 'active' : '' }}">
            <i class="bi bi-person"></i> Tamu
        </a>

        <a href="/reservations" class="menu-link {{ request()->is('reservations*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> Reservasi
        </a>

        <a href="/payments" class="menu-link {{ request()->is('payments*') ? 'active' : '' }}">
            <i class="bi bi-credit-card"></i> Pembayaran
        </a>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="menu-link w-100 border-0 text-start" style="background:transparent;">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </nav>

    <div class="hotel-card">
        BLUELLYSIA
    </div>
</aside>

<div class="main-wrapper">
    <div class="topbar">
        <div>
            <i class="bi bi-list fs-3"></i>
        </div>

        <div class="d-flex align-items-center gap-4">
            <i class="bi bi-bell fs-5"></i>

            <div class="d-flex align-items-center gap-2">
                <img src="https://i.pravatar.cc/100?img=12" class="admin-avatar">
                <div>
                    <div class="fw-bold small">
                        {{ Auth::user()->name ?? 'Admin Hotel' }}
                    </div>
                    <div style="font-size:11px; color:#cbd5e1;">
                        Administrator
                    </div>
                </div>
            </div>
        </div>
    </div>

    <main class="content-area">
        @yield('content')

        <footer class="text-center mt-5 mb-3 text-muted">
            © 2026 Bluellysia Luxury Hotel | Hotel Reservation Management System
        </footer>
    </main>
</div>

</body>
</html>