<?php

namespace App\Modules\Internship\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternshipApplication;
use App\Modules\Internship\Models\InternshipPosition;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = InternshipApplication::with(['position', 'user']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by position
        if ($request->filled('position_id')) {
            $query->where('position_id', $request->position_id);
        }

        // Filter by search (name or email)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by date
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        $positions = InternshipPosition::orderBy('title')->get();

        return view('modules.internship.admin.applications.index', compact('applications', 'positions'));
    }

    public function show(InternshipApplication $application)
    {
        $application->load(['position', 'user', 'placement']);
        return view('modules.internship.admin.applications.show', compact('application'));
    }

    public function review(Request $request, InternshipApplication $application)
    {
        $application->update([
            'status' => 'reviewed',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Application marked as reviewed successfully');
    }

    public function accept(Request $request, InternshipApplication $application)
    {
        $request->validate([
            'supervisor_id' => 'required|exists:users,id',
        ]);

        $application->accept($request->supervisor_id);

        return redirect()->back()->with('success', 'Application accepted successfully');
    }

    public function reject(Request $request, InternshipApplication $application)
    {
        $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $application->reject($request->reason);

        return redirect()->back()->with('success', 'Application rejected successfully');
    }

    public function scheduleInterview(Request $request, InternshipApplication $application)
    {
        $request->validate([
            'interview_date' => 'required|date|after:now',
            'interview_notes' => 'required|url|max:1000',
        ]);

        $application->update([
            'status' => 'interview',
            'interview_date' => $request->interview_date,
            'interview_notes' => $request->interview_notes,
        ]);

        return redirect()->back()->with('success', 'Interview scheduled successfully');
    }
}