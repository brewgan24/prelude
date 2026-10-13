@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'prelude-app ' . $class]) }}>
    {{ $slot }}
</div>