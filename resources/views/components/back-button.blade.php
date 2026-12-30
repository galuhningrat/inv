@props([
    'href',
    'title' => 'Kembali',
])

<a {{ $attributes->merge(['href' => $href, 'class' => 'sinadas-circle-back', 'title' => $title, 'aria-label' => $title]) }}>
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
    </svg>
</a>