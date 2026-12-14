
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Rental Mobil</title>

    <style>
        :root {
            --navy: #10284c;
            --navy-dark: #071a33;
            --blue: #2868b3;
            --blue-light: #edf5ff;
            --background: #f2f6fb;
            --white: #ffffff;
            --text: #203653;
            --muted: #7b8ca3;
            --border: #e1e9f3;
            --red: #d94848;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: var(--background);
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            padding: 38px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 13px;
            box-shadow: 0 5px 20px rgba(16, 40, 76, .06);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h1 {
            margin: 0;
            color: var(--navy);
            font-size: 25px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .login-header p {
            margin: 9px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .login-alert {
            padding: 12px 14px;
            margin-bottom: 20px;
            border: 1px solid #f5d5d5;
            border-radius: 7px;
            background: #fff0f0;
            color: var(--red);
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: #f8fafd;
            color: var(--text);
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        .form-control:focus {
            border-color: var(--blue);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(40, 104, 179, .10);
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 7px;
            background: var(--navy);
            color: var(--white);
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .btn-login:hover {
            background: var(--navy-dark);
        }

        .login-footer {
            margin-top: 22px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 27px 22px;
            }
        }
    </style>
</head>

<body>

    <main class="login-card">

        <div class="login-header">
            <h1>PROFIL DRIVER</h1>
            <p>Silakan login untuk mengakses sistem</p>
        </div>

        @if ($errors->any())
            <div class="login-alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    class="form-control"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    class="form-control"
                    required
                >
            </div>

            <button type="submit" class="btn-login">
                Login
            </button>
        </form>    

    </main>

</body>
</html>
