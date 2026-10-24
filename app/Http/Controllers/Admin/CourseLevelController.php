<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseLevelRequest;
use App\Models\CourseLevel;
use Illuminate\Http\Request;

class CourseLevelController extends Controller
{
    public function index(Request $request)
    {
        $courseLevels = CourseLevel::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('title', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%");
                });
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        $trashedCount = CourseLevel::onlyTrashed()->count();

        return view('admin.course-levels.index', compact('courseLevels', 'trashedCount'));
    }

    public function create()
    {
        $courseLevel = new CourseLevel();

        return view('admin.course-levels.create', compact('courseLevel'));
    }

    public function store(CourseLevelRequest $request)
    {
        $data = $request->validated();
        unset($data['remove_image']);
        $data['display_rank'] = $data['display_rank'] ?? 0;

        if ($request->hasFile('feature_image')) {
            $data['feature_image'] = $request->file('feature_image')->store('course-levels', 'public');
        }

        CourseLevel::create($data);

        return redirect()
            ->route('admin.course-levels.index')
            ->with('success', 'Course level created successfully.');
    }

    public function show(CourseLevel $courseLevel)
    {
        $courseLevel->load(['creator', 'updater']);

        return view('admin.course-levels.show', compact('courseLevel'));
    }

    public function edit(CourseLevel $courseLevel)
    {
        return view('admin.course-levels.edit', compact('courseLevel'));
    }

    public function update(CourseLevelRequest $request, CourseLevel $courseLevel)
    {
        $data = $request->validated();
        $data['display_rank'] = $data['display_rank'] ?? 0;
        $removeImage = $request->boolean('remove_image');
        unset($data['remove_image']);

        if ($request->hasFile('feature_image')) {
            $courseLevel->deleteImageFile(); // replace the old file
            $data['feature_image'] = $request->file('feature_image')->store('course-levels', 'public');
        } elseif ($removeImage) {
            $courseLevel->deleteImageFile();
            $data['feature_image'] = null;
        } else {
            unset($data['feature_image']); // keep the current image
        }

        $courseLevel->update($data);

        return redirect()
            ->route('admin.course-levels.index')
            ->with('success', 'Course level updated successfully.');
    }

    public function destroy(CourseLevel $courseLevel)
    {
        $courseLevel->delete(); // soft delete (image is kept)

        return redirect()
            ->route('admin.course-levels.index')
            ->with('success', 'Course level moved to trash.');
    }

    /* ---------------- Trash ---------------- */

    public function trash(Request $request)
    {
        $courseLevels = CourseLevel::onlyTrashed()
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

        return view('admin.course-levels.trash', compact('courseLevels'));
    }

    public function restore($id)
    {
        $courseLevel = CourseLevel::onlyTrashed()->findOrFail($id);
        $courseLevel->restore();

        return redirect()
            ->route('admin.course-levels.trash')
            ->with('success', "\"{$courseLevel->title}\" restored successfully.");
    }

    public function forceDelete($id)
    {
        $courseLevel = CourseLevel::onlyTrashed()->findOrFail($id);

        // Includes courses in the trash, because the foreign key counts them too
        if ($courseLevel->courses()->withTrashed()->exists()) {
            return redirect()
                ->route('admin.course-levels.trash')
                ->with('error', "Cannot permanently delete \"{$courseLevel->title}\" because courses still belong to it (including courses in the trash).");
        }

        $title = $courseLevel->title;
        $courseLevel->forceDelete(); // the model event also deletes the image file

        return redirect()
            ->route('admin.course-levels.trash')
            ->with('success', "\"{$title}\" permanently deleted.");
    }

    public function emptyTrash()
    {
        $deleted = 0;
        $skipped = 0;

        CourseLevel::onlyTrashed()->get()->each(function ($courseLevel) use (&$deleted, &$skipped) {
            if ($courseLevel->courses()->withTrashed()->exists()) {
                $skipped++;
                return;
            }
            $courseLevel->forceDelete();
            $deleted++;
        });

        $message = "{$deleted} course level(s) permanently deleted.";
        if ($skipped > 0) {
            $message .= " {$skipped} skipped because courses still belong to them.";
        }

        return redirect()
            ->route('admin.course-levels.trash')
            ->with($deleted > 0 || $skipped === 0 ? 'success' : 'error', $message);
    }
}
