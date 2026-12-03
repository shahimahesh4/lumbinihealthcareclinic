<?php

namespace App\Providers;

use App\Models\SiteSetting;
use App\Models\Slider;
use App\Models\HomepageHero;
use App\Models\GalleryAlbum;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\HeaderMenuItem;
use App\Services\ImageOptimizer;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['welcome', 'layouts.app'], function ($view): void {
            $view->with([
                'siteSetting' => SiteSetting::query()->first(),
                'headerMenuItems' => HeaderMenuItem::query()->where('is_active', true)->orderBy('display_order')->get(),
            ]);
        });

        Slider::saved(function (Slider $slider): void {
            if ($slider->wasRecentlyCreated || $slider->wasChanged(['image_path', 'mobile_image_path', 'tablet_image_path', 'desktop_image_max_width'])) {
                $optimizer = app(ImageOptimizer::class);
                $optimizer->optimize($slider->image_path, $slider->desktop_image_max_width ?: 1920);
                $optimizer->optimize($slider->mobile_image_path, 900);
                $optimizer->optimize($slider->tablet_image_path, 1400);
            }
        });

        HomepageHero::saved(function (HomepageHero $hero): void {
            if ($hero->wasRecentlyCreated || $hero->wasChanged(['image_path', 'about_image_path', 'about_doctor_image_path'])) {
                $optimizer = app(ImageOptimizer::class);
                $optimizer->optimize($hero->image_path, 1200);
                $optimizer->optimize($hero->about_image_path, 1600);
                $optimizer->optimize($hero->about_doctor_image_path, 600);
            }
        });

        GalleryAlbum::saved(function (GalleryAlbum $album): void {
            if ($album->wasRecentlyCreated || $album->wasChanged(['cover_image', 'images'])) {
                $optimizer = app(ImageOptimizer::class);
                $optimizer->optimize($album->cover_image, 1600);
                $optimizer->optimizeMany($album->images, 1600);
            }
        });

        SiteSetting::saved(function (SiteSetting $settings): void {
            if ($settings->wasRecentlyCreated || $settings->wasChanged('logo_path')) {
                app(ImageOptimizer::class)->optimize($settings->logo_path, 600);
            }
        });

        Doctor::saved(function (Doctor $doctor): void {
            if ($doctor->wasRecentlyCreated || $doctor->wasChanged('image_url')) {
                app(ImageOptimizer::class)->optimize($doctor->image_url, 1200);
            }
        });

        Service::saved(function (Service $service): void {
            if ($service->wasRecentlyCreated || $service->wasChanged('image_url')) {
                app(ImageOptimizer::class)->optimize($service->image_url, 1400);
            }
        });
    }
}
