@php echo '<?xml version="1.0" encoding="UTF-8"?>'; @endphp
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"
    xmlns:video="http://www.google.com/schemas/sitemap-video/1.1">

    @foreach ($urls as $url)
        <url>
            <loc>{{ url($url['loc']) }}</loc>
            <lastmod>{{ $url['lastmod'] }}</lastmod>
            <changefreq>{{ $url['changefreq'] }}</changefreq>
            <priority>{{ $url['priority'] }}</priority>
            @if (isset($url['images']))
                @foreach ($url['images'] as $img)
                    <image:image>
                        <image:loc>{{ url($img['loc'] ?? '') }}</image:loc>
                        <image:title>{{ $img['title'] ?? '' }}</image:title>
                    </image:image>
                @endforeach
            @endif
            @if (isset($url['video']))
                <video:video>
                    <video:thumbnail_loc>{{ url($url['video']['thumbnail'] ?? '') }}</video:thumbnail_loc>
                    <video:title>{{ $url['video']['title'] ?? '' }}</video:title>
                    <video:description>{{ $url['video']['description'] ?? '' }}</video:description>
                    <video:content_loc>{{ url($url['video']['content_loc'] ?? '') }}</video:content_loc>
                </video:video>
            @endif
        </url>
    @endforeach
</urlset>
