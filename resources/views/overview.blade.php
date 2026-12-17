<x-app-layout>
    <style>
        @page {
            size: A4;
            margin: 15mm;
        }
    </style>
    <main class="mx-auto flex min-h-screen w-full max-w-5xl flex-col gap-6 px-4 py-10 sm:px-6 print:min-h-0 print:max-w-none print:px-0 print:py-0">
        <section class="rounded-md border border-gray-200 bg-white p-6 shadow-sm print:hidden sm:p-8">
            <form action="{{ route('overview') }}" method="get" class="flex flex-col gap-5">
                <a class="w-fit font-semibold text-brand-cyan-dark hover:text-brand-ocean"
                    href="{{ route('profile.history') }}">Back to donation history</a>
                <h1 class="text-2xl font-bold text-gray-900">Choose a calendar year</h1>
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
                    <label for="year" class="flex flex-col gap-2 font-semibold text-gray-700">
                        Calendar year
                        <select name="year" id="year" class="h-12 rounded-sm border-gray-300 bg-gray-50 font-semibold text-gray-900 sm:w-56">
                            @foreach ($years as $year)
                                <option value="{{ $year }}" @selected(request()->query('year') === $year)>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <div class="sm:w-40">
                        <x-primary-button type="submit">Search</x-primary-button>
                    </div>
                </div>
            </form>
        </section>

        @if ($donations && $donations->isNotEmpty())
            <section class="flex flex-col gap-6 rounded-md border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <h2 class="text-2xl font-bold text-gray-900">
                        Your donations in {{ request()->query('year') }}
                    </h2>
                    <div class="sm:w-40">
                        <x-secondary-button type="button" class="inline-flex items-center justify-center gap-2 px-4 print:hidden" onclick="window.print()">
                            <img src="{{ asset('printIcon.svg') }}" class="h-5 w-5" alt="">
                            Save as PDF
                        </x-secondary-button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-full border-collapse text-left">
                        <thead>
                            <tr class="bg-brand-ocean text-brand-cyan-light">
                                <th scope="col" class="p-3">Donation number</th>
                                <th scope="col" class="p-3">Date</th>
                                <th scope="col" class="p-3">Amount</th>
                                <th scope="col" class="p-3">Type</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($donations as $donation)
                                <tr>
                                    <td class="p-3">#{{ $donation->id }}</td>
                                    <td class="p-3">{{ $donation->created_at->format('d-m-Y') }}</td>
                                    <td class="p-3">€{{ number_format((float) $donation->amount, 2, ',', '.') }}</td>
                                    <td class="p-3">{{ $donation->monthly ? 'Monthly' : 'One time' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="flex flex-col gap-2 border-t border-gray-200 pt-4 text-sm text-gray-600 sm:flex-row sm:justify-between">
                    <span>Username: {{ $donation->user->name }}</span>
                    <span>Organisation: AquaBuddy</span>
                </div>
            </section>
        @elseif (request()->filled('year'))
            <p role="status" class="rounded-md border border-gray-200 bg-white p-6 text-gray-600">
                No donations were found for {{ request()->query('year') }}.
            </p>
        @endif
    </main>
</x-app-layout>