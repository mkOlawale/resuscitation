<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ url('/') }}</loc><priority>1.0</priority></url>
    <url><loc>{{ route('courses.index') }}</loc><priority>0.9</priority></url>
    <url><loc>{{ route('about') }}</loc><priority>0.6</priority></url>
    <url><loc>{{ route('contact') }}</loc><priority>0.6</priority></url>
    <url><loc>{{ route('learning-paths.index') }}</loc><priority>0.7</priority></url>
    <url><loc>{{ route('certificates.verify') }}</loc><priority>0.5</priority></url>
    @foreach($categories as $c)
        <url><loc>{{ route('categories.show', $c->slug) }}</loc><priority>0.7</priority></url>
    @endforeach
    @foreach($courses as $c)
        <url><loc>{{ route('courses.show', $c->slug) }}</loc><lastmod>{{ $c->updated_at->toAtomString() }}</lastmod><priority>0.8</priority></url>
    @endforeach
</urlset>