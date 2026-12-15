<x-app-layout>
    <div class="my-10 flex flex-col items-center gap-10">
        <h1 class=" font-extrabold text-3xl">Post in {{ $community->name}}</h1>
        <x-form action="{{ route('posts.store', $community->id) }}">
            <x-input name="title">Title</x-input>
            <textarea name="content" id="content" placeholder="content"
                class="resize-none focus:border-gray-200 overflow-auto focus:ring-0 rounded-sm bg-gray-50 placeholder-gray-500 border-gray-300 border-2 font-semibold h-40 w-full transition-all duration-100 hover:bg-gray-300 hover:border-gray-400"></textarea>
            <x-primary-button>Post</x-primary-button>
        </x-form>
    </div>
</x-app-layout>