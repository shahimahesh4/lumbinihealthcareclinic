<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\HomepageHero;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $homepageHero = HomepageHero::query()->first();
        $doctors = Doctor::query()
            ->where('is_active', true)
            ->with('service')
            ->orderBy('display_order')
            ->take(3)
            ->get();
        $featuredDoctor = $doctors->first();
        $testimonial = Testimonial::query()->where('is_active', true)->latest()->first();
        $aboutPage = Page::query()->published()->where('slug', 'about')->first();
        $siteSetting = SiteSetting::query()->first();

        if ($aboutPage) {
            return view('pages.about', compact('aboutPage', 'homepageHero', 'doctors', 'testimonial', 'siteSetting'));
        }

        return view('about', compact('homepageHero', 'doctors', 'featuredDoctor', 'testimonial', 'siteSetting'));
    }
}
