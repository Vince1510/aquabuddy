<x-app-layout>
    <main class="min-h-screen bg-white px-4 py-10">
        <div class="mx-auto grid w-full max-w-6xl grid-cols-1 gap-7 lg:grid-cols-2">
            <section class="w-full rounded-md border-2 border-gray-300 bg-gray-200 p-8 lg:col-span-2">
                <h2 class="text-2xl font-extrabold text-brand-navy">
                    Your donations
                </h2>
                <p class="mt-1 text-sm text-gray-700 mb-5">View your donation history and print receipts</p>
                <div class=" w-36">
                    <a href="{{ route('profile.history') }}">
                        <x-primary-button>View</x-primary-button>
                    </a>
                </div>
            </section>
            <section class="flex w-full flex-col rounded-md border-2 border-gray-300 bg-gray-200 p-8">
                @include('profile.partials.update-profile-information-form')
            </section>

            <section class="flex w-full flex-col rounded-md border-2 border-gray-300 bg-gray-200 p-8">
                @include('profile.partials.update-password-form')
            </section>

            <section class="w-full rounded-md border-2 border-gray-300 bg-gray-200 p-8 lg:col-span-2">
                @include('profile.partials.delete-user-form')
            </section>

        </div>
    </main>
</x-app-layout>