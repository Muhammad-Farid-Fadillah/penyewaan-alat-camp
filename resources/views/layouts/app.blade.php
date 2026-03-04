<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CampRent</title>

    <style>
        /* =========================
           RESET & ROOT
        ========================= */
        :root {
            --primary: #15803d;
            --primary-dark: #166534;
            --bg: #f9fafb;
            --text: #1f2937;
            --muted: #6b7280;
            --card: #ffffff;
            --border: #e5e7eb;
            --dark: #FDFDFC;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont;
        }

        body {
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* =========================
           LAYOUT
        ========================= */
        .container {
            max-width: 1200px;
            margin: auto;
            padding: 0 20px;
        }

        main {
            flex: 1;
            padding: 40px 0;
        }

        /* =========================
           NAVBAR
        ========================= */
        nav {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .nav-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
        }

        .nav-brand {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .nav-menu a,
        .nav-menu button {
            font-size: 14px;
            color: white;
            background: none;
            border: none;
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .nav-menu a:hover,
        .nav-menu button:hover {
            background: rgba(255,255,255,0.15);
        }

        .nav-menu .admin {
            background: rgba(255,255,255,0.2);
            font-weight: 600;
        }

        /* =========================
           CONTENT AREA
        ========================= */
        .content-card {
            background: var(--card);
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid var(--border);
        }

        /* =========================
           FOOTER
        ========================= */
        footer {
            background: var(--dark);
            color: #d1d5db;
            margin-top: 60px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 32px;
            padding: 48px 0;
        }

        .footer-title {
            color: white;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .footer-text {
            font-size: 14px;
            line-height: 1.7;
            color: #9ca3af;
        }

        .footer-bottom {
            border-top: 1px solid #1f2937;
            text-align: center;
            padding: 16px 0;
            font-size: 13px;
            color: #6b7280;
        }

        /* =========================
           SMALL UX DETAILS
        ========================= */
        button:focus,
        a:focus {
            outline: 2px solid rgba(255,255,255,0.4);
            outline-offset: 2px;
        }

        ::selection {
            background: var(--primary);
            color: white;
        }
    </style>
</head>

<body>

<!-- =========================
     NAVBAR
========================= -->
<nav>
    <div class="container nav-wrapper">
        <a href="/" class="nav-brand">CampRent</a>

        <div class="nav-menu">
            <a href="/equipments">Alat Camping</a>

            @auth
                <a href="/bookings">Booking Saya</a>

                @if(auth()->user()->role === 'admin')
                    <a href="/admin/dashboard" class="admin">Admin Panel</a>
                @endif

                <form method="POST" action="/logout">
                    @csrf
                    <button>Logout</button>
                </form>
            @else
                <a href="/login">Login</a>
                <a href="/register">Register</a>
            @endauth
        </div>
    </div>
</nav>

<!-- =========================
     MAIN
========================= -->
<main class="container">
    <div class="content-card">
        @yield('content')
    </div>
</main>

<!-- =========================
     FOOTER
========================= -->
<footer>
    <div class="container footer-grid">
        <div>
            <div class="footer-title">CampRent</div>
            <p class="footer-text">
                Platform penyewaan alat camping modern untuk menemani setiap petualangan Anda.
            </p>
        </div>

        <div>
            <div class="footer-title">Kontak</div>
            <p class="footer-text">Email: support@camprent.com</p>
        </div>
    </div>

    <div class="footer-bottom">
        © {{ date('Y') }} CampRent. All rights reserved.
    </div>
</footer>

</body>
</html>
