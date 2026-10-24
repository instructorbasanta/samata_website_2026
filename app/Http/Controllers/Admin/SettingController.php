<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        $settings = Setting::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('title', 'like', "%{$term}%")
                        ->orWhere('key', 'like', "%{$term}%")
                        ->orWhere('value', 'like', "%{$term}%");
                });
            })
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        $trashedCount = Setting::onlyTrashed()->count();

        return view('admin.settings.index', compact('settings', 'trashedCount'));
    }

    public function create()
    {
        $setting = new Setting(['status' => true]);

        return view('admin.settings.create', compact('setting'));
    }

    public function store(SettingRequest $request)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');

        Setting::create($data);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Setting created successfully.');
    }

    public function edit(Setting $setting)
    {
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(SettingRequest $request, Setting $setting)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');

        $setting->update($data);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Setting updated successfully.');
    }

    public function destroy(Setting $setting)
    {
        $setting->delete(); // soft delete

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Setting moved to trash.');
    }

    public function trash(Request $request)
    {
        $settings = Setting::onlyTrashed()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('title', 'like', "%{$term}%")
                        ->orWhere('key', 'like', "%{$term}%");
                });
            })
            ->orderByDesc('deleted_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.settings.trash', compact('settings'));
    }

    public function restore($id)
    {
        $setting = Setting::onlyTrashed()->findOrFail($id);
        $setting->restore();

        return redirect()
            ->route('admin.settings.trash')
            ->with('success', "\"{$setting->title}\" restored successfully.");
    }

    public function forceDelete($id)
    {
        $setting = Setting::onlyTrashed()->findOrFail($id);
        $title = $setting->title;
        $setting->forceDelete();

        return redirect()
            ->route('admin.settings.trash')
            ->with('success', "\"{$title}\" permanently deleted.");
    }

    public function emptyTrash()
    {
        $count = Setting::onlyTrashed()->count();
        Setting::onlyTrashed()->get()->each->forceDelete();

        return redirect()
            ->route('admin.settings.trash')
            ->with('success', "{$count} setting(s) permanently deleted.");
    }
}
