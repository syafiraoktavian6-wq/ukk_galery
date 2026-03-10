@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card border-0 p-3 h-100 shadow-sm">
            <img src="{{ asset('storage/' . $product->foto) }}" 
                 class="card-img-top rounded-3 bg-light mb-3" 
                 alt="{{ $product->nama_produk }}"
                 style="max-height: 400px; object-fit: cover;">
                 
            <div class="card-body px-1">
                <h3 class="card-title fw-bold" style="color: #667eea;">{{ $product->nama_produk }}</h3>
                <hr class="text-muted">
                <p class="card-text" style="white-space: pre-wrap; font-size: 1.05rem; line-height: 1.8; color: #4a5568;">{{ $product->deskripsi }}</p>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary mt-3 px-4 fw-bold">← Kembali ke Katalog</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card border-0 mb-4 shadow-sm">
            <div class="card-header bg-white pt-4 pb-2 border-0">
                <h5 class="mb-0 fw-bold">💬 Komentar Netizen</h5>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto; background-color: #f8fafc;">
                @forelse($product->comments as $komentar)
                    <div class="mb-3 p-3 bg-white rounded-3 shadow-sm border border-light">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong class="{{ $komentar->user->role === 'admin' ? 'text-danger' : 'text-primary' }} fs-6">
                                {{ $komentar->user->name }}
                                @if($komentar->user->role === 'admin')
                                    <span class="badge bg-danger ms-1" style="font-size: 0.6rem;">Admin</span>
                                @endif
                            </strong>
                            <small class="text-muted" style="font-size: 0.8rem;">{{ $komentar->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-0 text-dark" style="font-size: 0.95rem;">{{ $komentar->komentar }}</p>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <p class="mb-0 fs-3">📭</p>
                        <p class="mb-0 mt-2 fw-bold">Belum ada komentar.</p>
                        <p class="small">Jadilah yang pertama mengomentari produk ini!</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('comments.store', $product->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted">Tambahkan Komentar Baru</label>
                        <textarea name="komentar" rows="3" class="form-control" placeholder="Tulis pendapat Anda di sini..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Kirim Komentar 🚀</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection