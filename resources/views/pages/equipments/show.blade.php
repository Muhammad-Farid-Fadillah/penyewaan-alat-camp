@extends('layouts.app')

@section('content')

<style>
/* ======================================================
   PAGE WRAPPER
====================================================== */
.detail-wrapper {
    max-width: 1200px;
    margin: 0 auto;
    padding: 44px 16px;
}

/* ======================================================
   GRID
====================================================== */
.detail-grid {
    display: grid;
    grid-template-columns: 1.4fr 1fr;
    gap: 40px;
}

@media (max-width: 900px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }
}

/* ======================================================
   IMAGE
====================================================== */
.detail-image {
    width: 100%;
    height: 320px;
    border-radius: 22px;
    overflow: hidden;
    background: #f3f4f6;
    margin-bottom: 26px;
}

.detail-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* ======================================================
   LEFT PANEL
====================================================== */
.detail-card {
    background: #ffffff;
    border-radius: 22px;
    padding: 30px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 22px 45px rgba(0,0,0,0.06);
}

.detail-title {
    font-size: 30px;
    font-weight: 900;
    letter-spacing: -0.6px;
    margin-bottom: 8px;
}

.detail-category {
    display: inline-block;
    font-size: 13px;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 999px;
    background: #ecfdf5;
    color: #047857;
    margin-bottom: 22px;
}

.detail-description {
    font-size: 15px;
    color: #374151;
    line-height: 1.8;
}

/* ======================================================
   RIGHT PANEL (BOOKING)
====================================================== */
.booking-panel {
    background: linear-gradient(180deg, #ffffff, #f9fafb);
    border-radius: 26px;
    padding: 28px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 28px 55px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    gap: 22px;
    position: sticky;
    top: 96px;
}

@media (max-width: 900px) {
    .booking-panel {
        position: static;
    }
}

/* ======================================================
   PRICE
====================================================== */
.price-box {
    background: linear-gradient(135deg, #ecfdf5, #f0fdf4);
    border-radius: 18px;
    padding: 20px;
}

.price-value {
    font-size: 28px;
    font-weight: 900;
    color: #15803d;
}

.price-unit {
    font-size: 14px;
    font-weight: 600;
    color: #065f46;
}

/* ======================================================
   META
====================================================== */
.meta-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    font-size: 14px;
    color: #374151;
}

.meta-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.stock-low {
    color: #b45309;
    font-weight: 700;
}

/* ======================================================
   CTA
====================================================== */
.primary-btn {
    margin-top: 10px;
    text-align: center;
    padding: 16px 22px;
    border-radius: 16px;
    font-size: 16px;
    font-weight: 900;
    color: white;
    background: linear-gradient(135deg, #15803d, #16a34a);
    box-shadow: 0 18px 34px rgba(22,163,74,0.45);
    transition: all 0.25s ease;
    text-decoration: none;
}

.primary-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 26px 44px rgba(22,163,74,0.6);
}

/* ======================================================
   WARNING
====================================================== */
.login-warning {
    text-align: center;
    font-size: 14px;
    font-weight: 600;
    color: #b91c1c;
}
</style>

<div class="detail-wrapper">

    <div class="detail-grid">

        <!-- LEFT -->
        <div>
            <div class="detail-image">
                @if($equipment->image)
                    <img src="{{ asset('storage/' . $equipment->image) }}" alt="{{ $equipment->name }}">
                @else
                    <img src="https://via.placeholder.com/800x500?text=No+Image" alt="No image">
                @endif
            </div>

            <div class="detail-card">
                <div class="detail-title">{{ $equipment->name }}</div>

                <div class="detail-category">
                    {{ $equipment->category->name }}
                </div>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="booking-panel">

            <div class="price-box">
                <div class="price-value">
                    Rp {{ number_format($equipment->price_per_day) }}
                </div>
                <div class="price-unit">
                    per hari
                </div>
            </div>

            <div class="meta-list">
                <div class="meta-item">
                    <span>Stok tersedia</span>
                    <strong class="{{ $equipment->stock <= 3 ? 'stock-low' : '' }}">
                        {{ $equipment->stock }}
                    </strong>
                </div>
                <div class="meta-item">
                    <span>Kategori</span>
                    <strong>{{ $equipment->category->name }}</strong>
                </div>
            </div>

            @auth
                @if($equipment->stock > 0)
                    <a href="/bookings/create/{{ $equipment->id }}" class="primary-btn">
                        Sewa Sekarang
                    </a>
                @else
                    <div class="login-warning">
                        Stok sedang habis
                    </div>
                @endif
            @else
                <a href="/login" class="primary-btn">
                    Login untuk Menyewa
                </a>
            @endauth

        </div>

    </div>

</div>

@endsection
