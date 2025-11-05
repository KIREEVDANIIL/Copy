@props(['type' => 'submit'])

<button type="{{ $type }}" 
        {{ $attributes->merge(['class' => 'border border-gray-200 text-gray-200 hover:border-gray-800 hover:text-gray-800 py-2 uppercase cursor-pointer']) }}>
    {{ $slot }}
</button>