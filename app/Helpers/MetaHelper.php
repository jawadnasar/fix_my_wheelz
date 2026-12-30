<?php

namespace App\Helpers;

class MetaHelper
{
    public static function make(
        string $title,
        ?string $description = null,
        ?string $image = null,
        ?string $type = 'website',
        ?array $schema = null,
    ): array {
        $company = config('company');
        $description = $description ?? $company['description'];
        if (mb_strlen($description) > 160) {
            $description = rtrim(mb_substr($description, 0, 157)).'...';
        }
        $image = self::absoluteUrl($image ?? SiteImages::src('hero'));
        $url = self::absoluteUrl(url()->current());

        return [
            'title' => $title,
            'description' => $description,
            'image' => $image,
            'url' => $url,
            'type' => $type,
            'schema' => $schema ?? self::organizationSchema(),
        ];
    }

    public static function publicUrl(): string
    {
        return rtrim((string) config('company.url'), '/');
    }

    public static function absoluteUrl(string $url): string
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $path = parse_url($url, PHP_URL_PATH) ?: '/';
        $query = parse_url($url, PHP_URL_QUERY);
        $suffix = $path.($query ? '?'.$query : '');

        if (in_array($host, ['localhost', '127.0.0.1'], true)) {
            $suffix = (preg_replace('#^/(Leaside|fixmywheelz|fix_my_wheelz)/public#', '', $path) ?: '/').($query ? '?'.$query : '');

            return rtrim(self::publicUrl(), '/').$suffix;
        }

        $publicHost = strtolower((string) parse_url(self::publicUrl(), PHP_URL_HOST));
        $publicHosts = array_values(array_filter([
            $publicHost,
            $publicHost !== '' ? 'www.'.$publicHost : null,
        ]));

        if ($publicHost !== '' && in_array($host, $publicHosts, true)) {
            return rtrim(self::publicUrl(), '/').$suffix;
        }

        return $url;
    }

    public static function organizationSchema(): array
    {
        $company = config('company');

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'AutomotiveBusiness',
            'name' => $company['name'],
            'url' => self::publicUrl(),
            'logo' => self::absoluteUrl(asset($company['logo'])),
            'image' => self::absoluteUrl(SiteImages::src('hero')),
            'description' => $company['description'],
            'telephone' => $company['phone'],
            'areaServed' => collect(LocationsCatalog::towns())->map(fn (array $town) => [
                '@type' => 'City',
                'name' => $town['name'],
            ])->values()->all(),
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => [
                    'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday',
                ],
                'opens' => '00:00',
                'closes' => '23:59',
            ],
            'priceRange' => '££',
            'currenciesAccepted' => 'GBP',
            'paymentAccepted' => 'Cash, Credit Card, Debit Card',
        ];

        if (! empty($company['email'])) {
            $schema['email'] = $company['email'];
        }

        $sameAs = array_values(array_filter($company['social'] ?? []));
        if ($sameAs) {
            $schema['sameAs'] = $sameAs;
        }

        return $schema;
    }

    public static function serviceSchema(array $service): array
    {
        $company = config('company');

        return [
            '@type' => 'Service',
            'name' => $service['title'],
            'description' => $service['short_description'],
            'serviceType' => $service['title'],
            'url' => self::absoluteUrl(route('services.show', $service['slug'])),
            'areaServed' => collect(LocationsCatalog::towns())->map(fn (array $town) => [
                '@type' => 'City',
                'name' => $town['name'],
            ])->values()->all(),
            'provider' => [
                '@type' => 'AutomotiveBusiness',
                'name' => $company['name'],
                'telephone' => $company['phone'],
                'url' => self::publicUrl(),
            ],
        ];
    }

    public static function breadcrumbSchema(array $items): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn ($item, $index) => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['label'],
                'item' => self::absoluteUrl($item['url']),
            ])->all(),
        ];
    }

    public static function faqSchema(array $faqs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($faqs)->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ])->values()->all(),
        ];
    }
}
