@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<style>
/* ======================================================
   PAGE HEADER
====================================================== */
.dashboard-header {
    margin-bottom: 32px;
}

.dashboard-title {
    font-size: 28px;
    font-weight: 800;
    margin-bottom: 6px;
    letter-spacing: -0.4px;
}

.dashboard-subtitle {
    font-size: 14px;
    color: #6b7280;
}

/* ======================================================
   STATS GRID
====================================================== */
.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 24px;
    margin-bottom: 48px;
}

/* ======================================================
   STAT CARD
====================================================== */
.stat-card {
    background: linear-gradient(180deg, #ffffff, #f9fafb);
    border-radius: 20px;
    padding: 24px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 16px 30px rgba(0,0,0,0.06);
    transition: all 0.25s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        120deg,
        rgba(21,128,61,0.08),
        transparent 60%
    );
    opacity: 0;
    transition: opacity 0.25s ease;
    pointer-events: none;
}

.stat-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 26px 44px rgba(0,0,0,0.12);
}

.stat-card:hover::after {
    opacity: 1;
}

.stat-label {
    font-size: 14px;
    color: #6b7280;
    font-weight: 600;
}

.stat-value {
    font-size: 34px;
    font-weight: 900;
    margin-top: 10px;
    color: #15803d;
}

/* ======================================================
   MANAGEMENT SECTION
====================================================== */
.section-title {
    font-size: 22px;
    font-weight: 800;
    margin-bottom: 20px;
}

/* ======================================================
   MANAGEMENT GRID
====================================================== */
.manage {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 26px;
}

/* ======================================================
   MANAGEMENT CARD
====================================================== */
.manage-box {
    background: linear-gradient(180deg, #ffffff, #f9fafb);
    padding: 30px;
    border-radius: 20px;
    text-decoration: none;
    color: #111827;
    border: 1px solid #e5e7eb;
    box-shadow: 0 18px 34px rgba(0,0,0,0.07);
    transition: all 0.25s ease;
}

.manage-box:hover {
    transform: translateY(-6px);
    box-shadow: 0 30px 52px rgba(0,0,0,0.14);
}

.manage-box h4 {
    font-size: 20px;
    font-weight: 800;
    margin-bottom: 10px;
    color: #15803d;
}

.manage-box p {
    font-size: 14px;
    color: #6b7280;
    line-height: 1.6;
}
</style>

<!-- HEADER -->
<div class="dashboard-header">
    <div class="dashboard-title">Dashboard Admin</div>
    <div class="dashboard-subtitle">
        Ringkasan sistem penyewaan CampRent
    </div>
</div>

<!-- STATS -->
<div class="stats">
    <div class="stat-card">
        <div class="stat-label">Total Booking</div>
        <div class="stat-value">{{ $totalBookings }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Booking Pending</div>
        <div class="stat-value">{{ $pendingBookings }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Total Alat</div>
        <div class="stat-value">{{ $totalEquipments }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Kategori</div>
        <div class="stat-value">{{ $totalCategories }}</div>
    </div>
</div>

<!-- MANAGEMENT -->
<div class="section-title">Manajemen Data</div>

<div class="manage">
    <a href="/admin/equipments" class="manage-box">
        <h4>Alat Camping</h4>
        <p>
            Kelola alat sewa, stok, harga, dan gambar perlengkapan camping.
        </p>
    </a>

    <a href="/admin/categories" class="manage-box">
        <h4>Kategori</h4>
        <p>
            Atur kategori alat untuk memudahkan pencarian user.
        </p>
    </a>

    <a href="/admin/bookings" class="manage-box">
        <h4>Booking User</h4>
        <p>
            Approve atau reject booking serta pantau status penyewaan.
        </p>
    </a>
</div>

@endsection
