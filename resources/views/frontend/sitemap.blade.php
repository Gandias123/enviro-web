<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- url for frontend page -->
    <url>
        <loc>{{ url('home/') }}</loc>
        <lastmod>2023-08-15T04:13:56+00:00</lastmod>
    </url>
    <url>
        <loc>{{ url('sport-center/') }}</loc>
        <lastmod>2023-08-15T04:13:56+00:00</lastmod>
    </url>
    <url>
        <loc>{{ url('about/') }}</loc>
        <lastmod>2023-08-15T04:13:56+00:00</lastmod>
    </url>
    <url>
        <loc>{{ url('contact/') }}</loc>
        <lastmod>2023-08-15T04:13:56+00:00</lastmod>
    </url>
    <url>
        <loc>{{ url('faq/') }}</loc>
        <lastmod>2023-08-15T04:13:56+00:00</lastmod>
    </url>
    <url>
        <loc>{{ url('privacy-policy/') }}</loc>
        <lastmod>2023-08-15T04:13:56+00:00</lastmod>
    </url>
    <url>
        <loc>{{ url('terms-and-condition/') }}</loc>
        <lastmod>2023-08-15T04:13:56+00:00</lastmod>
    </url>
    <!-- url for sport center -->
    @foreach($sport_center as $sc)
        <url>
            <loc>{{ url('detail/'.$sc->slug) }}</loc>
            <lastmod>{{ $sc->updated_at->tz('UTC')->toAtomString() }}</lastmod>
        </url>
    @endforeach
</urlset>
