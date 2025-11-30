<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Login - DigiMart</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f4f4;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-wrapper {
            max-width: 420px;
            margin: 80px auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.08);
        }

        .brand-text {
            color: #ff8800;
            font-size: 28px;
            font-weight: 800;
        }

        .mini-title {
            color: #666;
            font-size: 14px;
            margin-top: -5px;
        }

        .btn-primary {
            background-color: #ff8800 !important;
            border: none !important;
            padding: 12px;
            font-size: 16px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #ff9d2b !important;
        }

        a {
            text-decoration: none;
        }

        .form-control {
            height: 45px;
        }

    </style>
</head>

<body>

    <div class="login-wrapper">

        <!-- HEADER -->
        <div class="text-center mb-4">
            <div class="brand-text">DigiMart Admin</div>
            <div class="mini-title">Admin Login</div>
        </div>

        <!-- ERROR DISPLAY -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- LOGIN FORM -->
        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input name="email" type="email" class="form-control"
                       value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input name="password" type="password" class="form-control" required>
            </div>


            <button class="btn btn-primary w-100">Sign in as Admin</button>
        </form>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
