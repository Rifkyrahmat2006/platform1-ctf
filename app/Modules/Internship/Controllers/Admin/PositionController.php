<?php

namespace App\Modules\Internship\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\HR\Models\Department;
use App\Modules\Internship\Models\InternshipPosition;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PositionController extends Controller
{
    /**
     * POSITION STATUS FLOW:
     * 
     * 1. 'draft' - Default status when position is created
     *    - Can be edited, published, or deleted
     *    - Not visible to interns
     * 
     * 2. 'open' - Status after admin clicks "Publish" button
     *    - Visible to interns for applications
     *    - Can be closed manually or automatically
     * 
     * 3. 'closed' - Position is no longer accepting applications
     *    - Auto-closed when:
     *      - Application deadline has passed
     *      - Start date has passed
     *      - All available slots are filled
     *    - Can be closed manually by admin
     * 
     * 4. 'cancelled' - Position cancelled (not implemented yet)
     */
    /**
     * Display listing of positions
     */
    public function index(Request $request)
    {
        // Auto-update status for expired positions
        $this->autoUpdatePositionStatuses();

        $query = InternshipPosition::with(['department', 'creator']);

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by department
        if ($request->has('department_id') && $request->department_id != '') {
            $query->where('department_id', $request->department_id);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
            });
        }

        $positions = $query->orderBy('created_at', 'desc')->paginate(10);
        $departments = Department::active()->get();

        return view('modules.internship.admin.positions.index', compact('positions', 'departments'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $departments = Department::active()->get();
        return view('modules.internship.admin.positions.create', compact('departments'));
    }

    /**
     * Store new position
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department_id' => 'required|exists:hr_departments,id',
            'description' => 'required|string',
            'requirements' => 'nullable|array',
            'requirements.*' => 'string',
            'responsibilities' => 'nullable|array',
            'responsibilities.*' => 'string',
            'qualifications' => 'nullable|array',
            'qualifications.*' => 'string',
            'skills_required' => 'nullable|string',
            'duration_months' => 'required|integer|min:1|max:12',
            'available_slots' => 'required|integer|min:1',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'application_deadline' => 'required|date|after_or_equal:today|before:start_date',
            'is_paid' => 'required|boolean',
            'allowance_amount' => 'nullable|numeric|min:0',
            'work_location' => 'nullable|string|max:255',
            'work_type' => 'required|in:onsite,remote,hybrid',
        ]);

        // Process array fields to string
        $validated['requirements'] = isset($validated['requirements']) ? implode("\n", $validated['requirements']) : null;
        $validated['responsibilities'] = isset($validated['responsibilities']) ? implode("\n", $validated['responsibilities']) : null;
        $validated['qualifications'] = isset($validated['qualifications']) ? implode("\n", $validated['qualifications']) : null;

        // Force allowance to 0 if unpaid
        if (!$validated['is_paid']) {
            $validated['allowance_amount'] = 0;
        }

        // Generate code
        $validated['code'] = $this->generatePositionCode();
        $validated['created_by'] = auth()->id();

        $position = InternshipPosition::create($validated);

        return redirect()->route('internship.admin.positions.show', $position)
            ->with('success', 'Position created successfully!');
    }

    /**
     * Show position details
     */
    public function show(InternshipPosition $position)
    {
        $position->load(['department', 'creator', 'applications']);
        return view('modules.internship.admin.positions.show', compact('position'));
    }

    /**
     * Show edit form
     */
    public function edit(InternshipPosition $position)
    {
        $departments = Department::active()->get();
        return view('modules.internship.admin.positions.edit', compact('position', 'departments'));
    }

    /**
     * Update position
     */
    public function update(Request $request, InternshipPosition $position)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department_id' => 'required|exists:hr_departments,id',
            'description' => 'required|string',
            'requirements' => 'nullable|array',
            'requirements.*' => 'string',
            'responsibilities' => 'nullable|array',
            'responsibilities.*' => 'string',
            'qualifications' => 'nullable|array',
            'qualifications.*' => 'string',
            'skills_required' => 'nullable|string',
            'duration_months' => 'required|integer|min:1|max:12',
            'available_slots' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'application_deadline' => 'required|date|before:start_date',
            'is_paid' => 'required|boolean',
            'allowance_amount' => 'nullable|numeric|min:0',
            'work_location' => 'nullable|string|max:255',
            'work_type' => 'required|in:onsite,remote,hybrid',
        ]);

        // Process array fields to string
        $validated['requirements'] = isset($validated['requirements']) ? implode("\n", $validated['requirements']) : null;
        $validated['responsibilities'] = isset($validated['responsibilities']) ? implode("\n", $validated['responsibilities']) : null;
        $validated['qualifications'] = isset($validated['qualifications']) ? implode("\n", $validated['qualifications']) : null;

        // Force allowance to 0 if unpaid
        if (!$validated['is_paid']) {
            $validated['allowance_amount'] = 0;
        }

        $position->update($validated);

        return redirect()->route('internship.admin.positions.show', $position)
            ->with('success', 'Position updated successfully!');
    }

    /**
     * Publish position
     */
    public function publish(InternshipPosition $position)
    {
        $position->update(['status' => 'open']);
        
        return back()->with('success', 'Position published successfully!');
    }

    /**
     * Close position
     */
    public function close(InternshipPosition $position)
    {
        $position->update(['status' => 'closed']);
        
        return back()->with('success', 'Position closed successfully!');
    }

    /**
     * Delete position
     */
    public function destroy(InternshipPosition $position)
    {
        if ($position->applications()->count() > 0) {
            return back()->with('error', 'Cannot delete position with existing applications!');
        }

        $position->delete();
        
        return redirect()->route('internship.admin.positions.index')
            ->with('success', 'Position deleted successfully!');
    }

    /**
     * Generate unique position code
     */
    private function generatePositionCode(): string
    {
        $year = now()->format('Y');
        $latest = InternshipPosition::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();
        
        $sequence = $latest ? intval(substr($latest->code, -3)) + 1 : 1;
        
        return 'INT-' . $year . '-' . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Auto-update position statuses based on conditions
     */
    private function autoUpdatePositionStatuses()
    {
        $now = now();

        // Close positions where application deadline has passed
        InternshipPosition::where('status', 'open')
            ->where('application_deadline', '<', $now)
            ->update(['status' => 'closed']);

        // Close positions where start date has passed
        InternshipPosition::where('status', 'open')
            ->where('start_date', '<', $now)
            ->update(['status' => 'closed']);

        // Close positions where all slots are filled
        $positions = InternshipPosition::where('status', 'open')
            ->withCount('applications')
            ->get();

        foreach ($positions as $position) {
            if ($position->applications_count >= $position->available_slots) {
                $position->update(['status' => 'closed']);
            }
        }
    }
}
