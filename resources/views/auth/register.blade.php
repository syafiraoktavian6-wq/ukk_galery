@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card p-3 shadow-sm border-0">
            <div class="card-header border-0 text-center bg-white mt-2">
                <h3 class="fw-bold mb-0" style="color: #667eea;">Daftar Akun</h3>
                <p class="text-muted small mt-1">Bergabunglah bersama kami sekarang</p>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Nama lengkap Anda" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Email aktif" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Buat password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fs-5">Daftar Sekarang</button>
                    <p class="mt-4 text-center text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold" style="color: #667eea; text-decoration: none;">Masuk di sini</a></p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection