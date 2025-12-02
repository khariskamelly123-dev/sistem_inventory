<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link rel="stylesheet" href="/css/inventory.css">
</head>

<body>
    @include('partials.flash')

    <div class="centered-container">
        <div class="card">
            <h1>Login</h1>

            <form method="POST" action="{{ url('/login') }}">
                @csrf
                <div class="form-row">
                    <label>Email</label>
                    <input name="email" type="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-row">
                    <label>Password</label>
                    <input name="password" type="password" required>
                </div>

                <div class="form-row">
                    <button class="btn" type="submit">Login</button>
                </div>
            </form>

            <p class="muted-small">Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
            </p>
        </div>
    </div>

</body>

</html>