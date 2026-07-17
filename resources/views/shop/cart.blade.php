<!-- resources/views/shop/cart.blade.php -->
@extends('layouts.main')

@section('content')
<h2 class="mb-4 fw-bold">Keranjang Belanja</h2>

<div class="card border-0 shadow-sm p-4">
    @if(session('cart') && count(session('cart')) > 0)
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach(session('cart') as $id => $item)
                        @php $total += $item['harga'] * $item['jumlah']; @endphp
                        <tr>
                            <td>
                                <img src="{{ asset('storage/' . $item['foto']) }}" width="50" class="me-2 rounded">
                                {{ $item['nama_produk'] }}
                            </td>
                            <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                            <td>{{ $item['jumlah'] }}</td>
                            <td>Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end fw-bold">Total Pembayaran:</td>
                        <td colspan="2" class="fw-bold text-primary fs-5">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary me-2">Lanjut Belanja</a>
            <a href="{{ route('checkout.index') }}" class="btn btn-success px-5">Checkout Sekarang</a>
        </div>
    @else
        <div class="text-center py-5">
            <h4 class="text-muted">Keranjang Anda masih kosong.</h4>
            <a href="{{ route('shop.index') }}" class="btn btn-primary mt-3">Mulai Belanja</a>
        </div>
    @endif
</div>
@endsection