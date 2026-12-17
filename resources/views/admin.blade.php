<x-app-layout class="max-w-6xl mx-auto">
    <x-slot name="header">
        <h2 class="font-semibold text-6xl text-brand-navy text-center">
            {{ __('Admin') }}
        </h2>
    </x-slot>

    <section class="mx-auto bg-brand-navy text-white border-b-2 py-4">
        <div class="mx-auto max-w-6xl">
            <ol>
                <li class="grid grid-cols-8 gap-4 border-b-2 py-3 font-bold">
                    <p>Id</p>
                    <p>Name</p>
                    <p>Founder</p>
                    <p>Created</p>
                    <p>Updated</p>
                    <p>More details</p>
                    <p>Reviewed</p>
                    <p>Delete</p>
                </li>
                @foreach($communities as $community)

                    <li class="grid grid-cols-8 gap-4 border-b-2 py-3">
                        <p>{{ $community->id }}</p>
                        <p>{{ $community->name }}</p>
                        <p>{{ $community->user_id }}</p>
                        <p>{{ $community->created_at }}</p>
                        <p>{{ $community->updated_at }}</p>
                        <a href="{{ route('community.show', $community->id) }}"
                           class="text-brand-cyan-dark hover:underline">View</a>
                        @if($community->is_reviewed)
                            <a href="{{ route('admin.ban', $community->id) }}"
                               class="text-red-500 hover:underline">Ban</a>
                        @else
                            <a href="{{ route('admin.approve', $community->id) }}"
                               class="text-green-500 hover:underline">Approve</a>
                        @endif
                        <a href="{{ route('admin.delete', $community->id) }}"
                           class="text-red-500 hover:underline">Delete</a>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
</x-app-layout>
