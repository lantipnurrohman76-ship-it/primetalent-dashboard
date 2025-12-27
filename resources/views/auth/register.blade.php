<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up</title>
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
            background: #f6f7fb;
            min-height: 100vh;
        }

        /* ===== Navbar ===== */
        .navbar {
            background: #4fd1c5;
            padding: 14px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            font-weight: 600;
        }

        .navbar-left img {
            width: 36px;
        }

        .navbar-menu {
            display: flex;
            gap: 20px;
            font-size: 14px;
        }

        .navbar-menu a {
            color: #fff;
            text-decoration: none;
        }

        .navbar-right button {
            background: #fff;
            border: none;
            border-radius: 20px;
            padding: 8px 16px;
            font-size: 13px;
            cursor: pointer;
        }

        /* ===== Main Container ===== */
        .container {
            max-width: 1100px;
            background: #fff;
            margin: 40px auto;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            display: flex;
            overflow: hidden;
        }

        /* ===== Left Image ===== */
        .left {
            width: 50%;
            background: #f0fdfa;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .left img {
            width: 100%;
            max-width: 420px;
        }

        /* ===== Right Form ===== */
        .right {
            width: 50%;
            padding: 50px 40px;
        }

        .right h2 {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1f2937;
        }

        .right p {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 6px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            outline: none;
            font-size: 14px;
        }

        .form-group input:focus {
            border-color: #4fd1c5;
        }

        .btn-submit {
            margin-top: 20px;
            width: 100%;
            padding: 14px;
            background: #4fd1c5;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background: #3bbfb3;
        }

        .login-link {
            margin-top: 20px;
            font-size: 13px;
            color: #6b7280;
            text-align: center;
        }

        .login-link a {
            color: #4fd1c5;
            text-decoration: none;
            font-weight: 500;
        }

        /* ===== Responsive ===== */
        @media (max-width: 900px) {
            .container {
                flex-direction: column;
            }

            .left {
                display: none;
            }

            .right {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="navbar-left">
        <img src="{{ asset('images/logo.png') }}" alt="Logo">
        AMANAH CORP.
    </div>

    <div class="navbar-menu">
        <a href="#">Home</a>
        <a href="#">Service</a>
    </div>

    <div class="navbar-right">
        <button>📞 Contact us</button>
    </div>
</div>

<!-- Main Content -->
<div class="container">

    <!-- Left Image -->
    <div class="left">
        <img src="{{ asset('images/signup.png') }}" alt="Signup">
    </div>

    <!-- Right Form -->
    <div class="right">
        <h2>Sign up</h2>
        <p>Create your account to get started</p>

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Username*</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Email*</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Password*</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Confirm Password*</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn-submit">
                Create account
            </button>
        </form>

        <div class="login-link">
            Already have an account?
            <a href="{{ route('login') }}">Login</a>
        </div>
    </div>

</div>

</body>
</html>