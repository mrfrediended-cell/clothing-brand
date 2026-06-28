<section>
    <header style="margin-bottom: 1.5rem;">
        <h2 style="color: var(--color-text-main); font-family: var(--font-heading); font-size: 1.5rem;">
            {{ __('Update Password') }}
        </h2>
        <p style="color: var(--color-text-muted); margin-top: 0.5rem;">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="auth-form" style="max-width: 500px;">
        @csrf
        @method('put')

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label for="update_password_current_password" style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">Current Password</label>
            <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" style="width: 100%; padding: 0.75rem 1rem; background-color: var(--color-bg-main); border: 1px solid var(--color-border); color: var(--color-text-main); border-radius: 4px; font-family: var(--font-body);">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" style="color: #ff4444; font-size: 0.75rem; display: block; margin-top: 0.25rem;" />
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label for="update_password_password" style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">New Password</label>
            <input id="update_password_password" name="password" type="password" autocomplete="new-password" style="width: 100%; padding: 0.75rem 1rem; background-color: var(--color-bg-main); border: 1px solid var(--color-border); color: var(--color-text-main); border-radius: 4px; font-family: var(--font-body);">
            <x-input-error :messages="$errors->updatePassword->get('password')" style="color: #ff4444; font-size: 0.75rem; display: block; margin-top: 0.25rem;" />
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label for="update_password_password_confirmation" style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">Confirm Password</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" style="width: 100%; padding: 0.75rem 1rem; background-color: var(--color-bg-main); border: 1px solid var(--color-border); color: var(--color-text-main); border-radius: 4px; font-family: var(--font-body);">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" style="color: #ff4444; font-size: 0.75rem; display: block; margin-top: 0.25rem;" />
        </div>

        <div style="display: flex; align-items: center; gap: 1rem;">
            <button type="submit" style="background-color: var(--color-gold); color: #000; border: none; padding: 0.75rem 1.5rem; border-radius: 4px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">{{ __('Save') }}</button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    style="color: var(--color-text-muted); margin: 0;"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
