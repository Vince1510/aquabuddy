@props(['name'])
<div class="w-full">
    <label for="{{ $name }}" class="flex w-full cursor-pointer">
        <input type="checkbox" class="peer sr-only" name="{{ $name }}" id="{{ $name }}">
        <span class="flex h-12 flex-1 items-center justify-center rounded-l-sm border-2 border-gray-400 bg-gray-200 font-semibold peer-checked:border-brand-cyan peer-checked:bg-brand-cyan peer-checked:text-brand-navy peer-checked:hover:bg-brand-cyan-hover peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand-cyan">On</span>
        <span class="flex h-12 flex-1 items-center justify-center rounded-r-sm border-2 border-brand-cyan bg-brand-cyan font-semibold text-brand-navy peer-checked:border-gray-400 peer-checked:bg-gray-200 peer-checked:text-gray-900 peer-checked:hover:bg-gray-300 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand-cyan">Off</span>
    </label>
</div>