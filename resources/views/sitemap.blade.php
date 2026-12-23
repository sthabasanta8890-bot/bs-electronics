
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

    <url>
        <loc>{{ url('/') }}</loc>
    </url>

    <url>
        <loc>{{ url('/shop') }}</loc>
    </url>

    <url>
        <loc>{{ url('/category') }}</loc>
    </url>

    <url>
        <loc>{{ url('/contact') }}</loc>
    </url>

    @foreach ($categories as $category)
        <url>
            <loc>{{ route('category.show', $category->slug) }}</loc>
        </url>
    @endforeach

    @foreach ($products as $product)
        <url>
            <loc>{{ route('product.show', $product->slug) }}</loc>
        </url>
    @endforeach

</urlset>
