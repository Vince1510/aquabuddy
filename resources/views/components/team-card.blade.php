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
<div class="bg-gray-700 w-96 m-5 rounded-md">
    <div class="relative h-48 overflow-hidden rounded-md">
        <div
            aria-hidden="true"
            class="absolute inset-0 scale-105 bg-cover bg-center blur-sm"
            @if ($community?->image)
                style="background-image: url('{{ asset('storage/' . $community->image) }}')"
            @endif
        >
        </div>

        <h2 class="relative z-10 flex h-full items-center justify-center text-4xl font-bold">
            <span class="rounded-md px-4 py-2 text-white drop-shadow-lg">
                {{ $community?->name ?? 'Team' }}
            </span>
        </h2>
    </div>
    <div class="text-white px-12 py-8 flex flex-col gap-4">
        <p>{{ $community?->description ?? 'Community description' }}</p>
        <div class=" flex items-center gap-2 text-brand-cyan-light">
            <img class="h-full" src="{{ asset('profile.svg') }}" alt="users">
            <h3 class=" text-xl font font-semibold">{{ $memberCount ?? "0" }}</h3>
        </div>
        <div class=" flex flex-col gap-1">
            <h3 class="text-brand-cyan-light font-semibold">
                {{ Number::abbreviate($goal * 640, 1) }} bottles to clean up
            </h3>
            <p class="text-sm text-white/70">Fundraising target: €{{ $goal }}</p>
            <div class=" w-full h-7 bg-brand-ocean rounded-xl">
                <div class="h-full w-progress rounded-xl bg-brand-cyan-light"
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
                <a class="text-brand-cyan hover:text-brand-cyan-dark"
                   href="{{ route('community.show', $community->id) }}">view more</a>
            @endif

        </div>
    </div>
</div>
