@props(['name'])
<div class="w-full">
    <label for="{{ $name }}" class="flex w-full cursor-pointer">
        <input type="checkbox" class="peer sr-only" name="{{ $name }}" id="{{ $name }}">
        <span class="flex h-12 flex-1 items-center justify-center border-2 border-gray-400 bg-gray-200 font-semibold rounded-l-sm rounded-r-none transition-all duration-100 hover:scale-105 hover:bg-gray-300 peer-checked:border-blue-800 peer-checked:bg-blue-800 peer-checked:text-white peer-checked:hover:bg-blue-800 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-blue-800">On</span>
        <span class="flex h-12 flex-1 items-center justify-center border-2 border-blue-800 bg-blue-800 font-semibold text-white rounded-l-none rounded-r-sm transition-all duration-100 hover:scale-105 hover:bg-blue-800 peer-checked:border-gray-400 peer-checked:bg-gray-200 peer-checked:text-gray-900 peer-checked:hover:bg-gray-300 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-blue-800">Off</span>
    </label>
</div>