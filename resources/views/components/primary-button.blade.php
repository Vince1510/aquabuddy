<button {{ $attributes->merge(['type' => 'submit', 'class' => 'w-full rounded-sm bg-brand-cyan py-3 font-bold text-brand-navy hover:bg-brand-cyan-hover']) }}>
    {{ $slot }}
</button>