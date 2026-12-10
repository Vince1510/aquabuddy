@php
    use App\Models\CommunityUser;

    $community = $community ?? null;
    $userCommunities = $userCommunities ?? [];
    $progress = $community?->progress ?? 0;
    $goal = $community?->goal ?? 0;
    $progressPercentage = $goal > 0
        ? min(max(($progress / $goal) * 100, 0), 100)
        : 0;

    $memberCount = $community
        ? CommunityUser::where('community_id', $community->id)->count()
        : 0;
@endphp

<div class=" bg-gray-700 w-96 m-5 rounded-md text-white px-14 py-16 flex flex-col gap-10">
    <h2 class="text-4xl font font-bold">{{ $community?->name ?? "Team" }}</h2>
    <div class=" flex items-center gap-2 text-[#A8EAF0]">
        <img class="h-full" src="{{ asset('profile.svg') }}" alt="users">
        <h3 class=" text-xl font font-semibold">{{ $memberCount ?? "0" }}</h3>
    </div>
    <div class=" flex flex-col gap-1">
        <h3 class="text-[#A8EAF0] font-semibold">
            {{ Number::abbreviate($goal * 640, 1) }} bottles to clean up
        </h3>
        <p class="text-sm text-white/70">Fundraising target: €{{ $goal }}</p>
        <div class=" w-full h-7 bg-[rgb(6,33,57)] rounded-xl">
            <div class="h-full w-[var(--progress-width)] rounded-xl bg-[#A8EAF0]"
                style="--progress-width: {{ $progressPercentage }}%;">
            </div>
        </div>
    </div>

    @if($community && auth()->check() && !in_array($community->id, $userCommunities))
        <form action="{{ route('community.join', ['id' => $community->id]) }}" method="POST">
            @csrf
            <input type="hidden" name="community_id" value="{{ $community->id }}">
            <x-primary-button>Join team</x-primary-button>
        </form>
    @endif

    <div class=" flex justify-end">
        @if($community)
            <a class="text-cyan-400 hover:text-cyan-500 hover:scale-105"
                href="{{ route('community.show', $community->id) }}">view more</a>
        @endif

    </div>
</div>