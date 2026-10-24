<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeamTypeRequest;
use App\Models\TeamType;
use Illuminate\Http\Request;

class TeamTypeController extends Controller
{
    public function index(Request $request)
    {
        $teamTypes = TeamType::query()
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
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        $trashedCount = TeamType::onlyTrashed()->count();

        return view('admin.team-types.index', compact('teamTypes', 'trashedCount'));
    }

    public function create()
    {
        $teamType = new TeamType();

        return view('admin.team-types.create', compact('teamType'));
    }

    public function store(TeamTypeRequest $request)
    {
        $data = $request->validated();
        $data['status']       = $request->boolean('status');
        $data['display_rank'] = $data['display_rank'] ?? 0;
        $data['image']        = $request->file('image')->store('team-types', 'public');

        TeamType::create($data);

        return redirect()
            ->route('admin.team-types.index')
            ->with('success', 'Team type created successfully.');
    }

    public function show(TeamType $teamType)
    {
        $teamType->load(['creator', 'updater']);

        return view('admin.team-types.show', compact('teamType'));
    }

    public function edit(TeamType $teamType)
    {
        return view('admin.team-types.edit', compact('teamType'));
    }

    public function update(TeamTypeRequest $request, TeamType $teamType)
    {
        $data = $request->validated();
        $data['status']       = $request->boolean('status');
        $data['display_rank'] = $data['display_rank'] ?? 0;

        if ($request->hasFile('image')) {
            $teamType->deleteImageFile(); // remove the old file
            $data['image'] = $request->file('image')->store('team-types', 'public');
        } else {
            unset($data['image']); // keep the current image
        }

        $teamType->update($data);

        return redirect()
            ->route('admin.team-types.index')
            ->with('success', 'Team type updated successfully.');
    }

    public function destroy(TeamType $teamType)
    {
        $teamType->delete(); // soft delete (image is kept)

        return redirect()
            ->route('admin.team-types.index')
            ->with('success', 'Team type moved to trash.');
    }

    /* ---------------- Trash ---------------- */

    public function trash(Request $request)
    {
        $teamTypes = TeamType::onlyTrashed()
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

        return view('admin.team-types.trash', compact('teamTypes'));
    }

    public function restore($id)
    {
        $teamType = TeamType::onlyTrashed()->findOrFail($id);
        $teamType->restore();

        return redirect()
            ->route('admin.team-types.trash')
            ->with('success', "\"{$teamType->title}\" restored successfully.");
    }

    public function forceDelete($id)
    {
        $teamType = TeamType::onlyTrashed()->findOrFail($id);

        // Includes members in the trash, because the foreign key counts them too
        if ($teamType->teams()->withTrashed()->exists()) {
            return redirect()
                ->route('admin.team-types.trash')
                ->with('error', "Cannot permanently delete \"{$teamType->title}\" because team members still belong to it (including members in the trash).");
        }

        $title = $teamType->title;
        $teamType->forceDelete(); // the model event also deletes the image file

        return redirect()
            ->route('admin.team-types.trash')
            ->with('success', "\"{$title}\" permanently deleted.");
    }

    public function emptyTrash()
    {
        $deleted = 0;
        $skipped = 0;

        TeamType::onlyTrashed()->get()->each(function ($teamType) use (&$deleted, &$skipped) {
            if ($teamType->teams()->withTrashed()->exists()) {
                $skipped++;
                return;
            }
            $teamType->forceDelete();
            $deleted++;
        });

        $message = "{$deleted} team type(s) permanently deleted.";
        if ($skipped > 0) {
            $message .= " {$skipped} skipped because team members still belong to them.";
        }

        return redirect()
            ->route('admin.team-types.trash')
            ->with($deleted > 0 || $skipped === 0 ? 'success' : 'error', $message);
    }
}
