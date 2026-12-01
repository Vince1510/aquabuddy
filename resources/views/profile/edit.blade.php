<x-app-layout>
    <main class="min-h-screen bg-white px-4 py-10">
        <div class="mx-auto grid w-full max-w-6xl grid-cols-1 gap-7 lg:grid-cols-2">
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
