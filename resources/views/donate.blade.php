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
                        <h2 class=" font-extrabold text-black text-2xl mb-2">Goal</h2>
                        <div class=" w-full flex justify-between px-2">
                            <span>€{{ $community->progress }}</span>
                            <span>€{{ $community->goal }}</span>
                        </div>
                        <div class="w-full relative h-7 bg-[rgb(6,33,57)] rounded-xl">
                            <div class="relative z-10 h-full w-[var(--progress-width)] rounded-xl bg-cyan-400"
                                style="--progress-width: {{ $progressPercentage }}%;">
                            </div>
                            <div class="z-0 absolute top-0 left-0 h-full w-[var(--concept-progress-width)] max-w-full transition-width duration-100 rounded-xl bg-cyan-200"
                                id="concept-progress" data-current-progress="{{ $progressPercentage }}"
                                data-goal="{{ $community->goal }}"
                                style="--concept-progress-width: {{ $progressPercentage }}%;">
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
<script>

    // Variables

    const impactField = document.querySelector('#impact');
    const amountInput = document.querySelector('#amount');
    const bottlesText = document.querySelector('#bottles');
    const weightText = document.querySelector('#weight');
    const conceptProgress = document.querySelector('#concept-progress');

    // Eventlistener

    amountInput.addEventListener('input', () => {
        let amount = Number(amountInput.value);
        if (amountInput.value > 25000) amountInput.value = 10000;
        if (amountInput.value < 0) amountInput.value = 0;

        if (conceptProgress) {
            const currentProgress = Number(conceptProgress.dataset.currentProgress);
            const goal = Number(conceptProgress.dataset.goal);
            const enteredAmount = amountInput.value.trim() === '' ? 0 : Number(amountInput.value);
            const projectedProgress = Number.isFinite(enteredAmount) && goal > 0
                ? Math.min(currentProgress + (enteredAmount / goal) * 100, 100)
                : currentProgress;

            conceptProgress.style.setProperty(
                '--concept-progress-width',
                `${Math.max(0, projectedProgress)}%`,
            );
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