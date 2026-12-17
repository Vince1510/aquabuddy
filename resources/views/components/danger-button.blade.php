<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex max-h-12 items-center rounded-sm border border-transparent bg-red-600 px-4 py-2 text-sm font-semibold tracking-widest text-white hover:bg-red-500']) }}>
    {{ $slot }}
</button>