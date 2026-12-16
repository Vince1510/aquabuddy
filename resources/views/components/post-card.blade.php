@props(['post'])
<div
    class="relative mt-10 flex h-44 w-2/3 flex-col gap-3 overflow-hidden text-ellipsis rounded-md border-2 border-brand-cyan-light bg-brand-ocean px-10 py-5 text-brand-cyan-light">
    <div class=" flex justify-between">
        <h1 class="font-extrabold text-5xl text-brand-cyan">{{ $post->title }}</h1>
        <h2 class=" text-gray-300 font-light">By {{ $post->user->name }}</h2>
    </div>
    <p class="truncate">{{ $post->content }}</p>
    <div class=" absolute bottom-0 right-0 p-5 flex items-center gap-2">
        <a href="{{ route('community.posts.show', [$post->community, $post]) }}"
            class="rounded-sm bg-brand-cyan px-5 py-1 font-extrabold text-brand-navy hover:bg-brand-cyan-hover">View
            post</a>
        @if ($post->user->id === Auth::id())
            <form method="POST" action="{{ route('community.posts.delete', [$post->community, $post]) }}">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="rounded-full bg-red-700 p-2 hover:bg-red-500">
                    <img src="{{ asset('xIcon.svg') }}" class="h-5">
                </button>
            </form>
        @endif
    </div>
</div>