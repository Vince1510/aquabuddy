@props(['action'])
<form action="{{ $action }}" method="POST"
    class=" mx-auto flex flex-col gap-7 border-gray-300 bg-gray-200 w-full max-w-96 p-10 items-center border-2 rounded-md">
    @csrf
    {{ $slot }}
</form>