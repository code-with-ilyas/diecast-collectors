@props(['condition' => 'new', 'label' => null])

@php
    $colors = [
        'new' => 'bg-emerald-600',
        'carded' => 'bg-red-600',
        'loose' => 'bg-neutral-900',
        'used' => 'bg-orange-600',
    ];
    $color = $colors[$condition] ?? 'bg-neutral-700';
    $text = $label ?? (\App\Models\Product::CONDITIONS[$condition] ?? ucfirst((string) $condition));
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-md {$color} px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white shadow-sm"]) }}>{{ $text }}</span>
