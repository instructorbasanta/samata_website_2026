<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventType;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $types = EventType::orderBy('display_rank')->get();
        $active = $request->query('type');

        $events = Event::with('eventType')
            ->whereHas('eventType', function ($q) use ($active) {
                $q->withoutTrashed();
                if ($active) {
                    $q->where('slug', $active);
                }
            })
            ->orderByDesc('event_start_date')
            ->paginate(9)
            ->withQueryString();

        return view('frontend.events.index', compact('events', 'types', 'active'));
    }

    public function show(string $slug)
    {
        $event = Event::with('eventType')
            ->where('slug', $slug)
            ->whereHas('eventType', fn ($q) => $q->withoutTrashed())
            ->firstOrFail();

        return view('frontend.events.show', compact('event'));
    }
}
