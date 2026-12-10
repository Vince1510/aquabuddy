{{--<!DOCTYPE html>--}}
{{--<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">--}}
{{--<head>--}}
{{--    <meta charset="utf-8">--}}
{{--    <meta name="viewport" content="width=device-width, initial-scale=1">--}}
{{--    <meta name="csrf-token" content="{{ csrf_token() }}">--}}

{{--    <title>{{ config('app.name', 'Laravel') }}</title>--}}

{{--    <!-- Fonts -->--}}
{{--    <link rel="preconnect" href="https://fonts.bunny.net">--}}
{{--    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>--}}

{{--    <!-- Scripts -->--}}
{{--    @vite(['resources/css/app.css', 'resources/js/app.js'])--}}
{{--</head>--}}
{{--<body class="font-sans antialiased">--}}

{{--<div x-data="{ open: true }" class="relative min-h-screen md:flex">--}}
<!--sidebar--->
{{--<aside :class="{ '-translate-x-full md:w-0': !open}"--}}
{{--       class="z-10 bg-[#A8EAF0] text-[#202B34] w-64 px-2 py-4 fixed inset-y-0 left-0 md:relative transform--}}
{{--        overflow-y-auto transition-all ease-in-out duration-200 shadow-lg">--}}
<aside
    x-data="{ open: false }"
    x-on:toggle-sidebar.window="open = !open"
    :class="{ '-translate-x-full': !open }"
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
        {{--            <x-side-nav-link href="{{ route('account') }}" :active="request()->routeIs('account')">--}}
        {{--                Account--}}
        {{--            </x-side-nav-link>--}}
        <x-side-nav-link href="{{ route('profile.history') }}" :active="request()->routeIs('profile.history')">
            Donation history
        </x-side-nav-link>
        <x-side-nav-link href="{{ route('profile.edit') }}" :active="request()->routeIs('profile.edit')">
            Edit profile
        </x-side-nav-link>


    </nav>
</aside>
<!--main content--->
<main>
    <nav>
        <div class="mx-auto px-2 sm:px-6 lg:px-8">
            <div class="relative flex items-center justify-between md:justify-end h-16">
                <div class="absolute inset-y-0 left-0 flex items-center">
                    {{--                        <button type="button" @click="open = !open" @click.away="open = false"--}}
                    {{--                                class="inline-flex items-center justify-center--}}
                    {{--                                p-2 rounded-md text-black hover:bg-[#FFFFFF] focus:outline-none">--}}
                    {{--                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"--}}
                    {{--                                 stroke="currentColor" class="size-6">--}}
                    {{--                                <path stroke-linecap="round" stroke-linejoin="round"--}}
                    {{--                                      d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>--}}
                    {{--                            </svg>--}}

                    {{--                        </button>--}}
                </div>
            </div>
        </div>
    </nav>

</main>
{{--</div>--}}

{{--</body>--}}
{{--</html>--}}

