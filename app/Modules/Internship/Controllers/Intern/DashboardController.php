<?php

namespace App\Modules\Internship\Controllers\Intern;

use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternshipPosition;
use App\Modules\Internship\Models\InternshipApplication;
use App\Modules\Internship\Models\InternshipPlacement;
use App\Modules\Internship\Models\InternAttendance;
use App\Modules\Internship\Models\InternTask;
use App\Modules\Internship\Models\InternLogbook;
use App\Modules\Internship\Models\InternCertificate;
use App\Modules\Internship\Models\InternEvaluation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display intern dashboard
     */
    public function index()
    {
        $user = auth()->user();

        // Get intern's application
        $application = InternshipApplication::where('user_id', $user->id)
            ->latest()
            ->first();

        // Get intern's placement if accepted
        $placement = null;
        $completedPlacement = null;
        $certificate = null;
        $statistics = [
            'total_attendance' => 0,
            'attendance_rate' => 0,
            'active_tasks' => 0,
            'completed_tasks' => 0,
            'pending_logbooks' => 0,
            'average_score' => 0,
        ];

        if ($application && $application->status === 'accepted') {
            // First check for active placement
            $placement = InternshipPlacement::where('intern_id', $user->id)
                ->where('status', 'active')
                ->with(['position', 'department', 'supervisor'])
                ->first();

            // If no active, check for completed placement
            if (!$placement) {
                $completedPlacement = InternshipPlacement::where('intern_id', $user->id)
                    ->where('status', 'completed')
                    ->with(['position', 'department', 'supervisor'])
                    ->latest('end_date')
                    ->first();

                if ($completedPlacement) {
                    // Get certificate for completed placement
                    $certificate = InternCertificate::where('placement_id', $completedPlacement->id)
                        ->with(['issuer'])
                        ->first();

                    // Get statistics for completed placement
                    $attendances = InternAttendance::where('placement_id', $completedPlacement->id)->get();
                    $presentCount = $attendances->whereIn('status', ['present', 'late'])->count();
                    $totalDays = $attendances->count();
                    
                    $logbooks = InternLogbook::where('placement_id', $completedPlacement->id)->get();
                    $tasks = InternTask::where('placement_id', $completedPlacement->id)->get();
                    $evaluations = InternEvaluation::where('placement_id', $completedPlacement->id)->get();
                    $latestEvaluation = $evaluations->sortByDesc('created_at')->first();

                    $statistics = [
                        'total_attendance' => $totalDays,
                        'present' => $attendances->where('status', 'present')->count(),
                        'late' => $attendances->where('status', 'late')->count(),
                        'absent' => $attendances->where('status', 'absent')->count(),
                        'attendance_rate' => $totalDays > 0 ? round(($presentCount / $totalDays) * 100, 1) : 0,
                        
                        'total_tasks' => $tasks->count(),
                        'completed_tasks' => $tasks->where('status', 'completed')->count(),
                        
                        'total_logbooks' => $logbooks->count(),
                        'approved_logbooks' => $logbooks->where('status', 'approved')->count(),
                        
                        'total_evaluations' => $evaluations->count(),
                        'average_score' => $evaluations->avg('total_score') ?? 0,
                        'final_score' => $completedPlacement->final_score ?? 0,
                        'final_grade' => $latestEvaluation->grade ?? 'N/A',
                        
                        'work_hours' => $attendances->sum('work_hours') ?? 0,
                        'internship_duration' => $completedPlacement->start_date->diffInDays($completedPlacement->end_date),
                    ];
                }
            }

            if ($placement) {
                // Attendance statistics
                $attendances = InternAttendance::where('placement_id', $placement->id)->get();
                $presentCount = $attendances->whereIn('status', ['present', 'late'])->count();
                $totalDays = $attendances->count();
                
                // Logbook statistics
                $logbooks = InternLogbook::where('placement_id', $placement->id)->get();
                
                // Task statistics
                $tasks = InternTask::where('placement_id', $placement->id)->get();
                
                // Evaluation statistics
                $evaluations = InternEvaluation::where('placement_id', $placement->id)->get();
                $latestEvaluation = $evaluations->sortByDesc('created_at')->first();
                
                // Calculate progress
                $totalDuration = $placement->start_date->diffInDays($placement->end_date);
                $elapsedDays = $placement->start_date->diffInDays(now());
                $placement->progress_percentage = $totalDuration > 0 ? min(100, round(($elapsedDays / $totalDuration) * 100, 1)) : 0;
                $placement->days_remaining = max(0, $placement->end_date->diffInDays(now()));

                $statistics = [
                    'total_attendance' => $totalDays,
                    'present' => $attendances->where('status', 'present')->count(),
                    'late' => $attendances->where('status', 'late')->count(),
                    'absent' => $attendances->where('status', 'absent')->count(),
                    'attendance_rate' => $totalDays > 0 ? round(($presentCount / $totalDays) * 100, 1) : 0,
                    'pending_approval' => $attendances->where('is_approved', false)->count(),
                    
                    'total_tasks' => $tasks->count(),
                    'active_tasks' => $tasks->whereIn('status', ['assigned', 'in-progress'])->count(),
                    'completed_tasks' => $tasks->where('status', 'completed')->count(),
                    'overdue_tasks' => $tasks->where('due_date', '<', now())->whereIn('status', ['assigned', 'in-progress'])->count(),
                    
                    'total_logbooks' => $logbooks->count(),
                    'pending_logbooks' => $logbooks->where('status', 'draft')->count(),
                    'submitted_logbooks' => $logbooks->where('status', 'submitted')->count(),
                    'approved_logbooks' => $logbooks->where('status', 'approved')->count(),
                    'revision_logbooks' => $logbooks->where('status', 'revision')->count(),
                    
                    'total_evaluations' => $evaluations->count(),
                    'average_score' => $evaluations->avg('total_score') ?? 0,
                    'latest_grade' => $latestEvaluation->grade ?? 'N/A',
                    'latest_score' => $latestEvaluation->total_score ?? 0,
                    
                    'work_hours' => $attendances->sum('work_hours') ?? 0,
                    'avg_work_hours' => $totalDays > 0 ? round($attendances->sum('work_hours') / $totalDays, 1) : 0,
                ];
            }
        }

        // Recent tasks
        $recentTasks = $placement 
            ? InternTask::where('placement_id', $placement->id)
                ->active()
                ->orderBy('due_date')
                ->limit(5)
                ->get()
            : collect();

        // Recent logbooks
        $recentLogbooks = $placement
            ? InternLogbook::where('placement_id', $placement->id)
                ->orderBy('log_date', 'desc')
                ->limit(5)
                ->get()
            : collect();

        // Available positions (if not yet accepted)
        $availablePositions = null;
        if (!$application || in_array($application->status, ['rejected', 'withdrawn'])) {
            $availablePositions = InternshipPosition::open()
                ->with('department')
                ->orderBy('application_deadline')
                ->limit(3)
                ->get();
        }

        return view('modules.internship.intern.dashboard', compact(
            'application',
            'placement',
            'completedPlacement',
            'certificate',
            'statistics',
            'recentTasks',
            'recentLogbooks',
            'availablePositions'
        ));
    }

    /**
     * Check if intern can check in today
     */
    public function canCheckIn()
    {
        $user = auth()->user();
        $placement = InternshipPlacement::where('intern_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$placement) {
            return response()->json(['can_check_in' => false, 'message' => 'No active placement']);
        }

        $todayAttendance = InternAttendance::where('placement_id', $placement->id)
            ->whereDate('attendance_date', today())
            ->first();

        if ($todayAttendance) {
            return response()->json([
                'can_check_in' => false, 
                'message' => 'Already checked in today',
                'attendance' => $todayAttendance
            ]);
        }

        return response()->json(['can_check_in' => true]);
    }
}
