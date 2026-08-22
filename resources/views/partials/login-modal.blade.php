@guest
@php
    $loginErrors = $errors->getBag('customerLogin');
    $registerErrors = $errors->getBag('customerRegister');
    $authPanel = session('auth_modal', $registerErrors->any() ? 'register' : 'login');
    $autoOpenAuth = $loginErrors->any() || $registerErrors->any() || session()->has('auth_modal');
@endphp

<div class="login-modal-overlay" id="loginModal" aria-hidden="true"
    data-default-panel="{{ $authPanel }}" data-auto-open="{{ $autoOpenAuth ? 'true' : 'false' }}">
    <div class="login-modal-box" role="dialog" aria-modal="true" aria-labelledby="loginModalTitle">
        <button type="button" class="close-modal-btn" id="closeLoginModal" aria-label="Close login modal">&times;</button>

        <div class="modal-icon"><i class="fa-regular fa-user"></i></div>
        <h2 id="loginModalTitle">Welcome to GadgetPoint</h2>
        <p class="auth-subtitle">Login or create an account to continue.</p>

        <div class="auth-tabs" role="tablist">
            <button type="button" class="auth-tab" data-auth-tab="login">Login</button>
            <button type="button" class="auth-tab" data-auth-tab="register">Register</button>
        </div>

        <form action="{{ route('customer.login') }}" method="POST" class="auth-form" data-auth-panel="login">
            @csrf
            @if($loginErrors->any())
                <div class="auth-alert">{{ $loginErrors->first() }}</div>
            @endif

            <label class="auth-field">
                <span>Email Address</span>
                <span class="auth-input-wrap">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" autocomplete="email" required>
                </span>
            </label>

            <label class="auth-field">
                <span>Password</span>
                <span class="auth-input-wrap">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
                    <button type="button" class="toggle-password" aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
                </span>
            </label>

            <label class="remember-row"><input type="checkbox" name="remember" value="1"><span>Remember me</span></label>
            <button type="submit" class="auth-submit-btn">Login</button>
            <p class="auth-switch-text">Don't have an account? <button type="button" data-auth-switch="register">Register now</button></p>
        </form>

        <form action="{{ route('customer.register') }}" method="POST" class="auth-form" data-auth-panel="register">
            @csrf
            @if($registerErrors->any())
                <div class="auth-alert">{{ $registerErrors->first() }}</div>
            @endif

            <label class="auth-field">
                <span>Full Name</span>
                <span class="auth-input-wrap"><i class="fa-regular fa-user"></i><input type="text" name="name" value="{{ old('name') }}" placeholder="Enter your full name" autocomplete="name" required></span>
            </label>
            <label class="auth-field">
                <span>Email Address</span>
                <span class="auth-input-wrap"><i class="fa-regular fa-envelope"></i><input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" autocomplete="email" required></span>
            </label>
            <label class="auth-field">
                <span>Password</span>
                <span class="auth-input-wrap"><i class="fa-solid fa-lock"></i><input type="password" name="password" placeholder="Minimum 8 characters" autocomplete="new-password" required><button type="button" class="toggle-password" aria-label="Show password"><i class="fa-regular fa-eye"></i></button></span>
            </label>
            <label class="auth-field">
                <span>Confirm Password</span>
                <span class="auth-input-wrap"><i class="fa-solid fa-lock"></i><input type="password" name="password_confirmation" placeholder="Confirm your password" autocomplete="new-password" required><button type="button" class="toggle-password" aria-label="Show password"><i class="fa-regular fa-eye"></i></button></span>
            </label>

            <button type="submit" class="auth-submit-btn">Create Account</button>
            <p class="auth-switch-text">Already have an account? <button type="button" data-auth-switch="login">Login</button></p>
        </form>
    </div>
</div>
@endguest
