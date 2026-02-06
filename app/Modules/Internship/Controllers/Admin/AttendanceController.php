<?php

namespace App\Modules\Internship\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternAttendance;
use App\Modules\Internship\Models\InternshipPlacement;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        // Get filter parameters
        $search = $request->input('search');
        $status = $request->input('status');
        $department = $request->input('department');
        $attendance_rate = $request->input('attendance_rate');

        // Group attendances by placement with statistics
        $query = InternshipPlacement::with(['intern', 'application.position.department'])
            ->whereHas('attendances');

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

        $placements = $query->withCount('attendances')
            ->get()
            ->map(function ($placement) {
                $attendances = $placement->attendances;
                $present = $attendances->whereIn('status', ['present', 'late'])->count();
                $total = $attendances->count();
                
                return [
                    'placement' => $placement,
                    'total_days' => $total,
                    'present' => $present,
                    'late' => $attendances->where('status', 'late')->count(),
                    'absent' => $attendances->where('status', 'absent')->count(),
                    'attendance_rate' => $total > 0 ? ($present / $total) * 100 : 0,
                    'latest_attendance' => $attendances->sortByDesc('attendance_date')->first(),
                ];
            });

        // Apply attendance rate filter
        if ($attendance_rate) {
            $placements = $placements->filter(function($item) use ($attendance_rate) {
                if ($attendance_rate == 'high') {
                    return $item['attendance_rate'] >= 90;
                } elseif ($attendance_rate == 'medium') {
                    return $item['attendance_rate'] >= 75 && $item['attendance_rate'] < 90;
                } elseif ($attendance_rate == 'low') {
                    return $item['attendance_rate'] < 75;
                }
                return true;
            });
        }

        // Get departments for filter dropdown
        $departments = \App\Modules\HR\Models\Department::orderBy('name')->get();

        return view('modules.internship.admin.attendances.index', compact('placements', 'departments'));
    }

    public function placement(InternshipPlacement $placement)
    {
        $placement->load(['intern', 'application.position.department']);
        $attendances = InternAttendance::with('approver')
            ->where('placement_id', $placement->id)
            ->orderBy('attendance_date', 'desc')
            ->get();

        return view('modules.internship.admin.attendances.placement', compact('placement', 'attendances'));
    }

    public function pendingRequests()
    {
        $pendingRequests = InternAttendance::with(['placement.intern', 'placement.application.position.department'])
            ->where('is_approved', false)
            ->orderBy('attendance_date', 'desc')
            ->get();

        return view('modules.internship.admin.attendances.pending-requests', compact('pendingRequests'));
    }

    public function show(InternshipPlacement $placement)
    {
        $attendances = InternAttendance::where('placement_id', $placement->id)
            ->orderBy('attendance_date', 'desc')
            ->get();

        return view('modules.internship.admin.attendances.show', compact('placement', 'attendances'));
    }

    public function approve(InternAttendance $attendance)
    {
        $attendance->update([
            'is_approved' => true,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Leave request approved successfully');
    }

    public function reject(InternAttendance $attendance)
    {
        $attendance->delete();
        
        return redirect()->back()->with('success', 'Leave request rejected and removed');
    }

    // public function exportExcel()
    // {
    //     // Implementation for Excel export
    //     return response()->download(/* file */);
    // }

    // public function exportPdf()
    // {
    //     // Implementation for PDF export
    //     return response()->download(/* file */);
    // }
}