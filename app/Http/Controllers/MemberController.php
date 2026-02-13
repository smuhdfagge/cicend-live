<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class MemberController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $recentDonations = Donation::where('donor_email', $user->email)->latest()->take(5)->get();
        $totalDonations = Donation::where('donor_email', $user->email)->where('status', 'completed')->sum('amount');
        $donationCount = Donation::where('donor_email', $user->email)->where('status', 'completed')->count();
        $documentsCount = $user->document ? 1 : 0;
        $latestNews = News::published()->latest('published_at')->take(3)->get();
        
        return view('member.dashboard', compact('user', 'recentDonations', 'totalDonations', 'donationCount', 'documentsCount', 'latestNews'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('member.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:1000',
            'profession' => 'nullable|string|max:255',
            'skills' => 'nullable|array',
            'skills.*' => 'string|max:100',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            // Delete old avatar
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully!');
    }

    public function documents()
    {
        $user = Auth::user();
        return view('member.documents', compact('user'));
    }

    public function uploadDocument(Request $request)
    {
        $validated = $request->validate([
            'document' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'document_type' => 'required|string|max:100',
        ]);

        $user = Auth::user();

        // Delete old document
        if ($user->document) {
            Storage::disk('public')->delete($user->document);
        }

        $path = $request->file('document')->store('documents', 'public');
        
        $user->update([
            'document' => $path,
            'document_type' => $validated['document_type'],
        ]);

        return back()->with('success', 'Document uploaded successfully!');
    }

    public function changePassword()
    {
        return view('member.password');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password changed successfully!');
    }
}
