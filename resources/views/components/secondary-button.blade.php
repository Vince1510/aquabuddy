<button {{ $attributes->merge(['type' => 'button', 'class' => 'bg-gray-200 font-semibold border-2 h-12 w-full border-gray-400 rounded-sm transition-all duration-100 hover:scale-105 hover:bg-gray-300']) }}>
    {{ $slot }}
</button>