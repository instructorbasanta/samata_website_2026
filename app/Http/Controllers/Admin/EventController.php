<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Models\Event;
use App\Models\EventType;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /** Types offered in the form: non-trashed ones, plus the event's current type */
    private function eventTypeOptions(?Event $event = null)
    {
        return EventType::withTrashed()
            ->where(function ($q) use ($event) {
                $q->whereNull('deleted_at');
                if ($event && $event->event_type_id) {
                    $q->orWhere('id', $event->event_type_id);
                }
            })
            ->ordered()
            ->get(['id', 'title', 'deleted_at']);
    }

    public function index(Request $request)
    {
        $events = Event::query()
            ->with('eventType')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('title', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%")
                        ->orWhere('location', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('event_type_id'), function ($query) use ($request) {
                $query->where('event_type_id', $request->event_type_id);
            })
            ->when($request->filled('period'), function ($query) use ($request) {
                match ($request->period) {
                    'upcoming' => $query->upcoming(),
                    'ongoing'  => $query->ongoing(),
                    'past'     => $query->past(),
                    default    => null,
                };
            })
            ->orderByDesc('event_start_date')
            ->orderBy('display_rank')
            ->paginate(10)
            ->withQueryString();

        $filterTypes  = EventType::withTrashed()->ordered()->get(['id', 'title']);
        $trashedCount = Event::onlyTrashed()->count();

        return view('admin.events.index', compact('events', 'filterTypes', 'trashedCount'));
    }

    public function create()
    {
        $event      = new Event();
        $eventTypes = $this->eventTypeOptions();

        return view('admin.events.create', compact('event', 'eventTypes'));
    }

    public function store(EventRequest $request)
    {
        $data = $request->validated();
        unset($data['remove_image']);
        $data['display_rank'] = $data['display_rank'] ?? 0;

        if ($request->hasFile('feature_image')) {
            $data['feature_image'] = $request->file('feature_image')->store('events', 'public');
        }

        Event::create($data);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        $event->load(['eventType', 'creator', 'updater']);

        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $eventTypes = $this->eventTypeOptions($event);

        return view('admin.events.edit', compact('event', 'eventTypes'));
    }

    public function update(EventRequest $request, Event $event)
    {
        $data = $request->validated();
        $data['display_rank'] = $data['display_rank'] ?? 0;
        $removeImage = $request->boolean('remove_image');
        unset($data['remove_image']);

        if ($request->hasFile('feature_image')) {
            $event->deleteImageFile(); // replace the old file
            $data['feature_image'] = $request->file('feature_image')->store('events', 'public');
        } elseif ($removeImage) {
            $event->deleteImageFile();
            $data['feature_image'] = null;
        } else {
            unset($data['feature_image']); // keep the current image
        }

        $event->update($data);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        $event->delete(); // soft delete (image is kept)

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event moved to trash.');
    }

    /* ---------------- Trash ---------------- */

    public function trash(Request $request)
    {
        $events = Event::onlyTrashed()
            ->with('eventType')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('title', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%")
                        ->orWhere('location', 'like', "%{$term}%");
                });
            })
            ->orderByDesc('deleted_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.trash', compact('events'));
    }

    public function restore($id)
    {
        $event = Event::onlyTrashed()->with('eventType')->findOrFail($id);

        // An event must not come back pointing at a trashed event type
        if ($event->eventType && $event->eventType->trashed()) {
            return redirect()
                ->route('admin.events.trash')
                ->with('error', "Cannot restore \"{$event->title}\" because its event type \"{$event->eventType->title}\" is in the trash. Restore the event type first.");
        }

        $event->restore();

        return redirect()
            ->route('admin.events.trash')
            ->with('success', "\"{$event->title}\" restored successfully.");
    }

    public function forceDelete($id)
    {
        $event = Event::onlyTrashed()->findOrFail($id);
        $title = $event->title;
        $event->forceDelete(); // the model event also deletes the image file

        return redirect()
            ->route('admin.events.trash')
            ->with('success', "\"{$title}\" permanently deleted.");
    }

    public function emptyTrash()
    {
        $count = Event::onlyTrashed()->count();
        Event::onlyTrashed()->get()->each->forceDelete();

        return redirect()
            ->route('admin.events.trash')
            ->with('success', "{$count} event(s) permanently deleted.");
    }
}
