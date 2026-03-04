@extends('layouts.app')

@section('content')

<style>
/* ======================================================
   PAGE
====================================================== */
.booking-wrapper {
    max-width: 900px;
    margin: 0 auto;
    padding: 32px 16px;
}

.page-title {
    font-size: 28px;
    font-weight: 800;
    margin-bottom: 24px;
    letter-spacing: -0.4px;
}

/* ======================================================
   BOOKING CARD
====================================================== */
.booking-card {
    background: linear-gradient(180deg, #ffffff, #f9fafb);
    border-radius: 20px;
    padding: 22px 24px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 16px 30px rgba(0,0,0,0.06);
    margin-bottom: 20px;
    transition: all 0.25s ease;
}

.booking-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 24px 44px rgba(0,0,0,0.1);
}

/* ======================================================
   HEADER
====================================================== */
.booking-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    gap: 12px;
}

.booking-name {
    font-size: 17px;
    font-weight: 800;
    color: #111827;
}

/* ======================================================
   STATUS
====================================================== */
.status {
    font-size: 12px;
    font-weight: 800;
    padding: 6px 12px;
    border-radius: 999px;
    text-transform: uppercase;
}

.status-pending {
    background: #fef3c7;
    color: #92400e;
}

.status-approved {
    background: #ecfdf5;
    color: #047857;
}

.status-rejected {
    background: #fee2e2;
    color: #991b1b;
}

/* ======================================================
   META
====================================================== */
.booking-meta {
    font-size: 14px;
    color: #6b7280;
    margin-bottom: 12px;
}

/* ======================================================
   PRICE
====================================================== */
.booking-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 14px;
    color: #374151;
    margin-bottom: 8px;
}

.booking-total {
    font-size: 18px;
    font-weight: 900;
    color: #15803d;
}

/* ======================================================
   EMPTY STATE
====================================================== */
.empty {
    text-align: center;
    padding: 40px;
    color: #6b7280;
    font-size: 15px;
}
</style>

<div class="booking-wrapper">

    <div class="page-title">
        Booking Saya
    </div>

    @forelse($bookings as $booking)
        <div class="booking-card">

            <div class="booking-header">
                <div class="booking-name">
                    {{ $booking->equipment_name }}
                </div>

                <span class="status
                    @if($booking->status === 'pending') status-pending
                    @elseif($booking->status === 'approved') status-approved
                    @else status-rejected
                    @endif">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>

            <div class="booking-meta">
                {{ $booking->start_date }} → {{ $booking->end_date }}
            </div>

            <div class="booking-info">
                <div>
                    Qty: <strong>{{ $booking->quantity }}</strong> |
                    Harga: Rp {{ number_format($booking->price) }} / hari
                </div>
            </div>

            <div class="booking-total">
                Total: Rp {{ number_format($booking->total_price) }}
            </div>

        </div>
    @empty
        <div class="empty">
            Belum ada booking
        </div>
    @endforelse

</div>

@endsection
