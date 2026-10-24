<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $contacts = Contact::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%")
                        ->orWhere('subject', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->boolean('status'));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $pendingCount = Contact::pending()->count();
        $trashedCount = Contact::onlyTrashed()->count();

        return view('admin.contacts.index', compact('contacts', 'pendingCount', 'trashedCount'));
    }

    public function show(Contact $contact)
    {
        return view('admin.contacts.show', compact('contact'));
    }

    public function edit(Contact $contact)
    {
        return view('admin.contacts.edit', compact('contact'));
    }

    public function update(ContactRequest $request, Contact $contact)
    {
        // Explicit array: name, email, phone, subject and message can never be changed from here
        $contact->update([
            'status'   => $request->boolean('status'),
            'response' => $request->filled('response') ? trim($request->input('response')) : null,
        ]);

        return redirect()
            ->route('admin.contacts.show', $contact)
            ->with('success', 'Contact message updated successfully.');
    }

    /** One-click Pending / Resolved switch from the list or details page */
    public function toggleStatus(Contact $contact)
    {
        $contact->update(['status' => ! $contact->status]);

        return back()->with(
            'success',
            $contact->status ? 'Message marked as resolved.' : 'Message marked as pending.'
        );
    }

    public function destroy(Contact $contact)
    {
        $contact->delete(); // soft delete

        return redirect()
            ->route('admin.contacts.index')
            ->with('success', 'Contact message moved to trash.');
    }

    /* ---------------- Trash ---------------- */

    public function trash(Request $request)
    {
        $contacts = Contact::onlyTrashed()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;
                $query->where(function ($w) use ($term) {
                    $w->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('subject', 'like', "%{$term}%");
                });
            })
            ->orderByDesc('deleted_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.contacts.trash', compact('contacts'));
    }

    public function restore($id)
    {
        $contact = Contact::onlyTrashed()->findOrFail($id);
        $contact->restore();

        return redirect()
            ->route('admin.contacts.trash')
            ->with('success', "Message from \"{$contact->name}\" restored successfully.");
    }

    public function forceDelete($id)
    {
        $contact = Contact::onlyTrashed()->findOrFail($id);
        $name = $contact->name;
        $contact->forceDelete();

        return redirect()
            ->route('admin.contacts.trash')
            ->with('success', "Message from \"{$name}\" permanently deleted.");
    }

    public function emptyTrash()
    {
        $count = Contact::onlyTrashed()->count();
        Contact::onlyTrashed()->get()->each->forceDelete();

        return redirect()
            ->route('admin.contacts.trash')
            ->with('success', "{$count} message(s) permanently deleted.");
    }
}
