<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Support ocean conservation, grow your ocean, and find your people with AquaBuddy.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'AquaBuddy') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-brand-navy antialiased">
    @include('layouts.navigation')

    <main>
        <section class="bg-white">
            <div
                class="mx-auto grid max-w-6xl gap-8 px-6 py-12 md:grid-cols-2 md:items-center md:gap-16 md:px-10 md:py-14">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-brand-navy">Our mission</p>
                    <h2 class="mt-4 max-w-lg text-3xl font-bold leading-[1.08] tracking-tight sm:text-4xl">
                        The ocean connects us.<br class="hidden sm:block"> Let’s care for it together.
                    </h2>
                </div>
                <div>
                    <h3 class="text-lg font-semibold">Big change starts with people who care.</h3>
                    <p class="mt-3 text-base leading-relaxed text-gray-700">
                        AquaBuddy brings ocean lovers together to support a healthier home for marine life. Donate, find
                        your team and follow your shared journey—one meaningful action at a time.
                    </p>
                    <a href="{{ route('about') }}"
                        class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-brand-navy hover:text-brand-cyan">
                        Get to know AquaBuddy <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </section>

        <section class="bg-brand-navy text-white">
            <div
                class="mx-auto grid max-w-6xl gap-10 px-6 py-12 md:grid-cols-2 md:items-center md:gap-16 md:px-10 md:py-16">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-brand-cyan-light">Small actions. A sea of
                        difference.</p>
                    <h1 class="mt-5 max-w-lg text-4xl font-bold leading-[1.05] tracking-tight sm:text-5xl lg:text-6xl">
                        A better ocean.<br>A buddy at<br class="hidden sm:block"> your side.
                    </h1>
                    <p class="mt-5 max-w-xl text-base leading-relaxed text-white/90">
                        Protect marine life, connect with a community and watch your own ocean come to life. Make a
                        difference with AquaBuddy.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-4">
                        <a href="{{ route('donate') }}"
                            class="inline-flex min-w-40 items-center justify-center rounded-sm bg-brand-cyan px-6 py-3 text-sm font-bold text-brand-navy transition hover:bg-brand-cyan-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                            Donate now
                        </a>
                        <a href="{{ route('community') }}"
                            class="inline-flex items-center gap-2 text-sm font-bold text-brand-cyan-light hover:text-white">
                            Explore the community <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>

                <div>
                    <img src="{{ asset('ocean-hero.png') }}"
                        alt="Sea turtles, colorful fish and coral in a bright underwater world"
                        class="aspect-[1.83] w-full rounded-md object-cover">
                    <p class="mt-5 text-xs font-bold uppercase tracking-wide text-brand-cyan-light">Your support. Their ocean.
                    </p>
                    <p class="mt-3 text-lg font-semibold">Turn a little kindness into a world of life.</p>
                </div>
            </div>
        </section>

        <section class="bg-brand-surface">
            <div class="mx-auto max-w-6xl px-6 py-14 md:px-10 md:py-16">
                <p class="text-xs font-bold uppercase tracking-wide">Your AquaBuddy journey</p>
                <h2 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">A little support. A growing world.</h2>

                <div class="mt-8 grid gap-4 md:grid-cols-3">
                    <a href="{{ route('donate') }}"
                        class="group min-h-40 bg-white p-6 hover:shadow-md">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3.75S6.75 9.6 6.75 14.25a5.25 5.25 0 1 0 10.5 0C17.25 9.6 12 3.75 12 3.75Z" />
                        </svg>
                        <h3 class="mt-4 text-xl font-bold">Choose to make a difference</h3>
                        <p class="mt-3 text-sm leading-relaxed text-gray-700">Support ocean conservation with a
                            donation that feels right for you.</p>
                    </a>
                    <a href="{{ route('ocean') }}"
                        class="group min-h-40 bg-white p-6 hover:shadow-md">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 8c2.25 0 2.25 2 4.5 2S9.75 8 12 8s2.25 2 4.5 2S18.75 8 21 8M3 13c2.25 0 2.25 2 4.5 2S9.75 13 12 13s2.25 2 4.5 2 2.25-2 4.5-2" />
                        </svg>
                        <h3 class="mt-4 text-xl font-bold">Bring your ocean to life</h3>
                        <p class="mt-3 text-sm leading-relaxed text-gray-700">Grow your personal ocean as you
                            continue your AquaBuddy journey.</p>
                    </a>
                    <a href="{{ route('community') }}"
                        class="group min-h-40 bg-white p-6 hover:shadow-md">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m-6-6 6 6-6 6" />
                        </svg>
                        <h3 class="mt-4 text-xl font-bold">Find your ocean people</h3>
                        <p class="mt-3 text-sm leading-relaxed text-gray-700">Join a team, work towards a shared goal
                            and celebrate progress together.</p>
                    </a>
                </div>
            </div>
        </section>

        <section class="bg-white">
            <div
                class="mx-auto grid max-w-6xl gap-8 px-6 py-14 md:grid-cols-2 md:items-center md:gap-16 md:px-10 md:py-16">
                <div class="bg-brand-surface px-8 py-8 text-center">
                    <img src="{{ asset('animals/orca.png') }}" alt="A colorful blue and red betta fish"
                        class="mx-auto h-40 w-full object-contain sm:h-48">
                    <p class="mt-4 font-semibold">A little world worth coming back to.</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide">Meet your new happy place</p>
                    <h2 class="mt-4 text-3xl font-bold leading-tight tracking-tight sm:text-4xl">Your own ocean.<br>A
                        shared love for the ocean.</h2>
                    <p class="mt-4 text-base leading-relaxed text-gray-700">
                        Make your support something you can see. Discover your personal ocean, meet colourful marine
                        buddies and enjoy watching your underwater world grow.
                    </p>
                    <a href="{{ route('ocean') }}"
                        class="mt-5 inline-flex items-center justify-center rounded-sm bg-brand-cyan px-6 py-3 text-sm font-bold text-brand-navy transition hover:bg-brand-cyan-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-navy">
                        Start my ocean
                    </a>
                </div>
            </div>
        </section>

        <section class="bg-brand-navy text-white">
            <div
                class="mx-auto grid max-w-6xl gap-10 px-6 py-14 md:grid-cols-2 md:items-center md:gap-16 md:px-10 md:py-16">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-brand-cyan-light">Better together</p>
                    <h2 class="mt-4 text-4xl font-bold leading-tight tracking-tight sm:text-5xl">Find your
                        team.<br>Multiply the good.</h2>
                    <p class="mt-4 max-w-xl text-base leading-relaxed text-white/90">
                        There’s a whole community behind every ripple. Join ocean lovers with a common goal—or bring
                        your own people together.
                    </p>
                    <a href="{{ route('community') }}"
                        class="mt-5 inline-flex items-center justify-center rounded-sm bg-brand-cyan px-6 py-3 text-sm font-bold text-brand-navy transition hover:bg-brand-cyan-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        Find a community
                    </a>
                </div>

                <article class="bg-white p-6 text-brand-navy sm:p-8">
                    <p class="text-xs font-bold uppercase tracking-wide">Example donation progress</p>
                    <h3 class="mt-4 text-2xl font-bold">Ocean care fund</h3>
                    <p class="mt-3 text-base text-gray-700">A sample community to help protect marine life.</p>
                    <div class="mt-5 h-2 overflow-hidden rounded-full bg-brand-navy" role="progressbar"
                        aria-label="Example donation progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="50">
                        <div class="h-full w-1/2 bg-brand-cyan"></div>
                    </div>
                    <div class="mt-2 flex justify-between text-sm">
                        <span>€5,000 raised</span>
                        <span>€10,000 goal</span>
                    </div>
                    <a href="{{ route('donate') }}"
                        class="mt-5 inline-flex items-center gap-2 text-sm font-bold hover:text-brand-cyan">
                        Donate to the comminity <span aria-hidden="true">→</span>
                    </a>
                </article>
            </div>
        </section>

        <section class="bg-white">
            <div
                class="mx-auto grid max-w-6xl gap-10 px-6 py-14 md:grid-cols-landing md:gap-16 md:px-10 md:py-16">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide">Good to know</p>
                    <h2 class="mt-4 text-3xl font-bold leading-tight tracking-tight sm:text-4xl">Curious?<br>Dive a
                        little deeper.</h2>
                    <p class="mt-4 max-w-sm text-base leading-relaxed text-gray-700">A few things to know before you
                        meet your first AquaBuddy.</p>
                </div>
                <div class="divide-y divide-brand-border">
                    <article class="py-4 first:pt-0">
                        <h3 class="text-lg font-semibold">What is AquaBuddy?</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-700">AquaBuddy brings donations, a personal
                            ocean and a community of ocean lovers together in one place.</p>
                    </article>
                    <article class="py-4">
                        <h3 class="text-lg font-semibold">How does my ocean grow?</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-700">Your ocean is part of your donation
                            journey. Keep supporting and discover more of your underwater world.</p>
                    </article>
                    <article class="py-4 last:pb-0">
                        <h3 class="text-lg font-semibold">Can I join a team?</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-700">Yes. Explore communities, find a shared
                            goal and join a team—or create a community of your own.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="bg-brand-navy text-white">
            <div class="mx-auto max-w-6xl px-6 py-14 md:px-10 md:py-16">
                <p class="text-xs font-bold uppercase tracking-wide text-brand-cyan-light">The next chapter starts with us.</p>
                <h2 class="mt-5 max-w-2xl text-4xl font-bold leading-tight tracking-tight sm:text-5xl">Every ocean
                    buddy<br>starts with you.</h2>
                <div class="mt-6 flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-base leading-relaxed">Take the first step. Support marine life and start your
                        AquaBuddy journey.</p>
                    <a href="{{ route('donate') }}"
                        class="inline-flex min-w-40 items-center justify-center rounded-sm bg-brand-cyan px-6 py-3 text-sm font-bold text-brand-navy transition hover:bg-brand-cyan-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        Donate now
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-brand-surface">
        <div class="mx-auto grid max-w-6xl gap-8 px-6 py-10 md:grid-cols-3 md:px-10 md:py-12">
            <div>
                <a href="{{ route('home') }}" class="text-lg font-bold">AquaBuddy</a>
                <p class="mt-3 text-sm text-gray-700">A better ocean. A buddy at your side.</p>
                <p class="mt-10 text-xs text-gray-700">© AquaBuddy. Made for a world of ocean lovers.</p>
            </div>
            <div>
                <h2 class="font-semibold">Explore</h2>
                <ul class="mt-3 space-y-1 text-sm">
                    <li><a href="{{ route('community') }}" class="hover:text-brand-cyan-dark">Community</a></li>
                    <li><a href="{{ route('ocean') }}" class="hover:text-brand-cyan-dark">My ocean</a></li>
                    <li><a href="{{ route('donate') }}" class="hover:text-brand-cyan-dark">Donate</a></li>
                </ul>
            </div>
            <div>
                <h2 class="font-semibold">AquaBuddy</h2>
                <ul class="mt-3 space-y-1 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-brand-cyan-dark">About us</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-brand-cyan-dark">Contact</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-brand-cyan-dark">Privacy &amp; terms</a></li>
                </ul>
            </div>
        </div>
    </footer>
</body>

</html>