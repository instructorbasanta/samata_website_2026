<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventTypeRequest;
use App\Models\EventType;
use Illuminate\Http\Request;

class EventTypeController extends Controller
{
    public function index(Request $request)
    {
        $eventTypes = EventType::query()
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

        $trashedCount = EventType::onlyTrashed()->count();

        return view('admin.event-types.index', compact('eventTypes', 'trashedCount'));
    }

    public function create()
    {
        $eventType = new EventType();

        return view('admin.event-types.create', compact('eventType'));
    }

    public function store(EventTypeRequest $request)
    {
        $data = $request->validated();
        unset($data['remove_image']);
        $data['display_rank'] = $data['display_rank'] ?? 0;

        if ($request->hasFile('feature_image')) {
            $data['feature_image'] = $request->file('feature_image')->store('event-types', 'public');
        }

        EventType::create($data);

        return redirect()
            ->route('admin.event-types.index')
            ->with('success', 'Event type created successfully.');
    }

    public function show(EventType $eventType)
    {
        $eventType->load(['creator', 'updater']);

        return view('admin.event-types.show', compact('eventType'));
    }

    public function edit(EventType $eventType)
    {
        return view('admin.event-types.edit', compact('eventType'));
    }

    public function update(EventTypeRequest $request, EventType $eventType)
    {
        $data = $request->validated();
        $data['display_rank'] = $data['display_rank'] ?? 0;
        $removeImage = $request->boolean('remove_image');
        unset($data['remove_image']);

        if ($request->hasFile('feature_image')) {
            $eventType->deleteImageFile(); // replace the old file
            $data['feature_image'] = $request->file('feature_image')->store('event-types', 'public');
        } elseif ($removeImage) {
            $eventType->deleteImageFile();
            $data['feature_image'] = null;
        } else {
            unset($data['feature_image']); // keep the current image
        }

        $eventType->update($data);

        return redirect()
            ->route('admin.event-types.index')
            ->with('success', 'Event type updated successfully.');
    }

    public function destroy(EventType $eventType)
    {
        $eventType->delete(); // soft delete (image is kept)

        return redirect()
            ->route('admin.event-types.index')
            ->with('success', 'Event type moved to trash.');
    }

    /* ---------------- Trash ---------------- */

    public function trash(Request $request)
    {
        $eventTypes = EventType::onlyTrashed()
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

        return view('admin.event-types.trash', compact('eventTypes'));
    }

    public function restore($id)
    {
        $eventType = EventType::onlyTrashed()->findOrFail($id);
        $eventType->restore();

        return redirect()
            ->route('admin.event-types.trash')
            ->with('success', "\"{$eventType->title}\" restored successfully.");
    }

    public function forceDelete($id)
    {
        $eventType = EventType::onlyTrashed()->findOrFail($id);

        // Includes events in the trash, because the foreign key counts them too
        if ($eventType->events()->withTrashed()->exists()) {
            return redirect()
                ->route('admin.event-types.trash')
                ->with('error', "Cannot permanently delete \"{$eventType->title}\" because events still belong to it (including events in the trash).");
        }

        $title = $eventType->title;
        $eventType->forceDelete(); // the model event also deletes the image file

        return redirect()
            ->route('admin.event-types.trash')
            ->with('success', "\"{$title}\" permanently deleted.");
    }

    public function emptyTrash()
    {
        $deleted = 0;
        $skipped = 0;

        EventType::onlyTrashed()->get()->each(function ($eventType) use (&$deleted, &$skipped) {
            if ($eventType->events()->withTrashed()->exists()) {
                $skipped++;
                return;
            }
            $eventType->forceDelete();
            $deleted++;
        });

        $message = "{$deleted} event type(s) permanently deleted.";
        if ($skipped > 0) {
            $message .= " {$skipped} skipped because events still belong to them.";
        }

        return redirect()
            ->route('admin.event-types.trash')
            ->with($deleted > 0 || $skipped === 0 ? 'success' : 'error', $message);
    }
}
