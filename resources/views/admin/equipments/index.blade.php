@extends('layouts.admin')

@section('content')

    <style>
        /* ======================================================
           HEADER
        ====================================================== */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.4px;
        }

        .add-btn {
            background: linear-gradient(135deg, #15803d, #16a34a);
            color: white;
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 10px 20px rgba(22, 163, 74, 0.35);
            transition: all 0.25s ease;
        }

        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 30px rgba(22, 163, 74, 0.45);
        }

        /* ======================================================
           TABLE WRAPPER
        ====================================================== */
        .table-wrapper {
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            box-shadow: 0 16px 30px rgba(0, 0, 0, 0.06);
        }

        /* ======================================================
           IMAGE
        ====================================================== */
        .thumb {
            width: 64px;
            height: 64px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #e5e7eb;
        }


        /* ======================================================
           TABLE
        ====================================================== */
        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .table thead {
            background: #f9fafb;
        }

        .table th {
            text-align: left;
            padding: 16px;
            font-weight: 700;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
        }

        .table td {
            padding: 16px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #f9fafb;
        }

        /* ======================================================
           PRICE
        ====================================================== */
        .price {
            font-weight: 700;
            color: #15803d;
            text-align: right;
        }

        /* ======================================================
           STOCK BADGE
        ====================================================== */
        .stock {
            text-align: center;
        }

        .stock span {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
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
           ACTIONS
        ====================================================== */
        .actions {
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .edit-btn {
            font-size: 13px;
            font-weight: 700;
            color: #2563eb;
            text-decoration: none;
        }

        .edit-btn:hover {
            text-decoration: underline;
        }

        .delete-btn {
            background: none;
            border: none;
            font-size: 13px;
            font-weight: 700;
            color: #dc2626;
            cursor: pointer;
        }

        .delete-btn:hover {
            text-decoration: underline;
        }

        /* ======================================================
           EMPTY STATE
        ====================================================== */
        .empty {
            text-align: center;
            padding: 40px;
            color: #6b7280;
            font-size: 14px;
        }
    </style>

    <div class="page-header">
        <div class="page-title">Manajemen Alat Camping</div>

        <a href="/admin/equipments/create" class="add-btn">
            + Tambah Alat
        </a>
    </div>

    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th style="text-align:right">Harga / Hari</th>
                    <th style="text-align:center">Stok</th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($equipments as $item)
                    <tr>
                        <td>
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" class="thumb">
                            @else
                                <div class="thumb" style="display:flex;align-items:center;justify-content:center;
                                    background:#f3f4f6;color:#9ca3af;font-size:12px;">
                                    No Image
                                </div>
                            @endif
                        </td>

                        <td><strong>{{ $item->name }}</strong></td>

                        <td>{{ $item->category->name ?? '-' }}</td>

                        <td class="price">
                            Rp {{ number_format($item->price_per_day) }}
                        </td>

                        <td class="stock">
                            @if($item->stock > 0)
                                <span class="stock-available">
                                    {{ $item->stock }}
                                </span>
                            @else
                                <span class="stock-empty">
                                    Habis
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">
                                <a href="/admin/equipments/{{ $item->id }}/edit" class="edit-btn">
                                    Edit
                                </a>

                                <form method="POST" action="/admin/equipments/{{ $item->id }}"
                                    onsubmit="return confirm('Yakin ingin menghapus alat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete-btn">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada data alat camping.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection