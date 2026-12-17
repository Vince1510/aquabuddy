<nav x-data="{ mobileMenuOpen: false }" class="relative z-20 w-full bg-white print:hidden">
    <div class="mx-auto flex h-16 max-w-site items-center justify-between gap-4 px-4 sm:px-6">
        <div class="flex min-w-0 items-center gap-8">
            @auth
                <button type="button" @click="$dispatch('toggle-sidebar')"
                        class="relative z-50 flex items-center justify-center h-7 w-7 rounded-full bg-gray-200
                                 text-gray-600 hover:bg-gray-300">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40"
                         fill="currentColor"
                         aria-hidden="true">
                        <circle cx="20" cy="13" r="9"/>
                        <path d="M4 37a16 16 0 0 1 32 0H4Z"/>
                    </svg>
                </button>
            @else
                <a href="{{route('login')}}">
                    <button type="button"
                            class="relative z-50 flex items-center justify-center h-7 w-7 rounded-full bg-gray-200
                                 text-gray-600 hover:bg-gray-300">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40"
                             fill="currentColor"
                             aria-hidden="true">
                            <circle cx="20" cy="13" r="9"/>
                            <path d="M4 37a16 16 0 0 1 32 0H4Z"/>
                        </svg>
                    </button>
                </a>
            @endauth
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-1.5">
                <x-application-logo class="h-8 w-8 object-contain"/>
                <span class="text-base font-bold tracking-tight text-brand-navy">AquaBuddy</span>
            </a>

            <div class="hidden items-center gap-3 md:flex lg:gap-7">
                <a href="{{ route('community') }}" class="text-sm text-brand-ink hover:text-brand-cyan-dark">Community</a>
                @if(auth()->check() && auth()->user()->role !== 0)
                    <a href="{{ route('admin') }}" class="text-sm text-brand-ink hover:text-brand-cyan-dark">Admin</a>
                @endif
            </div>
        </div>

        <div class="flex shrink-0 items-center gap-3 sm:gap-5">
            <button type="button" aria-label="Search" class="text-black hover:text-brand-cyan-dark">
                <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 28 28"
                     stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" d="m19 19 6 6"/>
                </svg>
            </button>

            <a href="{{ route('notifications.index') }}" aria-label="Notifications"
               class="relative text-gray-700 hover:text-brand-cyan-dark">
                <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 28 28" fill="currentColor"
                     aria-hidden="true">
                    <path
                        d="M14 2a3 3 0 0 0-3 3v.7C7.2 7 5 10 5 14v6l-2 3v1h22v-1l-2-3v-6c0-4-2.2-7-6-8.3V5a3 3 0 0 0-3-3Zm-3.5 23a3.5 3.5 0 0 0 7 0h-7Z"/>
                </svg>
                @if ($unreadNotificationsCount > 0)
                    <span aria-hidden="true"
                          class="absolute -right-2 -top-1 inline-flex min-h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-xs font-bold text-white">
                        {{ $unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount }}
                    </span>
                    <span class="sr-only">{{ $unreadNotificationsCount }} unread notifications</span>
                @endif
            </a>

            <a href="{{ route('donate') }}"
               class="hidden items-center rounded-sm bg-brand-ocean px-5 py-2 text-sm font-bold text-brand-cyan-light hover:bg-brand-ocean-hover sm:inline-flex">
                Donate Now
            </a>

            <button type="button" aria-label="Open menu" aria-controls="mobile-navigation"
                    x-bind:aria-expanded="mobileMenuOpen.toString()" x-on:click="mobileMenuOpen = !mobileMenuOpen"
                    class="inline-flex items-center justify-center rounded p-1 text-brand-navy hover:bg-brand-surface md:hidden">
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
            <a href="{{ route('community') }}" class="text-sm text-brand-ink hover:text-brand-cyan-dark">Community</a>
            <a href="{{ route('admin') }}" class="text-sm text-brand-ink hover:text-brand-cyan-dark">Admin</a>
            <a href="{{ route('donate') }}" class="text-sm font-bold text-brand-cyan-dark">Donate Now</a>
        </div>
    </div>
</nav>

<!-- breadcrumb -->
@php
    $isHomePage = request()->is('/');
    $currentPage = match (request()->route()?->getName()) {
        'dashboard' => 'Dashboard',
        'profile.edit' => 'Profile',
        'profile.history' => 'Donation history',
        'profile.subscription' => 'Subscription overview',
        'overview' => 'Donation overview',
        'profile' => 'Animals',
        'admin' => 'Admin',
        'community' => 'Community',
        'community.create' => 'Create community',
        'community.search' => 'Search communities',
        'community.show' => 'Community details',
        'community.referred' => 'Community referral',
        'community.donate' => 'Donate to community',
        'community.ocean' => 'Community ocean',
        'community.posts' => 'Community posts',
        'community.posts.create' => 'Create post',
        'community.posts.show' => 'Community post',
        'donate' => 'Donate',
        'donate.success' => 'Donation successful',
        'ocean' => 'Ocean',
        'receipt' => 'Receipt',
        'about' => 'About us',
        'contact' => 'Contact',
        'components' => 'Components',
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
        <ol class="flex items-center gap-2 text-sm text-brand-ink">
            <li>
                <a href="{{ url('/') }}"
                   class="rounded-sm hover:text-brand-cyan-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-cyan-dark">
                    Home
                </a>
            </li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-medium">{{ $currentPage }}</li>
        </ol>
    </nav>
@endunless

@auth
    @include('layouts.sidebar')
@endauth
