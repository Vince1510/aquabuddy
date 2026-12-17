<x-app-layout>
    <main class="flex flex-col items-center w-full bg-black bg-opacity-60">
        <header class="flex items-center justify-center gap-64 w-full bg-brand-ocean px-6 py-12 sm:px-10 sm:py-16">
            <div class="flex flex-col w-96 justify-start gap-8">
                <h1 class="text-5xl font-extrabold text-brand-cyan">Welcome {{$user->name}}</h1>
                <p class="text-2xl font-bold text-white">Every donation adds new life to your ocean. Keep contributing
                    and
                    watch your impact grow.</p>
            </div>
            <div class="flex max-w-80 flex-col gap-3 overflow-hidden rounded-md bg-white p-8">
                <h1 class="rounded-md bg-brand-cyan px-2 py-2 text-center text-4xl font-extrabold text-brand-ocean">
                    Communities
                </h1>
                <div class="flex max-h-20 flex-col gap-3 overflow-y-auto">
                    @foreach($communities as $communityUser)

                        <a class="px-6 text-sm text-brand-ocean hover:text-brand-cyan"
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
                <thead class=" font-semibold text-xl bg-brand-ocean text-brand-cyan">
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