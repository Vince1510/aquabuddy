<button {{ $attributes->merge(['type' => 'button', 'class' => 'h-12 w-full rounded-sm border-2 border-gray-400 bg-gray-200 font-semibold hover:bg-gray-300']) }}>
    {{ $slot }}
</button>