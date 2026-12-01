<x-guest-layout>
    @if ($errors->any())
        <x-modal name="registration-errors" :show="true" maxWidth="md">
            <div class="p-6" role="dialog" aria-modal="true" aria-labelledby="registration-errors-title">
                <h2 id="registration-errors-title" class="text-lg font-semibold text-red-700">
                    Registration failed
                </h2>
                <p class="mt-2 text-sm text-gray-700">Please fix the following errors and try again.</p>
                <ul class="mt-4 list-inside list-disc space-y-1 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button"
                    class="mt-6 rounded-sm bg-cyan-600 px-4 py-2 font-semibold text-white hover:bg-cyan-700"
                    x-on:click="$dispatch('close-modal', 'registration-errors')">
                    Close
                </button>
            </div>
        </x-modal>
    @endif

    <x-form action="{{ route('register') }}">
        <h1 class=" text-2xl text-blue-950 font-extrabold">Register</h1>
        <x-input name="name">Username</x-input>
        <x-input type="email" name="email">E-mailadres</x-input>
        <x-input type="password" name="password">Password</x-input>
        <x-input type="password" name="password_confirmation">Confirm password</x-input>
        <x-primary-button type="submit">Register</x-primary-button>
        <a class=" self-end text-cyan-500 transition-all duration-100 hover:text-cyan-600 hover:scale-105"
            href="{{ route('login') }}">
            Already registered?
            <img src="{{ asset('rightArrow.svg') }}" alt="" class="inline-block h-[1em] w-auto align-middle">
        </a>
    </x-form> {{-- <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
                autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
                autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
    --}}
</x-guest-layout>