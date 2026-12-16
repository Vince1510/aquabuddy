<x-app-layout>
    <main class="flex min-h-full w-full flex-col gap-6 bg-white pb-16 text-gray-900">
        <header class="flex min-h-72 w-full flex-col items-center justify-center bg-[rgb(6,33,57)] py-5">
            <h1 class="text-3xl font-extrabold text-white">Cancel subscription</h1>
        </header>

        <section class="mx-auto flex w-full max-w-3xl flex-col gap-6 px-4">
            <div class="flex flex-col gap-6 rounded-lg border border-gray-200 bg-white p-8 shadow">
                <div>
                    <h2 class="text-xl font-bold text-[rgb(6,33,57)]">Are you sure you want to stop this monthly donation?</h2>
                    <p class="mt-3 text-gray-700">
                        Your monthly contribution of
                        <strong>€{{ number_format((float) $donation->amount, 2, ',', '.') }}</strong>
                        will end. No further automatic debits will be made.
                    </p>
                </div>

                <div class="flex flex-wrap gap-4">
                    <form action="{{ route('profile.subscription.cancel', $donation) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center rounded-md bg-red-700 px-5 py-3 font-semibold text-white hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2">
                            Yes, cancel subscription
                        </button>
                    </form>

                    <a href="{{ route('profile.subscription') }}"
                        class="inline-flex items-center rounded-md border border-gray-300 px-5 py-3 font-semibold text-gray-800 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-[rgb(6,33,57)] focus:ring-offset-2">
                        Keep subscription
                    </a>
                </div>
            </div>
        </section>
    </main>
</x-app-layout>
