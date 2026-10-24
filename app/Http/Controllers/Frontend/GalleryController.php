<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\GalleryType;
use App\Models\Photo;
use App\Models\Video;

class GalleryController extends Controller
{
    public function index()
    {
        $types = GalleryType::where('status', true)->orderBy('title')->get();

        $photos = Photo::with('galleryType')
            ->where('status', true)
            ->whereHas('galleryType', fn ($q) => $q->where('status', true)->withoutTrashed())
            ->latest()
            ->get();

        $videos = Video::where('status', true)->latest()->get();

        return view('frontend.gallery.index', compact('types', 'photos', 'videos'));
    }
}
