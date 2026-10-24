<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseLevel;

class CourseController extends Controller
{
    public function index()
    {
        $levels = CourseLevel::query()
            ->with(['courses' => fn ($q) => $q->where('status', true)->orderBy('display_rank')])
            ->orderBy('display_rank')
            ->get()
            ->filter(fn ($level) => $level->courses->isNotEmpty());

        return view('frontend.courses.index', compact('levels'));
    }

    public function show(string $slug)
    {
        $course = Course::with('courseLevel')
            ->where('slug', $slug)
            ->where('status', true)
            ->whereHas('courseLevel', fn ($q) => $q->withoutTrashed())
            ->firstOrFail();

        return view('frontend.courses.show', compact('course'));
    }
}
