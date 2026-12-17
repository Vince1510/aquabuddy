@props(['name', 'value' => ''])
<div
    class="flex h-12 w-full items-center rounded-sm border-2 border-gray-300 bg-gray-50 font-semibold">
    <input class="min-w-0 flex-1 border-none bg-transparent text-black placeholder-gray-500" type="text"
           name="{{ $name }}" id="{{ $name }}" placeholder="{{ $slot }} " value="{{ $value ?? '' }}">
    <img class="mr-3 h-7 w-7 shrink-0" src="{{ asset('search.svg') }}" draggable="false" alt="">
</div>
