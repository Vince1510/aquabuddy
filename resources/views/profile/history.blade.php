<x-app-layout>
    <main class=" bg-white flex items-center min-h-full w-full flex-col gap-6 pb-16 text-gray-900">
        <header class=" flex flex-col items-center justify-center mt-0 w-full m-0 bg-brand-ocean py-5 min-h-72">
            <div class="flex flex-col items-center justify-center gap-5">
                <h1 class="text-2xl font-extrabold text-white">Total amount donated</h1>
                <span class=" text-5xl text-brand-cyan-light">€ {{$totalDonation}}</span>
                <a href="{{ route('overview') }}">
                    <x-primary-button class=" flex p-1 gap-1 items-center justify-center"> <img class=" h-7 p-0"
                            src="{{ asset('printIcon.svg') }}"><span class=" w-1/2">Yearly overview</span>
                    </x-primary-button>
                </a>
            </div>
        </header>
        <section>
            <table class="text-black mt-2">
                <thead class=" font-semibold text-xl bg-brand-ocean text-brand-cyan">
                    <tr>
                        <th class="p-5 w-48 h-16">Date</th>
                        <th class="p-5 w-52 h-16">Amount</th>
                        <th class="p-5 w-52 h-16">Type</th>
                        <th class="p-5 w-24 h-16">Bottles intercepted</th>
                        <th class=" p-5 w-52 h-16">Receipt</th>
                    </tr>
                </thead>
                @foreach($donations as $donation)
                    <tbody>
                        <tr>
                            <td class="border-2  h-16 p-5">{{$donation->created_at->format("d-m-Y")}}</td>
                            <td class="border-2  h-16 p-5">€ {{$donation->amount}}</td>
                            <td class="border-2  h-16 p-5">{{$donation->monthly ? 'monthly' : 'one time'}}</td>
                            <td class="border-2 w-20 h-16 p-5">
                                <div class="flex items-center gap-5 h-full w-full">
                                    <img class=" max-h-16" src="{{ asset('Bottle.svg') }}" alt="Bottle">
                                    <span>{{  Number::abbreviate($donation->amount * 640, precision: 1)  }}</span>
                                </div>
                            </td>
                            <td class="border-2 h-16 p-5">
                                <a href="{{ route('receipt', ['id' => $donation->id]) }}">

                                    <x-primary-button class=" flex p-1 gap-1 items-center justify-center"> <img
                                            class=" h-7 p-0" src="{{ asset('printIcon.svg') }}"><span
                                            class=" w-1/2">Download</span>
                                    </x-primary-button>
                                </a>
                            </td>

                        </tr>
                    </tbody>
                @endforeach
            </table>
        </section>
    </main>
</x-app-layout>