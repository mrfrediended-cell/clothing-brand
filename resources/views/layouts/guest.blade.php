<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURA | @yield('title', 'Authentication')</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        .auth-container { min-height: 100vh; display: flex; align-items: center; justify-content: center; background-color: var(--color-bg-main); padding: 2rem; }
        .auth-card { background-color: var(--color-card-bg); border: 1px solid var(--color-border); padding: 3rem; border-radius: 8px; width: 100%; max-width: 450px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .auth-logo { text-align: center; font-family: var(--font-heading); font-size: 2.5rem; color: var(--color-gold); font-weight: 700; margin-bottom: 2rem; letter-spacing: 2px; }
        .auth-title { text-align: center; margin-bottom: 2rem; color: var(--color-text-main); }
        .auth-form .form-group { margin-bottom: 1.5rem; }
        .auth-form label { display: block; margin-bottom: 0.5rem; color: var(--color-text-muted); font-size: 0.875rem; }
        .auth-form input { width: 100%; padding: 0.75rem 1rem; background-color: var(--color-bg-alternate); border: 1px solid var(--color-border); color: var(--color-text-main); border-radius: 4px; font-family: var(--font-body); transition: var(--transition-smooth); }
        .auth-form input:focus { outline: none; border-color: var(--color-gold); }
        .auth-form .btn-primary { width: 100%; padding: 0.75rem; border: none; background-color: var(--color-gold); color: #000; font-weight: 600; font-family: var(--font-body); border-radius: 4px; cursor: pointer; transition: var(--transition-smooth); margin-top: 1rem; }
        .auth-form .btn-primary:hover { background-color: var(--color-gold-hover); }
        .auth-links { text-align: center; margin-top: 1.5rem; font-size: 0.875rem; color: var(--color-text-muted); }
        .auth-links a { color: var(--color-gold); text-decoration: none; transition: var(--transition-smooth); }
        .auth-links a:hover { color: var(--color-gold-hover); text-decoration: underline; }
        .text-red-500 { color: #ff4444; font-size: 0.75rem; margin-top: 0.25rem; display: block; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card ">
            <div class="auth-logo"><a href="{{ url('/') }}" style="color: inherit; text-decoration: none;">AURA</a></div>
            {{ $slot }}
        </div>
    </div>
</body>
</html>
