<aside
    x-cloak
    x-data="{ open: false }"
    x-on:toggle-sidebar.window="open = !open"
    {{--    :class="{ '-translate-x-full': !open }"--}}
    :style="{ transform: open ? 'translateX(0)' : 'translateX(-100%)' }"
    style="transform: translateX(-100%)"
    class="fixed inset-y-0 left-0 z-50 w-64 overflow-y-auto bg-[#A8EAF0] px-2 py-4 text-[#202B34] shadow-lg transform transition-transform duration-200">
    <div class="flex items-center justify-between px-2 ">
        <div class=" flex items-center space-x-2">
            <a href="">
                <x-application-logo class="h-[48px] w-[48px] object-contain"/>
            </a>
            <span class="text-2xl font-extrabold">AquaBuddy</span>
        </div>
        <button type="button" @click="open = false" class=" inline-flex p-2 justify-center items-center rounded-md text-[#] hover:bg-[#01CBE1]
            focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                 stroke="currentColor" class="block size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
            </svg>

        </button>
    </div>
    <nav>
        <x-side-nav-link href="{{ route('animals') }}" :active="request()->routeIs('animals')">
            Profile
        </x-side-nav-link>
        <x-side-nav-link href="{{ route('profile.subscription') }}"
                         :active="request()->routeIs('profile.subscription')">
            Subscription overview
        </x-side-nav-link>
        <x-side-nav-link href="{{ route('profile.history') }}" :active="request()->routeIs('profile.history')">
            Donation history
        </x-side-nav-link>
        <x-side-nav-link href="{{ route('profile.edit') }}" :active="request()->routeIs('profile.edit')">
            Edit profile
        </x-side-nav-link>
        <x-side-nav-link>
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Log out</button>
                </form>
            @endauth
        </x-side-nav-link>
    </nav>
</aside>
