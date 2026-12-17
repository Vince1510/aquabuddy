<x-app-layout>
    <main class="mx-auto flex min-h-screen w-full max-w-5xl flex-col gap-8 px-6 py-10">
        <h1 class="text-3xl font-bold text-brand-navy">Component showcase</h1>

        <section class="grid gap-8 rounded-md border border-gray-200 bg-white p-6 shadow-sm sm:grid-cols-2">
            <div class="flex flex-col gap-6">
                <h2 class="text-xl font-semibold text-gray-900">Actions and fields</h2>
                <x-primary-button>Primary action</x-primary-button>
                <x-secondary-button>Secondary action</x-secondary-button>
                <x-toggle-switch name="component-switch">On</x-toggle-switch>
                <x-input name="component-input">Input</x-input>
                <x-search name="search">Search</x-search>
            </div>

            <x-form action="">
                <h2 class="text-2xl font-bold text-brand-navy">Example form</h2>
                <div class="flex w-full gap-2">
                    <x-input name="firstName">First name</x-input>
                    <x-input name="lastName">Last name</x-input>
                </div>
                <x-input type="email" name="email">Email</x-input>
                <x-input type="password" name="password">Password</x-input>
                <x-primary-button type="submit">Sign in</x-primary-button>
            </x-form>
        </section>

        <x-team-card />
    </main>
</x-app-layout>