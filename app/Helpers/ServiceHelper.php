<?php

namespace App\Helpers;

use Illuminate\Http\Request;

class ServiceHelper
{
    public static function index()
    {
        $services = ServicesCatalog::all();

        $meta = MetaHelper::make(
            'Mobile Tyre Services | ' . config('company.name'),
            'Emergency callouts, tyre replacement, puncture repair, locking nuts, jump starts and battery recovery.'
        );

        return view('services', compact('services', 'meta'));
    }

    public static function show(string $slug)
    {
        $service = ServicesCatalog::find($slug);

        if (!$service) {
            abort(404);
        }

        $graph = [
            MetaHelper::organizationSchema(),
            MetaHelper::serviceSchema($service),
        ];

        if (! empty($service['faq'])) {
            $graph[] = MetaHelper::faqSchema($service['faq']);
        }

        $meta = MetaHelper::make(
            $service['title'] . ' | Mobile Tyre Service | ' . config('company.name'),
            $service['short_description'],
            SiteImages::forService($service['slug'])['src'],
            schema: [
                '@context' => 'https://schema.org',
                '@graph' => $graph,
            ]
        );

        return view('services.show', compact('service', 'meta'));
    }
}
