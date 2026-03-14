<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactQueryController extends Controller
{
    public function index(): View
    {
        $queries = ContactQuery::latest()->paginate(20);

        return view('admin.contact-queries.index', compact('queries'));
    }

    public function markRead(ContactQuery $contactQuery): RedirectResponse
    {
        if (! $contactQuery->is_read) {
            $contactQuery->update(['is_read' => true]);
        }

        return back()->with('success', 'Query marked as read.');
    }
}
