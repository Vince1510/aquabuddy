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

    <section class="bg-white px-6 py-8 sm:px-10 sm:py-10">
        <div class="mx-auto grid max-w-6xl gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($communities as $community)
            @php
                $progressPercentage = min(($community['raised'] / $community['goal']) * 100, 100);
                $isJoined = in_array($community['slug'], $joinedCommunities, true);
            @endphp
            <article class="flex min-h-[25rem] flex-col rounded-3xl bg-[#202c35] p-7 text-white shadow-sm sm:p-8">
                <a href="{{ route('community.show', $community['slug']) }}" class="rounded-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#00c5d8]">
                    <h2 class="text-3xl font-bold tracking-tight">{{ $community['name'] }}</h2>
                </a>
                <p class="mt-3 flex items-center gap-2 text-[#a2e8ef]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <circle cx="12" cy="7" r="4" />
                        <path d="M4 21a8 8 0 0 1 16 0H4Z" />
                    </svg>
                    <span>{{ $community['members'] + ($isJoined ? 1 : 0) }} members</span>
                </p>

                <div class="mt-8">
                    <div class="mb-2 flex items-center justify-between gap-2 text-sm font-semibold text-[#a2e8ef]">
                        <span>Goal: €{{ number_format($community['goal'], 0, ',', '.') }}</span>
                        <span>{{ number_format($progressPercentage, 0) }}%</span>
                    </div>
                    <div class="h-3 overflow-hidden rounded-full bg-[#062139]" role="progressbar"
                        aria-label="{{ $community['name'] }} goal progress" aria-valuemin="0" aria-valuemax="100"
                        aria-valuenow="{{ (int) $progressPercentage }}">
                        <div class="h-full rounded-full bg-[#a2e8ef]" style="width: {{ $progressPercentage }}%"></div>
                    </div>
                </div>

                <div class="mt-auto pt-8">
                    @if($isJoined)
                        <a href="{{ route('community.show', $community['slug']) }}"
                            class="flex w-full items-center justify-center rounded-md bg-[#00c5d8] px-5 py-3 font-bold text-[#071d33] hover:bg-[#55dce8]">
                            View your team
                        </a>
                    @else
                        <form action="{{ route('community.demo-join', $community['slug']) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full rounded-md bg-[#00c5d8] px-5 py-3 font-bold text-[#071d33] hover:bg-[#55dce8] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                Join Team
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('community.show', $community['slug']) }}"
                        class="mt-4 flex justify-end font-semibold text-[#00c5d8] hover:text-[#a2e8ef]">
                        View more <span class="ml-2" aria-hidden="true">❯</span>
                    </a>
                </div>
            </article>
        @endforeach
        </div>
    </section>
</x-app-layout>
