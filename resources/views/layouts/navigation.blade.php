<nav class="relative z-0 h-[84px] w-full bg-white">
    <div class="flex h-full items-center justify-between px-2">

        @unless(request()->routeIs('dashboard'))
            <button type="button" @click="open = !open"
                    class="relative z-50 inline-flex items-center justify-center
                                p-2 rounded-md text-black hover:bg-[#FFFFFF] focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                     stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                </svg>

            </button>
        @endunless

        <div class="flex h-full shrink-0 items-center">
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <x-application-logo class="h-[48px] w-[48px] object-contain"/>
                <span aria-hidden="true" class="text-2xl font-bold tracking-tight text-[#0b2238]">AquaBuddy</span>
            </a>

            <div class="ml-12 flex h-full items-center gap-12">
                <a href="{{ url('/#community') }}" class="text-2xl text-[#172b40] hover:text-[#089fbd]">Community</a>
                <a href="{{ url('/#contact') }}" class="text-2xl text-[#172b40] hover:text-[#089fbd]">Contact</a>
                <a href="{{ url('/#about') }}" class="text-2xl text-[#172b40] hover:text-[#089fbd]">About us</a>
            </div>
        </div>

        <div class="flex h-full shrink-0 items-center gap-10">
            <button type="button" aria-label="Search" class="text-black hover:text-[#089fbd]">
                <svg class="h-12 w-12" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 48 48"
                     stroke="currentColor" stroke-width="2.5">
                    <circle cx="21" cy="21" r="17"/>
                    <path stroke-linecap="round" d="m33.5 33.5 12 12"/>
                </svg>
            </button>

            @auth
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" aria-label="Account"
                                class="flex h-12 w-12 items-center justify-center rounded-full bg-[#e5e5e5] text-[#777] hover:bg-[#d8d8d8]">
                            <svg class="h-10 w-10" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40"
                                 fill="currentColor" aria-hidden="true">
                                <circle cx="20" cy="13" r="9"/>
                                <path d="M4 37a16 16 0 0 1 32 0H4Z"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                             onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>

                <button type="button" aria-label="Notifications" class="text-[#484848] hover:text-[#089fbd]">
                    <svg class="h-12 w-12" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" fill="currentColor"
                         aria-hidden="true">
                        <path
                            d="M24 3a5 5 0 0 0-5 5v1.1C12.7 11.3 9 16.4 9 23v10l-4 5v2h38v-2l-4-5V23c0-6.6-3.7-11.7-10-13.9V8a5 5 0 0 0-5-5Zm-6 39a6 6 0 0 0 12 0H18Z"/>
                    </svg>
                </button>
            @else
                <a href="{{ route('login') }}" class="text-xl font-medium text-[#172b40] hover:text-[#089fbd]">
                    {{ __('Log in') }}
                </a>
                <a href="{{ route('register') }}"
                   class="rounded-sm bg-[#062139] px-6 py-3 text-xl font-semibold text-[#a2e8ef] hover:bg-[#0b304d]">
                    {{ __('Register') }}
                </a>
            @endauth

            <a href="{{ url('/#donate') }}"
               class="flex items-center rounded-sm bg-[#062139] px-6 py-3 text-xl font-semibold text-[#a2e8ef] hover:bg-[#0b304d]">
                Donate Now
            </a>
        </div>
    </div>
</nav>
