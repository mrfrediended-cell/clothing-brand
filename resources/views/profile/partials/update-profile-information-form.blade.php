<section>
    <header style="margin-bottom: 1.5rem;">
        <h2 style="color: var(--color-text-main); font-family: var(--font-heading); font-size: 1.5rem;">
            {{ __('Profile Information') }}
        </h2>
        <p style="color: var(--color-text-muted); margin-top: 0.5rem;">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="auth-form" style="max-width: 500px;">
        @csrf
        @method('patch')

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label for="name" style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" style="width: 100%; padding: 0.75rem 1rem; background-color: var(--color-bg-main); border: 1px solid var(--color-border); color: var(--color-text-main); border-radius: 4px; font-family: var(--font-body);">
            <x-input-error class="mt-2 text-red-500" :messages="$errors->get('name')" style="color: #ff4444; font-size: 0.75rem; display: block; margin-top: 0.25rem;" />
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label for="email" style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username" style="width: 100%; padding: 0.75rem 1rem; background-color: var(--color-bg-main); border: 1px solid var(--color-border); color: var(--color-text-main); border-radius: 4px; font-family: var(--font-body);">
            <x-input-error class="mt-2 text-red-500" :messages="$errors->get('email')" style="color: #ff4444; font-size: 0.75rem; display: block; margin-top: 0.25rem;" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div style="margin-top: 1rem;">
                    <p style="color: var(--color-text-muted);">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" style="background: none; border: none; color: var(--color-gold); text-decoration: underline; cursor: pointer; padding: 0;">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p style="color: #00C851; font-size: 0.875rem; margin-top: 0.5rem;">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div style="display: flex; align-items: center; gap: 1rem;">
            <button type="submit" style="background-color: var(--color-gold); color: #000; border: none; padding: 0.75rem 1.5rem; border-radius: 4px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">{{ __('Save') }}</button>

            @if (session('status') === 'profile-updated')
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
