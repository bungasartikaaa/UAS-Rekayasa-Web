
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | NUVE AGENCY</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body.login-page {
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;

            background:
    linear-gradient(
        rgba(30, 27, 23, 0.35),
        rgba(30, 27, 23, 0.35)
    ),
    url("{{ asset('assets/images/bguas.jpeg') }}")
    center center / cover no-repeat fixed;
        }

        .login-card {
            width: 100%;
            max-width: 370px;
            padding: 38px 35px;
            background: rgba(250, 248, 243, 0.96);
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.18);
        }

        .login-logo {
            font-family: Georgia, serif;
            font-size: 27px;
            font-weight: bold;
            letter-spacing: 5px;
            color: #292723;
            margin-bottom: 8px;
        }

        .login-subtitle {
            font-size: 9px;
            letter-spacing: 2.5px;
            color: #898277;
        }

        .login-card .form-label {
            font-size: 11px;
            letter-spacing: 1px;
            color: #514d46;
        }

        .login-card .form-control {
            padding: 12px;
            border: 1px solid #ddd8cf;
            border-radius: 0;
            font-size: 13px;
            background: #fff;
        }

        .login-card .form-control:focus {
            border-color: #292723;
            box-shadow: none;
        }

        .login-button {
            width: 100%;
            padding: 13px;
            border: none;
            background: #292723;
            color: white;
            font-size: 11px;
            letter-spacing: 2px;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-button:hover {
            background: #514b42;
        }

        .login-back {
            display: block;
            margin-top: 22px;
            text-align: center;
            color: #777168;
            font-size: 11px;
            text-decoration: none;
        }

        .login-back:hover {
            color: #292723;
        }

        .login-card .alert {
            font-size: 12px;
            border-radius: 0;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 32px 25px;
            }
        }
    </style>
</head>

<body class="login-page">

    <div class="login-card">

        <div class="text-center mb-4">
            <h2 class="login-logo">NUVE AGENCY</h2>
            <p class="login-subtitle">FASHION CAMPAIGN ADMIN</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input
                    type="text"
                    name="username"
                    class="form-control"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="login-button">
                LOGIN
            </button>
        </form>

        <a href="{{ route('home') }}" class="login-back">
            ← Kembali ke Website
        </a>

    </div>

</body>
</html>
