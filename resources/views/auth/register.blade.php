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
    </x-form>
</x-guest-layout>