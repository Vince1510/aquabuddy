<x-app-layout>
    <main class="mx-auto flex min-h-full w-full max-w-4xl flex-col gap-6 px-6 py-10 text-gray-900">
        <h1 class="text-3xl font-bold text-[#071d33]">Notifications</h1>

        <ol class="flex flex-col gap-3">
            @forelse ($notifications as $notification)
                <li class="flex items-center justify-between gap-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="flex flex-col gap-1">
                        <p class="font-medium">{{ $notification->data['message'] }}</p>
                        <p class="text-sm text-gray-500">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="shrink-0 rounded-md bg-[#062139] px-4 py-2 text-sm font-semibold text-[#a2e8ef] hover:bg-[#0b304d]">
                            View
                        </button>
                    </form>
                </li>
            @empty
                <li class="rounded-lg border border-gray-200 bg-white p-6 text-gray-600">
                    You have no notifications.
                </li>
            @endforelse
        </ol>

        {{ $notifications->links() }}
    </main>
</x-app-layout>
