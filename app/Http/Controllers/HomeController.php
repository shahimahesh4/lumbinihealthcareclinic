<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\HomepageHero;
use App\Models\Service;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Models\BlogPost;
use App\Models\GalleryAlbum;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $doctors = Doctor::where('is_active', true)->orderBy('display_order')->get();
        $messageDoctors = $doctors->where('is_featured', true)->values();

        if ($messageDoctors->isEmpty()) {
            $messageDoctors = $doctors;
        }
        $services = Service::published()->where('is_featured', true)->orderBy('display_order')->get();
        $quickServices = $services->take(3)->values();
        $testimonials = Testimonial::where('is_active', true)->get();
        $blogPosts = BlogPost::where('is_published', true)->orderByDesc('published_at')->take(3)->get();
        $sliders = Slider::active()->ordered()->get();
        $homepageHero = HomepageHero::query()->first();
        $galleryCards = GalleryAlbum::query()
            ->where('is_published', true)
            ->orderBy('display_order')
            ->get()
            ->flatMap(function (GalleryAlbum $album) {
                return collect($album->imageUrls())
                    ->map(fn (string $image): array => [
                        'image' => $image,
                        'title' => $album->title,
                        'description' => $album->description ?: 'Explore our clinic gallery',
                    ]);
            })
            ->unique('image')
            ->take(4)
            ->values();

        return view('welcome', compact('doctors', 'messageDoctors', 'services', 'quickServices', 'testimonials', 'blogPosts', 'sliders', 'homepageHero', 'galleryCards'));
    }
}
