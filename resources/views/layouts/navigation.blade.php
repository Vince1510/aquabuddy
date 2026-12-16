<nav x-data="{ mobileMenuOpen: false }" class="relative z-20 w-full bg-white print:hidden">
    <div class="mx-auto flex h-16 max-w-[1440px] items-center justify-between gap-4 px-4 sm:px-6">
        <div class="flex min-w-0 items-center gap-8">

            @if(request()->routeIs('profile.edit', 'profile.history', 'animals', 'overview', 'receipt'))
                <button type="button" @click="$dispatch('toggle-sidebar')"
                        class="relative z-50 inline-flex items-center justify-center
                                p-2 rounded-md text-black hover:bg-[#FFFFFF] focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                         stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                    </svg>

                </button>
            @endif

            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-1.5">
                <x-application-logo class="h-8 w-8 object-contain"/>
                <span class="text-base font-bold tracking-tight text-[#0b2238]">AquaBuddy</span>
            </a>

            <div class="hidden items-center gap-7 md:flex">
                <a href="{{ route('community') }}" class="text-sm text-[#172b40] hover:text-[#089fbd]">Community</a>
                <a href="{{ route('contact') }}" class="text-sm text-[#172b40] hover:text-[#089fbd]">Contact</a>
                <a href="{{ route('about') }}" class="text-sm text-[#172b40] hover:text-[#089fbd]">About us</a>
                @if(auth()->check() && auth()->user()->role !== 0)
                    <a href="{{ route('admin') }}" class="text-sm text-[#172b40] hover:text-[#089fbd]">Admin</a>
                @endif
            </div>
        </div>

        <div class="flex shrink-0 items-center gap-3 sm:gap-5">
            <button type="button" aria-label="Search" class="text-black hover:text-[#089fbd]">
                <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 28 28"
                     stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" d="m19 19 6 6"/>
                </svg>
            </button>

            @auth
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" aria-label="Account"
                                class="flex h-7 w-7 items-center justify-center rounded-full bg-[#e5e5e5] text-[#777] hover:bg-[#d8d8d8]">
                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40"
                                 fill="currentColor"
                                 aria-hidden="true">
                                <circle cx="20" cy="13" r="9"/>
                                <path d="M4 37a16 16 0 0 1 32 0H4Z"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('animals')">Profile</x-dropdown-link>
                        <x-dropdown-link :href="route('profile.edit')">Account</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                             onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            @else
                <a href="{{ route('login') }}" aria-label="Log in"
                   class="flex h-7 w-7 items-center justify-center rounded-full bg-[#e5e5e5]">
                    <img src="{{ asset('profile.svg') }}" alt="" class="h-6 w-6">
                </a>
            @endauth

            <button type="button" aria-label="Notifications" class="text-[#484848] hover:text-[#089fbd]">
                <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 28 28" fill="currentColor"
                     aria-hidden="true">
                    <path
                        d="M14 2a3 3 0 0 0-3 3v.7C7.2 7 5 10 5 14v6l-2 3v1h22v-1l-2-3v-6c0-4-2.2-7-6-8.3V5a3 3 0 0 0-3-3Zm-3.5 23a3.5 3.5 0 0 0 7 0h-7Z"/>
                </svg>
            </button>

            <a href="{{ route('donate') }}"
               class="hidden items-center rounded-sm bg-[#062139] px-5 py-2 text-sm font-bold text-[#a2e8ef] hover:bg-[#0b304d] sm:inline-flex">
                Donate Now
            </a>

            <button type="button" aria-label="Open menu" aria-controls="mobile-navigation"
                    x-bind:aria-expanded="mobileMenuOpen.toString()" x-on:click="mobileMenuOpen = !mobileMenuOpen"
                    class="inline-flex items-center justify-center rounded p-1 text-[#071d33] hover:bg-[#f1f6f7] md:hidden">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                     aria-hidden="true">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-navigation" x-show="mobileMenuOpen" x-transition
         class="absolute inset-x-0 top-full border-t border-slate-100 bg-white px-5 py-4 shadow-lg md:hidden">
        <div class="flex flex-col gap-4">
            <a href="{{ route('community') }}" class="text-sm text-[#172b40] hover:text-[#089fbd]">Community</a>
            <a href="{{ route('contact') }}" class="text-sm text-[#172b40] hover:text-[#089fbd]">Contact</a>
            <a href="{{ route('about') }}" class="text-sm text-[#172b40] hover:text-[#089fbd]">About us</a>
            <a href="{{ route('admin') }}" class="text-sm text-[#172b40] hover:text-[#089fbd]">Admin</a>
            <a href="{{ route('donate') }}" class="text-sm font-bold text-[#089fbd]">Donate Now</a>
        </div>
    </div>
</nav>

<!-- breadcrumb -->
@php
    $isHomePage = request()->is('/');
    $currentPage = match (request()->route()?->getName()) {
    'dashboard' => 'Dashboard',
    'profile.edit' => 'Profile',
    'community' => 'Community',
    'contact' => 'Contact',
    'about' => 'About us',
    'donate' => 'Donate',
    'login' => 'Log in',
    'register' => 'Register',
    'password.request', 'password.reset' => 'Reset password',
    'verification.notice', 'verification.verify' => 'Email verification',
    'password.confirm' => 'Confirm password',
    default => $isHomePage ? 'Home' : str(request()->segment(1) ?? 'Page')->headline(),
    };
@endphp


    <!-- alleen op homepage verdwijnt de breadcrumb -->
@unless ($isHomePage)
    <nav aria-label="Breadcrumb" class="border-t border-slate-100 bg-white px-2 py-2 print:hidden">
        <ol class="flex items-center gap-2 text-sm text-[#172b40]">
            <li>
                <a href="{{ url('/') }}"
                   class="rounded-sm hover:text-[#089fbd] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#089fbd]">
                    Home
                </a>
            </li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-medium">{{ $currentPage }}</li>
        </ol>
    </nav>
@endunless
