@extends('layouts.app')

@section('content')
<div style="max-width:400px;margin:auto;background:white;padding:24px;border-radius:8px">

    <h2 style="text-align:center;margin-bottom:20px;font-size:20px;font-weight:bold">
        Register
    </h2>

    @if ($errors->any())
        <div style="color:red;margin-bottom:12px">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div style="margin-bottom:12px">
            <label>Nama</label>
            <input type="text" name="name" required
                   style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px">
        </div>

        <div style="margin-bottom:12px">
            <label>Email</label>
            <input type="email" name="email" required
                   style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px">
        </div>

        <div style="margin-bottom:12px">
            <label>Password</label>
            <input type="password" name="password" required
                   style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px">
        </div>

        <div style="margin-bottom:12px">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required
                   style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px">
        </div>

        <button style="width:100%;background:#15803d;color:white;padding:10px;border-radius:4px">
            Register
        </button>
    </form>
</div>
@endsection
