<x-app-layout>
    <div class="absolute top-0 left-0 p-5 flex">
        <a class=" rounded-full bg-gray-500 py-2 px-5 text-white hover:bg-gray-400 hover:scale-105 transition duration-100"
            href="{{ route('community.show', $posts->first()->community->id) }}">&#x2190; community</a>
    </div>
    <section class=" flex flex-col items-center justify-center h-full">
        @foreach ($posts as $post)
            <x-post-card :post="$post"></x-post-card>
        @endforeach
    </section>
</x-app-layout>