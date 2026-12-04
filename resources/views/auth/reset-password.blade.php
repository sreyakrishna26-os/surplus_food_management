
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surplus+ | Reset Password</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: #f7fbf4;
            font-family: Arial, sans-serif;
        }

        .reset-card {
            width: 100%;
            max-width: 460px;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 35px rgba(0,0,0,.10);
        }

        h2 {
            color: #2e8500;
            text-align: center;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 7px;
            margin-bottom: 20px;
            outline: none;
        }

        input:focus {
            border-color: #39a900;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 7px;
            background: #f7b733;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #db9b16;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: -14px;
            margin-bottom: 15px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #39a900;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="reset-card">

    <h2>Surplus<span style="color:#f7b733">+</span></h2>

    <p class="subtitle">
        Create a new password for your account.
        Make sure your password is secure.
    </p>

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <input type="hidden" name="email" value="{{ $email }}">

        <label for="password">New Password</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter new password"
            required
            autocomplete="new-password"
        >

        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="password_confirmation">
            Confirm New Password
        </label>

        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            placeholder="Confirm new password"
            required
            autocomplete="new-password"
        >

        <button type="submit">
            Reset Password
        </button>

    </form>

    <a href="{{ route('login') }}" class="back">
        Back to Login
    </a>

</div>

</body>
</html>
