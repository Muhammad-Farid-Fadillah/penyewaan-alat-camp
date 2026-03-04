@extends('layouts.app')

@section('content')

<style>
/* ======================================================
   BOOKING WRAPPER
====================================================== */
.booking-wrapper {
    max-width: 520px;
    margin: 0 auto;
    background: #ffffff;
    padding: 32px;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
}

/* ======================================================
   HEADER
====================================================== */
.booking-title {
    font-size: 26px;
    font-weight: 800;
    margin-bottom: 6px;
}

.booking-subtitle {
    font-size: 14px;
    color: #6b7280;
    margin-bottom: 28px;
}

/* ======================================================
   EQUIPMENT INFO
====================================================== */
.equipment-box {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 16px;
    margin-bottom: 24px;
}

.equipment-name {
    font-size: 18px;
    font-weight: 700;
}

.equipment-price {
    color: #15803d;
    font-weight: 700;
    margin-top: 4px;
}

/* ======================================================
   FORM
====================================================== */
.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 6px;
    color: #374151;
}

.form-group input {
    width: 100%;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid #d1d5db;
    font-size: 14px;
}

.form-group input:focus {
    outline: none;
    border-color: #16a34a;
    box-shadow: 0 0 0 3px rgba(22,163,74,0.15);
}

/* ======================================================
   ERROR BOX
====================================================== */
.error-box {
    background: #fee2e2;
    color: #991b1b;
    border-radius: 12px;
    padding: 14px;
    font-size: 13px;
    margin-bottom: 20px;
}

/* ======================================================
   SUBMIT BUTTON
====================================================== */
.submit-btn {
    width: 100%;
    padding: 14px;
    border-radius: 14px;
    border: none;
    cursor: pointer;
    font-size: 15px;
    font-weight: 700;
    color: white;
    background: linear-gradient(135deg, #15803d, #16a34a);
    box-shadow: 0 14px 30px rgba(22,163,74,0.4);
    transition: all 0.25s ease;
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 20px 40px rgba(22,163,74,0.5);
}
</style>

<div class="booking-wrapper">

    <div class="booking-title">Buat Booking</div>
    <div class="booking-subtitle">
        Lengkapi detail peminjaman alat camping
    </div>

    <div class="equipment-box">
        <div class="equipment-name">{{ $equipment->name }}</div>
        <div class="equipment-price">
            Rp {{ number_format($equipment->price_per_day) }} / hari
        </div>
    </div>

    @if ($errors->any())
        <div class="error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('user.bookings.store') }}">
        @csrf

        <input type="hidden" name="equipment_id" value="{{ $equipment->id }}">

        <div class="form-group">
            <label>Tanggal Mulai</label>
            <input type="date" name="start_date" required>
        </div>

        <div class="form-group">
            <label>Tanggal Selesai</label>
            <input type="date" name="end_date" required>
        </div>

        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="quantity" min="1" value="1" required>
        </div>

        <button type="submit" class="submit-btn">
            Konfirmasi Booking
        </button>
    </form>

</div>

@endsection
