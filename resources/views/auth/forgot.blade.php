<!DOCTYPE html>
<html>
<head>
    <title>LibraryMS - Forgot Password</title>

    <style>

        *{
            box-sizing:border-box;
        }

        body{
            margin:0;
            font-family:Arial,sans-serif;
            background:#f3f4f6;
        }

        .page{
            min-height:100vh;
            width:100%;
            display:flex;
        }

        .left{
            width:45%;
            min-height:100vh;
            background:#55734d;
            color:white;
            padding:60px;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }

        .logo{
            font-size:28px;
            font-weight:bold;
            margin-bottom:60px;
        }

        .left h1{
            font-size:48px;
            line-height:1.2;
        }

        .left span{
            color:#d9a060;
        }

        .left p{
            line-height:1.8;
            font-size:15px;
        }

        .right{
            width:55%;
            min-height:100vh;
            background:white;
            padding:60px 9%;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }

        .right h1{
            color:#55734d;
            text-align:center;
            font-size:42px;
            margin:0;
        }

        .subtitle{
            text-align:center;
            color:#d08b45;
            margin-bottom:30px;
        }

        label{
            display:block;
            color:#d08b45;
            font-size:13px;
            font-weight:bold;
            margin-bottom:5px;
        }

        input{
            width:100%;
            padding:14px;
            border:none;
            border-radius:10px;
            background:#fff1e6;
            margin-bottom:12px;
        }

        small{
            display:block;
            color:#55734d;
            font-size:12px;
            line-height:1.5;
            margin-bottom:18px;
        }

        .submit{
            width:100%;
            padding:14px;
            border:none;
            border-radius:10px;
            background:#d9a060;
            color:white;
            font-weight:bold;
            cursor:pointer;
        }

        .bottom{
            text-align:center;
            margin-top:25px;
            font-size:13px;
        }

        .bottom a{
            color:#55734d;
            font-weight:bold;
            text-decoration:none;
        }

        .alert{
            background:#ffe2e2;
            color:#a33;
            padding:10px;
            border-radius:8px;
            margin-bottom:15px;
            font-size:13px;
        }

        .alert p{
            margin:4px 0;
        }

        .success{
            background:#e5ffe8;
            color:#276b33;
        }

        @media(max-width:850px){

            .page{
                flex-direction:column;
            }

            .left,
            .right{
                width:100%;
                min-height:auto;
                padding:35px;
            }

            .left h1,
            .right h1{
                font-size:34px;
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
            Reset Your
            <span>Password</span>
        </h1>

        <p>
            Enter your registered email and create a new password.
            Your password must contain an uppercase letter,
            lowercase letter, a number, and be at least
            6 characters long.
        </p>

    </div>

    <div class="right">

        <h1>Forgot Password</h1>

        <p class="subtitle">
            Recover your account access.
        </p>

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

        <form method="POST" action="{{ route('forgot.submit') }}">

            @csrf

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                placeholder="Enter your registered email"
                value="{{ old('email') }}"
                required
            >

            <label>New Password</label>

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

            <label>Confirm New Password</label>

            <input
                type="password"
                name="password_confirmation"
                placeholder="Confirm new password"
                required
            >

            <button type="submit" class="submit">
                Update Password →
            </button>

        </form>

        <div class="bottom">
            <a href="{{ route('login') }}">
                Back to Login
            </a>
        </div>

    </div>

</div>

</body>
</html>