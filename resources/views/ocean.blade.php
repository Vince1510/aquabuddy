<x-app-layout>
    <section
        class="relative isolate min-h-[calc(100dvh_-_84px)] overflow-hidden bg-cover bg-center bg-no-repeat text-white"
        style="background-image: linear-gradient(rgba(232, 235, 237, 0.18), rgba(6, 33, 57, 0.18)), url('{{ asset('background-ocean.png') }}')"
        data-ocean aria-label="Animated ocean">
        <div class="relative z-[3] w-full pt-8 text-center">
            <h1 class="text-6xl font-extrabold text-black">
                @if (isset($community->name))
                    {{ $community->name }}'s ocean
                @else
                    Your ocean
                @endif
            </h1>
        </div>
        @forelse ($animals as $animal)
            @for ($fishNumber = 0; $fishNumber < $animal->quantity; $fishNumber++)
                <img class="absolute left-0 top-0 z-[2] w-28 select-none drop-shadow-xl will-change-transform sm:w-36 lg:w-44"
                    src="{{ asset($animal->image) }}" alt="{{ $animal->name }}" draggable="false" data-animal>
            @endfor
        @empty
            <div class="absolute inset-x-6 top-1/2 z-[1] mx-auto max-w-md -translate-y-1/2 text-center">
                <p class="text-lg font-semibold">
                    @if (isset($community))
                        Donate to fill {{ $community->name }}'s ocean.
                    @else
                        Donate to earn your first fish.
                    @endif
                </p>
                <a href="
                            @if (isset($community))
                                {{ route('community.donate', $community->id) }}
                            @else
                                {{ route('donate') }}
                            @endif
                             "
                    class="mt-4 inline-flex rounded-md bg-cyan-300 px-5 py-3 font-semibold text-slate-900 hover:bg-cyan-200">
                    Donate now
                </a>
            </div>
        @endforelse
    </section>

    @vite('resources/js/ocean.js')
</x-app-layout>