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
        $services = Service::where('is_featured', true)->orderBy('display_order')->get();
        $testimonials = Testimonial::where('is_active', true)->get();
        $blogPosts = BlogPost::where('is_published', true)->orderByDesc('published_at')->take(3)->get();
        $sliders = Slider::active()->ordered()->get();
        $homepageHero = HomepageHero::query()->first();
        $galleryAlbums = GalleryAlbum::query()->where('is_published', true)->orderBy('display_order')->take(4)->get();
        $fallbackGalleryCards = collect([
            ['image' => 'https://images.unsplash.com/photo-1606811971618-4486d14f3f99?auto=format&fit=crop&w=900&q=85', 'title' => 'Compassionate Clinical Care', 'description' => 'Modern consultations and supportive care'],
            ['image' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=900&q=85', 'title' => 'Patient Services', 'description' => 'Care designed around your needs'],
            ['image' => 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?auto=format&fit=crop&w=900&q=85', 'title' => 'Specialist Consultation', 'description' => 'Experienced clinical guidance'],
            ['image' => 'https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=900&q=85', 'title' => 'Modern Diagnostics', 'description' => 'Clear results and trusted support'],
        ]);
        $galleryCards = $galleryAlbums
            ->filter(fn (GalleryAlbum $album): bool => filled($album->cover_image_url))
            ->map(fn (GalleryAlbum $album): array => [
                'image' => $album->cover_image_url,
                'title' => $album->title,
                'description' => $album->description ?: 'Explore our clinic gallery',
            ])
            ->concat($fallbackGalleryCards)
            ->take(4)
            ->values();

        return view('welcome', compact('doctors', 'messageDoctors', 'services', 'testimonials', 'blogPosts', 'sliders', 'homepageHero', 'galleryCards'));
    }
}
