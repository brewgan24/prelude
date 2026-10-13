@php
    $locales = array_keys(config('localization.supported'));
    $current = app()->getLocale();
    $next = $locales[(array_search($current, $locales, true) + 1) % count($locales)];
@endphp

{{-- Teks bold kode bahasa aktif; klik untuk ganti ke bahasa lain (EN <-> ID). --}}
<a
    href="{{ route('locale.switch', $next) }}"
    hreflang="{{ $next }}"
    {{ $attributes->merge(['class' => 'locale-toggle']) }}
    aria-label="{{ __('menu.switch_language') }}"
    title="{{ __('menu.switch_language') }}"
    onclick="window.preludeRememberBook && window.preludeRememberBook()"
>{{ config('localization.supported')[$current] ?? strtoupper($current) }}</a>
