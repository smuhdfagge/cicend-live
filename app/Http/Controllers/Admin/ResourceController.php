<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ResourceController extends Controller
{
    public function index()
    {
        $resources = Resource::latest()->paginate(10);
        return view('admin.resources.index', compact('resources'));
    }

    public function create()
    {
        $resource = new Resource();
        return view('admin.resources.form', compact('resource'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:document,video,link,guide',
            'file' => 'nullable|file|max:20480',
            'external_url' => 'nullable|url|max:255',
            'category' => 'nullable|string|max:100',
            'is_public' => 'boolean',
            'is_published' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_public'] = $request->boolean('is_public');
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')->store('resources', 'public');
        }

        unset($validated['file']);
        Resource::create($validated);

        return redirect()->route('admin.resources.index')
            ->with('success', 'Resource created successfully.');
    }

    public function edit(Resource $resource)
    {
        return view('admin.resources.form', compact('resource'));
    }

    public function update(Request $request, Resource $resource)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:document,video,link,guide',
            'file' => 'nullable|file|max:20480',
            'external_url' => 'nullable|url|max:255',
            'category' => 'nullable|string|max:100',
            'is_public' => 'boolean',
            'is_published' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_public'] = $request->boolean('is_public');
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('file')) {
            if ($resource->file_path) {
                Storage::disk('public')->delete($resource->file_path);
            }
            $validated['file_path'] = $request->file('file')->store('resources', 'public');
        }

        unset($validated['file']);
        $resource->update($validated);

        return redirect()->route('admin.resources.index')
            ->with('success', 'Resource updated successfully.');
    }

    public function destroy(Resource $resource)
    {
        if ($resource->file_path) {
            Storage::disk('public')->delete($resource->file_path);
        }
        
        $resource->delete();

        return redirect()->route('admin.resources.index')
            ->with('success', 'Resource deleted successfully.');
    }
}
