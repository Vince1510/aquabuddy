<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Donate</title>
</head>

<body>
    @include('layouts.navigation')

    <main>
        <section class="bg-[#071D33] p-12 flex items-center">
            <div class=" flex-1">
                <form action="{{ route('donate.store') }}" method="POST"
                    class="flex flex-col gap-4 bg-[#f3f7f8] w-1/2 rounded-md p-6">
                    @csrf
                    <h1 class="text-5xl font-bold text-[#071D33]">Donate</h1>
                    <div class="flex">
                        <label class="flex items-center justify-center
                           w-1/2 h-20 rounded-l
                           border-gray-300 cursor-pointer
                           has-[:checked]:bg-[#071D33]
                           has-[:checked]:text-white
                           has-[:checked]:border-[#071D33]">
                            <input type="radio" id="oneTime" name="duration" value="oneTime" class="sr-only" checked>
                            One Time
                        </label>
                        <label for="monthly" class="flex items-center justify-center
                           w-1/2 h-20 rounded-l
                           border-gray-300 cursor-pointer
                           has-[:checked]:bg-[#071D33]
                           has-[:checked]:text-white
                           has-[:checked]:border-[#071D33]">
                            <input type="radio" id="monthly" name="duration" value="monthly" class="sr-only">
                            Monthly
                        </label>
                    </div>

                    <input type="text" name="amount" placeholder="Amount">
                    @error('amount')
                        {{ $message }}
                    @enderror

                    <input type="submit" class="bg-[#01CBE1] text-white py-2 px-4 rounded" value="Donate">
                </form>
            </div>
            @if (isset($community))
                <div class=" overflow-hidden flex-1 flex flex-col gap-5">
                    <h1 class=" text-5xl text-white font-extrabold">{{ $community->name }}</h1>
                    <p class=" text-lg text-white">{{ $community->description }}</p>
                    <div class="mb-2">
                        <button x-data="" type="button" x-on:click="$dispatch('open-modal', 'members-modal')"
                            class=" font-bold text-xl text-white underline hover:text-gray-300">
                            Members
                        </button>
                        <div class="flex overflow-scroll gap-5">
                            @if (!count($community->users))
                                <p class=" text-white font-thin">This community has no members yet.</p>
                            @else

                                @foreach ($community->users as $user)
                                    <div class=" flex flex-col items-center gap-1 mt-2">
                                        <div
                                            class=" flex justify-center items-center w-14 h-14 aspect-square bg-white rounded-full">
                                            <img src="{{ asset('profile.svg') }}" alt="{{ $user->name }}">
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                    <div class="w-full h-auto p-7 bg-white rounded-3xl">
                        <h2 class=" font-extrabold text-black text-2xl mb-2">Goal</h2>
                        <div class=" w-full flex justify-between px-2">
                            <span>€{{ $community->progress }}</span>
                            <span>€{{ $community->goal }}</span>
                        </div>
                        <div class="w-full relative h-7 bg-[rgb(6,33,57)] rounded-xl">
                            <div class="h-full w-[var(--progress-width)] rounded-xl bg-cyan-400"
                                style="--progress-width: {{ $progressPercentage }}%;">
                            </div>
                            <span
                                class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 z-50 font-bold text-white">{{ Number::abbreviate($progressPercentage, 1) }}%</span>
                        </div>
                    </div>
                    <x-modal name="members-modal">
                        <div class=" w-full h-full flex flex-col items-center gap-5 p-10">
                            <h1 class=" text-2xl font-bold">Current members</h1>
                            <ul class=" h-96 overflow-auto">
                                @foreach ($community->users as $user)
                                    <li class="list-disc">{{ $user->name }}</li>

                                @endforeach
                            </ul>
                        </div>
                    </x-modal>

            @endif
        </section>
        </div>
    </main>
</body>

</html>