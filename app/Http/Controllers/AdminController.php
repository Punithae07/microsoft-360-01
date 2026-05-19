<?php

namespace App\Http\Controllers;
use App\Models\Contact;

class AdminController extends Controller
{
    public function index()
    {
        $totalLeads = Contact::count();
        $openOpportunities = Contact::whereIn('status', ['new','contacted','qualified'])->count();
        $recentContacts = Contact::latest()->take(6)->get();

        return view('admin.dashboard', compact('totalLeads','openOpportunities','recentContacts'));
    }
}
