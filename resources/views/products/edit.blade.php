@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4 border-0 shadow-sm">
            <div class="card-header bg-white border-0 pb-0 mt-2">
                <h3 class="fw-bold" style="color: #667eea;">Edit Data Produk</h3>
                <p class="text-muted">Ubah informasi produk jika diperlukan.</p>
            </div>
            <div class="card-body">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" value="{{ $product->nama_produk }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted">Foto Produk (Opsional)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                        <small class="text-muted">*Biarkan kosong jika tidak ingin mengganti foto saat ini.</small>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted">Deskripsi Produk</label>
                        <textarea name="deskripsi" rows="5" class="form-control" required>{{ $product->deskripsi }}</textarea>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary px-4 fw-bold">Simpan Perubahan</button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary px-4 fw-bold">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection