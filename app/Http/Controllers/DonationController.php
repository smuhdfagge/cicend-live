<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DonationController extends Controller
{
    public function index()
    {
        $programs = Program::published()->active()->get();
        $recentDonations = Donation::completed()
            ->latest()
            ->take(10)
            ->get();

        $totalRaised = Donation::completed()->sum('amount');

        return view('public.donations.index', compact('programs', 'recentDonations', 'totalRaised'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'donor_name' => 'required|string|max:255',
            'donor_email' => 'required|email|max:255',
            'donor_phone' => 'nullable|string|max:20',
            'amount' => 'required|numeric|min:1',
            'program_id' => 'nullable|exists:programs,id',
            'message' => 'nullable|string|max:1000',
            'is_anonymous' => 'boolean',
            'is_recurring' => 'boolean',
        ]);

        $validated['transaction_id'] = 'TXN-' . strtoupper(Str::random(10));
        $validated['status'] = 'pending';
        $validated['is_anonymous'] = $request->boolean('is_anonymous');
        $validated['is_recurring'] = $request->boolean('is_recurring');

        $donation = Donation::create($validated);

        // In a real application, you would redirect to a payment gateway here
        // For now, we'll simulate a successful donation
        $donation->update(['status' => 'completed']);

        return redirect()->route('donations.thank-you', $donation)
            ->with('success', 'Thank you for your generous donation!');
    }

    public function thankYou(Donation $donation)
    {
        return view('public.donations.thank-you', compact('donation'));
    }
}
