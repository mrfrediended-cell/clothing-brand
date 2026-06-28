<x-guest-layout>
    @section('title', 'Login')
    
    <h2 class="auth-title">Welcome Back</h2>

    <!-- Session Status -->
    <x-auth-session-status style="color: var(--color-gold); margin-bottom: 1rem; text-align: center;" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            <x-input-error :messages="$errors->get('email')" class="text-red-500" />
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
            <x-input-error :messages="$errors->get('password')" class="text-red-500" />
        </div>

        <!-- Remember Me -->
        <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
            <input id="remember_me" type="checkbox" name="remember" style="width: auto;">
            <label for="remember_me" style="margin-bottom: 0; cursor: pointer;">Remember me</label>
        </div>

        <button type="submit" class="btn-primary">Log in</button>
    </form>

    <div class="auth-links">
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}">Forgot your password?</a><br><br>
        @endif
        Don't have an account? <a href="{{ route('register') }}">Register here</a>
    </div>
</x-guest-layout>
