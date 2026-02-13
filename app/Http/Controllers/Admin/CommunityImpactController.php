<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommunityImpact;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CommunityImpactController extends Controller
{
    public function index()
    {
        $impacts = CommunityImpact::with('program')->latest()->paginate(10);
        return view('admin.impacts.index', compact('impacts'));
    }

    public function create()
    {
        $programs = Program::pluck('title', 'id');
        return view('admin.impacts.form', compact('programs'))->with('impact', new CommunityImpact());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'region' => 'nullable|string|max:100',
            'description' => 'required|string',
            'program_id' => 'nullable|exists:programs,id',
            'beneficiaries_count' => 'nullable|integer|min:0',
            'impact_type' => 'nullable|string|max:100',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'metrics' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'is_published' => 'boolean',
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('impacts', 'public');
        }

        CommunityImpact::create($validated);

        return redirect()->route('admin.impacts.index')
            ->with('success', 'Community impact created successfully.');
    }

    public function edit(CommunityImpact $impact)
    {
        $programs = Program::pluck('title', 'id');
        return view('admin.impacts.form', compact('impact', 'programs'));
    }

    public function update(Request $request, CommunityImpact $impact)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'region' => 'nullable|string|max:100',
            'description' => 'required|string',
            'program_id' => 'nullable|exists:programs,id',
            'beneficiaries_count' => 'nullable|integer|min:0',
            'impact_type' => 'nullable|string|max:100',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'metrics' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'is_published' => 'boolean',
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            if ($impact->image) {
                Storage::disk('public')->delete($impact->image);
            }
            $validated['image'] = $request->file('image')->store('impacts', 'public');
        }

        $impact->update($validated);

        return redirect()->route('admin.impacts.index')
            ->with('success', 'Community impact updated successfully.');
    }

    public function destroy(CommunityImpact $impact)
    {
        if ($impact->image) {
            Storage::disk('public')->delete($impact->image);
        }
        
        $impact->delete();

        return redirect()->route('admin.impacts.index')
            ->with('success', 'Community impact deleted successfully.');
    }
}
