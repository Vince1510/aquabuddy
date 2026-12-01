@props(['action'])
<form action="{{ $action }}"
    class=" m-5 flex flex-col gap-10 border-gray-200 bg-gray-100 w-96 p-10 items-center border-2 rounded-md">
    {{ $slot }}
</form>