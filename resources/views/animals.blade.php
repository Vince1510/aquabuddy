<x-app-layout>
    <main class="flex flex-col items-center gap-6 w-full">
        <header
            class=" flex items-center justify-center gap-64 mt-0 w-full m-0 bg-[rgb(6,33,57)] px-6 py-12 sm:px-10 sm:py-16">
            <div class="flex flex-col w-96 justify-start gap-8">
                <h1 class="text-5xl font-extrabold text-cyan-400">Welcome {{$user->name}}</h1>
                <p class="text-2xl font-bold text-white">Every donation adds new life to your ocean. Keep contributing
                    and
                    watch your impact grow.</p>
            </div>
            <div class="bg-white flex flex-col gap-3 w-72 rounded-xl p-8">
                <h1 class="bg-cyan-400 text-[rgb(6,33,57)] text-4xl font-extrabold rounded-lg px-6 py-2">
                    Community
                </h1>
                <div class="flex flex-col gap-3 max-h-[5.25rem] overflow-y-auto">
                    @foreach($Communities as $communityUser)

                        <a class="px-6 text-sm text-[rgb(6,33,57)] hover:text-cyan-500"
                            href="{{ route('community.show', $communityUser->community_id) }}">
                            {{ $communityUser->community->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </header>

        <table class="text-black mt-2">
            <thead class=" font-semibold text-xl bg-[rgb(6,33,57)] text-cyan-400">
                <tr>
                    <th scope="col" class="p-5 w-24 h-16 text-left"></th>
                    <th scope="col" class="p-5 w-24 h-16 text-left">Species</th>
                    <th scope="col" class="p-5 w-24 h-16 text-left">Quantity</th>
                    <th scope="col" class="p-5 w-24 h-16 text-left">Worth</th>
                    <th scope="col" class="p-5 w-24 h-16 text-left">Bottles intercepted</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($animals as $animal)
                    <tr>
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
                        <td colspan="5" class="border-2 p-5 text-black">No fish types are configured yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </main>
</x-app-layout>