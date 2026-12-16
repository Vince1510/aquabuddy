@props(['name', 'type' => 'text', 'value' => null])

<input {{ $attributes->merge([
    'type' => $type,
    'id' => $name,
    'name' => $name,
    'class' => 'h-12 w-full rounded-sm border-2 border-gray-300 bg-gray-50 font-semibold placeholder-gray-500 focus:border-brand-cyan',
    'placeholder' => $slot,
]) }} @if ($type !== 'password') value="{{ old($name, $value) }}" @endif>