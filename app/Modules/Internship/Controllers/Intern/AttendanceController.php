<?php

namespace App\Modules\Internship\Controllers\Intern;

use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternshipPlacement;
use App\Modules\Internship\Models\InternAttendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $placement = InternshipPlacement::with(['application.position.department'])
            ->where('intern_id', auth()->id())
            ->where('status', 'active')
            ->first();

        $attendances = collect();
        $todayAttendance = null;
        $stats = [
            'total_days' => 0,
            'present' => 0,
            'late' => 0,
            'absent' => 0,
            'excused' => 0,
            'sick' => 0,
            'permission' => 0,
            'attendance_rate' => 0,
            'total_work_hours' => 0,
            'avg_work_hours' => 0,
            'this_week' => 0,
            'this_month' => 0,
        ];

        if (!$placement) {
            return view('modules.internship.intern.attendances.index', compact('placement', 'attendances', 'todayAttendance', 'stats'));
        }

        $attendances = InternAttendance::with('approver')
            ->where('placement_id', $placement->id)
            ->orderBy('attendance_date', 'desc')
            ->get();

        $todayAttendance = InternAttendance::where('placement_id', $placement->id)
            ->whereDate('attendance_date', today())
            ->first();

        // Calculate statistics
        $stats['total_days'] = $attendances->count();
        $stats['present'] = $attendances->where('status', 'present')->count();
        $stats['late'] = $attendances->where('status', 'late')->count();
        $stats['absent'] = $attendances->where('status', 'absent')->count();
        $stats['excused'] = $attendances->where('status', 'excused')->count();
        $stats['sick'] = $attendances->where('status', 'sick')->count();
        $stats['permission'] = $attendances->where('status', 'permission')->count();
        
        $presentDays = $stats['present'] + $stats['late'];
        $stats['attendance_rate'] = $stats['total_days'] > 0 
            ? round(($presentDays / $stats['total_days']) * 100, 1) 
            : 0;

        // Work hours statistics
        $stats['total_work_hours'] = $attendances->sum('work_hours') ?? 0;
        $stats['avg_work_hours'] = $stats['total_days'] > 0 
            ? round($stats['total_work_hours'] / $stats['total_days'], 1) 
            : 0;

        // This week and month
        $stats['this_week'] = $attendances->where('attendance_date', '>=', now()->startOfWeek())
            ->whereIn('status', ['present', 'late'])
            ->count();
        $stats['this_month'] = $attendances->where('attendance_date', '>=', now()->startOfMonth())
            ->whereIn('status', ['present', 'late'])
            ->count();

        return view('modules.internship.intern.attendances.index', compact('placement', 'attendances', 'todayAttendance', 'stats'));
    }

    public function checkIn(Request $request)
    {
        $placement = InternshipPlacement::where('intern_id', auth()->id())
            ->where('status', 'active')
            ->first();

        if (!$placement) {
            return redirect()->back()->with('error', 'No active internship placement');
        }

        // Check if already checked in today (by intern_id to match unique constraint)
        $existingAttendance = InternAttendance::where('intern_id', auth()->id())
            ->whereDate('attendance_date', today())
            ->first();

        if ($existingAttendance) {
            return redirect()->route('internship.intern.attendances.index')
                ->with('error', 'You have already checked in today!');
        }

        $now = now();
        $checkInTime = $now->format('H:i:s');

        // Define work start time (e.g., 08:00)
        $workStartTime = '08:00:00';
        $status = $checkInTime > $workStartTime ? 'late' : 'present';

        // Get location from request or default to 'Office'
        $location = $request->input('location', 'Office');
        if (empty($location)) {
            $location = 'Office';
        }

        try {
            InternAttendance::create([
                'placement_id' => $placement->id,
                'intern_id' => auth()->id(),
                'attendance_date' => today(),
                'check_in_time' => $checkInTime,
                'status' => $status,
                'check_in_ip' => $request->ip(),
                'location' => $location,
                'is_approved' => false,
            ]);

            return redirect()->route('internship.intern.attendances.index')
                ->with('success', 'Check-in successful!');
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle duplicate entry error
            if ($e->getCode() == 23000) {
                return redirect()->route('internship.intern.attendances.index')
                    ->with('error', 'You have already checked in today!');
            }
            throw $e;
        }
    }

    public function checkOut(Request $request)
    {
        $placement = InternshipPlacement::where('intern_id', auth()->id())
            ->where('status', 'active')
            ->first();

        if (!$placement) {
            return redirect()->back()->with('error', 'No active internship placement');
        }

        $attendance = InternAttendance::where('placement_id', $placement->id)
            ->whereDate('attendance_date', today())
            ->first();

        if (!$attendance) {
            return redirect()->back()->with('error', 'Please check in first');
        }

        if ($attendance->check_out_time) {
            return redirect()->back()->with('error', 'Already checked out today');
        }

        $checkOutTime = now()->format('H:i:s');
        
        // Calculate work hours
        $checkIn = \Carbon\Carbon::parse($attendance->check_in_time);
        $checkOut = \Carbon\Carbon::parse($checkOutTime);
        $workHours = $checkOut->diffInMinutes($checkIn) / 60;

        // Get checkout location from request or default
        $checkoutLocation = $request->input('checkout_location', 'Office');
        if (empty($checkoutLocation)) {
            $checkoutLocation = 'Office';
        }
        
        $attendance->update([
            'check_out_time' => $checkOutTime,
            'check_out_ip' => $request->ip(),
            'checkout_location' => $checkoutLocation,
            'work_hours' => round($workHours, 2),
        ]);

        return redirect()->route('internship.intern.attendances.index')
            ->with('success', 'Check-out successful!');
    }

    public function requestLeaveForm()
    {
        $placement = InternshipPlacement::where('intern_id', auth()->id())
            ->where('status', 'active')
            ->first();

        if (!$placement) {
            return redirect()->route('internship.intern.attendances.index')
                ->with('error', 'No active internship placement');
        }

        return view('modules.internship.intern.attendances.request-leave', compact('placement'));
    }

    public function requestLeave(Request $request)
    {
        $placement = InternshipPlacement::where('intern_id', auth()->id())
            ->where('status', 'active')
            ->first();

        if (!$placement) {
            return redirect()->back()->with('error', 'No active internship placement');
        }

        $validated = $request->validate([
            'attendance_date' => 'required|date',
            'status' => 'required|in:sick,permission,excused',
            'notes' => 'required|string|min:10',
        ]);

        // Check if already exists
        $existing = InternAttendance::where('placement_id', $placement->id)
            ->whereDate('attendance_date', $validated['attendance_date'])
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Attendance record already exists for this date');
        }

        InternAttendance::create([
            'placement_id' => $placement->id,
            'intern_id' => auth()->id(),
            'attendance_date' => $validated['attendance_date'],
            'status' => $validated['status'],
            'notes' => $validated['notes'],
            'is_approved' => false,
            'check_in_ip' => $request->ip(),
        ]);

        return redirect()->route('internship.intern.attendances.index')
            ->with('success', 'Leave request submitted successfully. Waiting for approval.');
    }
}
