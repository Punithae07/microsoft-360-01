<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::latest()->paginate(20);
        return view('contacts.index', compact('contacts'));
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'service_interest' => 'nullable|string|max:255',
            'source' => 'nullable|string|max:100',
            'status' => 'required|in:new,contacted,qualified,converted,lost',
            'notes' => 'nullable|string',
        ]);

        $contact = Contact::create($data);

        // Dispatch queued email notification to admin
        \App\Jobs\SendContactNotification::dispatch($contact)->onQueue('emails');

        return redirect()->route('admin.contacts.index')->with('success','Contact created and notification queued.');
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'service_interest' => 'nullable|string|max:255',
            'source' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $data['status'] = 'new';

        $contact = Contact::create($data);
        \App\Jobs\SendContactNotification::dispatch($contact)->onQueue('emails');

        return redirect()->route('page', 'contact')->with('success', 'Thanks! Your message has been received. We will contact you shortly.');
    }

    public function show(Contact $contact)
    {
        return view('contacts.show', compact('contact'));
    }

    public function edit(Contact $contact)
    {
        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'service_interest' => 'nullable|string|max:255',
            'source' => 'nullable|string|max:100',
            'status' => 'required|in:new,contacted,qualified,converted,lost',
            'notes' => 'nullable|string',
        ]);

        $contact->update($data);
        return redirect()->route('admin.contacts.index')->with('success','Contact updated.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('success','Contact deleted.');
    }
}
