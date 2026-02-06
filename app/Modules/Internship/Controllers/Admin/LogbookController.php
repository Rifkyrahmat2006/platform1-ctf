<?php

namespace App\Modules\Internship\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternLogbook;
use App\Modules\Internship\Models\InternshipPlacement;
use Illuminate\Http\Request;

class LogbookController extends Controller
{
    public function index(Request $request)
    {
        // Get filter parameters
        $search = $request->input('search');
        $status = $request->input('status');
        $department = $request->input('department');

        // Group logbooks by placement with statistics
        $query = InternshipPlacement::with(['intern', 'application.position.department'])
            ->whereHas('logbooks');

        // Apply search filter
        if ($search) {
            $query->whereHas('intern', function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        // Apply department filter
        if ($department) {
            $query->whereHas('application.position', function($q) use ($department) {
                $q->where('department_id', $department);
            });
        }

        // Apply status filter (based on logbook status)
        if ($status) {
            $query->whereHas('logbooks', function($q) use ($status) {
                $q->where('status', $status);
            });
        }

        $placements = $query->withCount('logbooks')
            ->get()
            ->map(function ($placement) {
                $logbooks = $placement->logbooks;
                
                return [
                    'placement' => $placement,
                    'total_logbooks' => $logbooks->count(),
                    'pending_review' => $logbooks->where('status', 'submitted')->count(),
                    'approved' => $logbooks->where('status', 'approved')->count(),
                    'revision_requested' => $logbooks->where('status', 'revision')->count(),
                    'latest_logbook' => $logbooks->sortByDesc('log_date')->first(),
                ];
            });

        // Get departments for filter dropdown
        $departments = \App\Modules\HR\Models\Department::orderBy('name')->get();

        return view('modules.internship.admin.logbooks.index', compact('placements', 'departments'));
    }

    public function placement(InternshipPlacement $placement)
    {
        $placement->load(['intern', 'application.position.department']);
        $logbooks = InternLogbook::with(['reviewer'])
            ->where('placement_id', $placement->id)
            ->orderBy('log_date', 'desc')
            ->get();

        return view('modules.internship.admin.logbooks.placement', compact('placement', 'logbooks'));
    }

    public function show(InternLogbook $logbook)
    {
        return view('modules.internship.admin.logbooks.show', compact('logbook'));
    }

    public function approve(InternLogbook $logbook)
    {
        $logbook->approve(auth()->id());
        return redirect()->back()->with('success', 'Logbook approved successfully');
    }

    public function requestRevision(InternLogbook $logbook)
    {
        $logbook->requestRevision(auth()->id(), 'Revision required');
        return redirect()->back()->with('success', 'Revision requested successfully');
    }
}