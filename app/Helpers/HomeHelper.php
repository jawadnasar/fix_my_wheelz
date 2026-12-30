<?php

namespace App\Helpers;

class HomeHelper
{
    public static function index()
    {
        $faqs = [
            [
                'question' => 'Do you offer 24/7 mobile tyre fitting?',
                'answer' => 'Yes. Fix My Wheelz provides emergency mobile tyre assistance day and night, including weekends and bank holidays.',
            ],
            [
                'question' => 'Where do you come to?',
                'answer' => 'We come to you: roadside, at home, at work or another safe location. Tell us where you are when you call and we will head straight to you.',
            ],
            [
                'question' => 'How long does it usually take to arrive?',
                'answer' => 'Typical arrival is often around 30-60 minutes depending on your location, traffic and how busy we are. We give you a clear estimate when you call.',
            ],
            [
                'question' => 'What vehicles do you cover?',
                'answer' => 'We cover cars, EVs, vans and 4x4s with the proper jacks, impact tools and torque equipment for the job.',
            ],
            [
                'question' => 'Can you repair a puncture or only replace tyres?',
                'answer' => 'We offer both. Where a tyre is safely repairable we can carry out a professional repair. If replacement is the safer option, we supply and fit new or part-worn tyres on the spot.',
            ],
        ];

        $meta = MetaHelper::make(
            '24/7 Mobile Tyre Fitting | Fix My Wheelz',
            '24/7 mobile tyre fitting, puncture repair and roadside help. We come to the vehicle. Call '.config('company.phone').'.',
            schema: [
                '@context' => 'https://schema.org',
                '@graph' => [
                    MetaHelper::organizationSchema(),
                    MetaHelper::faqSchema($faqs),
                ],
            ]
        );

        return view('home', [
            'meta' => $meta,
            'company' => config('company'),
            'services' => collect(ServicesCatalog::all()),
            'whyUs' => config('company.why_us'),
            'stats' => config('company.stats'),
            'faqs' => $faqs,
            'jobImages' => SiteImages::homeGallery(),
            'process' => self::process(),
            'towns' => LocationsCatalog::towns(),
        ]);
    }

    public static function process(): array
    {
        return [
            [
                'title' => 'Tell us where you are',
                'icon' => 'fa-phone',
                'description' => 'Share the location, the vehicle and what has happened to the tyre.',
            ],
            [
                'title' => 'We come to the vehicle',
                'icon' => 'fa-van-shuttle',
                'description' => 'The mobile team travels with jacks, torque tools and suitable tyre options.',
            ],
            [
                'title' => 'Repair or replace on site',
                'icon' => 'fa-wrench',
                'description' => 'A puncture is repaired when it is safe. Otherwise the tyre is replaced where the vehicle stands.',
            ],
            [
                'title' => 'You continue the journey',
                'icon' => 'fa-car-side',
                'description' => 'Wheels are torqued and checked before you drive on.',
            ],
        ];
    }
}
