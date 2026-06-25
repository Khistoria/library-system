<!DOCTYPE html>
<html>
<head>
    <title>LibraryMS - Login</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
        }

        .page {
            min-height: 100vh;
            width: 100%;
            display: flex;
        }

        .left {
            width: 45%;
            min-height: 100vh;
            background: #55734d;
            color: white;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 60px;
        }

        .left h1 {
            font-size: 48px;
            line-height: 1.2;
        }

        .left span {
            color: #d9a060;
        }

        .feature {
            margin-bottom: 22px;
            font-size: 15px;
            line-height: 1.5;
        }

        .right {
            width: 55%;
            min-height: 100vh;
            background: white;
            padding: 60px 9%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right h1 {
            color: #55734d;
            font-size: 44px;
            text-align: center;
            margin: 0;
        }

        .subtitle {
            color: #d08b45;
            text-align: center;
            margin-bottom: 30px;
        }

        label {
            display: block;
            color: #d08b45;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: none;
            background: #fff1e6;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .forgot {
            text-align: right;
            margin-bottom: 20px;
        }

        .forgot a {
            color: #d08b45;
            font-size: 12px;
            text-decoration: none;
        }

        .submit {
            width: 100%;
            padding: 14px;
            background: #d9a060;
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .submit:hover {
            opacity: 0.9;
        }

        .bottom {
            text-align: center;
            font-size: 13px;
            margin-top: 25px;
        }

        .bottom a {
            color: #55734d;
            font-weight: bold;
            text-decoration: none;
        }

        .alert {
            background: #ffe2e2;
            color: #a33;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .alert p {
            margin: 4px 0;
        }

        .success {
            background: #e5ffe8;
            color: #276b33;
        }

        @media(max-width: 850px) {
            .page {
                flex-direction: column;
            }

            .left,
            .right {
                width: 100%;
                min-height: auto;
                padding: 35px;
            }

            .left h1,
            .right h1 {
                font-size: 34px;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <div class="left">
        <div class="logo">
            📚 LibraryMS
        </div>

        <h1>
            Your <span>Digital Library</span><br>
            Management Platform
        </h1>

        <div class="feature">
            <strong>📘 Browse & borrow books</strong><br>
            Search books across different categories.
        </div>

        <div class="feature">
            <strong>📅 Reserve in advance</strong><br>
            Reserve books easily.
        </div>

        <div class="feature">
            <strong>📈 Track records</strong><br>
            View borrowed books, reservations, and penalties.
        </div>
    </div>

    <div class="right">
        <h1>Welcome Back</h1>

        <p class="subtitle">
            Sign in to manage your library account.
        </p>

        @if(session('error'))
            <div class="alert">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <label>Email</label>
            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                value="{{ old('email') }}"
                required
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <div class="forgot">
                <a href="{{ route('forgot.password') }}">
                    Forgot password?
                </a>
            </div>

            <button type="submit" class="submit">
                Sign In →
            </button>
        </form>

        <div class="bottom">
            Don’t have an account?
            <a href="{{ route('register') }}">
                Create one
            </a>
        </div>
    </div>

</div>

</body>
</html>