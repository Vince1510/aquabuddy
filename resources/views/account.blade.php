<x-app-layout>
    <main class="flex flex-col items-center w-full bg-black bg-opacity-60">
        <header class="flex items-center justify-center gap-64 w-full bg-[rgb(6,33,57)] px-6 py-12 sm:px-10 sm:py-16">
            <div class="flex flex-col w-96 justify-start gap-8">
                <h1 class="text-5xl font-extrabold text-cyan-400">Welcome {{$user->name}}</h1>
                <p class="text-2xl font-bold text-white">Every donation adds new life to your ocean. Keep contributing
                    and
                    watch your impact grow.</p>
            </div>
            <div class="bg-white flex flex-col gap-3 rounded-xl p-8 overflow-hidden max-w-80">
                <h1 class="bg-cyan-400 text-[rgb(6,33,57)] text-4xl font-extrabold rounded-lg px-2 py-2 text-center">
                    Communities
                </h1>
                <div class="flex flex-col gap-3 max-h-[5.25rem] overflow-y-auto">
                    @foreach($communities as $communityUser)

                        <a class="px-6 text-sm text-[rgb(6,33,57)] hover:text-cyan-500"
                            href="{{ route('community.show', $communityUser->community_id) }}">
                            {{ $communityUser->community->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </header>
        <div class=" w-full h-auto flex justify-center relative min-h-[500px]">
            <div class=" absolute w-full h-full z-20 bg-black bg-opacity-50">
            </div>
            @include('ocean')
            <table class="text-black my-10 z-30 relative">
                <thead class=" font-semibold text-xl bg-[rgb(6,33,57)] text-cyan-400">
                    <th class="p-5 w-24 h-16"></th>
                    <th class="p-5 w-24 h-16">Species</th>
                    <th class="p-5 w-24 h-16">Quantity</th>
                    <th class="p-5 w-24 h-16">Worth</th>
                    <th class="p-5 w-24 h-16">Bottles intercepted</th>
                </thead>
                @forelse ($animals as $animal)
                    <tr class="bg-white">
                        <td class="border-2 w-20 h-16 p-5"><img src="{{ asset($animal->image) }}" alt=""></td>
                        <td class="border-2 w-20 h-16 p-5">{{ $animal->name }}</td>
                        <td class="border-2 w-20 h-16 p-5">{{ $animal->quantity }}</td>
                        <td class="border-2 w-20 h-16 p-5">€{{ $animal->value }}</td>
                        <td class="border-2 w-20 h-16 p-5">
                            <div class="flex items-center gap-5 h-full w-full">
                                <img class=" max-h-16" src="{{ asset('Bottle.svg') }}" alt="Bottle">
                                <span>{{  Number::abbreviate($animal->value * $animal->quantity * 640, precision: 1)  }}</span>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-5 text-center text-black bg-white">No animals from your donations yet.</td>
                    </tr>
                @endforelse
            </table>
        </div>
    </main>
</x-app-layout>