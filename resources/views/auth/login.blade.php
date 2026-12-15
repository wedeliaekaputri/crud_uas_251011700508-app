<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — OPPA EATS</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <style>
        :root {
            --kr-red: #C8102E;
            --kr-red-dark: #9E0B23;
            --kr-cream: #FFFDFB;
            --kr-dark: #1E1B18;
        }
        body {
            background-color: var(--kr-cream);
            background-image: linear-gradient(rgba(25, 21, 22, 0.58), rgba(25, 21, 22, 0.58)), url('{{ asset("images/Login.jpg") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: var(--kr-dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .btn-kr-red {
            background-color: var(--kr-red);
            border-color: var(--kr-red);
            color: #fff;
            font-weight: 600;
        }
        .btn-kr-red:hover {
            background-color: var(--kr-red-dark);
            border-color: var(--kr-red-dark);
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card border-0 shadow-lg rounded-4" style="background-color: rgba(255, 255, 255, 0.96);">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <img src="{{ asset('images/Logo.png') }}" alt="Logo OPPA EATS" style="height: 48px;" class="mb-2">
                            <h4 class="fw-bold mb-1">Login Admin</h4>
                            <p class="text-secondary small mb-0">Masuk untuk mengelola <strong>OPPA EATS</strong></p>
                        </div>

                        @if (session('status'))
                            <div class="alert alert-info py-2 small rounded-3">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger py-2 small rounded-3">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="login" class="form-label small fw-semibold">Email atau Username</label>
                                <input type="text"
                                       id="login"
                                       name="login"
                                       value="{{ old('login') }}"
                                       class="form-control @error('login') is-invalid @enderror"
                                       placeholder="Masukkan email atau username"
                                       required
                                       autofocus>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label small fw-semibold">Password</label>
                                <input type="password"
                                       id="password"
                                       name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Masukkan password"
                                       required>
                            </div>

                            <button type="submit" class="btn btn-kr-red w-100 py-2">Masuk ke Dashboard</button>
                        </form>

                        <div class="text-center mt-4">
                            <a href="{{ route('home') }}" class="small text-secondary text-decoration-none">&larr; Kembali ke Beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
