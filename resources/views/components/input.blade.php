@props(['name', 'type' => 'text', 'value' => null])

<input {{ $attributes->merge([
    'type' => $type,
    'id' => $name,
    'name' => $name,
    'class' => 'focus:border-gray-200 focus:ring-0 rounded-sm bg-gray-50 placeholder-gray-500 border-gray-300 border-2 font-semibold h-12 w-full transition-all duration-100 hover:bg-gray-300 hover:border-gray-400',
    'placeholder' => $slot,
]) }} @if ($type !== 'password') value="{{ old($name, $value) }}" @endif>