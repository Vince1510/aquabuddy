@props(['post'])
<div
    class=" overflow-hidden text-ellipsis relative flex flex-col gap-3 px-10 py-5 rounded-xl mt-10 w-2/3 h-44 bg-[#062139] text-cyan-200 border-2 border-cyan-300">
    <div class=" flex justify-between">
        <h1 class="font-extrabold text-5xl text-cyan-400">{{ $post->title }}</h1>
        <h2 class=" text-gray-300 font-light">By {{ $post->user->name }}</h2>
    </div>
    <p class="truncate">{{ $post->content }}</p>
    <div class=" absolute bottom-0 right-0 p-5 flex items-center gap-2">
        <a href="{{ route('community.posts.show', [$post->community, $post]) }}"
            class="text-white font-extrabold bg-cyan-500 px-5 py-1 rounded-lg transition-all duration-100 hover:scale-105 hover:bg-cyan-600">View
            post</a>
        @if ($post->user->id === Auth::id())
            <form method="POST" action="{{ route('community.posts.delete', [$post->community, $post]) }}">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class=" p-2 bg-red-700 rounded-full transition-all duration-200 hover:scale-105 hover:bg-red-500 hover:rotate-6">
                    <img src="{{ asset('xIcon.svg') }}" class="h-5">
                </button>
            </form>
        @endif
    </div>
</div>