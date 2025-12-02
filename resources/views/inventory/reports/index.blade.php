<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Inventaris</title>
    <link rel="stylesheet" href="/css/inventory.css">
</head>

<body>
    @include('partials.flash')
    <h1>Laporan</h1>
    <p><a href="{{ route('products.index') }}">Produk</a></p>

    <h2>Ringkasan Produk</h2>
    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Pergerakan Terbaru</h2>
    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Tipe</th>
                <th>Jumlah</th>
                <th>Pengguna</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movements as $m)
                <tr>
                    <td>{{ $m->created_at }}</td>
                    <td>{{ $m->product->name ?? '-' }}</td>
                    <td>{{ $m->type }}</td>
                    <td>{{ $m->quantity }}</td>
                    <td>{{ $m->user->name ?? '-' }}</td>
                    <td>{{ $m->note }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>