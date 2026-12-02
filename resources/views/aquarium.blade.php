<x-app-layout>
    <section class="relative isolate min-h-[calc(100dvh_-_84px)] overflow-hidden text-white" data-aquarium
        aria-label="Animated aquarium">
        <div class="w-full text-center mt-10">
            <h1 class=" text-6xl font-extrabold text-cyan-300">Jouw aquarium</h1>
        </div>
        @foreach ($animals as $animal)
            <img class="absolute left-0 top-0 z-[2] w-28 select-none drop-shadow-xl will-change-transform sm:w-36 lg:w-44"
                src="{{ asset($animal->image) }}" alt="{{ $animal->name }}" draggable="false" data-animal>
        @endforeach
    </section>

    @vite('resources/js/aquarium.js')
</x-app-layout>