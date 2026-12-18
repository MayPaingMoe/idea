@props(['status' => 'pending'])



@php
    $classes = 'inline-block rounded-full border px-2 py-1 text-xs font-medium';

    if ($status === 'pending') {
        $classes =
            'inline-block rounded-full border px-2 py-1 text-xs font-medium bg-yellow-500/10 text-yellow-500 border-yellow-500/20';
    }

    if ($status === 'in_progress') {
        $classes =
            'inline-block rounded-full border px-2 py-1 text-xs font-medium bg-blue-500/10 text-blue-500 border-blue-500/20';
    }

    if ($status === 'completed') {
        $classes =
            'inline-block rounded-full border px-2 py-1 text-xs font-medium bg-primary/10 text-secondary border-primary/20';
    }
@endphp




<span {{ $attributes(['class' => $classes]) }}>
    {{ $slot }}
</span>
