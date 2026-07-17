<!-- resources/views/shop/index.blade.php -->
@extends('layouts.main')

@section('content')
<h2 class="mb-4 fw-bold">Katalog Produk</h2>

<div class="row g-4">
    @forelse($products as $product)
    <div class="col-md-3 col-sm-6">
        <div class="card h-100 border-0 shadow-sm">
            <img src="{{ asset('storage/' . $product->foto) }}" class="card-img-top p-3" alt="{{ $product->nama_produk }}" style="height: 200px; object-fit: contain;">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title fs-6">{{ $product->nama_produk }}</h5>
                <p class="card-text text-primary fw-bold mb-3">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                <a href="{{ route('shop.show', $product->id) }}" class="btn btn-dark mt-auto w-100">Lihat Detail</a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <h5 class="text-muted">Belum ada produk yang tersedia.</h5>
    </div>
    @endforelse
</div>
@endsection