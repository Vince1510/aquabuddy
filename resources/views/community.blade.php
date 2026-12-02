<x-app-layout>
    <x-slot name="header" class="flex items-center justify-center text-center">
        <h1 class="font-bold text-5xl text-white text-center">
            Community browser
        </h1>

        <p class="text-[#A8EAF0] text-center">
            You want to join a community? You want to be part of something greater? Join a community and make a change
            in
            this world!
        </p>
    </x-slot>

    <section class="flex flex-wrap bg-white">
        @foreach($communities as $community)
            <x-team-card :community="$community" :userCommunities="$userCommunities"/>
        @endforeach
    </section>
</x-app-layout>
