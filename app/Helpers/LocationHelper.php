<?php

namespace App\Helpers;

class LocationHelper
{
    public static function index()
    {
        $towns = LocationsCatalog::towns();
        $motorways = LocationsCatalog::motorways();
        $image = LocationsCatalog::image();

        $meta = MetaHelper::make(
            'Mobile Tyre Fitting Areas | '.config('company.name'),
            'Mobile tyre fitting in Bracknell, Oxford, Guildford, Harrow and nearby towns, plus the M4, M3, M25 and M40.',
            $image['src']
        );

        return view('locations.index', compact('towns', 'motorways', 'image', 'meta'));
    }

    public static function show(string $slug)
    {
        $town = LocationsCatalog::find($slug);

        if (! $town) {
            abort(404);
        }

        $motorways = LocationsCatalog::motorwaysFor($town);
        $image = LocationsCatalog::image();
        $others = collect(LocationsCatalog::towns())
            ->reject(fn (array $place) => $place['slug'] === $town['slug'])
            ->values()
            ->all();

        $meta = MetaHelper::make(
            'Mobile Tyre Fitting in '.$town['name'].' | '.config('company.name'),
            'Mobile tyre fitting in '.$town['name'].', '.$town['county'].'. We come to the vehicle. Call '.config('company.phone').'.',
            $image['src'],
            schema: [
                '@context' => 'https://schema.org',
                '@graph' => [
                    MetaHelper::organizationSchema(),
                    [
                        '@type' => 'Service',
                        'name' => 'Mobile tyre fitting in '.$town['name'],
                        'serviceType' => 'Mobile tyre fitting',
                        'areaServed' => [
                            '@type' => 'City',
                            'name' => $town['name'],
                        ],
                        'url' => MetaHelper::absoluteUrl(route('locations.show', $town['slug'])),
                        'provider' => [
                            '@type' => 'AutomotiveBusiness',
                            'name' => config('company.name'),
                            'telephone' => config('company.phone'),
                            'url' => MetaHelper::publicUrl(),
                        ],
                    ],
                ],
            ]
        );

        return view('locations.show', compact('town', 'motorways', 'image', 'others', 'meta'));
    }
}
