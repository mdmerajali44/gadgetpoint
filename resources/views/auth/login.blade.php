<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>

    <div class="login-wrapper">

        <!-- Left Side -->
        <div class="login-info">
            <div class="info-content">
                <div class="logo">
                    <i class="fa-solid fa-lock"></i>
                </div>

                <h1>Welcome Back!</h1>

                <p>
                    Sign in to access your dashboard and manage your account.
                </p>
            </div>
        </div>

        <!-- Login Form -->
        <div class="login-form-section">

            <form
                action="{{ route('login.submit') }}"
                method="POST"
                class="login-form"
                id="loginForm"
            >
                @csrf

                <div class="form-header">
                    <h2>Login</h2>
                    <p>Enter your account information</p>
                </div>

                <!-- Success Message -->
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Login Error -->
                @if(session('error'))
                    <div class="alert alert-error">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Email -->
                <div class="form-group">

                    <label for="email">User Email</label>

                    <div class="input-group">
                        <i class="fa-regular fa-envelope input-icon"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <small class="client-error" id="emailError"></small>

                    @error('email')
                        <small class="server-error">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">

                    <label for="password">Password</label>

                    <div class="input-group">
                        <i class="fa-solid fa-key input-icon"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="passwordToggle"
                            aria-label="Show password"
                        >
                            <i class="fa-regular fa-eye" id="passwordIcon"></i>
                        </button>
                    </div>

                    <small class="client-error" id="passwordError"></small>

                    @error('password')
                        <small class="server-error">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <div class="form-options">

                    <label class="remember-option">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            {{ old('remember') ? 'checked' : '' }}
                        >

                        <span>Remember me</span>
                    </label>

                    <a href="#" class="forgot-link">
                        Forgot password?
                    </a>
                </div>

                <button type="submit" class="login-button" id="loginButton">
                    <span id="buttonText">Login</span>

                    <i
                        class="fa-solid fa-arrow-right-to-bracket"
                        id="buttonIcon"
                    ></i>
                </button>

            </form>

        </div>

    </div>

    <!-- JavaScript -->
    <script src="{{ asset('js/login.js') }}"></script>

</body>
</html>