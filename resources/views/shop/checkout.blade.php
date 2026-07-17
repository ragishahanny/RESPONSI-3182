<!-- resources/views/shop/checkout.blade.php -->
@extends('layouts.main')

@section('content')
<div class="row">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h4 class="mb-4 fw-bold">Informasi Pengiriman & Pembayaran</h4>
            
            <form action="{{ route('checkout.process') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_pembeli" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="3" required></textarea>
                </div>
                
                <div class="alert alert-info mt-4">
                    <strong>Instruksi Pembayaran:</strong><br>
                    Silakan transfer ke Rekening BCA <strong>1234567890</strong> a.n. Tokoku.
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Upload Bukti Transfer</label>
                    <input type="file" name="bukti_transfer" class="form-control" accept="image/*" required>
                </div>

                <button type="submit" class="btn btn-success w-100 py-2">Konfirmasi Pesanan</button>
            </form>
        </div>
    </div>
    
    <div class="col-md-5">
        <div class="card border-0 shadow-sm p-4 bg-light">
            <h5 class="mb-3 fw-bold">Ringkasan Belanja</h5>
            @php $total = 0; @endphp
            @foreach($cart as $item)
                @php $total += $item['harga'] * $item['jumlah']; @endphp
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">{{ $item['nama_produk'] }} (x{{ $item['jumlah'] }})</span>
                    <span>Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</span>
                </div>
            @endforeach
            <hr>
            <div class="d-flex justify-content-between fw-bold fs-5 text-primary">
                <span>Total</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection