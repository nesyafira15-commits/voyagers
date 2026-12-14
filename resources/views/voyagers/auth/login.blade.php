<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kapten Admin — VOYAGERS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at center, #134e6f 0%, #0b2538 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-parchment {
            background: linear-gradient(145deg, #f7eedc, #ead7b7);
            color: #3e2723;
            border: 3px solid #6d4c41;
            border-radius: 16px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
        }
        .font-cinzel { font-family: 'Cinzel', serif; }
        .btn-gold {
            background: linear-gradient(135deg, #f3c64f, #d4a017);
            color: #3e2723;
            border: 2px solid #3e2723;
            font-weight: 700;
        }
    </style>
</head>
<body class="p-3">
    <div class="login-parchment p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="fs-1">🧭</div>
            <h3 class="font-cinzel fw-bold mb-1">Akses Ruang Kapten</h3>
            <p class="small text-muted mb-0">Masuk untuk mengelola database kartu VOYAGERS</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Email Admin</label>
                <input type="email" name="email" class="form-control border-secondary" value="{{ old('email') }}" placeholder="admin@voyagers.com" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control border-secondary" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-gold w-100 py-2 mb-3">Masuk ke Dashboard</button>
            <div class="text-center">
                <a href="{{ route('home') }}" class="text-decoration-none small text-dark">← Kembali ke Web Produk</a>
            </div>
        </form>
    </div>
</body>
</html>