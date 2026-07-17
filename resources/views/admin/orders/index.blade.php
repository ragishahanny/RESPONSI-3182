<!-- resources/views/admin/orders/index.blade.php -->
@extends('admin.layouts.app')

@section('content')
<h3 class="mb-3">Daftar Pesanan</h3>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Invoice</th>
                        <th>Pembeli</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Bukti Transfer</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td><strong>{{ $order->invoice_number }}</strong></td>
                        <td>
                            {{ $order->nama_pembeli }}<br>
                            <small class="text-muted">{{ $order->no_hp }}</small>
                        </td>
                        <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $order->status == 'Sudah Bayar' ? 'success' : 'warning' }}">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td>
                            @if($order->bukti_transfer)
                                <a href="{{ asset('storage/' . $order->bukti_transfer) }}" target="_blank" class="btn btn-sm btn-info text-white">Lihat Bukti</a>
                            @else
                                <span class="text-muted">Belum ada</span>
                            @endif
                        </td>
                        <td>
                            @if($order->status == 'Pending')
                            <form action="{{ route('admin.orders.update_status', $order->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="Sudah Bayar">
                                <button class="btn btn-sm btn-success" type="submit" onclick="return confirm('Konfirmasi pembayaran valid?');">
                                    Konfirmasi Bayar
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection