<?php

namespace App\Http\Controllers;

use App\Models\GalleryAlbum;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $albums = GalleryAlbum::query()->where('is_published', true)->orderBy('display_order')->get();
        return view('gallery.index', compact('albums'));
    }
}
