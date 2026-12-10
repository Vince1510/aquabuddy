<x-app-layout>
    <style>
        @page {
            size: A4;
            margin: 15mm;
        }
    </style>
    <section class=" mt-10 w-full flex items-center justify-center print:hidden">
        <form action="" method="get"
            class="relative rounded-lg bg-gray-100 border-2 border-gray-200 px-10 py-5 flex flex-col gap-10 items-center justify-center">
            <a class=" text-blue-600 font-semibold hover:text-blue-400 absolute left-3 top-3"
                href="{{ route('profile.history') }}">go back</a>
            <h1 class=" text-2xl font-bold text-center mt-5">Choose a calendar year</h1>
            <select name="year" id="year" class=" rounded-md bg-gray-300 text-black font-bold">
                @foreach ($years as $year)
                    <option value="{{ $year }}" @if (isset($_REQUEST['year']) && $_REQUEST['year'] === $year) selected @endif>
                        {{ $year }}
                    </option>
                @endforeach
            </select>
            <x-primary-button type="submit">Zoeken</x-primary-button>
        </form>
    </section>
    @if ($donations != "")
        <section class="w-full flex flex-col gap-10 items-center justify-center mt-10">
            <h1 class=" text-3xl font-extrabold text-center">
                Your donations in {{ $_REQUEST['year']}}
            </h1>
            <button type="button"
                class="items-center flex h-10 gap-2 bg-blue-600 py-2 px-4 rounded-md transition-all duration-100 hover:scale-105 hover:bg-blue-700 print:hidden"
                onclick="window.print()">
                <img src="{{ asset('printIcon.svg') }}" class="h-full" alt="">
                <span class=" text-white font-bold">Save as PDF</span></button>
            <table class=" w-2/3 border-spacing-y-5 border-separate">
                <thead>
                    <th class=" border border-gray-400 p-2">Donation number</th>
                    <th class=" border border-gray-400 p-2">Date</th>
                    <th class=" border border-gray-400 p-2">Amount</th>
                    <th class=" border border-gray-400 p-2">type</th>
                </thead>
                @foreach ($donations as $donation)
                    <tr>
                        <td class=" border border-gray-400 p-2">#{{ $donation->id }}</td>
                        <td class=" border border-gray-400 p-2">{{ date('d-m-Y', strtotime($donation->created_at)) }}</td>
                        <td class=" border border-gray-400 p-2">€{{ $donation->amount }}</td>
                        <td class=" border border-gray-400 p-2">@if ($donation->monthly)
                            monthly
                        @else one time
                            @endif
                        </td>
                    </tr>

                @endforeach
            </table>
            <span>Username: {{  $donation->user->name }}</span>
            <span>Organisation: Aqua Buddy</span>
        </section>
    @endif
</x-app-layout>