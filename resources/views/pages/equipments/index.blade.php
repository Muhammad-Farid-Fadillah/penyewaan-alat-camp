@extends('layouts.app')

@section('content')

<style>
/* ======================================================
   PAGE WRAPPER
====================================================== */
.equipment-wrapper {
    max-width: 1440px;
    margin: 0 auto;
    padding: 36px 16px;
}

/* ======================================================
   HEADER
====================================================== */
.page-header {
    margin-bottom: 42px;
}

.page-title {
    font-size: 32px;
    font-weight: 800;
    letter-spacing: -0.6px;
}

.page-subtitle {
    font-size: 14px;
    color: #6b7280;
    margin-top: 6px;
}

/* ======================================================
   GRID
====================================================== */
.equipment-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 30px;
}

@media (max-width: 1024px) {
    .equipment-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .equipment-grid {
        grid-template-columns: 1fr;
    }
}

/* ======================================================
   CARD
====================================================== */
.equipment-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid #e5e7eb;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease;
    position: relative;
}

.equipment-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 35px 60px rgba(0,0,0,0.12);
}

/* ======================================================
   IMAGE
====================================================== */
.equipment-image {
    width: 100%;
    height: 200px;
    background: #f3f4f6;
    overflow: hidden;
}

.equipment-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.equipment-card:hover .equipment-image img {
    transform: scale(1.08);
}

/* ======================================================
   CONTENT
====================================================== */
.equipment-content {
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    flex: 1;
}

.equipment-name {
    font-size: 18px;
    font-weight: 800;
    line-height: 1.3;
}

.equipment-category {
    font-size: 12px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 999px;
    background: #ecfdf5;
    color: #047857;
    width: fit-content;
}

.equipment-price {
    font-size: 20px;
    font-weight: 900;
    color: #15803d;
}

.equipment-price span {
    font-size: 13px;
    font-weight: 500;
    color: #6b7280;
}

/* ======================================================
   FOOTER
====================================================== */
.equipment-footer {
    margin-top: auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

/* ======================================================
   STOCK
====================================================== */
.stock-badge {
    font-size: 12px;
    font-weight: 700;
    padding: 6px 12px;
    border-radius: 999px;
}

.stock-available {
    background: #ecfdf5;
    color: #047857;
}

.stock-empty {
    background: #fee2e2;
    color: #991b1b;
}

/* ======================================================
   BUTTON
====================================================== */
.detail-btn {
    padding: 10px 18px;
    border-radius: 14px;
    font-size: 14px;
    font-weight: 800;
    color: white;
    background: linear-gradient(135deg, #15803d, #16a34a);
    box-shadow: 0 12px 22px rgba(22,163,74,0.35);
    transition: all 0.25s ease;
    text-decoration: none;
}

.detail-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 20px 32px rgba(22,163,74,0.45);
}
</style>

<div class="equipment-wrapper">

    <div class="page-header">
        <div class="page-title">Daftar Alat Camping</div>
        <div class="page-subtitle">
            Pilih perlengkapan terbaik untuk petualangan Anda
        </div>
    </div>

    <div class="equipment-grid">
        @foreach($equipments as $item)
            <div class="equipment-card">

                <div class="equipment-image">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                    @else
                        <img src="https://via.placeholder.com/600x400?text=No+Image" alt="No image">
                    @endif
                </div>

                <div class="equipment-content">
                    <div class="equipment-name">{{ $item->name }}</div>

                    <div class="equipment-category">
                        {{ $item->category->name }}
                    </div>

                    <div class="equipment-price">
                        Rp {{ number_format($item->price_per_day) }}
                        <span>/ hari</span>
                    </div>

                    <div class="equipment-footer">
                        @if($item->stock > 0)
                            <div class="stock-badge stock-available">
                                Stok: {{ $item->stock }}
                            </div>
                        @else
                            <div class="stock-badge stock-empty">
                                Stok Habis
                            </div>
                        @endif

                        <a href="/equipments/{{ $item->slug }}" class="detail-btn">
                            Lihat Detail
                        </a>
                    </div>
                </div>

            </div>
        @endforeach
    </div>

</div>

@endsection
