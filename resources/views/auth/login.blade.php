<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f6f7fb;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            background: #fff;
            width: 420px;
            padding: 40px 35px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            text-align: center;
        }

        .logo {
            margin-bottom: 20px;
        }

        .logo img {
            width: 80px;
        }

        h2 {
            font-size: 22px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 6px;
        }

        .subtitle {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 30px;
        }

        .form-group {
            position: relative;
            margin-bottom: 18px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 14px 14px 42px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            outline: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #4fd1c5;
        }

        .form-group i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 16px;
        }

        .forgot {
            text-align: right;
            margin-bottom: 22px;
        }

        .forgot a {
            font-size: 12px;
            color: #6b7280;
            text-decoration: none;
        }

        .forgot a:hover {
            color: #4fd1c5;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #4fd1c5;
            color: #fff;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #3bbfb3;
        }

        .signup {
            margin-top: 22px;
            font-size: 13px;
            color: #6b7280;
        }

        .signup a {
            color: #4fd1c5;
            text-decoration: none;
            font-weight: 500;
        }

        .signup a:hover {
            text-decoration: underline;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="login-wrapper">

    <!-- Logo -->
    <div class="logo">
        {{-- Ganti logo sesuai kebutuhan --}}
        <img src="{{ asset('images/logo.png') }}" alt="Logo">
    </div>

    <h2>Login</h2>
    <p class="subtitle">Enter your account to access dashboard</p>

    {{-- Error --}}
    @if($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="form-group">
            <i>📧</i>
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="form-group">
            <i>🔒</i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <div class="forgot">
            <a href="#">Forgot password?</a>
        </div>

        <button type="submit" class="btn-login">
            Login
        </button>
    </form>

    <div class="signup-text">
        Don't have an account?
        <a href="{{ route('register') }}" class="signup-link">Sign Up</a>
    </div>

</div>

</body>
</html>