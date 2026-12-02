<x-app-layout>
    <section class="flex flex-wrap">
        @foreach($communities as $community)
            <x-team-card :community="$community" :userCommunities="$userCommunities"/>
        @endforeach
    </section>
</x-app-layout>
