<section class="flex flex-1 flex-col">
    <header>
        <h2 class="text-2xl font-extrabold text-blue-950">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-700">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 flex flex-1 flex-col gap-6">
        @csrf
        @method('put')

        <div>
            <x-input
                name="current_password"
                type="password"
                aria-label="{{ __('Current Password') }}"
                autocomplete="current-password"
            >{{ __('Current Password') }}</x-input>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input
                name="password"
                type="password"
                aria-label="{{ __('New Password') }}"
                autocomplete="new-password"
            >{{ __('New Password') }}</x-input>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input
                name="password_confirmation"
                type="password"
                aria-label="{{ __('Confirm Password') }}"
                autocomplete="new-password"
            >{{ __('Confirm Password') }}</x-input>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-auto flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
