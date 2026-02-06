<?php

namespace App\Modules\Internship\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Modules\Internship\Models\InternshipPlacement;
use App\Modules\Internship\Models\InternAttendance;
use App\Modules\Internship\Models\InternTask;
use App\Modules\Internship\Models\InternLogbook;
use App\Modules\Internship\Models\InternEvaluation;
use App\Modules\Internship\Models\InternshipPosition;
use App\Modules\Internship\Models\InternshipApplication;
use App\Modules\HR\Models\Department;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function attendance()
    {
        // Overall attendance statistics
        $totalInterns = InternshipPlacement::where('status', 'active')->count();
        $totalAttendances = InternAttendance::count();
        $presentCount = InternAttendance::whereIn('status', ['present', 'late'])->count();
        $overallRate = $totalAttendances > 0 ? round(($presentCount / $totalAttendances) * 100, 1) : 0;
        
        // Department-wise statistics
        $departmentStats = Department::select('hr_departments.id', 'hr_departments.name')
            ->leftJoin('intern_placements', 'hr_departments.id', '=', 'intern_placements.department_id')
            ->leftJoin('intern_attendances', 'intern_placements.id', '=', 'intern_attendances.placement_id')
            ->where('intern_placements.status', 'active')
            ->groupBy('hr_departments.id', 'hr_departments.name')
            ->get()
            ->map(function($dept) {
                $attendances = InternAttendance::whereHas('placement', function($q) use ($dept) {
                    $q->where('department_id', $dept->id);
                })->get();
                
                $present = $attendances->whereIn('status', ['present', 'late'])->count();
                $total = $attendances->count();
                
                return [
                    'name' => $dept->name,
                    'total' => $total,
                    'present' => $present,
                    'absent' => $attendances->where('status', 'absent')->count(),
                    'rate' => $total > 0 ? round(($present / $total) * 100, 1) : 0
                ];
            });
        
        // Monthly trend (last 6 months)
        $monthlyTrend = collect();
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $attendances = InternAttendance::whereYear('attendance_date', $month->year)
                ->whereMonth('attendance_date', $month->month)
                ->get();
            
            $present = $attendances->whereIn('status', ['present', 'late'])->count();
            $total = $attendances->count();
            
            $monthlyTrend->push([
                'month' => $month->format('M Y'),
                'total' => $total,
                'present' => $present,
                'rate' => $total > 0 ? round(($present / $total) * 100, 1) : 0
            ]);
        }
        
        // Top performers (highest attendance rate)
        $topPerformers = InternshipPlacement::where('status', 'active')
            ->with(['intern', 'application.position.department'])
            ->get()
            ->map(function($placement) {
                $attendances = InternAttendance::where('placement_id', $placement->id)->get();
                $present = $attendances->whereIn('status', ['present', 'late'])->count();
                $total = $attendances->count();
                
                return [
                    'placement' => $placement,
                    'total' => $total,
                    'present' => $present,
                    'rate' => $total > 0 ? round(($present / $total) * 100, 1) : 0
                ];
            })
            ->sortByDesc('rate')
            ->take(10);
        
        // Status breakdown
        $statusBreakdown = [
            'present' => InternAttendance::where('status', 'present')->count(),
            'late' => InternAttendance::where('status', 'late')->count(),
            'absent' => InternAttendance::where('status', 'absent')->count(),
            'sick' => InternAttendance::where('status', 'sick')->count(),
            'permission' => InternAttendance::where('status', 'permission')->count(),
            'excused' => InternAttendance::where('status', 'excused')->count(),
        ];
        
        return view('modules.internship.admin.reports.attendance', compact(
            'totalInterns', 'totalAttendances', 'overallRate',
            'departmentStats', 'monthlyTrend', 'topPerformers', 'statusBreakdown'
        ));
    }

    public function performance()
    {
        // Overall performance statistics
        $totalEvaluations = InternEvaluation::count();
        $avgScore = InternEvaluation::avg('total_score') ?? 0;
        
        // Grade distribution
        $gradeDistribution = [
            'A' => InternEvaluation::where('grade', 'A')->count(),
            'B' => InternEvaluation::where('grade', 'B')->count(),
            'C' => InternEvaluation::where('grade', 'C')->count(),
            'D' => InternEvaluation::where('grade', 'D')->count(),
            'E' => InternEvaluation::where('grade', 'E')->count(),
        ];
        
        // Task completion statistics
        $totalTasks = InternTask::count();
        $completedTasks = InternTask::where('status', 'completed')->count();
        $taskCompletionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0;
        
        // Logbook statistics
        $totalLogbooks = InternLogbook::count();
        $approvedLogbooks = InternLogbook::where('status', 'approved')->count();
        $logbookApprovalRate = $totalLogbooks > 0 ? round(($approvedLogbooks / $totalLogbooks) * 100, 1) : 0;
        
        // Department performance
        $departmentPerformance = Department::get()->map(function($dept) {
            $evaluations = InternEvaluation::whereHas('placement', function($q) use ($dept) {
                $q->where('department_id', $dept->id);
            })->get();
            
            $tasks = InternTask::whereHas('placement', function($q) use ($dept) {
                $q->where('department_id', $dept->id);
            })->get();
            
            return [
                'name' => $dept->name,
                'avg_score' => $evaluations->avg('total_score') ?? 0,
                'total_evaluations' => $evaluations->count(),
                'task_completion' => $tasks->count() > 0 ? round(($tasks->where('status', 'completed')->count() / $tasks->count()) * 100, 1) : 0
            ];
        })->filter(function($item) {
            return $item['total_evaluations'] > 0;
        });
        
        // Top performers
        $topPerformers = InternshipPlacement::where('status', 'active')
            ->with(['intern', 'application.position.department'])
            ->get()
            ->map(function($placement) {
                $evaluations = InternEvaluation::where('placement_id', $placement->id)->get();
                $tasks = InternTask::where('placement_id', $placement->id)->get();
                
                return [
                    'placement' => $placement,
                    'avg_score' => $evaluations->avg('total_score') ?? 0,
                    'evaluations_count' => $evaluations->count(),
                    'task_completion' => $tasks->count() > 0 ? round(($tasks->where('status', 'completed')->count() / $tasks->count()) * 100, 1) : 0,
                    'latest_grade' => $evaluations->sortByDesc('created_at')->first()->grade ?? 'N/A'
                ];
            })
            ->filter(function($item) {
                return $item['evaluations_count'] > 0;
            })
            ->sortByDesc('avg_score')
            ->take(10);
        
        // Monthly performance trend
        $monthlyPerformance = collect();
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $evaluations = InternEvaluation::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->get();
            
            $monthlyPerformance->push([
                'month' => $month->format('M Y'),
                'avg_score' => $evaluations->avg('total_score') ?? 0,
                'total' => $evaluations->count()
            ]);
        }
        
        return view('modules.internship.admin.reports.performance', compact(
            'totalEvaluations', 'avgScore', 'gradeDistribution',
            'totalTasks', 'taskCompletionRate', 'totalLogbooks', 'logbookApprovalRate',
            'departmentPerformance', 'topPerformers', 'monthlyPerformance'
        ));
    }

    public function summary()
    {
        // Overall program statistics
        $totalPositions = InternshipPosition::count();
        $activePositions = InternshipPosition::where('status', 'open')->count();
        $totalApplications = InternshipApplication::count();
        $acceptedApplications = InternshipApplication::where('status', 'accepted')->count();
        
        // Placement statistics
        $totalPlacements = InternshipPlacement::count();
        $activePlacements = InternshipPlacement::where('status', 'active')->count();
        $completedPlacements = InternshipPlacement::where('status', 'completed')->count();
        
        // Application status breakdown
        $applicationStatus = [
            'pending' => InternshipApplication::where('status', 'pending')->count(),
            'reviewed' => InternshipApplication::where('status', 'reviewed')->count(),
            'interview' => InternshipApplication::where('status', 'interview')->count(),
            'accepted' => InternshipApplication::where('status', 'accepted')->count(),
            'rejected' => InternshipApplication::where('status', 'rejected')->count(),
        ];
        
        // Department summary
        $departmentSummary = Department::get()->map(function($dept) {
            $placements = InternshipPlacement::where('department_id', $dept->id)->get();
            $attendances = InternAttendance::whereIn('placement_id', $placements->pluck('id'))->get();
            $evaluations = InternEvaluation::whereIn('placement_id', $placements->pluck('id'))->get();
            
            $present = $attendances->whereIn('status', ['present', 'late'])->count();
            $totalAtt = $attendances->count();
            
            return [
                'name' => $dept->name,
                'total_interns' => $placements->where('status', 'active')->count(),
                'completed' => $placements->where('status', 'completed')->count(),
                'attendance_rate' => $totalAtt > 0 ? round(($present / $totalAtt) * 100, 1) : 0,
                'avg_score' => $evaluations->avg('total_score') ?? 0
            ];
        });
        
        // Monthly placement trend
        $monthlyPlacements = collect();
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $count = InternshipPlacement::whereYear('start_date', $month->year)
                ->whereMonth('start_date', $month->month)
                ->count();
            
            $monthlyPlacements->push([
                'month' => $month->format('M Y'),
                'count' => $count
            ]);
        }
        
        // Key metrics
        $keyMetrics = [
            'acceptance_rate' => $totalApplications > 0 ? round(($acceptedApplications / $totalApplications) * 100, 1) : 0,
            'completion_rate' => $totalPlacements > 0 ? round(($completedPlacements / $totalPlacements) * 100, 1) : 0,
            'avg_attendance' => InternAttendance::count() > 0 ? round((InternAttendance::whereIn('status', ['present', 'late'])->count() / InternAttendance::count()) * 100, 1) : 0,
            'avg_performance' => InternEvaluation::avg('total_score') ?? 0
        ];
        
        return view('modules.internship.admin.reports.summary', compact(
            'totalPositions', 'activePositions', 'totalApplications', 'acceptedApplications',
            'totalPlacements', 'activePlacements', 'completedPlacements',
            'applicationStatus', 'departmentSummary', 'monthlyPlacements', 'keyMetrics'
        ));
    }
}