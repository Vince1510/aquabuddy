@props(['name', 'value' => ''])
<div
    class="flex h-12 w-full items-center rounded-sm border-2 border-gray-3  00 bg-gray-50 font-semibold transition-all duration-100 hover:bg-gray-200">
    <input class="placeholder-gray-500 min-w-0 flex-1 border-none bg-transparent focus:ring-0 text-black" type="text"
           name="{{ $name }}" id="{{ $name }}" placeholder="{{ $slot }} " value="{{ $value ?? '' }}">
    <img class="mr-3 h-7 w-7 shrink-0" src="{{ asset('search.svg') }}" draggable="false" alt="">
</div>
