<?php

namespace App\Http\Controllers\Admin\CRM;

use Carbon\Carbon;
use App\Models\CRM\Client;
use App\Models\CRM\Project;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class CRMDashboardController extends Controller
{
    private $route;

    public function __construct()
    {
        $this->route = 'crm';
    }

    /**
     * Display CRM overview/dashboard.
     */
    public function index(Request $request)
    {
        $active = 'CRM Overview';
        $route = $this->route;

        // Get filter parameters
        $filterType = $request->get('filter_type', 'all'); // all, year, custom
        $filterYear = $request->get('year', date('Y'));
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        // Determine date range based on filter
        $dateFrom = null;
        $dateTo = null;
        $filterLabel = 'Semua Waktu';

        if ($filterType === 'year' && $filterYear) {
            $dateFrom = Carbon::createFromDate($filterYear, 1, 1)->startOfDay();
            $dateTo = Carbon::createFromDate($filterYear, 12, 31)->endOfDay();
            $filterLabel = "Tahun $filterYear";
        } elseif ($filterType === 'custom' && $startDate && $endDate) {
            $dateFrom = Carbon::parse($startDate)->startOfDay();
            $dateTo = Carbon::parse($endDate)->endOfDay();
            $filterLabel = Carbon::parse($startDate)->format('d M Y') . ' - ' . Carbon::parse($endDate)->format('d M Y');
        }

        // Build base queries with date filter
        $clientQuery = Client::query();
        $projectQuery = Project::query();

        if ($dateFrom && $dateTo) {
            $clientQuery->whereBetween('created_at', [$dateFrom, $dateTo]);
            $projectQuery->whereBetween('start_date', [$dateFrom, $dateTo]);
        }

        // Basic Stats
        $totalClients = $dateFrom ? $clientQuery->count() : Client::count();
        $totalProjects = $dateFrom ? $projectQuery->count() : Project::count();

        // For active/dormant, always use 6 months logic but within filter range
        $sixMonthsAgo = $dateTo ? $dateTo->copy()->subMonths(6) : Carbon::now()->subMonths(6);
        
        if ($dateFrom && $dateTo) {
            // Active clients within date range
            $activeClients = Client::whereBetween('created_at', [$dateFrom, $dateTo])
                ->whereHas('projects', function ($q) use ($sixMonthsAgo, $dateTo) {
                    $q->whereBetween('start_date', [$sixMonthsAgo, $dateTo]);
                })->count();
        } else {
            $activeClients = Client::whereHas('projects', function ($q) use ($sixMonthsAgo) {
                $q->where('start_date', '>=', $sixMonthsAgo);
            })->count();
        }
        
        $dormantClients = $totalClients - $activeClients;

        // Project Stats by Status with date filter
        $projectStatsQuery = Project::query();
        if ($dateFrom && $dateTo) {
            $projectStatsQuery->whereBetween('start_date', [$dateFrom, $dateTo]);
        }

        $projectStats = [
            'pipeline' => (clone $projectStatsQuery)->where('status', 'pipeline')->count(),
            'running' => (clone $projectStatsQuery)->where('status', 'running')->count(),
            'done' => (clone $projectStatsQuery)->where('status', 'done')->count(),
            'cancelled' => (clone $projectStatsQuery)->where('status', 'cancelled')->count(),
        ];

        // Total Budget Stats with date filter
        $budgetQuery = Project::query();
        if ($dateFrom && $dateTo) {
            $budgetQuery->whereBetween('start_date', [$dateFrom, $dateTo]);
        }

        $budgetStats = [
            'pipeline' => (clone $budgetQuery)->where('status', 'pipeline')->sum('budget'),
            'running' => (clone $budgetQuery)->where('status', 'running')->sum('budget'),
            'done' => (clone $budgetQuery)->where('status', 'done')->sum('budget'),
            'total' => (clone $budgetQuery)->whereIn('status', ['pipeline', 'running', 'done'])->sum('budget'),
        ];

        // Top Recurring Clients with date filter
        $topClientsQuery = Client::withCount(['projects' => function ($q) use ($dateFrom, $dateTo) {
            if ($dateFrom && $dateTo) {
                $q->whereBetween('start_date', [$dateFrom, $dateTo]);
            }
        }]);
        
        $topClients = $topClientsQuery
            ->having('projects_count', '>', 0)
            ->orderBy('projects_count', 'desc')
            ->limit(5)
            ->get();

        // Recent Projects with date filter
        $recentProjectsQuery = Project::with('client');
        if ($dateFrom && $dateTo) {
            $recentProjectsQuery->whereBetween('start_date', [$dateFrom, $dateTo]);
        }
        $recentProjects = $recentProjectsQuery
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Recent Clients with date filter
        $recentClientsQuery = Client::withCount('projects');
        if ($dateFrom && $dateTo) {
            $recentClientsQuery->whereBetween('created_at', [$dateFrom, $dateTo]);
        }
        $recentClients = $recentClientsQuery
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Projects by Category with date filter
        $projectsByCategoryQuery = Project::select('category', DB::raw('count(*) as total'))
            ->whereNotNull('category');
        if ($dateFrom && $dateTo) {
            $projectsByCategoryQuery->whereBetween('start_date', [$dateFrom, $dateTo]);
        }
        $projectsByCategory = $projectsByCategoryQuery
            ->groupBy('category')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        // Monthly Projects with date filter
        $monthlyProjectsQuery = Project::select(
            DB::raw('MONTH(start_date) as month'),
            DB::raw('YEAR(start_date) as year'),
            DB::raw('count(*) as total'),
            DB::raw('SUM(budget) as total_budget')
        );
        
        if ($dateFrom && $dateTo) {
            $monthlyProjectsQuery->whereBetween('start_date', [$dateFrom, $dateTo]);
        } else {
            $monthlyProjectsQuery->where('start_date', '>=', Carbon::now()->subMonths(12));
        }
        
        $monthlyProjects = $monthlyProjectsQuery
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        // Get available years for filter dropdown
        $availableYears = Project::selectRaw('YEAR(start_date) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
        
        // Add current year if not in list
        if (!in_array(date('Y'), $availableYears)) {
            array_unshift($availableYears, (int) date('Y'));
        }

        return view('admin.CRM.overview', compact(
            'active',
            'route',
            'totalClients',
            'totalProjects',
            'activeClients',
            'dormantClients',
            'projectStats',
            'budgetStats',
            'topClients',
            'recentProjects',
            'recentClients',
            'projectsByCategory',
            'monthlyProjects',
            'filterType',
            'filterYear',
            'startDate',
            'endDate',
            'filterLabel',
            'availableYears'
        ));
    }
}