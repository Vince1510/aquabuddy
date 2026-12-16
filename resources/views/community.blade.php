<x-app-layout>
    @if (session('success'))
        <div role="status" class="mx-auto max-w-6xl px-6 pt-6 sm:px-10">
            <p class="rounded-md border border-green-200 bg-green-50 p-4 text-green-900">
                {{ session('success') }}
            </p>
        </div>
    @endif

    <section class="bg-[#062139] px-6 py-12 text-white sm:px-10 sm:py-16">
        <div class="mx-auto max-w-6xl gap-4 flex flex-col">
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#a2e8ef]">Find your goal</p>
            <h1 class="mt-3 text-4xl font-bold tracking-tight sm:text-6xl">Community Browser</h1>
            <p class="mt-4 max-w-2xl text-base leading-relaxed text-white/85 sm:text-lg">
                Join ocean lovers working together to make a difference. Pick a team and help its goal grow.
            </p>

            <div class="flex gap-4">
                <form action="{{ route('community.search') }}" method="GET" id="community-search" class="flex-1">
                    <x-search name="name" value="{{ request('name') }}"></x-search>
                </form>
                <button type="button" x-data="" x-on:click="$dispatch('open-modal', 'search-modal')">
                    <img src="{{ asset('filtericon.svg') }}" alt="modal close button" class="h-5 w-5">
                </button>
            </div>

            <a href="{{ route('community.create') }}">
                <x-primary-button>
                    Create new community
                </x-primary-button>
            </a>
        </div>
    </section>

    <section class="bg-white px-6 py-8 sm:px-10 sm:py-10 flex flex-wrap bg-white">
        @foreach($communities as $community)
            <x-team-card :community="$community" :userCommunities="$userCommunities"/>
        @endforeach
    </section>


    <x-modal name="search-modal" class="bg-black text-white">
        <div class="bg-[#071D33] p-4 flex flex-col gap-4">
            <div class="flex justify-between">
                <h2 class="text-white text-5xl">Filter</h2>
                <button type="button" x-data="" x-on:click="$dispatch('close-modal', 'search-modal')"
                        class="text-[#A8EAF0] text-5xl">
                    X
                </button>
            </div>

            <h3 class="text-[#A8EAF0]">Goal</h3>
            <div>
                <input type="text" id="goal-min" name="goal-min" form="community-search" placeholder="Min"
                       value="{{ request('goal-min') }}">
                <input type="text" id="goal-max" name="goal-max" form="community-search" placeholder="Max"
                       value="{{ request('goal-max') }}">
            </div>

            <h3 class="text-[#A8EAF0]">Members</h3>
            <div>
                <input type="text" id="members-min" name="members-min" form="community-search" placeholder="Min"
                       value="{{ request('members-min') }}">
                <input type="text" id="members-max" name="members-max" form="community-search" placeholder="Max"
                       value="{{ request('members-max') }}">
            </div>

            <x-primary-button type="submit" form="community-search">
                Apply Filters
            </x-primary-button>

            <form action="{{ route('community') }}" method="GET">
                <x-secondary-button type="submit">
                    Clear Filters
                </x-secondary-button>
            </form>
        </div>
    </x-modal>
</x-app-layout>
