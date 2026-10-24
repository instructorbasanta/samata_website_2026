<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Event;
use App\Models\Photo;
use App\Models\Team;

class HomeController extends Controller
{
    public function index()
    {
        $courses = Course::with('courseLevel')
            ->where('status', true)
            ->whereHas('courseLevel', fn ($q) => $q->withoutTrashed())
            ->orderBy('display_rank')
            ->take(3)->get();

        $events = Event::with('eventType')
            ->upcoming()
            ->whereHas('eventType', fn ($q) => $q->withoutTrashed())
            ->orderBy('event_start_date')
            ->take(3)->get();

        $photos = Photo::with('galleryType')
            ->where('status', true)
            ->whereHas('galleryType', fn ($q) => $q->where('status', true)->withoutTrashed())
            ->latest()
            ->take(4)->get();

        $principal = Team::query()
            ->where('status', true)
            ->whereHas('teamType', fn ($q) => $q->where('slug', 'principal')->withoutTrashed())
            ->orderBy('display_rank')
            ->first();

        return view('frontend.home.index', compact('courses', 'events', 'photos', 'principal'));
    }
}
