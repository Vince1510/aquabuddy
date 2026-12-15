@props([
    'action',
    'maxWidth' => 'max-w-96',
])

<form action="{{ $action }}" method="POST" enctype="multipart/form-data"
    @class([
        'mx-auto flex flex-col gap-7 border-gray-300 bg-gray-200 w-full p-10 border-2 rounded-md items-center',
        $maxWidth,
    ])>
    @csrf
    {{ $slot }}
</form>
