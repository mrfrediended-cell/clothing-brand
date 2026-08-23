@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<div class="admin-card ">
    <h2>Clothing Brand Dashboard</h2>
    <p>This is your control center. Manage users, update frontend styling, and view analytics here.</p>
</div>
<div class="admin-card " style="animation-delay: 0.1s;">
    <h2>Quick Stats</h2>
    <div style="display: flex; gap: 2rem; margin-top: 1rem;">
        <div style="background-color: var(--color-bg-alternate); padding: 1.5rem; border: 1px solid var(--color-border); border-radius: 4px; flex: 1;">
            <h3 style="color: var(--color-text-muted); font-family: var(--font-body); font-size: 0.875rem; text-transform: uppercase;">Total Users</h3>
            <p style="font-size: 2rem; color: var(--color-gold); font-weight: 700; margin-top: 0.5rem;">{{\App\Models\User::count()}}</p>
        </div>
        <div style="background-color: var(--color-bg-alternate); padding: 1.5rem; border: 1px solid var(--color-border); border-radius: 4px; flex: 1;">
            <h3 style="color: var(--color-text-muted); font-family: var(--font-body); font-size: 0.875rem; text-transform: uppercase;">Revenue</h3>
            <p style="font-size: 2rem; color: var(--color-gold); font-weight: 700; margin-top: 0.5rem;">$24,500</p>
        </div>
        <div style="background-color: var(--color-bg-alternate); padding: 1.5rem; border: 1px solid var(--color-border); border-radius: 4px; flex: 1;">
            <h3 style="color: var(--color-text-muted); font-family: var(--font-body); font-size: 0.875rem; text-transform: uppercase;">Active Orders</h3>
            <p style="font-size: 2rem; color: var(--color-gold); font-weight: 700; margin-top: 0.5rem;">12</p>
        </div>
    </div>
</div>
@endsection
