@extends('layouts.admin')

@section('content')

<style>
/* ======================================================
   PAGE HEADER
====================================================== */
.report-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 28px;
    flex-wrap: wrap;
    gap: 16px;
}

.report-title {
    font-size: 26px;
    font-weight: 800;
    letter-spacing: -0.4px;
}

/* ======================================================
   FILTER
====================================================== */
.filter-form {
    display: flex;
    gap: 12px;
    align-items: center;
}

.filter-form input {
    padding: 10px 14px;
    border-radius: 12px;
    border: 1px solid #d1d5db;
    font-size: 14px;
}

.filter-form input:focus {
    outline: none;
    border-color: #16a34a;
    box-shadow: 0 0 0 3px rgba(22,163,74,0.2);
}

.filter-form button {
    background: linear-gradient(135deg, #15803d, #16a34a);
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 14px;
    font-weight: 800;
    cursor: pointer;
    box-shadow: 0 10px 20px rgba(22,163,74,0.35);
    transition: all 0.25s ease;
}

.filter-form button:hover {
    transform: translateY(-2px);
    box-shadow: 0 18px 30px rgba(22,163,74,0.45);
}

/* ======================================================
   SUMMARY
====================================================== */
.summary {
    background: linear-gradient(135deg, #ecfdf5, #d1fae5);
    border-radius: 18px;
    padding: 20px 24px;
    margin-bottom: 26px;
    font-weight: 800;
    color: #065f46;
    font-size: 16px;
    box-shadow: 0 14px 28px rgba(0,0,0,0.05);
}

/* ======================================================
   TABLE
====================================================== */
.table {
    width: 100%;
    border-collapse: collapse;
    background: #ffffff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 16px 30px rgba(0,0,0,0.06);
}

.table thead {
    background: #f9fafb;
}

.table th {
    padding: 16px;
    text-align: left;
    font-size: 13px;
    font-weight: 800;
    color: #374151;
    border-bottom: 1px solid #e5e7eb;
}

.table td {
    padding: 16px;
    font-size: 14px;
    color: #374151;
    border-bottom: 1px solid #f1f5f9;
}

.table tbody tr:hover {
    background: #f9fafb;
}

/* ======================================================
   STATUS BADGE
====================================================== */
.status {
    font-size: 12px;
    font-weight: 800;
    padding: 6px 12px;
    border-radius: 999px;
    text-transform: uppercase;
    display: inline-block;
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
   EMPTY STATE
====================================================== */
.empty {
    text-align: center;
    padding: 28px;
    color: #6b7280;
    font-size: 14px;
}
</style>

<div class="report-header">
    <div class="report-title">
        Laporan Penyewaan
    </div>

    <form method="GET" class="filter-form">
        <input type="date" name="date" value="{{ $date }}">
        <button type="submit">Filter</button>
    </form>
</div>

<div class="summary">
    Total Pendapatan:
    Rp {{ number_format($totalIncome) }}
</div>

<table class="table">
    <thead>
        <tr>
            <th>User</th>
            <th>Alat</th>
            <th>Qty</th>
            <th>Durasi</th>
            <th>Total</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($bookings as $b)
        <tr>
            <td>{{ $b->user->name }}</td>
            <td>{{ $b->equipment_name }}</td>
            <td>{{ $b->quantity }}</td>
            <td>
                {{ \Carbon\Carbon::parse($b->start_date)->diffInDays($b->end_date) ?: 1 }}
                hari
            </td>
            <td>Rp {{ number_format($b->total_price) }}</td>
            <td>
                <span class="status
                    @if($b->status === 'pending') status-pending
                    @elseif($b->status === 'approved') status-approved
                    @else status-rejected
                    @endif">
                    {{ ucfirst($b->status) }}
                </span>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="empty">
                Tidak ada data penyewaan
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection
