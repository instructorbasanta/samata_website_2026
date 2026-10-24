<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageTypeRequest;
use App\Models\PageType;
use Illuminate\Http\Request;

class PageTypeController extends Controller
{
    public function index(Request $request)
    {
        $pageTypes = PageType::query()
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

        $trashedCount = PageType::onlyTrashed()->count();

        return view('admin.page-types.index', compact('pageTypes', 'trashedCount'));
    }

    public function create()
    {
        $pageType = new PageType();

        return view('admin.page-types.create', compact('pageType'));
    }

    public function store(PageTypeRequest $request)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');

        PageType::create($data);

        return redirect()
            ->route('admin.page-types.index')
            ->with('success', 'Page type created successfully.');
    }

    public function edit(PageType $pageType)
    {
        return view('admin.page-types.edit', compact('pageType'));
    }

    public function update(PageTypeRequest $request, PageType $pageType)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');

        $pageType->update($data);

        return redirect()
            ->route('admin.page-types.index')
            ->with('success', 'Page type updated successfully.');
    }

    public function destroy(PageType $pageType)
    {
        $pageType->delete(); // soft delete

        return redirect()
            ->route('admin.page-types.index')
            ->with('success', 'Page type moved to trash.');
    }

    /* ---------------- Trash ---------------- */

    public function trash(Request $request)
    {
        $pageTypes = PageType::onlyTrashed()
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

        return view('admin.page-types.trash', compact('pageTypes'));
    }

    public function restore($id)
    {
        $pageType = PageType::onlyTrashed()->findOrFail($id);
        $pageType->restore();

        return redirect()
            ->route('admin.page-types.trash')
            ->with('success', "\"{$pageType->title}\" restored successfully.");
    }

    public function forceDelete($id)
    {
        $pageType = PageType::onlyTrashed()->findOrFail($id);
        $title = $pageType->title;
        $pageType->forceDelete();

        return redirect()
            ->route('admin.page-types.trash')
            ->with('success', "\"{$title}\" permanently deleted.");
    }

    public function emptyTrash()
    {
        $count = PageType::onlyTrashed()->count();
        PageType::onlyTrashed()->get()->each->forceDelete();

        return redirect()
            ->route('admin.page-types.trash')
            ->with('success', "{$count} page type(s) permanently deleted.");
    }
}
