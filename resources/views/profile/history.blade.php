<x-app-layout>
    <section class="bg-[#f1f6f7] px-6 py-10 sm:px-10">
        <div class="mx-auto max-w-6xl">
            <header class="rounded-2xl bg-[#071d33] px-6 py-8 text-center text-white shadow-sm sm:px-10">
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#a2e8ef]">Donation history</p>
                <h1 class="mt-2 text-3xl font-bold sm:text-4xl">Total amount donated</h1>
                <p class="mt-3 text-4xl font-extrabold sm:text-5xl">
                    €{{ number_format((float) $totalDonation, 2, ',', '.') }}
                </p>
            </header>

            <div class="mt-8 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[36rem] border-collapse text-left">
                        <caption class="sr-only">Donation history</caption>
                        <thead class="bg-[#071d33] text-[#a2e8ef]">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-sm font-bold uppercase tracking-wide">Date</th>
                                <th scope="col" class="px-6 py-4 text-sm font-bold uppercase tracking-wide">Amount</th>
                                <th scope="col" class="px-6 py-4 text-sm font-bold uppercase tracking-wide">Type</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($donations as $donation)
                                <tr class="text-[#172b40] transition-colors hover:bg-[#f1f6f7]">
                                    <td class="whitespace-nowrap px-6 py-4">{{ $donation->created_at->format('d-m-Y') }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 font-semibold">
                                        €{{ number_format((float) $donation->amount, 2, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full bg-[#e6f8fa] px-3 py-1 text-sm font-semibold text-[#087e8b]">
                                            {{ $donation->monthly ? 'Monthly' : 'One-time' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-sm text-slate-600">
                                        No donations have been recorded yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>