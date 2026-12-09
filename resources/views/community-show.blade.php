<x-app-layout>
    @php
        $progressPercentage = min(($community['raised'] / $community['goal']) * 100, 100);
    @endphp

    <section class="bg-[#062139] px-6 pb-20 pt-10 text-white sm:px-10 sm:pb-24 sm:pt-14">
        <div class="mx-auto max-w-6xl">
            <a href="{{ route('community') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-[#a2e8ef] hover:text-white">
                <span aria-hidden="true">←</span> All communities
            </a>

            <div class="mt-8 grid items-center gap-8 md:grid-cols-[minmax(12rem,0.8fr)_1.2fr_18rem] md:gap-10">
                <div
                    class="mx-auto flex h-48 w-48 items-center justify-center rounded-full bg-gradient-to-br from-[#a2e8ef] via-[#00aebe] to-[#08789b] text-[#062139] sm:h-64 sm:w-64">
                    <svg class="h-24 w-24 sm:h-32 sm:w-32" viewBox="0 0 96 96" fill="none" aria-hidden="true">
                        <path d="M27 16h42l4 15-5 5v38a6 6 0 0 1-6 6H34a6 6 0 0 1-6-6V36l-5-5 4-15Z"
                            stroke="currentColor" stroke-width="5" stroke-linejoin="round" />
                        <path d="M27 37c7-5 13 5 21 0s14 5 21 0M28 52c7-5 13 5 21 0s14 5 21 0" stroke="currentColor"
                            stroke-width="5" stroke-linecap="round" />
                    </svg>
                </div>

                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#a2e8ef]">Community</p>
                    <h1 class="mt-2 text-4xl font-bold tracking-tight text-[#00c5d8] sm:text-5xl">
                        {{ $community['name'] }}
                    </h1>
                    <p class="mt-6 flex items-center gap-3 text-sm text-white/90">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/80 text-[#555]">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <circle cx="12" cy="7" r="4" />
                                <path d="M4 21a8 8 0 0 1 16 0H4Z" />
                            </svg>
                        </span>
                        Founded by AquaBuddy
                    </p>
                    <h2 class="mt-8 text-2xl font-bold">About this team</h2>
                    <p class="mt-3 max-w-xl leading-relaxed text-white/90">{{ $community['description'] }}</p>
                </div>

                <aside class="rounded-xl bg-white p-5 text-[#071d33] shadow-lg">
                    @if($joined)
                        <p class="rounded-md bg-[#00c5d8] px-3 py-2 text-sm font-semibold">
                            You support {{ $community['monthly_support'] }}
                        </p>
                        <p class="mt-5 text-center font-medium">Extra support</p>
                        <a href="{{ route('community.donate', ['id' => $community->id]) }}" class="mt-5 flex w-full items-center justify-center rounded-md bg-[#00c5d8] px-4 py-3
                                                            font-semibold hover:bg-[#55dce8]">
                            Support this team
                        </a>
                    @else
                        <p class="rounded-md bg-[#00c5d8] px-3 py-2 text-sm font-semibold">
                            Goal <span class="float-right">€{{ number_format($community['goal'], 0, ',', '.') }}</span>
                        </p>
                        <p class="mt-5 text-center font-medium">Join this community</p>
                        <form action="{{ route('community.join') }}" method="POST" class="mt-5">
                            @csrf
                            <input type="hidden" name="community_id" value="{{ $community->id }}">
                            <button type="submit"
                                class="w-full rounded-md bg-[#00c5d8] px-4 py-3 font-semibold hover:bg-[#55dce8] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#071d33]">
                                Join Team
                            </button>
                        </form>
                    @endif
                </aside>
            </div>
        </div>
    </section>

    <section class="-mt-10 px-6 sm:px-10">
        <div class="mx-auto max-w-5xl rounded-3xl bg-white p-6 shadow-lg sm:p-8">
            <h2 class="text-2xl font-bold text-[#202c35]">Goal</h2>
            <div class="mt-4 flex items-center gap-4">
                <div class="h-3 flex-1 overflow-hidden rounded-full bg-[#062139]" role="progressbar"
                    aria-label="{{ $community['name'] }} fundraising progress" aria-valuemin="0" aria-valuemax="100"
                    aria-valuenow="{{ (int) $progressPercentage }}">
                    <div class="h-full rounded-full bg-[#00c5d8]" style="width: {{ $progressPercentage }}%"></div>
                </div>
                <span
                    class="whitespace-nowrap text-sm text-[#202c35]">€{{ number_format($community['goal'], 0, ',', '.') }}</span>
            </div>
            <p class="mt-3 text-right text-sm text-[#4c4c4c]">
                €{{ number_format($community['raised'], 0, ',', '.') }} collected
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-5xl px-6 py-10 sm:px-10">
        <h2 class="text-2xl font-bold text-[#000]">Members</h2>
        <p class="mt-2 text-sm text-black">{{ $community['members'] + ($joined ? 1 : 0) }} people working toward this
            goal</p>
        <div class="mt-5 flex flex-wrap gap-3" aria-label="Community members">
            @for($member = 0; $member < min(12, $community['members']); $member++)
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[#e5e5e5] text-[#666]"
                    aria-hidden="true">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="12" cy="7" r="4" />
                        <path d="M4 21a8 8 0 0 1 16 0H4Z" />
                    </svg>
                </span>
            @endfor
            @if($joined)
                <span
                    class="flex h-11 w-11 items-center justify-center rounded-full border-2 border-[#00aebe] bg-[#e5e5e5] text-xs font-bold text-[#071d33]">You</span>
            @endif
        </div>
    </section>

    <section class="bg-[#f1f6f7] px-6 py-10 sm:px-10">
        <div class="mx-auto grid max-w-5xl items-center gap-8 md:grid-cols-2">
            <div>
                <h2 class="text-2xl font-bold text-[#202c35]">Team ocean</h2>
                <p class="mt-3 text-[#4c4c4c]">Donate to grow your ocean and celebrate the progress you make
                    together.</p>
                <a href="{{ route('ocean') }}"
                    class="mt-5 inline-flex rounded-md bg-[#00c5d8] px-5 py-3 font-semibold text-[#071d33] hover:bg-[#55dce8]">
                    Visit your ocean
                </a>
            </div>
            <img src="{{ asset('ocean-hero.png') }}" alt="A bright underwater world with sea turtles and colorful fish"
                class="w-full rounded-lg object-cover">
        </div>
    </section>
</x-app-layout>