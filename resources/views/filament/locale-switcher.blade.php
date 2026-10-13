@php
    $current = app()->getLocale();
    $centered = $centered ?? false;
@endphp

<div
    style="display: flex; align-items: center; gap: 0.25rem; {{ $centered ? 'justify-content: center; margin-top: 1rem;' : 'margin-inline-end: 0.5rem;' }}"
    aria-label="{{ __('admin.language') }}"
>
    @foreach (config('localization.supported') as $code => $label)
        <a
            href="{{ route('locale.switch', $code) }}"
            hreflang="{{ $code }}"
            @if ($code === $current) aria-current="true" @endif
            style="font-size: 0.75rem; font-weight: 700; letter-spacing: 0.05em; padding: 0.25rem 0.5rem; border-radius: 0.375rem; text-decoration: none; {{ $code === $current ? 'background-color: #8B4513; color: #fff;' : 'color: #9ca3af;' }}"
        >{{ $label }}</a>
    @endforeach
</div>
