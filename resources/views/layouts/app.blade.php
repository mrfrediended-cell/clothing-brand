<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURA | Dashboard</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        .dashboard-container { min-height: 100vh; background-color: var(--color-bg-main); }
        .dashboard-header { background-color: var(--color-bg-alternate); border-bottom: 1px solid var(--color-border); padding: 1.5rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .dashboard-logo { font-family: var(--font-heading); font-size: 1.5rem; color: var(--color-gold); font-weight: 700; text-decoration: none; letter-spacing: 2px; }
        .dashboard-nav { display: flex; align-items: center; gap: 2rem; }
        .dashboard-nav a { color: var(--color-text-main); text-decoration: none; font-family: var(--font-body); transition: var(--transition-smooth); }
        .dashboard-nav a:hover { color: var(--color-gold); }
        .logout-btn { background: none; border: 1px solid var(--color-gold); color: var(--color-gold); padding: 0.5rem 1rem; cursor: pointer; border-radius: 4px; transition: var(--transition-smooth); font-family: var(--font-body); }
        .logout-btn:hover { background-color: var(--color-gold); color: #000; }
        .dashboard-content { max-width: 1200px; margin: 0 auto; padding: 3rem 2rem; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header">
            <a href="{{ url('/') }}" class="dashboard-logo">AURA</a>
            <div class="dashboard-nav">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('profile.edit') }}">Profile</a>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="logout-btn">Log Out</button>
                </form>
            </div>
        </header>

        <main class="dashboard-content ">
            {{ $slot }}
        </main>
    </div>
</body>
</html>
