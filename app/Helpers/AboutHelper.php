<?php

namespace App\Helpers;

class AboutHelper
{
    public static function aboutUs()
    {
        $meta = MetaHelper::make(
            'About Fix My Wheelz | Mobile Tyre Fitters',
            'Fix My Wheelz is a mobile tyre fitting team. We come to the vehicle for emergency callouts, replacements, puncture repairs and roadside assistance.'
        );

        return view('about_us', [
            'meta' => $meta,
            'company' => config('company'),
            'whyUs' => config('company.why_us'),
        ]);
    }

    public static function Testimonials()
    {
        $meta = MetaHelper::make(
            'Customer Feedback | ' . config('company.name'),
            'How to share feedback about a visit from Fix My Wheelz. We only publish customer quotes when they are genuine.'
        );

        return view('testimonials', compact('meta'));
    }

    public static function Team()
    {
        $meta = MetaHelper::make(
            'The Mobile Team | ' . config('company.name'),
            'How the Fix My Wheelz team attends a job: one call, the right kit, and fitting carried out at your vehicle.'
        );

        return view('team', compact('meta'));
    }
}
