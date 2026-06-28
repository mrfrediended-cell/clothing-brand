<section class="space-y-6">
    <header style="margin-bottom: 1.5rem;">
        <h2 style="color: var(--color-text-main); font-family: var(--font-heading); font-size: 1.5rem;">
            {{ __('Delete Account') }}
        </h2>
        <p style="color: var(--color-text-muted); margin-top: 0.5rem;">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        style="background: none; border: 1px solid #ff4444; color: #ff4444; padding: 0.75rem 1.5rem; border-radius: 4px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;"
    >{{ __('Delete Account') }}</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" style="padding: 2rem; background-color: var(--color-card-bg); border: 1px solid var(--color-border); border-radius: 8px;">
            @csrf
            @method('delete')

            <h2 style="color: var(--color-text-main); font-family: var(--font-heading); font-size: 1.5rem;">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>
            <p style="color: var(--color-text-muted); margin-top: 0.5rem; margin-bottom: 1.5rem;">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="password" style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">Password</label>
                <input id="password" name="password" type="password" placeholder="{{ __('Password') }}" style="width: 100%; padding: 0.75rem 1rem; background-color: var(--color-bg-main); border: 1px solid var(--color-border); color: var(--color-text-main); border-radius: 4px; font-family: var(--font-body);">
                <x-input-error :messages="$errors->userDeletion->get('password')" style="color: #ff4444; font-size: 0.75rem; display: block; margin-top: 0.25rem;" />
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 1rem;">
                <button type="button" x-on:click="$dispatch('close')" style="background: none; border: 1px solid var(--color-border); color: var(--color-text-main); padding: 0.75rem 1.5rem; border-radius: 4px; cursor: pointer;">
                    {{ __('Cancel') }}
                </button>
                <button type="submit" style="background-color: #ff4444; color: #fff; border: none; padding: 0.75rem 1.5rem; border-radius: 4px; font-weight: 600; cursor: pointer;">
                    {{ __('Delete Account') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
