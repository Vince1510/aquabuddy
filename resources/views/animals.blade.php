<x-app-layout>
    <main class=" bg-white flex items-center min-h-full w-full flex-col gap-6 pb-16 text-gray-900">
        <header class=" flex items-center justify-center mt-0 w-full m-0 bg-[rgb(6,33,57)] py-5 min-h-72">
            <div class=" flex flex-col w-56 justify-start gap-5">
                <h1 class="text-5xl font-extrabold text-white">Welcome {{$user->name}}</h1>
                <p class=" text-2xl text-[#A8EAF0]">Every donation adds new life to your ocean. Keep contributing and
                    watch your impact grow.</p>
            </div>
            <div class="bg-white flex ">
                <h1>Oceans</h1>
                <a> </a>
            </div>
        </header>

        <table class="text-black mt-2">
            <thead class=" font-semibold text-xl bg-[rgb(6,33,57)] text-cyan-400">
            <td class="p-5 w-24 h-16"></td>
            <td class="p-5 w-24 h-16">Species</td>
            <td class="p-5 w-24 h-16">Quantity</td>
            <td class="p-5 w-24 h-16">Worth</td>
            <td class="p-5 w-24 h-16">Bottles intercepted</td>
            </thead>
            @forelse ($animals as $animal)
                <tr class="">
                    <td class="border-2 w-20 h-16 p-5"><img src="{{ asset($animal->image) }}" alt=""></td>
                    <td class="border-2 w-20 h-16 p-5">{{ $animal->name }}</td>
                    <td class="border-2 w-20 h-16 p-5">{{ $animal->quantity }}</td>
                    <td class="border-2 w-20 h-16 p-5">€{{ $animal->value }}</td>
                    <td class="border-2 w-20 h-16 p-5">
                        <div class="flex items-center gap-5 h-full w-full">
                            <img class=" max-h-16" src="{{ asset('Bottle.svg') }}" alt="Bottle">
                            <span>{{  Number::abbreviate($animal->value * $animal->quantity * 640,precision: 1)  }}</span>
                        </div>
                    </td>
                </tr>
            @empty
                <li class=" text-black">No fish types are configured yet.</li>
            @endforelse
        </table>
    </main>
</x-app-layout>
