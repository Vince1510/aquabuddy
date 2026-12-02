@php
    $progress = $community->progress ?? 0;
    $goal = $community->goal ?? 0;
    $progressPercentage = $goal > 0
        ? min(max(($progress / $goal) * 100, 0), 100)
        : 0;
@endphp

<div class=" bg-gray-700 w-96 m-5 rounded-md text-white px-14 py-16 flex flex-col gap-10">
    <h2 class="text-4xl font font-bold">{{ $community->name ?? "Team" }}</h2>
    <div class=" flex items-center gap-2 text-[#A8EAF0]">
        <img class="h-full" src="{{ asset('profile.svg') }}" alt="users">
        <h3 class=" text-xl font font-semibold">{{ $community->members ?? "0" }}</h3>
    </div>
    <div class=" flex flex-col gap-1">
        <h3 class=" text-[#A8EAF0] font-semibold">Goal: €{{ $goal }}</h3>
        <div class=" w-full h-7 bg-[rgb(6,33,57)] rounded-xl">
            <div class="h-full w-[var(--progress-width)] rounded-xl bg-[#A8EAF0]"
                style="--progress-width: {{ $progressPercentage }}%;">
            </div>
        </div>
    </div>
    <x-primary-button>Join team</x-primary-button>
    <div class=" flex justify-end">
        <a class=" text-cyan-400 hover:text-cyan-500 hover:scale-105" href="#">view more</a>

    </div>
</div>