<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if ($errors->any())
        <x-modal name="login-errors" :show="true" maxWidth="md">
            <div class="p-6" role="dialog" aria-modal="true" aria-labelledby="login-errors-title">
                <h2 id="login-errors-title" class="text-lg font-semibold text-red-700">
                    Login failed
                </h2>
                <p class="mt-2 text-sm text-gray-700">Please check your details and try again.</p>
                <ul class="mt-4 list-inside list-disc space-y-1 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button"
                    class="mt-6 rounded-sm bg-cyan-600 px-4 py-2 font-semibold text-white hover:bg-cyan-700"
                    x-on:click="$dispatch('close-modal', 'login-errors')">
                    Close
                </button>
            </div>
        </x-modal>
    @endif

    <x-form action="{{ route('login') }}">
        <h1 class="text-2xl font-extrabold text-blue-950">Login</h1>
        <x-input type="email" name="email">Email</x-input>
        <x-input type="password" name="password">Password</x-input>

        <div class="flex w-full items-center justify-between text-sm">
            <label for="remember_me" class="inline-flex items-center gap-2 text-gray-700">
                <input id="remember_me" type="checkbox" name="remember" value="1"
                    @checked(old('remember'))
                    class="rounded border-gray-300 text-cyan-600 shadow-sm focus:ring-cyan-500">
                Remember me
            </label>

            @if (Route::has('password.request'))
                <a class="text-cyan-600 hover:text-cyan-700" href="{{ route('password.request') }}">
                    Forgot password?
                </a>
            @endif
        </div>

        <x-primary-button type="submit">Log in</x-primary-button>
        <a class="self-end text-cyan-500 transition-all duration-100 hover:scale-105 hover:text-cyan-600"
            href="{{ route('register') }}">
            Don't have an account?
            <img src="{{ asset('rightArrow.svg') }}" alt="" class="inline-block h-[1em] w-auto align-middle">
        </a>
    </x-form>
</x-guest-layout>
