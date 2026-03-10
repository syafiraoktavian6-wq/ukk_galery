@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card p-3 shadow-sm border-0">
            <div class="card-header border-0 text-center bg-white mt-2">
                <h3 class="fw-bold mb-0" style="color: #667eea;">Masuk Akun</h3>
                <p class="text-muted small mt-1">Silakan login untuk melanjutkan</p>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label text-muted fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Masukkan email Anda" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fs-5">Login</button>
                    <p class="mt-4 text-center text-muted">Belum punya akun? <a href="{{ route('register') }}" class="fw-bold" style="color: #667eea; text-decoration: none;">Daftar di sini</a></p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection