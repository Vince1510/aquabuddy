<x-app-layout>
    <main>
        <section class="bg-brand-navy p-12 flex items-center">
            <div class=" flex-1 flex flex-col w-1/2 gap-5">
                <form action="{{ route('donate.store') }}" method="POST"
                    class="flex flex-col gap-4 bg-brand-surface w-1/2 rounded-md p-6">
                    @csrf
                    <h1 class="text-5xl font-bold text-brand-navy">Donate</h1>
                    @if (!Auth::check())
                        <span>Make an account to access monthly donations</span>
                    @endif
                    <div class="flex">
                        <label class="flex items-center justify-center
                           w-1/2 h-20 rounded-l
                           border-gray-300 cursor-pointer
                           has-[:checked]:bg-brand-navy
                           has-[:checked]:text-white
                           has-[:checked]:border-brand-navy">
                            <input type="radio" id="oneTime" name="duration" value="oneTime" class="sr-only" checked>
                            One Time
                        </label>
                        @if (Auth::check())
                            <label for="monthly"
                                class="flex items-center justify-center
                                                                                                                                                                                                                                                   w-1/2 h-20 rounded-l
                                                                                                                                                                                                                                                   border-gray-300 cursor-pointer
                                                                                                                                                                                                                                                   has-[:checked]:bg-brand-navy
                                                                                                                                                                                                                                                   has-[:checked]:text-white
                                                                                                                                                                                                                                                   has-[:checked]:border-brand-navy">
                                <input type="radio" id="monthly" name="duration" value="monthly" class="sr-only">
                                Monthly
                            </label>
                        @else
                            <span
                                class=" w-1/2 h-20 bg-gray-300 flex items-center justify-center text-gray-500 select-none">Monthly</span>
                        @endif

                    </div>

                    <x-input type="number" name="amount" min="1" max="10000">Amount</x-input>
                    @error('amount')
                        {{ $message }}
                    @enderror

                    <input type="submit" class="cursor-pointer rounded-sm bg-brand-cyan px-4 py-2 font-semibold text-brand-navy hover:bg-brand-cyan-hover" value="Donate">
                    <input type="hidden" id="community" name="community" value="{{ $community->id ?? "" }}">
                </form>
                <div class="flex h-32 w-1/2 items-center justify-start gap-5 rounded-md bg-gray-300 p-5"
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
                    <div class="h-auto w-full rounded-md bg-white p-7">
                        <h2 class="font-extrabold text-black text-2xl">Plastic cleanup goal</h2>
                        <div class="mb-5 mt-2 flex flex-wrap items-end justify-between gap-3">
                            <div>
                                <p class="text-3xl font-bold text-brand-navy">
                                    {{ Number::abbreviate($community->goal * 640, 1) }} bottles
                                </p>
                                <p class="text-sm text-gray-600">of plastic to clean up</p>
                            </div>
                            <p class="text-right text-sm text-gray-500">
                                Fundraising target<br>
                                <span class="font-semibold text-brand-navy">€{{ $community->goal }}</span>
                            </p>
                        </div>
                        <div class="w-full flex justify-between px-2">
                            <span>Your contribution</span>
                            <span>Estimated impact so far: {{ Number::abbreviate($community->progress * 640, 1) }}
                                bottles</span>
                        </div>
                        <div class="w-full relative h-7 overflow-hidden bg-brand-ocean rounded-xl">
                            <div class="relative z-10 h-full w-progress rounded-xl bg-brand-cyan"
                                style="--progress-width: {{ $progressPercentage }}%;">
                            </div>
                            <div id="concept-progress"
                                aria-label="Your contribution compared with donations already received"
                                class="absolute top-0 z-20 h-full max-w-full rounded-xl bg-brand-cyan-light transition-all duration-200"
                                data-current-progress="{{ $community->progress }}" data-goal="{{ $community->goal }}"
                                style="left: {{ $progressPercentage }}%; width: 0%;">
                            </div>
                            <span id="contribution-percentage"
                                class="absolute top-1/2 z-50 -translate-x-1/2 -translate-y-1/2 font-bold text-white drop-shadow-md"
                                style="left: {{ $progressPercentage }}%; display: none;">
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

</x-app-layout>