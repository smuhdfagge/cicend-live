<?php

namespace App\Http\Controllers;

use App\Models\CommunityImpact;
use App\Models\Program;
use Illuminate\Http\Request;

class CommunityTrackerController extends Controller
{
    public function index(Request $request)
    {
        $query = CommunityImpact::published();

        if ($request->filled('region')) {
            $query->where('region', $request->region);
        }

        if ($request->filled('impact_type')) {
            $query->where('impact_type', $request->impact_type);
        }

        if ($request->filled('program')) {
            $query->where('program_id', $request->program);
        }

        $impacts = $query->with('program')->latest()->paginate(12);
        
        $regions = CommunityImpact::published()->distinct()->pluck('region')->filter();
        $impactTypes = CommunityImpact::published()->distinct()->pluck('impact_type')->filter();
        $programs = Program::published()->pluck('title', 'id');

        // Stats
        $stats = [
            'total_beneficiaries' => CommunityImpact::published()->sum('beneficiaries_count'),
            'total_communities' => CommunityImpact::published()->distinct('location')->count('location'),
            'total_projects' => CommunityImpact::published()->count(),
        ];

        // Map data
        $mapData = CommunityImpact::published()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get(['id', 'title', 'location', 'latitude', 'longitude', 'beneficiaries_count', 'impact_type']);

        return view('public.community-tracker.index', compact(
            'impacts', 'regions', 'impactTypes', 'programs', 'stats', 'mapData'
        ));
    }

    public function show(CommunityImpact $impact)
    {
        if (!$impact->is_published) {
            abort(404);
        }

        $impact->load('program');

        return view('public.community-tracker.show', compact('impact'));
    }
}
