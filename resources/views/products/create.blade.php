@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4 border-0 shadow-sm">
            <div class="card-header bg-white border-0 pb-0 mt-2">
                <h3 class="fw-bold" style="color: #667eea;">Tambah Produk Baru</h3>
                <p class="text-muted">Masukkan detail produk dan pastikan foto jelas.</p>
            </div>
            <div class="card-body">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Sepatu Sneakers Pria" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted">Foto Produk</label>
                        <input type="file" name="foto" class="form-control" accept="image/*" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted">Deskripsi Produk</label>
                        <textarea name="deskripsi" rows="5" class="form-control" placeholder="Jelaskan detail, bahan, dan keunggulan produk..." required></textarea>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary px-4 fw-bold">Simpan Produk</button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary px-4 fw-bold">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection