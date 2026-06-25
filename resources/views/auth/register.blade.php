<!DOCTYPE html>
<html>
<head>
    <title>LibraryMS - Register</title>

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

        .left p {
            line-height: 1.8;
            font-size: 15px;
        }

        .feature {
            margin-top: 18px;
            font-size: 15px;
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
            text-align: center;
            font-size: 42px;
            margin: 0;
        }

        .subtitle {
            text-align: center;
            color: #d08b45;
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
            border-radius: 10px;
            background: #fff1e6;
            margin-bottom: 12px;
        }

        small {
            display: block;
            color: #55734d;
            font-size: 12px;
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .submit {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #d9a060;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .submit:hover {
            opacity: .9;
        }

        .bottom {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
        }

        .bottom a {
            color: #55734d;
            text-decoration: none;
            font-weight: bold;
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

        @media(max-width:850px) {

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
            Join Our
            <span>Digital Library</span>
        </h1>

        <p>
            Create an account and gain access to book borrowing,
            reservations, reading history, and library services.
        </p>

        <div class="feature">📖 Borrow books online</div>
        <div class="feature">📅 Reserve available titles</div>
        <div class="feature">📊 Track penalties and transactions</div>

    </div>

    <div class="right">

        <h1>Create Account</h1>

        <p class="subtitle">
            Register as a library member.
        </p>

        @if(session('error'))
            <div class="alert">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}">

            @csrf

            <label>Full Name</label>
            <input
                type="text"
                name="name"
                placeholder="Enter your full name"
                value="{{ old('name') }}"
                required
            >

            <label>Email Address</label>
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
                placeholder="Example: Library1"
                required
            >

            <small>
                Password must contain:
                1 uppercase letter,
                1 lowercase letter,
                1 number,
                and be at least 6 characters long.
            </small>

            <label>Confirm Password</label>
            <input
                type="password"
                name="password_confirmation"
                placeholder="Confirm your password"
                required
            >

            <label>Admin Verification Code</label>
            <input
                type="text"
                name="admin_code"
                placeholder="Leave blank if you are a user"
                value="{{ old('admin_code') }}"
            >

            <small>
                Only authorized library staff should enter the admin code.
            </small>

            <button type="submit" class="submit">
                Create Account →
            </button>

        </form>

        <div class="bottom">
            Already have an account?
            <a href="{{ route('login') }}">
                Sign In
            </a>
        </div>

    </div>

</div>

</body>
</html>