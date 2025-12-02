<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Ubah Produk</title>
    <link rel="stylesheet" href="/css/inventory.css">
</head>

<body>
    @include('partials.flash')

    <div class="centered-container">
        <div class="card card-wide">
            <h1>Ubah Produk</h1>

            <form method="POST" action="{{ route('products.update', $product) }}">
                @csrf
                @method('PUT')
                <div class="form-row">
                    <label>SKU</label>
                    <input name="sku" value="{{ old('sku', $product->sku) }}">
                </div>
                <div class="form-row">
                    <label>Nama</label>
                    <input name="name" value="{{ old('name', $product->name) }}" required>
                </div>
                <div class="form-row">
                    <label>Deskripsi</label>
                    <textarea name="description">{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="form-row">
                    <label>Jumlah</label>
                    <input name="quantity" type="number" value="{{ old('quantity', $product->quantity) }}" required>
                </div>
                <div class="form-row">
                    <label>Harga per pcs</label>
                    <input name="price" type="number" step="0.01" value="{{ old('price', $product->price ?? 0) }}"
                        required>
                </div>
                <div class="form-row">
                    <button class="btn" type="submit">Simpan</button>
                    <a class="btn secondary" href="{{ route('products.index') }}">Kembali</a>
                    <a class="btn secondary" href="{{ route('dashboard') }}">Dashboard</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>