<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GalleryTypeRequest;
use App\Models\GalleryType;
use Illuminate\Http\Request;

class GalleryTypeController extends Controller
{
    public function index(Request $request)
    {
            $galleryTypes = GalleryType::query()
                ->withCount('photos')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('title', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->boolean('status'));
            })
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        $trashedCount = GalleryType::onlyTrashed()->count();

        return view('admin.gallery-types.index', compact('galleryTypes', 'trashedCount'));
    }

    public function create()
    {
        $galleryType = new GalleryType();

        return view('admin.gallery-types.create', compact('galleryType'));
    }

    public function store(GalleryTypeRequest $request)
    {
        $data = $request->validated();
        unset($data['remove_image']);
        $data['status'] = $request->boolean('status');

        if ($request->hasFile('feature_image')) {
            $data['feature_image'] = $request->file('feature_image')->store('gallery-types', 'public');
        }

        GalleryType::create($data);

        return redirect()
            ->route('admin.gallery-types.index')
            ->with('success', 'Gallery type created successfully.');
    }

    public function show(GalleryType $galleryType)
    {
        $galleryType->load(['creator', 'updater']);

        return view('admin.gallery-types.show', compact('galleryType'));
    }

    public function photos(Request $request, GalleryType $galleryType)
    {
        $photos = $galleryType->photos()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('title', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->boolean('status'));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'total'   => $galleryType->photos()->count(),
            'active'  => $galleryType->photos()->where('status', true)->count(),
            'trashed' => $galleryType->photos()->onlyTrashed()->count(),
        ];

        return view('admin.gallery-types.photos', compact('galleryType', 'photos', 'stats'));
    }

    public function edit(GalleryType $galleryType)
    {
        return view('admin.gallery-types.edit', compact('galleryType'));
    }

    public function update(GalleryTypeRequest $request, GalleryType $galleryType)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $removeImage = $request->boolean('remove_image');
        unset($data['remove_image']);

        if ($request->hasFile('feature_image')) {
            $galleryType->deleteImageFile(); // replace the old file
            $data['feature_image'] = $request->file('feature_image')->store('gallery-types', 'public');
        } elseif ($removeImage) {
            $galleryType->deleteImageFile();
            $data['feature_image'] = null;
        } else {
            unset($data['feature_image']); // keep the current image
        }

        $galleryType->update($data);

        return redirect()
            ->route('admin.gallery-types.index')
            ->with('success', 'Gallery type updated successfully.');
    }

    public function destroy(GalleryType $galleryType)
    {
        $galleryType->delete(); // soft delete (image is kept)

        return redirect()
            ->route('admin.gallery-types.index')
            ->with('success', 'Gallery type moved to trash.');
    }

    /* ---------------- Trash ---------------- */

    public function trash(Request $request)
    {
        $galleryTypes = GalleryType::onlyTrashed()
            ->withCount('photos')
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

        return view('admin.gallery-types.trash', compact('galleryTypes'));
    }

    public function restore($id)
    {
        $galleryType = GalleryType::onlyTrashed()->findOrFail($id);
        $galleryType->restore();

        return redirect()
            ->route('admin.gallery-types.trash')
            ->with('success', "\"{$galleryType->title}\" restored successfully.");
    }

    public function forceDelete($id)
    {
        $galleryType = GalleryType::onlyTrashed()->findOrFail($id);

        // Includes photos in the trash, because the foreign key counts them too
        if ($galleryType->photos()->withTrashed()->exists()) {
            return redirect()
                ->route('admin.gallery-types.trash')
                ->with('error', "Cannot permanently delete \"{$galleryType->title}\" because photos still belong to it (including photos in the trash).");
        }

        $title = $galleryType->title;
        $galleryType->forceDelete(); // the model event also deletes the image file

        return redirect()
            ->route('admin.gallery-types.trash')
            ->with('success', "\"{$title}\" permanently deleted.");
    }

    public function emptyTrash()
    {
        $deleted = 0;
        $skipped = 0;

        GalleryType::onlyTrashed()->get()->each(function ($galleryType) use (&$deleted, &$skipped) {
            if ($galleryType->photos()->withTrashed()->exists()) {
                $skipped++;
                return;
            }
            $galleryType->forceDelete();
            $deleted++;
        });

        $message = "{$deleted} gallery type(s) permanently deleted.";
        if ($skipped > 0) {
            $message .= " {$skipped} skipped because photos still belong to them.";
        }

        return redirect()
            ->route('admin.gallery-types.trash')
            ->with($deleted > 0 || $skipped === 0 ? 'success' : 'error', $message);
    }
}
