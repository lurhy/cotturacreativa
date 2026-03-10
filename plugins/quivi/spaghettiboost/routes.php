<?php

use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Quivi\Spaghettiboost\Models\Artist;
use Quivi\Spaghettiboost\Models\Call;
use Quivi\Spaghettiboost\Models\Post;
use OFFLINE\Mall\Models\Product;

// Route::group(['prefix' => 'test', 'middleware' => ['web', 'Quivi\Spaghettiboost\Classes\BackendUserMiddleware']], function () {

Route::get('/magazine', function(){
    return Redirect::to('/magazine/posts');
});

Route::get('/sitemap.xml', function () {
    $baseUrl = rtrim(config('app.url'), '/');

    $urls = [];

    $addUrl = static function (string $path, ?string $lastmod = null, string $changefreq = 'monthly', string $priority = '0.6') use (&$urls, $baseUrl) {
        $loc = $baseUrl . $path;

        $urls[] = [
            'loc' => $loc,
            'lastmod' => $lastmod,
            'changefreq' => $changefreq,
            'priority' => $priority,
        ];
    };

    $staticRoutes = [
        ['/', 'weekly', '1.0'],
        ['/en', 'weekly', '1.0'],
        ['/about', 'monthly', '0.8'],
        ['/en/about', 'monthly', '0.8'],
        ['/services', 'monthly', '0.8'],
        ['/en/services', 'monthly', '0.8'],
        ['/artists', 'weekly', '0.8'],
        ['/en/artists', 'weekly', '0.8'],
        ['/calls', 'weekly', '0.8'],
        ['/en/calls', 'weekly', '0.8'],
        ['/magazine/posts', 'weekly', '0.7'],
        ['/en/magazine/posts', 'weekly', '0.7'],
        ['/shop', 'weekly', '0.8'],
        ['/en/shop', 'weekly', '0.8'],
        ['/join-us', 'monthly', '0.7'],
        ['/en/join-us', 'monthly', '0.7'],
        ['/contacts', 'monthly', '0.6'],
        ['/en/contacts', 'monthly', '0.6'],
        ['/privacy-policy', 'yearly', '0.4'],
        ['/en/privacy-policy', 'yearly', '0.4'],
        ['/cookie-policy', 'yearly', '0.4'],
        ['/en/cookie-policy', 'yearly', '0.4'],
        ['/termini-e-condizioni', 'yearly', '0.4'],
        ['/en/termini-e-condizioni', 'yearly', '0.4'],
    ];

    foreach ($staticRoutes as [$path, $freq, $prio]) {
        $addUrl($path, null, $freq, $prio);
    }

    foreach (Artist::published()->whereNotNull('slug')->where('slug', '!=', '')->get(['slug', 'updated_at']) as $artist) {
        $lastmod = optional($artist->updated_at)->toAtomString();
        $addUrl('/artists/' . $artist->slug, $lastmod, 'weekly', '0.7');
        $addUrl('/en/artists/' . $artist->slug, $lastmod, 'weekly', '0.7');
    }

    foreach (Call::published()->whereNotNull('slug')->where('slug', '!=', '')->get(['slug', 'updated_at']) as $call) {
        $lastmod = optional($call->updated_at)->toAtomString();
        $addUrl('/calls/' . $call->slug, $lastmod, 'weekly', '0.7');
        $addUrl('/en/calls/' . $call->slug, $lastmod, 'weekly', '0.7');
    }

    foreach (Post::published()->whereNotNull('slug')->where('slug', '!=', '')->get(['slug', 'updated_at']) as $post) {
        $lastmod = optional($post->updated_at)->toAtomString();
        $addUrl('/magazine/' . $post->slug, $lastmod, 'weekly', '0.7');
        $addUrl('/en/magazine/' . $post->slug, $lastmod, 'weekly', '0.7');
    }

    foreach (Product::published()->whereNotNull('slug')->where('slug', '!=', '')->get(['slug', 'updated_at']) as $product) {
        $lastmod = optional($product->updated_at)->toAtomString();
        $addUrl('/product/' . $product->slug, $lastmod, 'weekly', '0.7');
        $addUrl('/en/product/' . $product->slug, $lastmod, 'weekly', '0.7');
    }

    $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
    $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";

    foreach ($urls as $entry) {
        $xml .= "  <url>\n";
        $xml .= '    <loc>' . htmlspecialchars($entry['loc'], ENT_XML1) . "</loc>\n";

        if (!empty($entry['lastmod'])) {
            $xml .= '    <lastmod>' . htmlspecialchars($entry['lastmod'], ENT_XML1) . "</lastmod>\n";
        }

        $xml .= '    <changefreq>' . $entry['changefreq'] . "</changefreq>\n";
        $xml .= '    <priority>' . $entry['priority'] . "</priority>\n";
        $xml .= "  </url>\n";
    }

    $xml .= "</urlset>\n";

    return Response::make($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
});

// });

?>
