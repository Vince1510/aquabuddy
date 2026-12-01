@props(['name'])
<div
    class="flex h-12 w-full items-center rounded-sm border-2 border-gray-400 bg-gray-100 font-semibold transition-all duration-100 hover:bg-gray-200">
    <input class="min-w-0 flex-1 border-none bg-transparent focus:ring-0" type="text" name="{{ $name }}"
        id="{{ $name }}" placeholder="{{ $slot }}">
    <img class="mr-3 h-7 w-7 shrink-0" src="{{ asset('search.svg') }}" draggable="false" alt="">
</div>