<x-app-layout>
    <div style="background-color: var(--color-card-bg); border: 1px solid var(--color-border); padding: 3rem; border-radius: 8px;">
        <h2 style="font-family: var(--font-heading); font-size: 2rem; color: var(--color-gold); margin-bottom: 1rem;">Welcome back, {{ auth()->user()->name }}!</h2>
        <p style="color: var(--color-text-muted); font-size: 1.1rem; margin-bottom: 2rem;">You're logged in to your AURA member dashboard.</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            <div style="background-color: var(--color-bg-alternate); padding: 2rem; border: 1px solid var(--color-border); border-radius: 4px;">
                <h3 style="color: var(--color-text-main); margin-bottom: 1rem; font-family: var(--font-heading);">Recent Orders</h3>
                <p style="color: var(--color-text-muted);">You have no recent orders.</p>
                <a href="{{ url('/#products') }}" style="display: inline-block; margin-top: 1rem; color: var(--color-gold); text-decoration: underline;">Shop Now</a>
            </div>
            <div style="background-color: var(--color-bg-alternate); padding: 2rem; border: 1px solid var(--color-border); border-radius: 4px;">
                <h3 style="color: var(--color-text-main); margin-bottom: 1rem; font-family: var(--font-heading);">Account Details</h3>
                <p style="color: var(--color-text-muted); margin-bottom: 0.5rem;"><strong>Name:</strong> {{ auth()->user()->name }}</p>
                <p style="color: var(--color-text-muted);"><strong>Email:</strong> {{ auth()->user()->email }}</p>
                <a href="{{ route('profile.edit') }}" style="display: inline-block; margin-top: 1rem; color: var(--color-gold); text-decoration: underline;">Edit Profile</a>
            </div>
        </div>
    </div>
</x-app-layout>
