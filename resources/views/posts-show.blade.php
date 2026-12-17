<x-app-layout>
    <div class="absolute top-0 left-0 p-5 flex">
        <a class=" rounded-full bg-gray-500 py-2 px-5 text-white hover:bg-gray-400 hover:scale-105 transition duration-100"
           href="{{ route('community.show', $post->community) }}">&#x2190; community</a>
    </div>
    <section class=" flex items-center justify-center h-full">
        <div
            class="relative mt-10 flex w-2/3 flex-col gap-5 rounded-md border-2 border-brand-cyan-light bg-brand-ocean p-10 text-brand-cyan-light">
            <div class=" flex flex-col gap-2">
                <h1 class="font-extrabold text-5xl text-brand-cyan">{{ $post->title }}</h1>
                <h2 class=" text-gray-300 font-light">By {{ $post->user->name }} in {{ $post->community->name }}</h2>
            </div>
            <p class="text-balanced break-words">{{ $post->content }}</p>
            <div class="flex absolute bottom-0 right-0 p-3">
                <a class=" transition duration-100 hover:scale-105 hover:text-cyan-100"
                   href="{{ route('community.posts', $post->community) }}">all posts &rarr;</a>
            </div>
        </div>
    </section>
</x-app-layout>
