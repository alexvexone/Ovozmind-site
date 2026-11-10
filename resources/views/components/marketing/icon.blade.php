@props(['name' => 'wave'])
@php
    $paths = [
        'wave' => 'M3 10v4m4-8v12m5-15v18m5-15v12m4-8v4',
        'arrow' => 'M4 12h16m-6-6 6 6-6 6',
        'check' => 'm5 12 4 4L19 6',
        'shield' => 'M12 3 3 7v5c0 5 9 9 9 9s9-4 9-9V7l-9-4Zm-4 9 3 3 5-5',
        'chart' => 'M4 3v17h17M8 15v-4m5 4V7m5 8V4',
        'layers' => 'm12 3 10 5-10 5L2 8l10-5ZM2 12l10 5 10-5M2 16l10 5 10-5',
        'team' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m20 0v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75',
        'search' => 'M21 21l-5-5M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z',
        'link' => 'm10 13 4-4m-6 7-1 1a4 4 0 0 1-6-6l5-5a4 4 0 0 1 6 0m0 12a4 4 0 0 0 6 0l5-5a4 4 0 0 0-6-6l-1 1',
        'phone' => 'M7 3H3v4c0 8 6 14 14 14h4v-4l-5-2-2 2a12 12 0 0 1-7-7l2-2-2-5Z',
        'mail' => 'M3 5h18v14H3ZM3 7l9 6 9-6',
        'send' => 'm22 2-7 20-4-9-9-4 20-7ZM22 2 11 13',
        'linkedin' => 'M5 9v10m0-14v.1M10 19V9m0 4a4 4 0 0 1 8 0v6',
        'instagram' => 'M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4ZM15.5 12a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0ZM17.5 6.5v.1',
        'file' => 'M14 2H4v20h16V8l-6-6Zm0 0v6h6M8 13h8m-8 4h5',
        'bank' => 'm3 8 9-5 9 5H3Zm0 13h18M5 11v7m7-7v7m7-7v7',
        'globe' => 'M3 12h18M12 2c-5 6-5 14 0 20 5-6 5-14 0-20ZM22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z',
        'spark' => 'm12 2 3 7 7 3-7 3-3 7-3-7-7-3 7-3 3-7Z',
    ];
@endphp
<svg {{ $attributes->class(['icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $paths[$name] ?? $paths['wave'] }}"/>@if($name === 'team')<circle cx="9" cy="7" r="4"/>@endif</svg>
