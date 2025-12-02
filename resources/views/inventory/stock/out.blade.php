<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Stok Keluar - {{ $product->name }}</title>
    <link rel="stylesheet" href="/css/inventory.css">
</head>

<body>
    @include('partials.flash')

    <div class="centered-container">
        <div class="card">
            <h1>Stok Keluar - {{ $product->name }}</h1>

            <form method="POST" action="{{ route('stock.out.store', $product) }}">
                @csrf
                <div class="form-row">
                    <label>Jumlah</label>
                    <input name="quantity" type="number" min="1" required>
                </div>

                <div class="form-row">
                    <label>Referensi</label>
                    <input name="reference">
                </div>

                <div class="form-row">
                    <label>Keterangan</label>
                    <textarea name="note"></textarea>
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