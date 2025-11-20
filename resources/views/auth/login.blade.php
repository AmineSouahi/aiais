<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <style>
        /* Custom Background */
        .custom-bg {
            background: linear-gradient(to right, #2C5025, #C92127);
            color: black;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Custom Form Container */
        .custom-form {
            background: #f5f5f5;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 100%;
            max-width: 400px;
        }

        /* Custom Input */
        .custom-input {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            margin-top: 8px;
            box-sizing: border-box;
            font-size: 16px;
        }

        /* Custom Button */
        .custom-button {
            background: #4f46e5;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 12px 20px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease;
        }

        .custom-button:hover {
            background: #3b82f6;
        }

        /* Checkbox Label */
        .checkbox-label {
            display: inline-flex;
            align-items: center;
            margin-top: 10px;
            font-size: 14px;
            color: #666;
        }

        /* Checkbox Input */
        .checkbox-input {
            margin-right: 6px;
        }

        /* Forgot Password Link */
        .forgot-password {
            margin-left: auto;
            font-size: 14px;
            color: #666;
            text-decoration: underline;
            cursor: pointer;
        }

        .forgot-password:hover {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="custom-bg">
        <div class="custom-form">
            <!-- Session Status -->
            <div class="mb-4" id="status">
                <!-- Session Status Message -->
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email">Email</label>
                    <input id="email" class="custom-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
                    <!-- Error Messages -->
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <label for="password">Password</label>
                    <input id="password" class="custom-input" type="password" name="password" required autocomplete="current-password" />
                    <!-- Error Messages -->
                </div>

                <!-- Remember Me Checkbox -->
                <div class="checkbox-label mt-4">
                    <input id="remember_me" type="checkbox" class="checkbox-input" name="remember">
                    <label for="remember_me">Remember me</label>
                </div>

                <!-- Forgot Password Link -->
                <div class="flex items-center justify-between mt-4">
                    <a class="forgot-password" href="{{ route('password.request') }}">Forgot your password?</a>
                    <button type="submit" class="custom-button">Log in</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
