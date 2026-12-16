<section class="absolute isolate inset-0 z-0 h-full w-full overflow-hidden bg-cover bg-center bg-no-repeat text-white"
    data-ocean aria-label="Animated ocean">
    <div aria-hidden="true" class="absolute inset-0 z-0 bg-cover bg-center bg-no-repeat"
        style="background-image: url('{{ asset('background-ocean.png') }}')"></div>
    <div aria-hidden="true" class="absolute inset-0 z-0 bg-gradient-to-b from-white/20 to-brand-ocean/20"></div>
    <div class="relative z-20 w-full pt-8 text-center">
        <h1 class="text-6xl font-extrabold text-black">
            @if (isset($community->name))
                {{ $community->name }}'s ocean
            @endif
        </h1>
    </div>
    @forelse ($animals as $animal)
        @for ($fishNumber = 0; $fishNumber < $animal->quantity; $fishNumber++)
            <img class="absolute left-0 top-0 z-10 w-28 select-none drop-shadow-xl will-change-transform sm:w-36 lg:w-44"
                src="{{ asset($animal->image) }}" alt="{{ $animal->name }}" draggable="false" data-animal>
        @endfor
    @empty
        <div class="absolute inset-x-6 top-1/2 z-10 mx-auto max-w-md -translate-y-1/2 text-center">
            <p class="text-lg font-semibold">
                @if (isset($community))
                    Donate to fill {{ $community->name }}'s ocean.
                @else
                    Donate to earn your first fish.
                @endif
            </p>
            <a href="@if(isset($community)){{ route('community.donate', $community->id) }} @else {{ route('donate') }} @endif"
                class="mt-4 inline-flex rounded-sm bg-brand-cyan px-5 py-3 font-semibold text-brand-navy hover:bg-brand-cyan-hover">
                Donate now
            </a>
        </div>
    @endforelse
</section>

@vite('resources/js/ocean.js')