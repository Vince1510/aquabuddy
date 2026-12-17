<x-app-layout>
    <main class="mx-auto flex min-h-full w-full max-w-4xl flex-col gap-6 px-6 py-10 text-gray-900">
        <h1 class="text-3xl font-bold text-gray-900">Notifications</h1>

        <ol class="flex flex-col gap-3">
            @forelse ($notifications as $notification)
                <li class="flex items-center justify-between gap-4 rounded-md border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="flex flex-col gap-1">
                        <p class="font-medium">{{ $notification->data['message'] }}</p>
                        <p class="text-sm text-gray-500">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="w-24 shrink-0">
                        @csrf
                        <x-primary-button>View</x-primary-button>
                    </form>
                </li>
            @empty
                <li class="rounded-md border border-gray-200 bg-white p-6 text-gray-600">
                    You have no notifications.
                </li>
            @endforelse
        </ol>

        {{ $notifications->links() }}
    </main>
</x-app-layout>
