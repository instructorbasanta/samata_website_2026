<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeamRequest;
use App\Models\Team;
use App\Models\TeamType;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    /** Types offered in the form: active ones, plus the member's current type */
    private function teamTypeOptions(?Team $team = null)
    {
        return TeamType::withTrashed()
            ->where(function ($q) use ($team) {
                $q->where(function ($a) {
                    $a->where('status', true)->whereNull('deleted_at');
                });
                if ($team && $team->team_type_id) {
                    $q->orWhere('id', $team->team_type_id);
                }
            })
            ->ordered()
            ->get(['id', 'title', 'status', 'deleted_at']);
    }

    public function index(Request $request)
    {
        $teams = Team::query()
            ->with('teamType')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('name', 'like', "%{$term}%")
                        ->orWhere('designation', 'like', "%{$term}%")
                        ->orWhere('academic_qualification', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('team_type_id'), function ($query) use ($request) {
                $query->where('team_type_id', $request->team_type_id);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->boolean('status'));
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        $filterTypes  = TeamType::withTrashed()->ordered()->get(['id', 'title']);
        $trashedCount = Team::onlyTrashed()->count();

        return view('admin.teams.index', compact('teams', 'filterTypes', 'trashedCount'));
    }

    public function create()
    {
        $team      = new Team();
        $teamTypes = $this->teamTypeOptions();

        return view('admin.teams.create', compact('team', 'teamTypes'));
    }

    public function store(TeamRequest $request)
    {
        $data = $request->validated();
        unset($data['remove_image']);
        $data['status']       = $request->boolean('status');
        $data['display_rank'] = $data['display_rank'] ?? 0;

        if ($request->hasFile('feature_image')) {
            $data['feature_image'] = $request->file('feature_image')->store('teams', 'public');
        }

        Team::create($data);

        return redirect()
            ->route('admin.teams.index')
            ->with('success', 'Team member created successfully.');
    }

    public function show(Team $team)
    {
        $team->load(['teamType', 'creator', 'updater']);

        return view('admin.teams.show', compact('team'));
    }

    public function edit(Team $team)
    {
        $teamTypes = $this->teamTypeOptions($team);

        return view('admin.teams.edit', compact('team', 'teamTypes'));
    }

    public function update(TeamRequest $request, Team $team)
    {
        $data = $request->validated();
        $data['status']       = $request->boolean('status');
        $data['display_rank'] = $data['display_rank'] ?? 0;
        $removeImage = $request->boolean('remove_image');
        unset($data['remove_image']);

        if ($request->hasFile('feature_image')) {
            $team->deleteImageFile(); // replace the old file
            $data['feature_image'] = $request->file('feature_image')->store('teams', 'public');
        } elseif ($removeImage) {
            $team->deleteImageFile();
            $data['feature_image'] = null;
        } else {
            unset($data['feature_image']); // keep the current image
        }

        $team->update($data);

        return redirect()
            ->route('admin.teams.index')
            ->with('success', 'Team member updated successfully.');
    }

    public function destroy(Team $team)
    {
        $team->delete(); // soft delete (image is kept)

        return redirect()
            ->route('admin.teams.index')
            ->with('success', 'Team member moved to trash.');
    }

    /* ---------------- Trash ---------------- */

    public function trash(Request $request)
    {
        $teams = Team::onlyTrashed()
            ->with('teamType')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('name', 'like', "%{$term}%")
                        ->orWhere('designation', 'like', "%{$term}%");
                });
            })
            ->orderByDesc('deleted_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.teams.trash', compact('teams'));
    }

    public function restore($id)
    {
        $team = Team::onlyTrashed()->with('teamType')->findOrFail($id);

        // A member must not come back pointing at a trashed team type
        if ($team->teamType && $team->teamType->trashed()) {
            return redirect()
                ->route('admin.teams.trash')
                ->with('error', "Cannot restore \"{$team->name}\" because its team type \"{$team->teamType->title}\" is in the trash. Restore the team type first.");
        }

        $team->restore();

        return redirect()
            ->route('admin.teams.trash')
            ->with('success', "\"{$team->name}\" restored successfully.");
    }

    public function forceDelete($id)
    {
        $team = Team::onlyTrashed()->findOrFail($id);
        $name = $team->name;
        $team->forceDelete(); // the model event also deletes the image file

        return redirect()
            ->route('admin.teams.trash')
            ->with('success', "\"{$name}\" permanently deleted.");
    }

    public function emptyTrash()
    {
        $count = Team::onlyTrashed()->count();
        Team::onlyTrashed()->get()->each->forceDelete();

        return redirect()
            ->route('admin.teams.trash')
            ->with('success', "{$count} team member(s) permanently deleted.");
    }
}
