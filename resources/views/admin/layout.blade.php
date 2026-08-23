<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURA Admin | @yield('title', 'Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { display: flex; height: 100vh; overflow: hidden; }
        .sidebar { width: 250px; background-color: var(--color-bg-alternate); border-right: 1px solid var(--color-border); padding: 2rem 1rem; display: flex; flex-direction: column; }
        .sidebar-logo { display: block; font-family: var(--font-heading); font-size: 2rem; color: var(--color-gold); font-weight: 700; text-align: center; margin-bottom: 2rem; letter-spacing: 2px; text-decoration: none; transition: var(--transition-smooth); }
        .sidebar-logo:hover { opacity: 0.85; color: var(--color-gold); }
        .sidebar-menu { list-style: none; padding: 0; margin: 0; flex-grow: 1; }
        .sidebar-menu li { margin-bottom: 0.5rem; }
        .sidebar-menu a { display: block; padding: 0.75rem 1rem; color: var(--color-text-main); font-family: var(--font-body); text-decoration: none; border-radius: 4px; transition: var(--transition-smooth); }
        .sidebar-menu a:hover, .sidebar-menu a.active { background-color: rgba(212, 175, 55, 0.1); color: var(--color-gold); }
        .main-content { flex-grow: 1; background-color: var(--color-bg-main); overflow-y: auto; padding: 2rem 3rem; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid var(--color-border); }
        .admin-header h1 { font-size: 1.5rem; color: var(--color-gold); margin: 0; }
        .user-info { display: flex; align-items: center; gap: 1rem; }
        .logout-btn { background: none; border: 1px solid var(--color-gold); color: var(--color-gold); padding: 0.5rem 1rem; cursor: pointer; border-radius: 4px; transition: var(--transition-smooth); font-family: var(--font-body); }
        .logout-btn:hover { background-color: var(--color-gold); color: #000; }
        .admin-card { background-color: var(--color-card-bg); border: 1px solid var(--color-border); padding: 2rem; border-radius: 8px; margin-bottom: 1.5rem; }
        .admin-card h2 { font-size: 1.25rem; margin-bottom: 1rem; color: var(--color-text-main); }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: 1rem; border-bottom: 1px solid var(--color-border); }
        th { color: var(--color-text-muted); font-weight: 500; }
        .badge { position: relative; top: auto; left: auto; transform: none; display: inline-block; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
        .badge.admin { background-color: rgba(212, 175, 55, 0.2); color: var(--color-gold); }
        .badge.user { background-color: rgba(160, 160, 160, 0.2); color: var(--color-text-muted); }
    </style>
</head>
<body>
    <aside class="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-logo">AURA</a>
        <ul class="sidebar-menu">
            <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a></li>
            <li><a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">Users Management</a></li>
            <li><a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}">Products</a></li>
            <li><a href="{{ route('admin.frontend') }}" class="{{ request()->routeIs('admin.frontend') ? 'active' : '' }}">Frontend Styling</a></li>
            <li><a href="{{ url('/') }}">Back to Site</a></li>
        </ul>
    </aside>
    <main class="main-content">
        <header class="admin-header">
            <h1>@yield('title')</h1>
            <div class="user-info">
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Log Out</button>
                </form>
            </div>
        </header>
        
        @yield('content')
    </main>
</body>
</html>
