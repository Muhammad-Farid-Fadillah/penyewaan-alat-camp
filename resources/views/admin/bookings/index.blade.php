@extends('layouts.admin')

@section('content')

<style>
/* ======================================================
   PAGE TITLE
====================================================== */
.page-title {
    font-size: 26px;
    font-weight: 800;
    margin-bottom: 28px;
    letter-spacing: -0.4px;
}

/* ======================================================
   BOOKING CARD
====================================================== */
.booking-card {
    background: linear-gradient(180deg, #ffffff, #f9fafb);
    border-radius: 20px;
    padding: 24px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 18px 34px rgba(0,0,0,0.07);
    margin-bottom: 26px;
    transition: all 0.25s ease;
}

.booking-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 28px 48px rgba(0,0,0,0.12);
}

/* ======================================================
   HEADER
====================================================== */
.booking-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 14px;
    flex-wrap: wrap;
}

.booking-user {
    font-size: 16px;
    font-weight: 800;
    margin-bottom: 2px;
}

.booking-equipment {
    font-size: 14px;
    color: #374151;
}

/* ======================================================
   STATUS BADGE
====================================================== */
.status {
    font-size: 12px;
    font-weight: 800;
    padding: 6px 14px;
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
   BODY
====================================================== */
.booking-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 16px;
    margin-top: 12px;
    font-size: 14px;
}

.booking-info div {
    background: #f9fafb;
    padding: 14px 16px;
    border-radius: 14px;
    border: 1px solid #e5e7eb;
}

.booking-info strong {
    display: block;
    font-size: 13px;
    color: #6b7280;
    margin-bottom: 4px;
}

/* ======================================================
   ACTIONS
====================================================== */
.action-group {
    margin-top: 22px;
    display: flex;
    gap: 12px;
}

.action-btn {
    padding: 10px 20px;
    border-radius: 14px;
    font-size: 13px;
    font-weight: 800;
    border: none;
    cursor: pointer;
    transition: all 0.25s ease;
}

.btn-approve {
    background: linear-gradient(135deg, #15803d, #16a34a);
    color: white;
    box-shadow: 0 12px 24px rgba(22,163,74,0.35);
}

.btn-approve:hover {
    transform: translateY(-2px);
    box-shadow: 0 20px 34px rgba(22,163,74,0.45);
}

.btn-reject {
    background: linear-gradient(135deg, #b91c1c, #dc2626);
    color: white;
    box-shadow: 0 12px 24px rgba(220,38,38,0.35);
}

.btn-reject:hover {
    transform: translateY(-2px);
    box-shadow: 0 20px 34px rgba(220,38,38,0.45);
}

/* ======================================================
   EMPTY STATE
====================================================== */
.empty-state {
    background: #ffffff;
    border-radius: 20px;
    padding: 50px;
    text-align: center;
    border: 1px dashed #d1d5db;
    color: #6b7280;
}
</style>

<div class="page-title">
    Manajemen Booking
</div>

@forelse($bookings as $booking)

<div class="booking-card">

    <div class="booking-header">
        <div>
            <div class="booking-user">
                {{ $booking->user->name }}
            </div>
            <div class="booking-equipment">
                {{ $booking->equipment_name }} ({{ $booking->quantity }} unit)
            </div>
        </div>

        <span class="status
            @if($booking->status === 'pending') status-pending
            @elseif($booking->status === 'approved') status-approved
            @else status-rejected
            @endif">
            {{ ucfirst($booking->status) }}
        </span>
    </div>

    <div class="booking-info">
        <div>
            <strong>Periode Sewa</strong>
            {{ $booking->start_date }} s/d {{ $booking->end_date }}
        </div>

        <div>
            <strong>Total Pembayaran</strong>
            Rp {{ number_format($booking->total_price) }}
        </div>

        <div>
            <strong>Harga / Hari</strong>
            Rp {{ number_format($booking->price) }}
        </div>
    </div>

    @if($booking->status === 'pending')
    <div class="action-group">
        <form method="POST" action="/admin/bookings/{{ $booking->id }}/approve">
            @csrf
            @method('PATCH')
            <button class="action-btn btn-approve">
                Approve
            </button>
        </form>

        <form method="POST" action="/admin/bookings/{{ $booking->id }}/reject">
            @csrf
            @method('PATCH')
            <button class="action-btn btn-reject">
                Reject
            </button>
        </form>
    </div>
    @endif

</div>

@empty
<div class="empty-state">
    <strong>Belum ada booking</strong><br>
    Data booking user akan muncul di sini.
</div>
@endforelse

@endsection
