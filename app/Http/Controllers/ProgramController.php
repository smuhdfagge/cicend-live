<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $query = Program::published();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $programs = $query->latest()->paginate(9);
        $categories = Program::published()->distinct()->pluck('category')->filter();

        return view('public.programs.index', compact('programs', 'categories'));
    }

    public function show(Program $program)
    {
        if (!$program->is_published) {
            abort(404);
        }

        $relatedPrograms = Program::published()
            ->where('id', '!=', $program->id)
            ->where('category', $program->category)
            ->take(3)
            ->get();

        return view('public.programs.show', compact('program', 'relatedPrograms'));
    }
}
