<button {{ $attributes->merge(['type' => 'submit', 'class' => 'bg-cyan-400 text-white font-bold w-full py-3 rounded-sm transition-all duration-100 hover:scale-105 hover:bg-cyan-600']) }}>
    {{ $slot }}
</button>