@props(['icon', 'title', 'description', 'tags' => []])
<article class="feature-box feature-card bg-white text-start border-radius-6px h-100">
    <span class="feature-icon"><x-marketing.icon :name="$icon" /></span>
    <h3>{{ $title }}</h3><p>{{ $description }}</p>
    <div class="feature-tags">@foreach($tags as $tag)<span>{{ $tag }}</span>@endforeach</div>
</article>
