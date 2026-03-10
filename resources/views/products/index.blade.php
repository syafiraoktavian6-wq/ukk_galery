@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-5">
    <div>
        <h2 class="fw-bold mb-0" style="color: #2d3748;">Koleksi Produk</h2>
        <p class="text-muted">Jelajahi berbagai produk terbaik kami</p>
    </div>
    @if(Auth::user()->role === 'admin')
        <a href="{{ route('products.create') }}" class="btn btn-success px-4 py-2 shadow-sm">+ Tambah Produk</a>
    @endif
</div>

<div class="row">
    @foreach($products as $p)
        <div class="col-md-4 mb-5">
            <div class="card card-hover h-100 border-0">
                <img src="{{ asset('storage/' . $p->foto) }}" 
                     class="card-img-top bg-light" 
                     alt="{{ $p->nama_produk }}" 
                     style="height: 250px; object-fit: cover;">
                
                <div class="card-body d-flex flex-column p-4">
                    <h5 class="card-title fw-bold mb-2">{{ $p->nama_produk }}</h5>
                    <p class="card-text text-muted mb-4" style="font-size: 0.95rem; line-height: 1.6;">
                        {{ Str::limit($p->deskripsi, 90) }}
                    </p>
                    
                    <div class="mt-auto">
                        <a href="{{ route('products.show', $p->id) }}" class="btn btn-info text-white w-100 mb-3 fw-bold">Lihat Detail & Komentar</a>
                        
                        @if(Auth::user()->role === 'admin')
                            <div class="d-flex gap-2">
                                <a href="{{ route('products.edit', $p->id) }}" class="btn btn-warning text-dark flex-fill fw-bold">Edit</a>
                                <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="flex-fill" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger w-100 fw-bold">Hapus</button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection