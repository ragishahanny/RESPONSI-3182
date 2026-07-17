<!-- resources/views/shop/show.blade.php -->
@extends('layouts.main')

@section('content')
<div class="card border-0 shadow-sm p-4">
    <div class="row">
        <div class="col-md-5 text-center mb-4 mb-md-0">
            <img src="{{ asset('storage/' . $product->foto) }}" class="img-fluid rounded" alt="{{ $product->nama_produk }}">
        </div>
        <div class="col-md-7">
            <h2 class="fw-bold mb-3">{{ $product->nama_produk }}</h2>
            <h3 class="text-primary mb-4">Rp {{ number_format($product->harga, 0, ',', '.') }}</h3>
            
            <p class="text-muted" style="white-space: pre-line;">{{ $product->keterangan }}</p>
            
            <hr class="my-4">
            
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex align-items-center">
                @csrf
                <div class="me-3" style="width: 100px;">
                    <input type="number" name="jumlah" class="form-control text-center" value="1" min="1" required>
                </div>
                <button type="submit" class="btn btn-primary px-4">+ Masukkan Keranjang</button>
            </form>
        </div>
    </div>
</div>
@endsection