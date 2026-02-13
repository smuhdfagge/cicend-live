<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResourceController extends Controller
{
    public function index(Request $request)
    {
        $query = Resource::published()->public();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $resources = $query->latest()->paginate(12);
        $types = Resource::published()->public()->distinct()->pluck('type')->filter();
        $categories = Resource::published()->public()->distinct()->pluck('category')->filter();

        return view('public.resources.index', compact('resources', 'types', 'categories'));
    }

    public function download(Resource $resource)
    {
        if (!$resource->is_published || !$resource->is_public) {
            abort(404);
        }

        $resource->incrementDownloads();

        if ($resource->file_path && Storage::disk('public')->exists($resource->file_path)) {
            return Storage::disk('public')->download($resource->file_path, $resource->title);
        }

        if ($resource->external_url) {
            return redirect($resource->external_url);
        }

        abort(404);
    }
}
