<?php

namespace App\Http\Controllers;

use App\Modules\Internship\Models\InternshipPosition;
use App\Modules\Internship\Models\InternshipReason;
use Illuminate\Http\Request;

class InternshipPublicController extends Controller
{
    /**
     * Display a listing of open internship positions.
     */
    public function index(Request $request)
    {
        $query = InternshipPosition::query()
            ->where('status', 'open')
            ->where('application_deadline', '>=', now()->toDateString());

        // Search functionality
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('skills_required', 'like', "%{$search}%");
            });
        }

        // Filter by work type
        if ($request->filled('type')) {
            $query->where('work_type', $request->type);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('work_location', 'like', "%{$request->location}%");
        }

        $positions = $query->orderBy('application_deadline', 'asc')
                          ->paginate(9);

        // Get work types for filter
        $workTypes = InternshipPosition::where('status', 'open')
            ->distinct()
            ->pluck('work_type')
            ->filter();

        $reasons = InternshipReason::where('is_active', true)->get();

        return view('home.internship.index', [
            'active' => 'Program Magang',
            'positions' => $positions,
            'workTypes' => $workTypes,
            'query' => $request->q,
            'selectedType' => $request->type,
            'reasons' => $reasons,
        ]);
    }

    /**
     * Display the specified internship position.
     */
    public function show(string $slug)
    {
        // Slug format: {id}-{slug}
        $parts = explode('-', $slug, 2);
        $id = $parts[0];

        $position = InternshipPosition::where('id', $id)
            ->where('status', 'open')
            ->firstOrFail();

        // Get related positions (same work type or similar)
        $relatedPositions = InternshipPosition::where('id', '!=', $position->id)
            ->where('status', 'open')
            ->where('application_deadline', '>=', now()->toDateString())
            ->where(function ($q) use ($position) {
                $q->where('work_type', $position->work_type)
                  ->orWhere('department_id', $position->department_id);
            })
            ->limit(3)
            ->get();

        return view('home.internship.show', [
            'active' => $position->title,
            'position' => $position,
            'relatedPositions' => $relatedPositions,
        ]);
    }

    /**
     * How to apply page
     */
    public function howToApply()
    {
        return view('home.internship.how-to-apply', [
            'active' => 'Cara Mendaftar Magang',
        ]);
    }
}
