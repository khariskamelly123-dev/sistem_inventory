<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - {{ config('app.name', 'Laravel') }}</title>

    <style>
        :root {
            --bg: #f4f6f8;
            --card: #fff;
            --accent: #ffb2c5;
            --muted: #6b7280
        }

        * {
            box-sizing: border-box
        }

        body {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            line-height: 1.4;
            background: var(--bg);
            color: #111;
            margin: 0;
            padding: 0
        }

        .container {
            max-width: 1100px;
            margin: 36px auto;
            padding: 20px
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .brand .logo {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            background: linear-gradient(135deg, #ffb2c5, #fbc7d4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700
        }

        h1 {
            font-size: 20px;
            margin: 0
        }

        .meta {
            color: var(--muted);
            font-size: 14px
        }

        nav .btn {
            background: transparent;
            border: 1px solid #ffb2c5;
            padding: 8px 12px;
            border-radius: 8px;
            color: var(--accent);
            text-decoration: none;
            font-weight: 600
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-top: 18px
        }

        .card {
            background: var(--card);
            padding: 18px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(16, 24, 40, 0.06)
        }

        .card h3 {
            margin: 0;
            font-size: 13px;
            color: var(--muted);
            font-weight: 600
        }

        .card .value {
            font-size: 28px;
            font-weight: 700;
            margin-top: 8px
        }

        .card .sub {
            font-size: 13px;
            color: #374151;
            margin-top: 6px
        }

        .actions {
            display: flex;
            gap: 8px
        }

        .primary {
            background: var(--accent);
            color: #fff;
            padding: 8px 12px;
            border-radius: 8px;
            text-decoration: none
        }

        .table {
            margin-top: 22px;
            background: var(--card);
            padding: 16px;
            border-radius: 10px
        }

        .table table {
            width: 100%;
            border-collapse: collapse
        }

        .table th,
        .table td {
            text-align: left;
            padding: 10px 8px;
            border-bottom: 1px solid #f3f4f6
        }

        .small {
            font-size: 13px;
            color: var(--muted)
        }

        @media (max-width:640px) {
            .container {
                padding: 12px
            }

            .brand h1 {
                font-size: 16px
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <div class="brand">
                <div class="logo">SI</div>
                <div>
                    <h1>Dashboard</h1>
                    <div class="meta">Inventory system — {{ config('app.name') }}</div>
                </div>
            </div>
            <div class="actions">
                <a href="{{ route('products.index') }}" class="btn">Products</a>

                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn">Logout</button>
                </form>
            </div>
        </header>

        <div class="grid">
            <div class="card">
                <h3>Welcome</h3>
                <div class="value">{{ auth()->user()->name ?? 'User' }}</div>
                <div class="sub small">Role: {{ auth()->user()->role ?? '-' }}</div>
            </div>

            <div class="card">
                <h3>Total Products</h3>
                <div class="value">{{ \App\Models\Product::count() }}</div>
                <div class="sub small">All products in inventory</div>
            </div>

            <div class="card">
                <h3>Total Users</h3>
                <div class="value">{{ \App\Models\User::count() }}</div>
                <div class="sub small">Registered users</div>
            </div>

            <div class="card">
                <h3>Stock Movements</h3>
                <div class="value">{{ \App\Models\StockMovement::count() }}</div>
                <div class="sub small">In / Out transactions</div>
            </div>
        </div>

        <div class="table">
            <h3 style="margin-top:0">Recent Products</h3>
            <table>
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Name</th>
                        <th class="small">Qty</th>
                        <th class="small">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(\App\Models\Product::latest()->take(6)->get() as $p)
                        <tr>
                            <td>{{ $p->sku }}</td>
                            <td>{{ $p->name }}</td>
                            <td class="small">{{ $p->quantity }}</td>
                            <td class="small">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</body>

</html>