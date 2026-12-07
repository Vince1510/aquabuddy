<x-app-layout>
    <section class="bg-[#062139] px-6 py-12 text-white sm:px-10 sm:py-16">
        <div class="mx-auto max-w-6xl">
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#a2e8ef]">Find your goal</p>
            <h1 class="mt-3 text-4xl font-bold tracking-tight sm:text-6xl">Community Browser</h1>
            <p class="mt-4 max-w-2xl text-base leading-relaxed text-white/85 sm:text-lg">
                Join ocean lovers working together to make a difference. Pick a team and help its goal grow.
            </p>
        </div>
    </section>

    <section class="bg-white px-6 py-8 sm:px-10 sm:py-10 flex flex-wrap bg-white">
        @foreach($communities as $community)
            <x-team-card :community="$community" :userCommunities="$userCommunities"/>
        @endforeach
    </section>
</x-app-layout>
