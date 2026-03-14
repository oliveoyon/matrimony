<?php

namespace App\Http\Controllers;

use App\Models\ContactQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactQueryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'age' => ['required', 'integer', 'min:18', 'max:100'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        ContactQuery::create($data);

        return back()->with('success', 'Your message has been sent successfully.');
    }
}
