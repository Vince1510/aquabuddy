<x-app-layout>
    <div class="my-10 flex flex-col items-center gap-10">
        <h1 class=" font-extrabold text-3xl">Post in {{ $community->name}}</h1>
        <x-form action="{{ route('posts.store', $community->id) }}">
            <x-input name="title">Title</x-input>
            <textarea name="content" id="content" placeholder="content"
                class="h-40 w-full resize-none overflow-auto rounded-sm border-2 border-gray-300 bg-gray-50 font-semibold placeholder-gray-500 focus:border-brand-cyan"></textarea>
            <x-primary-button>Post</x-primary-button>
        </x-form>
    </div>
</x-app-layout>