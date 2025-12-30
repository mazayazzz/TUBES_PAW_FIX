<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login - Aplikasi Bioskop</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

    <style>
        body {
            background-image: url('/images/Tanpa judul (1920 x 1080 piksel).png');
            background-size: cover;
            background-position: center center;
            background-attachment: fixed;

            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;

            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* optional: buat kontras lebih bagus tanpa overlay hitam full */
        .login-container {
            background-color: #fff;
            padding: 36px 34px;
            border-radius: 14px;
            box-shadow: 0 10px 28px rgba(0,0,0,0.25);
            width: 360px;
            text-align: center;
        }

        .login-icon {
            font-size: 56px;
            color: #760032;
            margin-bottom: 10px;
        }

        .login-container h2 {
            margin: 8px 0 18px;
            color: #111;
            font-size: 24px;
            font-weight: 700;
        }

        .form-group {
            text-align: left;
            margin-bottom: 14px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 700;
            color: #222;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 11px 12px;
            border-radius: 8px;
            border: 1px solid #d0d0d0;
            box-sizing: border-box;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #760032;
            box-shadow: 0 0 0 3px rgba(118, 0, 50, 0.12);
        }

        .btn {
            width: 100%;
            padding: 11px 12px;
            background-color: #760031d0;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 700;
            transition: background-color 0.2s ease, transform 0.02s ease;
        }

        .btn:hover { background-color: #760032; }
        .btn:active { transform: translateY(1px); }
        .btn[disabled] { opacity: .7; cursor: not-allowed; }

        .helper {
            margin-top: 14px;
            font-size: 13px;
            color: #333;
        }

        .helper a {
            color: #760032;
            font-weight: 700;
            text-decoration: none;
        }

        .helper a:hover { text-decoration: underline; }

        /* ERROR BOX: ini yang krusial (biar error terlihat) */
        .error-box {
            margin-top: 14px;
            text-align: left;
            background: #fdecec;
            border: 1px solid #f5b5b5;
            color: #b42318;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.35;
        }

        .error-list {
            margin: 0;
            padding-left: 18px;
        }

        /* error per input */
        .field-error {
            margin-top: 6px;
            color: #b42318;
            font-size: 12px;
            font-weight: 700;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <i class="fas fa-user-circle login-icon"></i>
        <h2>Login</h2>

        <form method="POST" action="{{ route('login.post') }}" id="loginForm">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    autocomplete="email"
                    required
                >
                @error('email')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
                @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn" id="loginBtn">Login</button>

            <p class="helper">
                Belum punya akun?
                <a href="{{ route('register.form') }}">Daftar di sini</a>
            </p>

            @if ($errors->any())
                <div class="error-box">
                    <ul class="error-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </form>
    </div>

    <script>
        // Optional: cegah double submit
        const form = document.getElementById('loginForm');
        const btn = document.getElementById('loginBtn');

        form.addEventListener('submit', () => {
            btn.disabled = true;
            btn.textContent = 'Memproses...';
        });
    </script>
</body>
</html>
