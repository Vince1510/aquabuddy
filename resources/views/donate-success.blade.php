<x-app-layout>
    <div class="mx-auto max-w-xl px-6 py-16 text-center">
        <h1 class="text-3xl font-bold text-[#0f2f3a]">Thank you for your donation!</h1>

        @if ($amount !== null)
            <p class="mt-4 text-lg text-gray-700">
                Your donation of <strong>€{{ number_format((float) $amount, 2) }}</strong> was successful.
            </p>
        @endif
    </div>
</x-app-layout>