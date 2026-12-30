<?php

namespace App\Helpers;

class SiteImages
{
    public const DIRECTORY = 'front-theme/assets/img/wheelz';

    public const GALLERY = 'front-theme/assets/img/wheelz';

    public const SERVICES = 'front-theme/assets/img/services';

    public const HERO = 'front-theme/assets/img/fx_my_wheels';

    /**
     * Photographs used across the public site.
     */
    public static function curated(): array
    {
        return [
            [
                'role' => 'lift',
                'file' => 'lift.jpg',
                'focus' => 'center',
                'alt' => 'A stack of new tyres ready for fitting',
            ],
            [
                'role' => 'hero',
                'directory' => self::HERO,
                'file' => 'hero_one.jpg',
                'focus' => '68% center',
                'alt' => 'A technician fitting a winter tyre on an alloy wheel',
            ],
            [
                'role' => 'torque',
                'file' => 'torque.jpg',
                'focus' => 'center',
                'alt' => 'A technician tightening wheel nuts with a torque wrench',
            ],
            [
                'role' => 'fitting',
                'file' => 'fitting.jpg',
                'focus' => 'center',
                'alt' => 'A fitter seating a winter tyre onto a raised car',
            ],
            [
                'role' => 'machine',
                'file' => 'machine.jpg',
                'focus' => 'center',
                'alt' => 'A technician working on a brake disc beneath a raised vehicle',
            ],
            [
                'role' => 'roadside',
                'file' => 'roadside.jpg',
                'focus' => 'center',
                'alt' => 'A mobile fitter changing a wheel on a wet roadside at night',
            ],
            [
                'role' => 'impact',
                'file' => 'impact.jpg',
                'focus' => 'center',
                'alt' => 'A technician working in a professional automotive workshop',
            ],
            [
                'role' => 'wrench',
                'file' => 'wrench.jpg',
                'focus' => 'center',
                'alt' => 'A technician using a socket wrench on a brake and wheel hub',
            ],
            [
                'role' => 'alloy',
                'file' => 'alloy.jpg',
                'focus' => '58% center',
                'alt' => 'A technician inspecting a brake disc and alloy wheel assembly',
            ],
            [
                'role' => 'tread',
                'file' => 'tread.jpg',
                'focus' => 'center',
                'alt' => 'A technician checking tyre pressure on a silver car',
            ],
        ];
    }

    public static function url(string $filename): string
    {
        return asset(self::DIRECTORY.'/'.$filename);
    }

    public static function present(array $image): array
    {
        $directory = $image['directory'] ?? self::DIRECTORY;

        return [
            'src' => asset($directory.'/'.$image['file']),
            'alt' => $image['alt'],
            'role' => $image['role'],
            'focus' => $image['focus'] ?? 'center',
        ];
    }

    /**
     * Homepage hero photographs from the Fix My Wheelz image set.
     */
    public static function heroSlides(): array
    {
        return array_map([self::class, 'present'], [
            [
                'role' => 'hero',
                'directory' => self::HERO,
                'file' => 'hero_one.jpg',
                'focus' => '68% center',
                'alt' => 'A technician fitting a winter tyre on an alloy wheel',
            ],
            [
                'role' => 'hero',
                'directory' => self::HERO,
                'file' => 'hero_two.jpg',
                'focus' => 'center',
                'alt' => 'A technician inspecting the tread of a tyre in a workshop',
            ],
            [
                'role' => 'hero',
                'directory' => self::HERO,
                'file' => 'hero_three.jpg',
                'focus' => '62% center',
                'alt' => 'A technician checking an alloy wheel during a fitting',
            ],
        ]);
    }

    public static function all(): array
    {
        return array_map([self::class, 'present'], self::curated());
    }

    public static function find(string $role): array
    {
        if ($role === 'hero') {
            return self::heroSlides()[0];
        }

        $image = collect(self::curated())->firstWhere('role', $role) ?? self::curated()[0];

        return self::present($image);
    }

    public static function src(string $role): string
    {
        return self::find($role)['src'];
    }

    public static function gallery(): array
    {
        return self::all();
    }

    public static function homeWhy(): array
    {
        return [
            'src' => self::url('home-why.jpg'),
            'alt' => 'A mobile technician with a jack, torque tools and tyres beside an open van',
            'role' => 'home-why',
            'focus' => 'center',
        ];
    }

    public static function homeCoverage(): array
    {
        return [
            'src' => self::url('home-coverage.jpg'),
            'alt' => 'A mobile tyre van attending a car on a residential street',
            'role' => 'home-coverage',
            'focus' => 'center',
        ];
    }

    public static function homeGallery(): array
    {
        return [
            [
                'src' => self::url('home-gallery-1.jpg'),
                'alt' => 'A torque wrench tightening nuts on an alloy wheel',
                'focus' => 'center',
            ],
            [
                'src' => self::url('home-gallery-2.jpg'),
                'alt' => 'A technician changing a tyre on a driveway',
                'focus' => 'center',
            ],
            [
                'src' => self::url('home-gallery-3.jpg'),
                'alt' => 'Tyres stored on racks in a workshop',
                'focus' => 'center',
            ],
            [
                'src' => self::url('home-gallery-4.jpg'),
                'alt' => 'A technician checking tyre tread depth in a car park',
                'focus' => 'center',
            ],
            [
                'src' => self::url('home-gallery-5.jpg'),
                'alt' => 'A mobile tyre van with tools ready in a workplace car park',
                'focus' => 'center',
            ],
            [
                'src' => self::url('home-gallery-6.jpg'),
                'alt' => 'A technician fitting a spare wheel at the roadside',
                'focus' => 'center',
            ],
        ];
    }

    /**
     * One photograph for each service, used on the home list and the services page.
     */
    public static function forService(string $slug): array
    {
        $shots = [
            'emergency-callout' => [
                'file' => 'emergency-callout.jpg',
                'alt' => 'A mobile technician attending a flat tyre on a wet roadside at dusk',
            ],
            'tyre-replacement' => [
                'file' => 'tyre-replacement.jpg',
                'alt' => 'A technician fitting a new tyre on a residential driveway',
            ],
            'puncture-repairs' => [
                'file' => 'puncture-repairs.jpg',
                'alt' => 'A technician removing a nail from a punctured tyre',
            ],
            'locking-nut-removal' => [
                'file' => 'locking-nut-removal.jpg',
                'alt' => 'A technician removing a locking wheel nut with a specialist socket',
            ],
            'wheel-swaps-spares' => [
                'file' => 'wheel-swaps-spares.jpg',
                'alt' => 'A technician fitting a spare wheel beside a raised car',
            ],
            'vans-4x4s' => [
                'file' => 'vans-4x4s.jpg',
                'alt' => 'A technician working on the wheel of a white van',
            ],
            'jumpstart' => [
                'file' => 'jumpstart.jpg',
                'alt' => 'A technician connecting jump leads to a car battery',
            ],
            'battery-recovery' => [
                'file' => 'battery-recovery.jpg',
                'alt' => 'A technician fitting a replacement car battery',
            ],
        ];

        $shot = $shots[$slug] ?? null;

        if (! $shot) {
            return self::find('tread');
        }

        return [
            'src' => asset(self::SERVICES.'/'.$shot['file']),
            'alt' => $shot['alt'],
            'role' => 'service',
            'focus' => 'center',
        ];
    }
}
