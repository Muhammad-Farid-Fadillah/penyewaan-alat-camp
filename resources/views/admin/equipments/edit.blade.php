@extends('layouts.admin')

@section('content')

<style>
/* ======================================================
   PAGE
====================================================== */
.form-wrapper {
    max-width: 520px;
}

/* ======================================================
   TITLE
====================================================== */
.page-title {
    font-size: 24px;
    font-weight: 800;
    margin-bottom: 20px;
    letter-spacing: -0.4px;
}

/* ======================================================
   CARD
====================================================== */
.form-card {
    background: #ffffff;
    padding: 28px;
    border-radius: 18px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 16px 30px rgba(0, 0, 0, 0.06);
}

/* ======================================================
   FORM GROUP
====================================================== */
.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 6px;
    color: #374151;
}

/* ======================================================
   INPUT
====================================================== */
.form-control {
    width: 100%;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid #d1d5db;
    font-size: 14px;
    transition: all 0.2s ease;
}

.form-control:focus {
    outline: none;
    border-color: #16a34a;
    box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.2);
}

/* ======================================================
   FILE INPUT
====================================================== */
.file-input {
    padding: 10px;
    border-radius: 12px;
    border: 1px dashed #16a34a;
    background: #f0fdf4;
    font-size: 14px;
    cursor: pointer;
}

/* ======================================================
   IMAGE PREVIEW
====================================================== */
.image-preview {
    margin-bottom: 14px;
}

.image-preview img {
    width: 140px;
    border-radius: 14px;
    border: 1px solid #e5e7eb;
}

/* ======================================================
   BUTTON
====================================================== */
.submit-btn {
    margin-top: 10px;
    background: linear-gradient(135deg, #15803d, #16a34a);
    color: white;
    padding: 12px 20px;
    border-radius: 14px;
    font-size: 14px;
    font-weight: 800;
    border: none;
    cursor: pointer;
    box-shadow: 0 12px 24px rgba(22, 163, 74, 0.35);
    transition: all 0.25s ease;
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 20px 32px rgba(22, 163, 74, 0.45);
}

/* ======================================================
   BACK LINK
====================================================== */
.back-link {
    display: inline-block;
    margin-bottom: 14px;
    font-size: 13px;
    font-weight: 600;
    color: #15803d;
    text-decoration: none;
}

.back-link:hover {
    text-decoration: underline;
}
</style>

<div class="form-wrapper">

    <a href="/admin/equipments" class="back-link">
        ← Kembali ke daftar alat
    </a>

    <div class="page-title">Edit Alat Camping</div>

    <form method="POST"
          action="/admin/equipments/{{ $equipment->id }}"
          enctype="multipart/form-data"
          class="form-card">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kategori</label>
            <select name="category_id" class="form-control" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                        @selected($equipment->category_id == $cat->id)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Nama Alat</label>
            <input name="name"
                   class="form-control"
                   value="{{ $equipment->name }}"
                   required>
        </div>

        <div class="form-group">
            <label>Harga / Hari (Rp)</label>
            <input name="price_per_day"
                   type="number"
                   class="form-control"
                   value="{{ $equipment->price_per_day }}"
                   required>
        </div>

        <div class="form-group">
            <label>Stok</label>
            <input name="stock"
                   type="number"
                   class="form-control"
                   value="{{ $equipment->stock }}"
                   required>
        </div>

        @if($equipment->image)
            <div class="image-preview">
                <label>Gambar Saat Ini</label>
                <img src="{{ asset('storage/' . $equipment->image) }}">
            </div>
        @endif

        <div class="form-group">
            <label>Ganti Gambar (Opsional)</label>
            <input type="file"
                   name="image"
                   accept="image/*"
                   class="file-input">
        </div>

        <button class="submit-btn">
            Update Alat
        </button>
    </form>
</div>

@endsection
