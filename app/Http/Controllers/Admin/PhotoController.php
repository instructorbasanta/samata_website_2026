<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PhotoRequest;
use App\Models\GalleryType;
use App\Models\Photo;
use Illuminate\Http\Request;
use App\Http\Requests\PhotoBulkRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class PhotoController extends Controller
{
    /** Types offered in the form: active ones, plus the photo's current type */
    private function galleryTypeOptions(?Photo $photo = null)
    {
        return GalleryType::withTrashed()
            ->where(function ($q) use ($photo) {
                $q->where(function ($a) {
                    $a->where('status', true)->whereNull('deleted_at');
                });
                if ($photo && $photo->gallery_category_id) {
                    $q->orWhere('id', $photo->gallery_category_id);
                }
            })
            ->orderBy('title')
            ->get(['id', 'title', 'status', 'deleted_at']);
    }

    public function index(Request $request)
    {
        $photos = Photo::query()
            ->with('galleryType')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('title', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('gallery_category_id'), function ($query) use ($request) {
                $query->where('gallery_category_id', $request->gallery_category_id);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->boolean('status'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $filterTypes  = GalleryType::withTrashed()->orderBy('title')->get(['id', 'title']);
        $trashedCount = Photo::onlyTrashed()->count();

        return view('admin.photos.index', compact('photos', 'filterTypes', 'trashedCount'));
    }

    public function create()
    {
        $photo        = new Photo();
        $galleryTypes = $this->galleryTypeOptions();

        return view('admin.photos.create', compact('photo', 'galleryTypes'));
    }

    public function store(PhotoRequest $request)
    {
        $data = $request->validated();
        unset($data['image'], $data['thumb_image'], $data['remove_thumb']);
        $data['status'] = $request->boolean('status');

        $data['image'] = $request->file('image')->store('photos', 'public');

        if ($request->hasFile('thumb_image')) {
            $data['thumb_image'] = $request->file('thumb_image')->store('photos/thumbs', 'public');
        }

        Photo::create($data);

        return redirect()
            ->route('admin.photos.index')
            ->with('success', 'Photo created successfully.');
    }

    public function show(Photo $photo)
    {
        $photo->load(['galleryType', 'creator', 'updater']);

        return view('admin.photos.show', compact('photo'));
    }

    public function edit(Photo $photo)
    {
        $galleryTypes = $this->galleryTypeOptions($photo);

        return view('admin.photos.edit', compact('photo', 'galleryTypes'));
    }

    public function update(PhotoRequest $request, Photo $photo)
    {
        $data = $request->validated();
        $removeThumb = $request->boolean('remove_thumb');
        unset($data['image'], $data['thumb_image'], $data['remove_thumb']);
        $data['status'] = $request->boolean('status');

        $oldImage = $photo->image;
        $oldThumb = $photo->thumb_image;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('photos', 'public');
        }

        if ($request->hasFile('thumb_image')) {
            $data['thumb_image'] = $request->file('thumb_image')->store('photos/thumbs', 'public');
        } elseif ($removeThumb) {
            $data['thumb_image'] = null;
        }

        $photo->update($data);

        // Delete the replaced files only after the update succeeded
        if (isset($data['image'])) {
            Photo::deleteStoredFile($oldImage);
        }
        if (array_key_exists('thumb_image', $data)) {
            Photo::deleteStoredFile($oldThumb);
        }

        return redirect()
            ->route('admin.photos.index')
            ->with('success', 'Photo updated successfully.');
    }

    public function destroy(Photo $photo)
    {
        $photo->delete(); // soft delete (files are kept)

        return redirect()
            ->route('admin.photos.index')
            ->with('success', 'Photo moved to trash.');
    }

    /* ---------------- Trash ---------------- */

    public function trash(Request $request)
    {
        $photos = Photo::onlyTrashed()
            ->with('galleryType')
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

        return view('admin.photos.trash', compact('photos'));
    }

    public function restore($id)
    {
        $photo = Photo::onlyTrashed()->with('galleryType')->findOrFail($id);

        // A photo must not come back pointing at a trashed gallery type
        if ($photo->galleryType && $photo->galleryType->trashed()) {
            return redirect()
                ->route('admin.photos.trash')
                ->with('error', "Cannot restore \"{$photo->title}\" because its gallery type \"{$photo->galleryType->title}\" is in the trash. Restore the gallery type first.");
        }

        $photo->restore();

        return redirect()
            ->route('admin.photos.trash')
            ->with('success', "\"{$photo->title}\" restored successfully.");
    }

    public function forceDelete($id)
    {
        $photo = Photo::onlyTrashed()->findOrFail($id);
        $title = $photo->title;
        $photo->forceDelete(); // the model event also deletes both files

        return redirect()
            ->route('admin.photos.trash')
            ->with('success', "\"{$title}\" permanently deleted.");
    }

    public function emptyTrash()
    {
        $count = Photo::onlyTrashed()->count();
        Photo::onlyTrashed()->get()->each->forceDelete();

        return redirect()
            ->route('admin.photos.trash')
            ->with('success', "{$count} photo(s) permanently deleted.");
    }

    public function bulkCreate()
    {
        $galleryTypes = $this->galleryTypeOptions();

        return view('admin.photos.bulk-create', compact('galleryTypes'));
    }

    public function bulkStore(PhotoBulkRequest $request)
    {
        $files  = array_values($request->file('images', []));
        $titles = array_values($request->input('titles', []));
        $typeId = (int) $request->input('gallery_category_id');
        $status = $request->boolean('status');

        $storedPaths = [];
        $usedSlugs   = [];

        try {
            // All-or-nothing: either every photo is saved, or none
            DB::transaction(function () use ($files, $titles, $typeId, $status, &$storedPaths, &$usedSlugs) {
                foreach ($files as $i => $file) {
                    $title = $this->resolveTitle($titles[$i] ?? null, $file);
                    $path  = $file->store('photos', 'public');
                    $storedPaths[] = $path;

                    Photo::create([
                        'gallery_category_id' => $typeId,
                        'title'               => $title,
                        'slug'                => $this->uniqueSlug($title, $usedSlugs),
                        'image'               => $path,
                        'status'              => $status,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            // Remove any files already written before the failure
            foreach ($storedPaths as $path) {
                Photo::deleteStoredFile($path);
            }
            report($e);

            return back()
                ->withInput()
                ->with('error', 'The upload failed and no photos were saved. Please try again.');
        }

        $count = count($files);

        return redirect()
            ->route('admin.photos.index', ['gallery_category_id' => $typeId])
            ->with('success', $count . ' ' . Str::plural('photo', $count) . ' uploaded successfully.');
    }

    /** Uses the typed title, or builds one from the file name ("sports-day_01.jpg" becomes "Sports Day 01") */
    private function resolveTitle(?string $given, UploadedFile $file): string
    {
        $title = trim((string) $given);

        if ($title === '') {
            $title = (string) Str::of(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                ->replace(['-', '_'], ' ')
                ->squish()
                ->title();
        }

        return Str::limit($title !== '' ? $title : 'Photo', 255, '');
    }

    /** Slug that is unique in the database (trashed rows included) and within this batch: sports-day, sports-day-2, ... */
    private function uniqueSlug(string $title, array &$used): string
    {
        $base = Str::limit(Str::slug($title), 240, '') ?: 'photo';
        $slug = $base;
        $n    = 2;

        while (in_array($slug, $used, true) || Photo::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $n++;
        }

        $used[] = $slug;

        return $slug;
    }
}
