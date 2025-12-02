<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Daftar</title>
    <link rel="stylesheet" href="/css/inventory.css">
</head>

<body>
    @include('partials.flash')

    <div class="centered-container">
        <div class="card">
            <h1>Daftar</h1>

            <form method="POST" action="{{ url('/register') }}">
                @csrf
                <div class="form-row">
                    <label>Nama</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>

                <div class="form-row">
                    <label>Email</label>
                    <input name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-row">
                    <label>Password</label>
                    <input name="password" type="password" required>
                </div>

                <div class="form-row">
                    <label>Konfirmasi Kata sandi</label>
                    <input name="password_confirmation" type="password" required>
                </div>

                <div class="form-row">
                    <button class="btn" type="submit">Daftar</button>
                </div>
            </form>

            <p class="muted-small">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
        </div>
    </div>

</body>

</html>