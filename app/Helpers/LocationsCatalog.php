<?php

namespace App\Helpers;

class LocationsCatalog
{
    public static function image(): array
    {
        return [
            'src' => asset('front-theme/assets/img/locations/motorway.jpg'),
            'alt' => 'A mobile fitter changing a wheel beside a car on a wet road at dusk',
            'focus' => 'center',
        ];
    }

    public static function motorways(): array
    {
        return [
            [
                'slug' => 'm4',
                'name' => 'M4',
                'summary' => 'London toward South Wales. We attend at Swindon, Wokingham and Bracknell, and toward London at Twickenham.',
            ],
            [
                'slug' => 'm3',
                'name' => 'M3',
                'summary' => 'London toward Southampton. Winchester, Basingstoke and Andover sit on it, with Guildford and Bracknell close by.',
            ],
            [
                'slug' => 'm25',
                'name' => 'M25',
                'summary' => 'The London orbital. Harrow, Uxbridge, Twickenham, Hemel Hempstead and Guildford are towns we cover on or just off it.',
            ],
            [
                'slug' => 'm40',
                'name' => 'M40',
                'summary' => 'London toward Birmingham. Oxford and High Wycombe are on the corridor, with Uxbridge and Harrow at the London end.',
            ],
        ];
    }

    public static function towns(): array
    {
        return [
            self::town('bracknell', 'Bracknell', 'Berkshire', ['m4', 'm3'], 'A Berkshire town between the M3 and the M4. We come to the vehicle in town, on a driveway, or at a safe stop nearby.'),
            self::town('wokingham', 'Wokingham', 'Berkshire', ['m4'], 'South of the M4. Call with the street or the lay-by, and we bring the jack and the tyre to the vehicle.'),
            self::town('basingstoke', 'Basingstoke', 'Hampshire', ['m3'], 'On the M3. Home, work and roadside stops in Basingstoke are all places we can attend.'),
            self::town('oxford', 'Oxford', 'Oxfordshire', ['m40'], 'On the M40 corridor. We fit and repair where the vehicle is already standing, in the city or on the way in.'),
            self::town('guildford', 'Guildford', 'Surrey', ['m25', 'm3'], 'Between the M25 and the M3. Tell us the location and we confirm we can attend before we set off.'),
            self::town('winchester', 'Winchester', 'Hampshire', ['m3'], 'On the M3. Punctures, replacements and locking-nut jobs are done at the vehicle.'),
            self::town('andover', 'Andover', 'Hampshire', ['m3'], 'West of the M3. We cover cars, vans and 4x4s stopped in Andover or on a safe stretch nearby.'),
            self::town('swindon', 'Swindon', 'Wiltshire', ['m4'], 'On the M4. Driveway, workplace and roadside callouts, with the price confirmed before we travel.'),
            self::town('high-wycombe', 'High Wycombe', 'Buckinghamshire', ['m40'], 'On the M40. We come to the vehicle with the tools to torque the wheel before you drive on.'),
            self::town('harrow', 'Harrow', 'London', ['m25', 'm40'], 'Inside the M25, near the M40. Street, home and work addresses in Harrow are all places we attend.'),
            self::town('uxbridge', 'Uxbridge', 'London', ['m25', 'm40'], 'Where the M25 meets the M40. Call with the location and we give you an arrival estimate.'),
            self::town('twickenham', 'Twickenham', 'London', ['m3', 'm4', 'm25'], 'Inside the M25, toward the M3 and the M4. We fit where the vehicle is, not at a garage you cannot reach.'),
            self::town('hemel-hempstead', 'Hemel Hempstead', 'Hertfordshire', ['m25'], 'Just outside the M25. Roadside, home and workplace visits, day and night.'),
        ];
    }

    public static function find(string $slug): ?array
    {
        return collect(self::towns())->firstWhere('slug', $slug);
    }

    public static function motorwaysFor(array $town): array
    {
        return array_values(array_filter(
            self::motorways(),
            fn (array $motorway) => in_array($motorway['slug'], $town['motorways'], true)
        ));
    }

    private static function town(string $slug, string $name, string $county, array $motorways, string $summary): array
    {
        return [
            'slug' => $slug,
            'name' => $name,
            'county' => $county,
            'motorways' => $motorways,
            'summary' => $summary,
        ];
    }
}
