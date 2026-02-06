<?php

namespace App\Modules\Internship\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Internship\Models\InternshipPosition;
use App\Modules\Internship\Models\InternshipApplication;
use App\Modules\Internship\Models\InternshipPlacement;
use App\Modules\Internship\Models\InternAttendance;
use App\Modules\Internship\Models\InternLogbook;
use App\Modules\Internship\Models\InternEvaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard for internship module
     */
    public function index(Request $request)
    {
        $year = $request->input('year', date('Y'));
        
        // Get available years for filter
        $availableYears = InternshipApplication::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
            
        if (!in_array(date('Y'), $availableYears)) {
            array_unshift($availableYears, date('Y'));
        }
        $availableYears = array_unique($availableYears);

        // Main Statistics
        $totalPositions = InternshipPosition::whereYear('created_at', $year)->count();
        $openPositions = InternshipPosition::where('status', 'open')->whereYear('created_at', $year)->count();
        $totalApplications = InternshipApplication::whereYear('created_at', $year)->count();
        $pendingApplications = InternshipApplication::where('status', 'pending')->whereYear('created_at', $year)->count();
        $activeInterns = InternshipPlacement::where('status', 'active')->whereYear('created_at', $year)->count();
        $completedInterns = InternshipPlacement::where('status', 'completed')->whereYear('created_at', $year)->count();

        // Logbook Statistics
        $pendingLogbooks = InternLogbook::where('status', 'submitted')->whereYear('log_date', $year)->count();
        $totalLogbooks = InternLogbook::whereYear('log_date', $year)->count();

        // Evaluation Statistics
        $totalEvaluations = InternEvaluation::whereYear('created_at', $year)->count();
        $averageScore = InternEvaluation::whereYear('created_at', $year)->avg('total_score');

        // Today's attendance (Only relevant if selected year is current year, otherwise 0 or N/A? 
        // Actually "Today" implies specific date. Filtering "Today" by "Year" is redundant if Year == Current Year. 
        // If Year != Current Year, "Today" doesn't make sense. 
        // But user said "filter pertahun... berpengaruh pada semua". 
        // Let's assume "Today's attendance" is always "Today", regardless of year filter, OR 
        // maybe it implies "Attendance rate for that year"? 
        // Let's keep "Today" as is because it's specifically labeled "Today's Attendance". 
        // Changing it to "Average Attendance Rate" for the year would be a feature change.
        // Let's keep it as is for now, maybe add a note or just leave it.)
        // Wait, if I select 2023, showing "Today's attendance" (2024) is weird.
        // But "Today" is "Today". 
        // Let's leave "Today's attendance" unaffected by year filter because it's a realtime stat.
        
        $todayAttendance = InternAttendance::whereDate('attendance_date', today())->count();
        $todayPresent = InternAttendance::whereDate('attendance_date', today())
            ->whereIn('status', ['present', 'late'])
            ->count();
        $attendanceRate = $todayAttendance > 0 
            ? round(($todayPresent / $todayAttendance) * 100, 1) 
            : 0;

        // Recent applications (last 5 from selected year)
        $recentApplications = InternshipApplication::with(['position.department', 'user'])
            ->whereYear('created_at', $year)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Active placements with attendance rate (filtered by year)
        $activePlacements = InternshipPlacement::with(['intern', 'application.position.department'])
            ->where('status', 'active')
            ->whereYear('created_at', $year)
            ->limit(5)
            ->get()
            ->map(function($placement) {
                $attendances = $placement->attendances;
                $present = $attendances->whereIn('status', ['present', 'late'])->count();
                $total = $attendances->count();
                $placement->attendance_rate = $total > 0 ? ($present / $total) * 100 : 0;
                return $placement;
            });

        // Pending logbooks for review (filtered by year)
        $pendingLogbooksReview = InternLogbook::with(['intern', 'placement'])
            ->where('status', 'submitted')
            ->whereYear('log_date', $year)
            ->orderBy('log_date', 'desc')
            ->limit(5)
            ->get();

        // Recent evaluations (filtered by year)
        $recentEvaluations = InternEvaluation::with(['intern', 'placement'])
            ->whereYear('created_at', $year)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Monthly statistics for chart (applications & placements) - FOR SELECTED YEAR
        $monthlyApplications = $this->getMonthlyStats(InternshipApplication::class, $year);
        $monthlyPlacements = $this->getMonthlyStats(InternshipPlacement::class, $year);

        // Department statistics
        $departmentStats = InternshipPlacement::with('application.position.department')
            ->where('status', 'active')
            ->whereYear('created_at', $year)
            ->get()
            ->groupBy('application.position.department.name')
            ->map(function($placements, $deptName) {
                return [
                    'name' => $deptName ?? 'N/A',
                    'count' => $placements->count()
                ];
            })
            ->values();

        // Performance statistics (evaluations)
        $performanceStats = [
            'excellent' => InternEvaluation::where('grade', 'A')->whereYear('created_at', $year)->count(),
            'good' => InternEvaluation::where('grade', 'B')->whereYear('created_at', $year)->count(),
            'average' => InternEvaluation::where('grade', 'C')->whereYear('created_at', $year)->count(),
            'poor' => InternEvaluation::whereIn('grade', ['D', 'E'])->whereYear('created_at', $year)->count(),
        ];

        return view('modules.internship.admin.dashboard', compact(
            'year',
            'availableYears',
            'totalPositions',
            'openPositions',
            'totalApplications',
            'pendingApplications',
            'activeInterns',
            'completedInterns',
            'attendanceRate',
            'todayPresent',
            'todayAttendance',
            'pendingLogbooks',
            'totalLogbooks',
            'totalEvaluations',
            'averageScore',
            'recentApplications',
            'activePlacements',
            'pendingLogbooksReview',
            'recentEvaluations',
            'monthlyApplications',
            'monthlyPlacements',
            'departmentStats',
            'performanceStats'
        ));
    }

    /**
     * Get monthly statistics for any model for a specific year
     */
    private function getMonthlyStats($model, $year)
    {
        $stats = [];
        for ($month = 1; $month <= 12; $month++) {
            $count = $model::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count();
            
            $stats[] = [
                'month' => date('M', mktime(0, 0, 0, $month, 1)),
                'count' => $count
            ];
        }
        return $stats;
    }
}
