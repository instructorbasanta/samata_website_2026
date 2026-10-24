<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageRequest;
use App\Models\Page;
use App\Models\PageType;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /** Page types offered in the form: active ones, plus the page's current type */
    private function pageTypeOptions(?Page $page = null)
    {
        return PageType::withTrashed()
            ->where(function ($q) use ($page) {
                $q->where(function ($a) {
                    $a->where('status', true)->whereNull('deleted_at');
                });
                if ($page && $page->page_type_id) {
                    $q->orWhere('id', $page->page_type_id);
                }
            })
            ->orderBy('title')
            ->get(['id', 'title', 'status', 'deleted_at']);
    }

    public function index(Request $request)
    {
        $pages = Page::query()
            ->with('pageType')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('title', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('page_type_id'), function ($query) use ($request) {
                $query->where('page_type_id', $request->page_type_id);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->boolean('status'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $filterTypes  = PageType::orderBy('title')->get(['id', 'title']);
        $trashedCount = Page::onlyTrashed()->count();

        return view('admin.pages.index', compact('pages', 'filterTypes', 'trashedCount'));
    }

    public function create()
    {
        $page      = new Page();
        $pageTypes = $this->pageTypeOptions();

        return view('admin.pages.create', compact('page', 'pageTypes'));
    }

    public function store(PageRequest $request)
    {
        $data = $request->validated();
        unset($data['remove_image']);
        $data['status'] = $request->boolean('status');

        if ($request->hasFile('feature_image')) {
            $data['feature_image'] = $request->file('feature_image')->store('pages', 'public');
        }

        Page::create($data);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Page created successfully.');
    }

    public function show(Page $page)
    {
        $page->load(['pageType', 'creator', 'updater']);

        return view('admin.pages.show', compact('page'));
    }

    public function edit(Page $page)
    {
        $pageTypes = $this->pageTypeOptions($page);

        return view('admin.pages.edit', compact('page', 'pageTypes'));
    }

    public function update(PageRequest $request, Page $page)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $removeImage = $request->boolean('remove_image');
        unset($data['remove_image']);

        if ($request->hasFile('feature_image')) {
            $page->deleteImageFile(); // replace the old file
            $data['feature_image'] = $request->file('feature_image')->store('pages', 'public');
        } elseif ($removeImage) {
            $page->deleteImageFile();
            $data['feature_image'] = null;
        } else {
            unset($data['feature_image']); // keep the current image
        }

        $page->update($data);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Page updated successfully.');
    }

    public function destroy(Page $page)
    {
        $page->delete(); // soft delete (image is kept)

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Page moved to trash.');
    }

    /* ---------------- Trash ---------------- */

    public function trash(Request $request)
    {
        $pages = Page::onlyTrashed()
            ->with('pageType')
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

        return view('admin.pages.trash', compact('pages'));
    }

    public function restore($id)
    {
        $page = Page::onlyTrashed()->with('pageType')->findOrFail($id);

        // A page must not come back pointing at a trashed page type
        if ($page->pageType && $page->pageType->trashed()) {
            return redirect()
                ->route('admin.pages.trash')
                ->with('error', "Cannot restore \"{$page->title}\" because its page type \"{$page->pageType->title}\" is in the trash. Restore the page type first.");
        }

        $page->restore();

        return redirect()
            ->route('admin.pages.trash')
            ->with('success', "\"{$page->title}\" restored successfully.");
    }

    public function forceDelete($id)
    {
        $page = Page::onlyTrashed()->findOrFail($id);
        $title = $page->title;
        $page->forceDelete(); // the model event also deletes the image file

        return redirect()
            ->route('admin.pages.trash')
            ->with('success', "\"{$title}\" permanently deleted.");
    }

    public function emptyTrash()
    {
        $count = Page::onlyTrashed()->count();
        Page::onlyTrashed()->get()->each->forceDelete();

        return redirect()
            ->route('admin.pages.trash')
            ->with('success', "{$count} page(s) permanently deleted.");
    }
}
