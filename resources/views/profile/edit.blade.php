<x-app-layout>
    <div style="background-color: var(--color-card-bg); border: 1px solid var(--color-border); padding: 3rem; border-radius: 8px;">
        <h2 style="font-family: var(--font-heading); font-size: 2rem; color: var(--color-gold); margin-bottom: 2rem;">Profile Management</h2>
        
        <div style="display: flex; flex-direction: column; gap: 2rem;">
            <div style="background-color: var(--color-bg-alternate); padding: 2rem; border: 1px solid var(--color-border); border-radius: 4px;">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div style="background-color: var(--color-bg-alternate); padding: 2rem; border: 1px solid var(--color-border); border-radius: 4px;">
                @include('profile.partials.update-password-form')
            </div>

            <div style="background-color: var(--color-bg-alternate); padding: 2rem; border: 1px solid var(--color-border); border-radius: 4px;">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
