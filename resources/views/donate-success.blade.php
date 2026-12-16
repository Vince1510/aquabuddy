<x-app-layout>
    <div class="mx-auto max-w-xl px-6 py-16 text-center">
        <h1 class="text-3xl font-bold text-brand-ink">Thank you for your donation!</h1>

        @if ($amount !== null)
            <p class="mt-4 text-lg text-gray-700">
                Your donation of <strong>€{{ number_format((float) $amount, 2) }}</strong> was successful.
            </p>
        @endif
        @if ($community !== null)
            <p class="mt-4 text-lg text-gray-700">
                thanks from {{ $community->name }}!
            </p>
        @endif
    </div>
    @if ($animal)
        <div class='mx-auto max-w-xl px-6 py-16 text-center flex flex-col gap-5 bg-brand-ocean'>
            <h1 class=" text-brand-cyan text-3xl font-extrabold">You collected a {{ $animal->name }}!</h1>
            <div class=" flex-1 flex items-center justify-center">
                <img class=" w-52" src="{{ asset($animal->image) }}" alt="{{ $animal->name }}">
            </div>
            <a class=" underline font-semibold text-brand-cyan hover:text-brand-cyan-light mt-5" href="{{ route('profile') }}">View
                your
                profile</a>
            @if ($community)
                <a class=" underline font-semibold text-brand-cyan hover:text-brand-cyan-light mt-5"
                    href="{{ route('community.show', $community->id) }}">community</a>
            @endif
        </div>
    @endif
</x-app-layout>