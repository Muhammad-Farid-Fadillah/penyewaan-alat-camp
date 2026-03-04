<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - CampRent</title>

    <style>
        /* ======================================================
           RESET
        ====================================================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f3f4f6;
            color: #1f2937;
        }

        /* ======================================================
           WRAPPER
        ====================================================== */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* ======================================================
           SIDEBAR
        ====================================================== */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #14532d, #15803d);
            color: #ecfdf5;
            display: flex;
            flex-direction: column;
            box-shadow: 6px 0 20px rgba(0,0,0,0.15);
            position: sticky;
            top: 0;
            height: 100vh;
        }

        .sidebar h2 {
            padding: 24px;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar a {
            padding: 14px 24px;
            color: #ecfdf5;
            text-decoration: none;
            display: block;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.12);
            padding-left: 30px;
        }

        /* ACTIVE MENU */
        .sidebar a.active {
            background: rgba(255,255,255,0.2);
            border-left: 4px solid #bbf7d0;
            padding-left: 20px;
        }

        /* ======================================================
           LOGOUT
        ====================================================== */
        .sidebar form {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar button {
            width: 100%;
            padding: 16px 24px;
            background: none;
            border: none;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            text-align: left;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .sidebar button:hover {
            background: #dc2626;
        }

        /* ======================================================
           CONTENT
        ====================================================== */
        .content {
            flex: 1;
            padding: 32px;
            max-width: 1400px;
        }

        /* ======================================================
           TOP BAR
        ====================================================== */
        .topbar {
            background: white;
            padding: 18px 24px;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            margin-bottom: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h1 {
            font-size: 22px;
            font-weight: 800;
        }

        .topbar span {
            font-size: 14px;
            color: #6b7280;
        }

        /* ======================================================
           RESPONSIVE
        ====================================================== */
        @media (max-width: 900px) {
            .sidebar {
                width: 220px;
            }
        }

        @media (max-width: 768px) {
            .admin-wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
        }
    </style>
</head>
<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>CampRent Admin</h2>

        <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="/admin/equipments" class="{{ request()->is('admin/equipments*') ? 'active' : '' }}">Alat Camping</a>
        <a href="/admin/categories" class="{{ request()->is('admin/categories*') ? 'active' : '' }}">Kategori</a>
        <a href="/admin/bookings" class="{{ request()->is('admin/bookings*') ? 'active' : '' }}">Booking User</a>
        <a href="/admin/reports/bookings" class="{{ request()->is('admin/reports*') ? 'active' : '' }}">Laporan</a>

        <form method="POST" action="/logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- TOP BAR -->
        <div class="topbar">
            <h1>@yield('title', 'Admin Panel')</h1>
            <span>Selamat datang, {{ auth()->user()->name }}</span>
        </div>

        @yield('content')
    </div>

</div>

</body>
</html>
