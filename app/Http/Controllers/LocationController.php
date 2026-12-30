<?php

namespace App\Http\Controllers;

use App\Helpers\LocationHelper;

class LocationController extends Controller
{
    public function index()
    {
        return LocationHelper::index();
    }

    public function show(string $slug)
    {
        return LocationHelper::show($slug);
    }
}
