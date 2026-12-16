<x-app-layout>
    <div class="absolute top-0 left-0 p-5 flex">
        <a class="rounded-sm bg-brand-cyan px-5 py-2 font-semibold text-brand-navy hover:bg-brand-cyan-hover"
            href="{{ route('community.show', $posts->first()->community->id) }}">&#x2190; community</a>
    </div>
    <section class=" flex flex-col items-center justify-center h-full">
        @foreach ($posts as $post)
            <x-post-card :post="$post"></x-post-card>
        @endforeach
    </section>
</x-app-layout>