@props(['eyebrow', 'title', 'description' => null, 'centered' => false])
<div {{ $attributes->class(['section-heading', 'text-center mx-auto' => $centered]) }}>
    <span class="eyebrow section-eyebrow">{{ $eyebrow }}</span>
    <h2>{{ $title }}</h2>
    @if($description)<p>{{ $description }}</p>@endif
</div>
