<?php

namespace App\Modules\Internship\Controllers\Intern;

use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternshipPosition;
use App\Modules\Internship\Models\InternshipApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = InternshipApplication::where('user_id', auth()->id())
            ->with('position.department')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('modules.internship.intern.applications.index', compact('applications'));
    }

    public function positions()
    {
        $positions = InternshipPosition::open()
            ->with('department')
            ->orderBy('application_deadline')
            ->paginate(9);

        return view('modules.internship.intern.applications.positions', compact('positions'));
    }

    public function showPosition(InternshipPosition $position)
    {
        $position->load('department');
        
        // Check if user already applied
        $hasApplied = InternshipApplication::where('user_id', auth()->id())
            ->where('position_id', $position->id)
            ->exists();

        // Get previous application data for auto-fill
        $previousApplication = InternshipApplication::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->first();

        return view('modules.internship.intern.applications.show-position', compact('position', 'hasApplied', 'previousApplication'));
    }

    public function apply(Request $request, InternshipPosition $position)
    {
        // Check if position is still open
        if ($position->status !== 'open' || !$position->hasAvailableSlots()) {
            return redirect()->back()->with('error', 'Position is no longer available');
        }

        // Check if user already applied
        $existingApplication = InternshipApplication::where('user_id', auth()->id())
            ->where('position_id', $position->id)
            ->first();

        if ($existingApplication) {
            return redirect()->back()->with('error', 'You have already applied for this position');
        }

        // Get previous application for CV reuse
        $previousApplication = InternshipApplication::where('user_id', auth()->id())
            ->whereNotNull('cv_file')
            ->orderBy('created_at', 'desc')
            ->first();

        // CV is required only if no previous CV exists
        $cvRule = ($previousApplication && $previousApplication->cv_file) 
            ? 'nullable|file|mimes:pdf|max:2048' 
            : 'required|file|mimes:pdf|max:2048';

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'nickname' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date|before:today',
            'address' => 'required|string|max:500',
            'education_level' => 'required|in:sma,d3,s1,s2',
            'institution_name' => 'required|string|max:255',
            'major' => 'required|string|max:255',
            'gpa' => 'required|numeric|min:0|max:4',
            'semester' => 'required|integer|min:1|max:14',
            'available_start_date' => 'required|date|after_or_equal:today',
            'cover_letter' => 'required|file|mimes:pdf|max:100',
            'cv' => $cvRule,
        ]);

        // Upload Cover Letter
        if ($request->hasFile('cover_letter')) {
            $cl = $request->file('cover_letter');
            $clPath = $cl->store('internship/cover_letters', 'public');
            $validated['cover_letter'] = $clPath;
        }

        // Upload CV or use previous
        if ($request->hasFile('cv')) {
            $cv = $request->file('cv');
            $cvPath = $cv->store('internship/cv', 'public');
            $validated['cv_file'] = $cvPath;
        } elseif ($previousApplication && $previousApplication->cv_file) {
            // Reuse previous CV
            $validated['cv_file'] = $previousApplication->cv_file;
        }

        $validated['position_id'] = $position->id;
        $validated['user_id'] = auth()->id();
        $validated['application_number'] = InternshipApplication::generateApplicationNumber();
        $validated['status'] = 'pending';

        InternshipApplication::create($validated);

        return redirect()->route('internship.intern.applications.index')
            ->with('success', 'Application submitted successfully!');
    }

    public function show(InternshipApplication $application)
    {
        // Ensure user can only view their own application
        if ($application->user_id !== auth()->id()) {
            abort(403);
        }

        $application->load('position.department');

        return view('modules.internship.intern.applications.show', compact('application'));
    }

    public function withdraw(InternshipApplication $application)
    {
        // Ensure user can only withdraw their own application
        if ($application->user_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($application->status, ['pending', 'reviewed'])) {
            return redirect()->back()->with('error', 'Cannot withdraw this application');
        }

        $application->update(['status' => 'withdrawn']);

        return redirect()->route('internship.intern.applications.index')
            ->with('success', 'Application withdrawn');
    }
}
