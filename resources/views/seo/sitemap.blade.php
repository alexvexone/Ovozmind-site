{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@if(config('marketing.indexable'))
@foreach(config('marketing.translated_locales') as $locale)
    <url><loc>{{ route('landing', ['locale' => $locale]) }}</loc></url>
    @if(config('marketing.legal.privacy_approved'))
    <url><loc>{{ route('privacy', ['locale' => $locale]) }}</loc></url>
    @endif
    @if(config('marketing.legal.terms_approved'))
    <url><loc>{{ route('terms', ['locale' => $locale]) }}</loc></url>
    @endif
@endforeach
@endif
</urlset>
