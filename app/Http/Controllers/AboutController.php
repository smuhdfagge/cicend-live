<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use App\Models\Partner;
use App\Models\Setting;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $teamMembers = TeamMember::published()->ordered()->get();
        $partners = Partner::published()->ordered()->get();
        
        return view('public.about', compact('teamMembers', 'partners'));
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Thank you for your message. We will get back to you soon!');
    }
}
