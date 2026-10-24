<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VideoRequest;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $videos = Video::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('title', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%")
                        ->orWhere('url', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->boolean('status'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $trashedCount = Video::onlyTrashed()->count();

        return view('admin.videos.index', compact('videos', 'trashedCount'));
    }

    public function create()
    {
        $video = new Video();

        return view('admin.videos.create', compact('video'));
    }

    public function store(VideoRequest $request)
    {
        $data = $request->validated();
        unset($data['remove_image']);
        $data['status'] = $request->boolean('status');

        if ($request->hasFile('feature_image')) {
            $data['feature_image'] = $request->file('feature_image')->store('videos', 'public');
        }

        Video::create($data);

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video created successfully.');
    }

    public function show(Video $video)
    {
        $video->load(['creator', 'updater']);

        return view('admin.videos.show', compact('video'));
    }

    public function edit(Video $video)
    {
        return view('admin.videos.edit', compact('video'));
    }

    public function update(VideoRequest $request, Video $video)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $removeImage = $request->boolean('remove_image');
        unset($data['remove_image']);

        if ($request->hasFile('feature_image')) {
            $video->deleteImageFile(); // replace the old file
            $data['feature_image'] = $request->file('feature_image')->store('videos', 'public');
        } elseif ($removeImage) {
            $video->deleteImageFile();
            $data['feature_image'] = null;
        } else {
            unset($data['feature_image']); // keep the current image
        }

        $video->update($data);

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video updated successfully.');
    }

    public function destroy(Video $video)
    {
        $video->delete(); // soft delete (image is kept)

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video moved to trash.');
    }

    /* ---------------- Trash ---------------- */

    public function trash(Request $request)
    {
        $videos = Video::onlyTrashed()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('title', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%")
                        ->orWhere('url', 'like', "%{$term}%");
                });
            })
            ->orderByDesc('deleted_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.videos.trash', compact('videos'));
    }

    public function restore($id)
    {
        $video = Video::onlyTrashed()->findOrFail($id);
        $video->restore();

        return redirect()
            ->route('admin.videos.trash')
            ->with('success', "\"{$video->title}\" restored successfully.");
    }

    public function forceDelete($id)
    {
        $video = Video::onlyTrashed()->findOrFail($id);
        $title = $video->title;
        $video->forceDelete(); // the model event also deletes the image file

        return redirect()
            ->route('admin.videos.trash')
            ->with('success', "\"{$title}\" permanently deleted.");
    }

    public function emptyTrash()
    {
        $count = Video::onlyTrashed()->count();
        Video::onlyTrashed()->get()->each->forceDelete();

        return redirect()
            ->route('admin.videos.trash')
            ->with('success', "{$count} video(s) permanently deleted.");
    }
}
