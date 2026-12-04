<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Surplus | Forgot Password</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600;700&family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            min-height: 100vh;
            background: #f7fbf4;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
        }

        .forgot-wrapper {
            width: 100%;
            max-width: 1000px;
            min-height: 570px;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
            display: flex;
        }

        /* ================= LEFT SIDE ================= */

        .left-panel {
            width: 45%;
            background: linear-gradient(135deg, #39a900, #2e8500);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            top: -90px;
            right: -80px;
        }

        .left-panel::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            bottom: -70px;
            left: -60px;
        }

        .brand {
            font-family: 'Lora', serif;
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 35px;
            position: relative;
            z-index: 1;
        }

        .brand span {
            color: #f7b733;
        }

        .left-icon {
            width: 75px;
            height: 75px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
        }

        .left-panel h1 {
            font-family: 'Lora', serif;
            font-size: 32px;
            line-height: 1.3;
            margin-bottom: 18px;
            position: relative;
            z-index: 1;
        }

        .left-panel p {
            font-size: 15px;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.9);
            position: relative;
            z-index: 1;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 35px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            position: relative;
            z-index: 1;
            transition: 0.3s;
        }

        .back-home:hover {
            color: #f7b733;
        }

        /* ================= RIGHT SIDE ================= */

        .right-panel {
            width: 55%;
            padding: 55px 65px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-title {
            font-family: 'Lora', serif;
            color: #222;
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .form-subtitle {
            color: #777;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .status-message {
            background: #e9f8df;
            color: #2e8500;
            border-left: 4px solid #39a900;
            padding: 12px 15px;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .error-message {
            color: #dc3545;
            font-size: 13px;
            margin-top: 7px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #39a900;
            font-size: 15px;
        }

        .form-input {
            width: 100%;
            height: 50px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 0 15px 0 45px;
            font-family: 'Open Sans', sans-serif;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
            background: #fff;
        }

        .form-input:focus {
            border-color: #39a900;
            box-shadow: 0 0 0 3px rgba(57, 169, 0, 0.12);
        }

        .button-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
            gap: 15px;
        }

        .back-login {
            color: #39a900;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .back-login:hover {
            color: #2e8500;
        }

        .reset-button {
            border: none;
            background: #f7b733;
            color: #222;
            padding: 13px 22px;
            border-radius: 8px;
            font-family: 'Open Sans', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .reset-button:hover {
            background: #db9b16;
            transform: translateY(-1px);
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 800px) {
            .forgot-wrapper {
                flex-direction: column;
                max-width: 550px;
            }

            .left-panel,
            .right-panel {
                width: 100%;
            }

            .left-panel {
                padding: 40px 35px;
                min-height: 300px;
            }

            .left-panel h1 {
                font-size: 27px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .right-panel {
                padding: 40px 35px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            .left-panel,
            .right-panel {
                padding: 30px 25px;
            }

            .form-title {
                font-size: 26px;
            }

            .button-row {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .reset-button {
                width: 100%;
            }

            .back-login {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="forgot-wrapper">

    <!-- ================= LEFT PANEL ================= -->

    <div class="left-panel">

        <div class="brand">
            Surplus<span>.</span>
        </div>

        <div class="left-icon">
            <i class="fas fa-key"></i>
        </div>

        <h1>
            Reset Your Password
        </h1>

        <p>
            Don't worry if you've forgotten your password.
            Enter your registered email address and we'll help
            you get back into your Surplus account.
        </p>

        <a href="{{ url('/guest') }}" class="back-home">
            <i class="fas fa-arrow-left"></i>
            Back to Home
        </a>

    </div>


    <!-- ================= RIGHT PANEL ================= -->

    <div class="right-panel">

        <h2 class="form-title">
            Forgot Password?
        </h2>

        <p class="form-subtitle">
            Enter your email address below and we will send you
            a password reset link to choose a new password.
        </p>


        <!-- Session Status -->

        @if (session('status'))
            <div class="status-message">
                <i class="fas fa-check-circle"></i>
                {{ session('status') }}
            </div>
        @endif


        <!-- Validation Errors -->

        @if ($errors->any())
            <div class="error-message" style="margin-bottom: 18px;">
                {{ $errors->first() }}
            </div>
        @endif


        <!-- FORM -->

        <form method="POST" action="{{ route('password.email') }}">

            @csrf

            <div class="form-group">

                <label for="email" class="form-label">
                    Email Address
                </label>

                <div class="input-wrapper">

                    <i class="fas fa-envelope"></i>

                    <input
                        id="email"
                        class="form-input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="Enter your registered email"
                    >

                </div>

                @error('email')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <div class="button-row">

                <a href="{{ route('login') }}" class="back-login">
                    <i class="fas fa-arrow-left"></i>
                    Back to Login
                </a>

                <button type="submit" class="reset-button">
                    <i class="fas fa-paper-plane"></i>
                    Email Reset Link
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>