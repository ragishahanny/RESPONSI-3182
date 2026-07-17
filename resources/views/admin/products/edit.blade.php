<!-- resources/views/admin/products/edit.blade.php -->
@extends('admin.layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Edit Produk</h3>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal / Kembali</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <!-- Perhatikan adanya action URL dengan ID produk, serta metode form POST -->
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <!-- Mengubah request menjadi PUT sesuai standar resource controller -->
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label fw-semibold">Nama Produk</label>
                        <input type="text" name="nama_produk" id="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror" value="{{ old('nama_produk', $product->nama_produk) }}" required>
                        @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label fw-semibold">Kategori</label>
                            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                            <input type="number" name="harga" id="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $product->harga) }}" min="0" required>
                            @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label fw-semibold">Deskripsi / Keterangan</label>
                        <textarea name="keterangan" id="keterangan" rows="5" class="form-control @error('keterangan') is-invalid @enderror" required>{{ old('keterangan', $product->keterangan) }}</textarea>
                        @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Foto Saat Ini</label>
                        <div class="mb-3 border p-2 rounded text-center bg-light">
                            @if($product->foto)
                                <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->nama_produk }}" class="img-fluid rounded" style="max-height: 200px;">
                            @else
                                <span class="text-muted">Tidak ada foto</span>
                            @endif
                        </div>

                        <label for="foto" class="form-label fw-semibold">Ganti Foto Baru (Opsional)</label>
                        <!-- Tidak ada atribut 'required' karena ini opsional saat diedit -->
                        <input type="file" name="foto" id="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text mt-2">Biarkan kosong jika tidak ingin mengubah foto.</div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Update Produk</button>
                </div>
            </div>
            
        </form>
    </div>
</div>
@endsection