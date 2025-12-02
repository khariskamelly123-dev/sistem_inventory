<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Produk</title>
    <link rel="stylesheet" href="/css/inventory.css">
</head>

<body>
    @include('partials.flash')

    <main class="card card-wide">
        <div class="toolbar">
            <div class="left">Produk</div>
            <div class="right">
                @if(auth()->check())
                    <span class="muted-small">Selamat datang kembali {{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;margin-left:8px">@csrf<button
                            class="btn secondary" type="submit">Keluar</button></form>
                @else
                    <a class="btn secondary" href="/login">Masuk</a>
                    <a class="btn secondary" href="/register">Daftar</a>
                @endif
                @if(auth()->check() && in_array(auth()->user()->role, ['warehouse']))
                    <a class="btn" href="{{ route('products.create') }}">Buat Produk</a>
                @endif
                <a class="btn secondary" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="btn secondary" href="{{ route('reports.index') }}">Laporan</a>
            </div>
        </div>

        <table class="product-table">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nama</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <th>Keterangan Terakhir</th>
                    @endif
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $p)
                    <tr>
                        <td>{{ $p->sku }}</td>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->quantity }}</td>
                        <td>{{ number_format($p->price, 2, '.', ',') }}</td>
                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <td>
                                @php $last = $p->stockMovements->first(); @endphp
                                @if($last)
                                    @php
                                        $ref = isset($last->reference) && $last->reference ? trim($last->reference) : '';
                                        $note = isset($last->note) && $last->note ? trim($last->note) : '';
                                        $details = trim(($ref ? 'Ref: ' . $ref : '') . ($ref && $note ? ' - ' : '') . ($note ?: ''));
                                    @endphp
                                    {{ ucfirst($last->type) }}@if($details) - {{ $details }}@endif
                                @else
                                    -
                                @endif
                            </td>
                        @endif
                        <td>
                            <div class="actions">
                                @if(auth()->check() && in_array(auth()->user()->role, ['warehouse']))
                                    <a class="btn secondary" href="{{ route('products.edit', $p) }}">Ubah Produk</a>
                                    <form action="{{ route('products.destroy', $p) }}" method="POST" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn danger" type="submit">Hapus</button>
                                    </form>
                                    <a class="btn" href="{{ route('stock.in.create', $p) }}">Stok Masuk</a>
                                    <a class="btn" href="{{ route('stock.out.create', $p) }}">Stok Keluar</a>
                                @else
                                    <span class="muted-small">Hanya lihat</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </main>
</body>

</html>