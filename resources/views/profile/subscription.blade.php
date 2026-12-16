<x-app-layout>
    <main class="flex min-h-full w-full flex-col gap-6 bg-white pb-16 text-gray-900">
        <header class="flex min-h-72 w-full flex-col items-center justify-center bg-[rgb(6,33,57)] py-5">
            <h1 class="text-3xl font-extrabold text-white">Subscription overview</h1>
        </header>

        <section class="mx-auto flex w-full max-w-3xl flex-col gap-6 px-4">
            @if (session('status') === 'subscription-cancelled')
                <p class="rounded-lg border border-green-200 bg-green-50 p-4 text-green-800" role="status">
                    Your subscription has been cancelled. No further automatic debits will be made.
                </p>
            @endif

            @if ($subscriptions->isEmpty())
                <div class="rounded-lg border border-gray-200 bg-white p-8 shadow">
                    <h2 class="text-xl font-bold text-[rgb(6,33,57)]">No donation subscriptions</h2>
                    <p class="mt-2 text-gray-600">Choose a monthly donation to create a subscription.</p>
                </div>
            @else
                @foreach ($subscriptions as $item)
                    @php
                        $itemStatus = $item->subscription_status;
                        $itemNextDebitDate = $itemStatus === 'active'
                            ? $item->created_at->copy()->addMonth()
                            : null;
                    @endphp

                    <article class="flex flex-col gap-6 rounded-lg border border-gray-200 bg-white p-8 shadow">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-wide text-gray-500">Monthly contribution</p>
                                <p class="mt-2 text-4xl font-extrabold text-[rgb(6,33,57)]">
                                    €{{ number_format((float) $item->amount, 2, ',', '.') }}
                                </p>
                                <p class="mt-1 text-gray-600">per month</p>
                            </div>

                            @if ($itemStatus === 'active')
                                <span class="rounded-full bg-green-100 px-4 py-2 text-sm font-bold text-green-800">
                                    Active
                                </span>
                            @elseif ($itemStatus === 'paused')
                                <span class="rounded-full bg-amber-100 px-4 py-2 text-sm font-bold text-amber-800">
                                    Paused
                                </span>
                            @else
                                <span class="rounded-full bg-gray-100 px-4 py-2 text-sm font-bold text-gray-700">
                                    Stopped
                                </span>
                            @endif
                        </div>

                        <div class="border-t border-gray-200 pt-6">
                            <p class="text-sm font-semibold text-gray-500">Eerstvolgende afschrijving</p>
                            @if ($itemNextDebitDate !== null)
                                <p class="mt-2 text-xl font-bold text-[rgb(6,33,57)]">
                                    {{ $itemNextDebitDate->translatedFormat('d F Y') }}
                                </p>
                            @else
                                <p class="mt-2 text-xl font-bold text-gray-500">Niet gepland</p>
                            @endif
                        </div>

                        @if ($itemStatus !== 'cancelled')
                            <a href="{{ route('profile.subscription.cancel.confirm', $item) }}"
                                class="inline-flex w-fit items-center rounded-md bg-red-700 px-5 py-3 font-semibold text-white hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2">
                                Cancel subscription
                            </a>
                        @endif
                    </article>
                @endforeach
            @endif
        </section>
    </main>
</x-app-layout>