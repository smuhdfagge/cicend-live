<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function index(Request $request)
    {
        $query = Donation::with('program');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('donor_name', 'like', '%' . $request->search . '%')
                  ->orWhere('donor_email', 'like', '%' . $request->search . '%')
                  ->orWhere('transaction_id', 'like', '%' . $request->search . '%');
            });
        }

        $donations = $query->latest()->paginate(15);
        
        $stats = [
            'total' => Donation::where('status', 'completed')->sum('amount'),
            'this_month' => Donation::where('status', 'completed')->whereMonth('created_at', now()->month)->sum('amount'),
            'pending' => Donation::where('status', 'pending')->count(),
            'total_donors' => Donation::where('status', 'completed')->distinct('donor_email')->count('donor_email'),
            'average' => Donation::where('status', 'completed')->avg('amount') ?? 0,
        ];

        return view('admin.donations.index', compact('donations', 'stats'));
    }

    public function show(Donation $donation)
    {
        $donation->load('program');
        return view('admin.donations.show', compact('donation'));
    }

    public function updateStatus(Request $request, Donation $donation)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,completed,failed',
        ]);

        $donation->update($validated);

        return back()->with('success', 'Donation status updated.');
    }

    public function destroy(Donation $donation)
    {
        $donation->delete();

        return redirect()->route('admin.donations.index')
            ->with('success', 'Donation record deleted.');
    }
}
