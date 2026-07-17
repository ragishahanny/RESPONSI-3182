<!-- resources/views/admin/dashboard.blade.php -->
@extends('admin.layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold">Dashboard Utama</h2>
        <p class="text-muted">Selamat datang kembali, <strong>{{ auth('admin')->user()->name }}</strong>! Apa yang ingin Anda kelola hari ini?</p>
    </div>
</div>

<div class="row g-4">
    <!-- Kartu Pintasan Produk -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100" style="background-color: #f0f8ff;">
            <div class="card-body p-4 text-center d-flex flex-column justify-content-center">
                <h4 class="card-title fw-bold text-primary mb-3">📦 Manajemen Produk</h4>
                <p class="card-text text-muted mb-4">
                    Kelola etalase toko Anda. Tambah produk baru, perbarui harga, atau hapus produk yang sudah tidak dijual.
                </p>
                <a href="{{ route('admin.products.index') }}" class="btn btn-primary mt-auto mx-auto px-5 rounded-pill">
                    Kelola Produk
                </a>
            </div>
        </div>
    </div>

    <!-- Kartu Pintasan Pesanan -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100" style="background-color: #f0fff4;">
            <div class="card-body p-4 text-center d-flex flex-column justify-content-center">
                <h4 class="card-title fw-bold text-success mb-3">🛒 Pesanan Masuk</h4>
                <p class="card-text text-muted mb-4">
                    Periksa keranjang konsumen yang telah checkout, verifikasi bukti transfer, dan perbarui status pesanan.
                </p>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-success mt-auto mx-auto px-5 rounded-pill">
                    Cek Pesanan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection