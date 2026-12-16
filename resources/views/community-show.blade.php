<x-app-layout>
    @php
        $progressPercentage = $community->goal > 0
            ? min(max(($community->progress / $community->goal) * 100, 0), 100)
            : 0;
    @endphp
    @vite(['resources/js/community-show.js'])
    <section
        style="background-image: url('{{ asset('storage/' . $community->image) }}'); height: 100%; background-size: cover; background-position: center;"
        class=" px-6 pb-20 pt-10 text-white sm:px-10 sm:pb-24 sm:pt-14">
        <div class="mx-auto max-w-6xl ">
            <a href="{{ route('community') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-[#a2e8ef] hover:text-white bg-[#062139] p-2 rounded-md">
                <span aria-hidden="true">←</span> All communities
            </a>

            <div class="mt-8 grid items-center gap-8 md:grid-cols-[minmax(12rem,0.8fr)_1.2fr_18rem] md:gap-10">
                <div role="img" aria-label="{{ $community->name }} community badge"
                    class="relative mx-auto flex h-48 w-48 items-center justify-center overflow-hidden rounded-full border-8 border-[#a2e8ef] bg-gradient-to-br from-[#a2e8ef] via-[#00aebe] to-[#08789b] text-[#062139] shadow-xl sm:h-64 sm:w-64">
                    @if ($community->profile_image)
                        <img src="{{ asset('storage/' . $community->profile_image) }}" alt=""
                             class="absolute inset-0 h-full w-full object-cover">
                    @else
                        <svg class="h-24 w-24 sm:h-32 sm:w-32" viewBox="0 0 96 96" fill="none" aria-hidden="true">
                            <path d="M48 9 78 20v23c0 20-12 34-30 44C30 77 18 63 18 43V20L48 9Z" stroke="currentColor"
                                stroke-width="5" stroke-linejoin="round" />
                            <path d="M27 43c7-5 13 5 21 0s14 5 21 0M28 57c7-5 13 5 21 0s14 5 21 0" stroke="currentColor"
                                stroke-width="5" stroke-linecap="round" />
                            <path d="M48 9 78 20v23c0 20-12 34-30 44C30 77 18 63 18 43V20L48 9Z" stroke="currentColor"
                                stroke-width="5" stroke-linejoin="round" />
                            <path d="M27 43c7-5 13 5 21 0s14 5 21 0M28 57c7-5 13 5 21 0s14 5 21 0" stroke="currentColor"
                                stroke-width="5" stroke-linecap="round" />
                        </svg>
                    @endif
                </div>

                <div class="bg-[#062139] p-2 rounded-md max-w-fit">
                    <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#a2e8ef]">Community</p>
                    <h1 class="mt-2 text-4xl font-bold tracking-tight text-[#00c5d8] sm:text-5xl">
                        {{ $community->name }}
                    </h1>
                </div>

                <aside class="rounded-xl bg-white p-5 text-[#071d33] shadow-lg">
                    @if($joined)
                        <p class="rounded-md bg-[#00c5d8] px-3 py-2 text-center text-sm font-semibold">
                            You are a member
                        </p>
                        <a href="{{ route('community.donate', ['id' => $community->id]) }}"
                            class="mt-5 flex w-full items-center justify-center rounded-md bg-[#00c5d8] px-4 py-3 font-semibold hover:bg-[#55dce8]">
                            Support this team
                        </a>
                        <form action="{{ route('community.leave') }}" method="POST" class="mt-3">
                            @csrf
                            <input type="hidden" name="community_id" value="{{ $community->id }}">
                            <button type="submit"
                                class="w-full rounded-md border border-red-300 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">
                                Leave this community
                            </button>
                        </form>

                        <img src="{{ asset('ShareIcon.svg') }}" alt="Share" id="share-button"
                            data-user-id="{{ auth()->id() }}" class="max-h-10 mt-4 hover:cursor-pointer">
                    @else
                        <p class="rounded-md bg-[#00c5d8] px-3 py-2 text-sm font-semibold">
                            Plastic cleanup goal <span class="float-right">
                                {{ Number::abbreviate($community->goal * 640, 1) }} bottles
                            </span>
                        </p>
                        <p class="mt-2 text-center text-xs text-[#4c4c4c]">
                            Fundraising target: €{{ number_format($community->goal, 0, ',', '.') }}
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
            <h2 class="text-2xl font-bold text-[#202c35]">Plastic cleanup goal</h2>
            <p class="mt-2 text-3xl font-bold text-[#202c35]">
                {{ Number::abbreviate($community->goal * 640, 1) }} bottles
            </p>
            <p class="text-sm text-[#4c4c4c]">of plastic to clean up</p>
            <div class="mt-4 flex items-center gap-4">
                <div class="h-3 flex-1 overflow-hidden rounded-full bg-[#062139]" role="progressbar"
                    aria-label="{{ $community->name }} fundraising progress" aria-valuemin="0" aria-valuemax="100"
                    aria-valuenow="{{ (int) $progressPercentage }}">
                    <div class="h-full rounded-full bg-[#00c5d8]" style="width: {{ $progressPercentage }}%"></div>
                </div>
                <span class="whitespace-nowrap text-sm text-[#202c35]">
                    {{ Number::abbreviate($community->goal * 640, 1) }} bottles
                </span>
            </div>
            <p class="mt-3 text-right text-sm text-[#4c4c4c]">
                {{ Number::abbreviate($community->progress * 640, 1) }} bottles cleaned
            </p>
            <p class="text-right text-xs text-[#4c4c4c]">
                €{{ number_format($community->progress, 0, ',', '.') }} raised toward
                €{{ number_format($community->goal, 0, ',', '.') }} fundraising goal
            </p>
        </div>
    </section>
    <section class="mx-auto max-w-5xl px-6 pt-10 sm:px-10">
        <h2 class="text-2xl font-bold text-[#202c35] mb-0">Latest post</h2>
        @if (empty($lastPost))
            <p>There are no posts yet.</p>
        @else
            <x-post-card :post="$lastPost"></x-post-card>
        @endif
        <div class=" flex items-center text-center gap-2 mt-2 mb-5">
            @if(!empty($lastPost))
                <a class="" href="{{ route('community.posts', $community->id) }}">
                    <x-secondary-button class="px-2">view more
                    </x-secondary-button>
                </a>
            @endif
            @if (Auth::id() === $community->user_id)
                <a href="{{ route('community.posts.create', $community->id) }}">
                    <x-primary-button class="px-2">New
                        post
                    </x-primary-button>
                </a>
            @endif
        </div>

        <h2 class="text-2xl font-bold text-[#202c35]">About this community</h2>
        <p class="mt-3 leading-relaxed text-[#4c4c4c]">
            {{ $community->description ?: $community->name . ' brings people together to protect the ocean and make a difference.' }}
        </p>
        <details class="group mt-3">
            <summary
                class="inline-flex cursor-pointer list-none items-center gap-2 rounded font-semibold text-[#08789b] hover:text-[#062139] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#08789b]">
                <span class="group-open:hidden">More</span>
                <span class="hidden group-open:inline">Less</span>
                <svg class="h-4 w-4 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor"
                    aria-hidden="true"></svg>
                <svg class="h-4 w-4 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor"
                    aria-hidden="true">
                    <path fill-rule="evenodd"
                        d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z"
                        clip-rule="evenodd" />
                </svg>
            </summary>
            <div class="mt-3 max-w-3xl space-y-3 leading-relaxed text-[#4c4c4c]">
                <p>
                    {{ $community->name }} brings together people who care about the ocean and want to create lasting
                    change.
                    Each member contributes in their own way, and the community celebrates every step toward its shared
                    goal.
                </p>
                <p>
                    With continued support, the team can turn its shared commitment into meaningful action. Every
                    contribution
                    helps {{ $community->name }} move closer to its goal and inspires more people to take part.
                </p>
            </div>
        </details>
    </section>

    <section class="mx-auto max-w-5xl px-6 pt-10 sm:px-10">
        <h2 class="text-2xl font-bold text-[#202c35]">How funds will be used</h2>
        <p class="mt-3 leading-relaxed text-[#4c4c4c]">
            {{ $community->funding_purpose ?: 'This community has not provided these details yet.' }}
        </p>
    </section>

    <section class="mx-auto max-w-5xl px-6 py-10 sm:px-10">
        <h2 class="text-2xl font-bold text-[#000]">Members</h2>
        <p class="mt-2 text-sm text-black">{{ $community->users_count }} people working toward this goal</p>
        <div class="mt-5 flex flex-wrap gap-3" aria-label="Community members">
            @for($member = 0; $member < min(12, $community->users_count); $member++)
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[#e5e5e5] text-[#666]"
                    aria-hidden="true">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="12" cy="7" r="4" />
                        <path d="M4 21a8 8 0 0 1 16 0H4Z" />
                    </svg>
                </span>
            @endfor
        </div>
    </section>

    <section class="bg-[#f1f6f7] px-6 py-10 sm:px-10">
        <div class="mx-auto grid max-w-5xl items-center gap-8 md:grid-cols-2">
            <div>
                <h2 class="text-2xl font-bold text-[#202c35]">Team ocean</h2>
                <p class="mt-3 text-[#4c4c4c]">Donate to grow your ocean and celebrate the progress you make
                    together.</p>
            </div>
        </div>
        <div class="relative h-[800px] w-full mt-5 rounded-lg">
            @include('ocean')
        </div>
    </section>
    @if($referredBy && !$joined)
        <x-modal name="referred-modal" :show="true" class="bg-black text-white">
            <div class="bg-[#071D33] p-4 flex flex-col justify-between gap-4">
                <div class="w-full flex justify-between gap-4">
                    <div>
                        <h3 class="text-[#A8EAF0]">Referred by {{ $referredBy->name }}</h3>
                        <p class="text-[#A8EAF0]">Join this community to support {{ $referredBy->name }}'s efforts.</p>
                    </div>

                    <button type="button" x-data="" x-on:click="$dispatch('close-modal', 'referred-modal')"
                        class="text-[#A8EAF0] text-5xl">
                        X
                    </button>
                </div>

                <img src=" {{ asset('ocean-hero.png') }} " alt="">
            </div>


        </x-modal>
    @endif
</x-app-layout>