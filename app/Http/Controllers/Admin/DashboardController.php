<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\News;
use App\Models\Program;
use App\Models\User;
use App\Models\ContactMessage;
use App\Models\CommunityImpact;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'members' => User::where('role', 'member')->count(),
            'new_members_this_month' => User::where('role', 'member')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
            'total_donations' => Donation::where('status', 'completed')->sum('amount'),
            'donations_this_month' => Donation::where('status', 'completed')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('amount'),
            'total_programs' => Program::count(),
            'active_programs' => Program::where('status', 'active')->count(),
            'messages' => ContactMessage::where('is_read', false)->count(),
            'total_beneficiaries' => CommunityImpact::sum('beneficiaries_count'),
        ];

        $recentDonations = Donation::where('status', 'completed')->latest()->take(5)->get();
        $recentMembers = User::where('role', 'member')->latest()->take(5)->get();
        $recentMessages = ContactMessage::latest()->take(5)->get();

        $monthlyDonations = Donation::where('status', 'completed')
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        return view('admin.dashboard', compact(
            'stats',
            'recentDonations',
            'recentMembers',
            'recentMessages',
            'monthlyDonations'
        ));
    }
}
