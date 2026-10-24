<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Models\Course;
use App\Models\CourseLevel;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /** Levels offered in the form: non-trashed ones, plus the course's current level */
    private function courseLevelOptions(?Course $course = null)
    {
        return CourseLevel::withTrashed()
            ->where(function ($q) use ($course) {
                $q->whereNull('deleted_at');
                if ($course && $course->course_level_id) {
                    $q->orWhere('id', $course->course_level_id);
                }
            })
            ->ordered()
            ->get(['id', 'title', 'deleted_at']);
    }

    public function index(Request $request)
    {
        $courses = Course::query()
            ->with('courseLevel')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('title', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('course_level_id'), function ($query) use ($request) {
                $query->where('course_level_id', $request->course_level_id);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->boolean('status'));
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        $filterLevels = CourseLevel::withTrashed()->ordered()->get(['id', 'title']);
        $trashedCount = Course::onlyTrashed()->count();

        return view('admin.courses.index', compact('courses', 'filterLevels', 'trashedCount'));
    }

    public function create()
    {
        $course       = new Course();
        $courseLevels = $this->courseLevelOptions();

        return view('admin.courses.create', compact('course', 'courseLevels'));
    }

    public function store(CourseRequest $request)
    {
        $data = $request->validated();
        unset($data['remove_image']);
        $data['status']       = $request->boolean('status');
        $data['display_rank'] = $data['display_rank'] ?? 0;

        if ($request->hasFile('feature_image')) {
            $data['feature_image'] = $request->file('feature_image')->store('courses', 'public');
        }

        Course::create($data);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course)
    {
        $course->load(['courseLevel', 'creator', 'updater']);

        return view('admin.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $courseLevels = $this->courseLevelOptions($course);

        return view('admin.courses.edit', compact('course', 'courseLevels'));
    }

    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();
        $data['status']       = $request->boolean('status');
        $data['display_rank'] = $data['display_rank'] ?? 0;
        $removeImage = $request->boolean('remove_image');
        unset($data['remove_image']);

        if ($request->hasFile('feature_image')) {
            $course->deleteImageFile(); // replace the old file
            $data['feature_image'] = $request->file('feature_image')->store('courses', 'public');
        } elseif ($removeImage) {
            $course->deleteImageFile();
            $data['feature_image'] = null;
        } else {
            unset($data['feature_image']); // keep the current image
        }

        $course->update($data);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        $course->delete(); // soft delete (image is kept)

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Course moved to trash.');
    }

    /* ---------------- Trash ---------------- */

    public function trash(Request $request)
    {
        $courses = Course::onlyTrashed()
            ->with('courseLevel')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('title', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%");
                });
            })
            ->orderByDesc('deleted_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.courses.trash', compact('courses'));
    }

    public function restore($id)
    {
        $course = Course::onlyTrashed()->with('courseLevel')->findOrFail($id);

        // A course must not come back pointing at a trashed course level
        if ($course->courseLevel && $course->courseLevel->trashed()) {
            return redirect()
                ->route('admin.courses.trash')
                ->with('error', "Cannot restore \"{$course->title}\" because its course level \"{$course->courseLevel->title}\" is in the trash. Restore the course level first.");
        }

        $course->restore();

        return redirect()
            ->route('admin.courses.trash')
            ->with('success', "\"{$course->title}\" restored successfully.");
    }

    public function forceDelete($id)
    {
        $course = Course::onlyTrashed()->findOrFail($id);
        $title = $course->title;
        $course->forceDelete(); // the model event also deletes the image file

        return redirect()
            ->route('admin.courses.trash')
            ->with('success', "\"{$title}\" permanently deleted.");
    }

    public function emptyTrash()
    {
        $count = Course::onlyTrashed()->count();
        Course::onlyTrashed()->get()->each->forceDelete();

        return redirect()
            ->route('admin.courses.trash')
            ->with('success', "{$count} course(s) permanently deleted.");
    }
}
