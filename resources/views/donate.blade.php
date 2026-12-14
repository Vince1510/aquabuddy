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
            <div class=" flex-1 flex flex-col w-1/2 gap-5">
                <form action="{{ route('donate.store') }}" method="POST"
                    class="flex flex-col gap-4 bg-[#f3f7f8] w-1/2 rounded-md p-6">
                    @csrf
                    <h1 class="text-5xl font-bold text-[#071D33]">Donate</h1>
                    @if (!Auth::check())
                        <span>Make an account to access monthly donations</span>
                    @endif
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
                        @if (Auth::check())
                            <label for="monthly"
                                class="flex items-center justify-center
                                                                                                                                                                                                                                                   w-1/2 h-20 rounded-l
                                                                                                                                                                                                                                                   border-gray-300 cursor-pointer
                                                                                                                                                                                                                                                   has-[:checked]:bg-[#071D33]
                                                                                                                                                                                                                                                   has-[:checked]:text-white
                                                                                                                                                                                                                                                   has-[:checked]:border-[#071D33]">
                                <input type="radio" id="monthly" name="duration" value="monthly" class="sr-only">
                                Monthly
                            </label>
                        @else
                            <span
                                class=" w-1/2 h-20 bg-gray-300 flex items-center justify-center text-gray-500 select-none">Monthly</span>
                        @endif

                    </div>

                    <input type="number" min="1" max="10000" name="amount" id="amount" placeholder="Amount">
                    @error('amount')
                        {{ $message }}
                    @enderror

                    <input type="submit" class="bg-[#01CBE1] text-white py-2 px-4 rounded" value="Donate">
                    <input type="hidden" id="community" name="community" value="{{ $community->id ?? "" }}">
                </form>
                <div class=" h-32 w-1/2 bg-gray-300 rounded-lg p-5 flex items-center justify-start gap-5"
                    style="display:none" id="impact">
                    <img class=" h-full" src="{{ asset('Bottle.svg') }}" alt="bottles" draggable="false">
                    <ul>
                        <li id="bottles"></li>
                        <li id="weight"></li>
                    </ul>
                </div>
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
                                            <img src="{{ asset('profile.svg') }}" alt="{{ $user->name }}" draggable="false">
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                    <div class="w-full h-auto p-7 bg-white rounded-3xl">
                        <h2 class="font-extrabold text-black text-2xl">Plastic cleanup goal</h2>
                        <div class="mb-5 mt-2 flex flex-wrap items-end justify-between gap-3">
                            <div>
                                <p class="text-3xl font-bold text-[#071D33]">
                                    {{ Number::abbreviate($community->goal * 640, 1) }} bottles
                                </p>
                                <p class="text-sm text-gray-600">of plastic to clean up</p>
                            </div>
                            <p class="text-right text-sm text-gray-500">
                                Fundraising target<br>
                                <span class="font-semibold text-[#071D33]">€{{ $community->goal }}</span>
                            </p>
                        </div>
                        <div class="w-full flex justify-between px-2">
                            <span>Your contribution</span>
                            <span>Estimated impact so far: {{ Number::abbreviate($community->progress * 640, 1) }}
                                bottles</span>
                        </div>
                        <div class="w-full relative h-7 overflow-hidden bg-[rgb(6,33,57)] rounded-xl">
                            <div class="relative z-10 h-full w-[var(--progress-width)] rounded-xl bg-cyan-400"
                                style="--progress-width: {{ $progressPercentage }}%;">
                            </div>
                            <div id="concept-progress"
                                aria-label="Your contribution compared with donations already received"
                                class="absolute top-0 z-20 h-full max-w-full rounded-xl bg-cyan-200 transition-all duration-100"
                                data-current-progress="{{ $community->progress }}" data-goal="{{ $community->goal }}"
                                style="left: {{ $progressPercentage }}%; width: 0%;">
                            </div>
                            <span id="contribution-percentage"
                                class="absolute top-1/2 z-50 -translate-x-1/2 -translate-y-1/2 font-bold text-white"
                                style="left: {{ $progressPercentage }}%; display: none; -webkit-text-stroke: 2px black; paint-order: stroke fill;">
                                0%
                            </span>
                        </div>
                        <p class="mt-2 text-right text-sm text-gray-600">
                            €{{ $community->progress }} of €{{ $community->goal }} fundraising goal
                        </p>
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
<script>

    // Variables

    const impactField = document.querySelector('#impact');
    const amountInput = document.querySelector('#amount');
    const bottlesText = document.querySelector('#bottles');
    const weightText = document.querySelector('#weight');
    const conceptProgress = document.querySelector('#concept-progress');
    const contributionPercentage = document.querySelector('#contribution-percentage');

    // Eventlistener

    amountInput.addEventListener('input', () => {
        let amount = Number(amountInput.value);
        if (amountInput.value > 10000) amountInput.value = 10000;
        if (amountInput.value < 0) amountInput.value = 0;
        amount = Number(amountInput.value);

        if (conceptProgress) {
            const currentProgress = Number(conceptProgress.dataset.currentProgress);
            const goal = Number(conceptProgress.dataset.goal);
            const enteredAmount = amountInput.value.trim() === '' ? 0 : Number(amountInput.value);
            const currentProgressPercentage = Number.isFinite(currentProgress) && goal > 0
                ? Math.min(Math.max((currentProgress / goal) * 100, 0), 100)
                : 0;
            const contributionPercentageValue = Number.isFinite(enteredAmount) && goal > 0
                ? Math.max((enteredAmount / goal) * 100, 0)
                : 0;
            const contributionBarWidth = Math.min(
                contributionPercentageValue,
                100 - currentProgressPercentage,
            );

            conceptProgress.style.left = `${currentProgressPercentage}%`;
            conceptProgress.style.width = `${contributionBarWidth}%`;
            contributionPercentage.style.left = `${currentProgressPercentage + (contributionBarWidth / 2)}%`;
            contributionPercentage.textContent = `${contributionPercentageValue.toFixed(1)}%`;
            contributionPercentage.style.display = enteredAmount > 0 ? '' : 'none';
        }

        if (amountInput.value.trim() === '' || !Number.isFinite(amount)) {
            impactField.style.display = 'none'
            bottlesText.textContent = '';
            weightText.textContent = '';
            return;
        }
        impactField.style.display = '';

        const bottleCount = amount * 640;
        const abbreviatedBottleCount = new Intl.NumberFormat('en-US', {
            notation: 'compact',
            maximumFractionDigits: 1,
        }).format(bottleCount);


        const plasticWeightKg = new Intl.NumberFormat('en-US', {
            notation: 'compact',
            maximumFractionDigits: 1,
        }).format(bottleCount * 0.02);

        bottlesText.textContent = `This helps us clean up ${abbreviatedBottleCount} bottles`;
        weightText.textContent = `That's ${plasticWeightKg} kilograms of plastic!`;
    });
</script>

</html>