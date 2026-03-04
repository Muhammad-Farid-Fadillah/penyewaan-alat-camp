@extends('layouts.admin')

@section('content')

<style>
/* ======================================================
   PAGE HEADER
====================================================== */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.page-title {
    font-size: 22px;
    font-weight: 800;
}

/* ======================================================
   BUTTON
====================================================== */
.add-btn {
    background: linear-gradient(135deg, #15803d, #16a34a);
    color: white;
    padding: 10px 18px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 10px 20px rgba(22,163,74,0.35);
    transition: all 0.25s ease;
}

.add-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 16px 28px rgba(22,163,74,0.45);
}

/* ======================================================
   TABLE
====================================================== */
.table-wrapper {
    background: white;
    border-radius: 18px;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    box-shadow: 0 16px 30px rgba(0,0,0,0.06);
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

thead {
    background: #f9fafb;
}

th {
    padding: 14px 16px;
    text-align: left;
    font-weight: 700;
    color: #374151;
}

td {
    padding: 14px 16px;
    border-top: 1px solid #e5e7eb;
    color: #374151;
}

/* ======================================================
   ACTION
====================================================== */
.delete-btn {
    background: none;
    border: none;
    color: #dc2626;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.delete-btn:hover {
    text-decoration: underline;
}
</style>

<div class="page-header">
    <div class="page-title">Manajemen Kategori</div>

    <a href="/admin/categories/create" class="add-btn">
        + Tambah Kategori
    </a>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Slug</th>
                <th style="text-align:center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $cat)
            <tr>
                <td>{{ $cat->name }}</td>
                <td>{{ $cat->slug }}</td>
                <td style="text-align:center">
                    <form method="POST" action="/admin/categories/{{ $cat->id }}">
                        @csrf
                        @method('DELETE')
                        <button class="delete-btn">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
