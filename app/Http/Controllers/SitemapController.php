<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $lastmod = date('Y-m-d', max(
            filemtime(__FILE__),
            filemtime(app_path('Helpers/LocationsCatalog.php')),
            filemtime(app_path('Helpers/ServicesCatalog.php')),
            filemtime(resource_path('views/home.blade.php')),
        ));

        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('about-us'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('locations'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('team'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('testimonials'), 'priority' => '0.4', 'changefreq' => 'monthly'],
            ['loc' => route('services'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('contact'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('quote'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('portfolio'), 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['loc' => route('privacy-policy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => route('terms'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        foreach (\App\Helpers\LocationsCatalog::towns() as $town) {
            $urls[] = [
                'loc' => route('locations.show', $town['slug']),
                'priority' => '0.7',
                'changefreq' => 'monthly',
            ];
        }

        foreach (\App\Helpers\ServicesCatalog::all() as $service) {
            $urls[] = [
                'loc' => route('services.show', $service['slug']),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ];
        }

        $urls = array_map(function (array $url) use ($lastmod) {
            $url['loc'] = \App\Helpers\MetaHelper::absoluteUrl($url['loc']);
            $url['lastmod'] = $lastmod;

            return $url;
        }, $urls);

        return response()->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }
}
