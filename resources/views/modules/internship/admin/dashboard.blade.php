@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-tachometer-alt mr-2"></i>Internship Dashboard
        </h1>
        <div class="d-flex align-items-center">
            <form action="{{ route('internship.admin.dashboard') }}" method="GET" class="mr-3">
                <select name="year" class="form-control form-control-sm" onchange="this.form.submit()">
                    @foreach($availableYears as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </form>
            <span class="text-muted small"><i class="fas fa-calendar mr-2"></i>{{ now()->format('l, d F Y') }}</span>
        </div>
    </div>

    <!-- Main Statistics Cards -->
    <div class="row">
        <!-- Positions Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Positions</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $openPositions }}/{{ $totalPositions }}</div>
                            <div class="text-xs text-muted mt-1">Open positions</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-briefcase fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <a href="{{ route('internship.admin.positions.index') }}" class="small text-primary">
                        View details <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Applicants Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Applicants</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendingApplications }}</div>
                            <div class="text-xs text-muted mt-1">Pending review ({{ $totalApplications }} total)</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <a href="{{ route('internship.admin.applications.index') }}" class="small text-warning">
                        Review now <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Active Interns Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active Interns</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activeInterns }}</div>
                            <div class="text-xs text-muted mt-1">{{ $completedInterns }} completed</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <a href="{{ route('internship.admin.placements.index') }}" class="small text-success">
                        View placements <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Attendance Rate Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Today's Attendance</div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{ $attendanceRate }}%</div>
                                </div>
                                <div class="col">
                                    <div class="progress progress-sm">
                                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ $attendanceRate }}%"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-xs text-muted mt-1">{{ $todayPresent }}/{{ $todayAttendance }} present</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <a href="{{ route('internship.admin.attendances.index') }}" class="small text-info">
                        View attendance <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Statistics -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Pending Logbooks</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendingLogbooks }}</div>
                            <div class="text-xs text-muted mt-1">{{ $totalLogbooks }} total entries</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <a href="{{ route('internship.admin.logbooks.index') }}" class="small text-danger">
                        Review logbooks <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Evaluations</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalEvaluations }}</div>
                            <div class="text-xs text-muted mt-1">Avg: {{ number_format($averageScore ?? 0, 1) }}/100</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-star fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <a href="{{ route('internship.admin.evaluations.index') }}" class="small text-primary">
                        View evaluations <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Performance Distribution -->
        <div class="col-xl-6 col-md-12 mb-4">
            <div class="card dashboard-card shadow-sm h-100">
                <div class="card-header py-3 bg-transparent border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-chart-pie mr-2"></i>Performance Distribution</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-3">
                            <div class="border-0 bg-light rounded py-3 mb-2">
                                <div class="h3 mb-0 text-success">{{ $performanceStats['excellent'] }}</div>
                                <small class="text-muted">Excellent (A)</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="border-0 bg-light rounded py-3 mb-2">
                                <div class="h3 mb-0 text-info">{{ $performanceStats['good'] }}</div>
                                <small class="text-muted">Good (B)</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="border-0 bg-light rounded py-3 mb-2">
                                <div class="h3 mb-0 text-warning">{{ $performanceStats['average'] }}</div>
                                <small class="text-muted">Average (C)</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="border-0 bg-light rounded py-3 mb-2">
                                <div class="h3 mb-0 text-danger">{{ $performanceStats['poor'] }}</div>
                                <small class="text-muted">Poor (D-E)</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Recent Applicants -->
        <div class="col-xl-6 mb-4">
            <div class="card dashboard-card shadow-sm h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center bg-transparent border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-file-alt mr-2"></i>Recent Applicants</h6>
                    <a href="{{ route('internship.admin.applications.index') }}" class="btn btn-sm btn-primary rounded-pill px-3">View All</a>
                </div>
                <div class="card-body">
                    @forelse($recentApplications as $application)
                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                        <div class="mr-3">
                            <div class="avatar-circle bg-primary text-white shadow-sm">
                                {{ substr($application->full_name, 0, 1) }}
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="font-weight-bold">{{ $application->full_name }}</div>
                            <small class="text-muted">{{ $application->position->title }} • {{ $application->position->department->name ?? 'N/A' }}</small>
                            <div class="mt-1">
                                @php
                                    $badges = [
                                        'pending' => 'warning',
                                        'reviewed' => 'info',
                                        'interview' => 'primary',
                                        'accepted' => 'success',
                                        'rejected' => 'danger'
                                    ];
                                @endphp
                                <span class="badge badge-{{ $badges[$application->status] ?? 'secondary' }} rounded-pill px-2">{{ ucfirst($application->status) }}</span>
                                <small class="text-muted ms-2">{{ $application->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        <a href="{{ route('internship.admin.applications.show', $application) }}" class="btn btn-sm btn-light rounded-circle">
                            <i class="fas fa-eye text-primary"></i>
                        </a>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3 opacity-50"></i>
                        <p class="text-muted">No recent applicants</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Pending Logbooks -->
        <div class="col-xl-6 mb-4">
            <div class="card dashboard-card shadow-sm h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center bg-transparent border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-danger"><i class="fas fa-book mr-2"></i>Pending Logbooks</h6>
                    <a href="{{ route('internship.admin.logbooks.index') }}" class="btn btn-sm btn-danger rounded-pill px-3">Review All</a>
                </div>
                <div class="card-body">
                    @forelse($pendingLogbooksReview as $logbook)
                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                        <div class="mr-3">
                            <div class="avatar-circle bg-danger text-white shadow-sm">
                                {{ substr($logbook->intern->name, 0, 1) }}
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="font-weight-bold">{{ $logbook->intern->name }}</div>
                            <small class="text-muted">{{ Str::limit($logbook->activity_description, 50) }}</small>
                            <div class="mt-1">
                                <span class="badge badge-info rounded-pill px-2">{{ $logbook->log_date->format('d M Y') }}</span>
                                <small class="text-muted ms-2">{{ $logbook->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        <a href="{{ route('internship.admin.logbooks.show', $logbook) }}" class="btn btn-sm btn-light rounded-circle">
                            <i class="fas fa-eye text-danger"></i>
                        </a>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-3x text-success mb-3 opacity-50"></i>
                        <p class="text-muted">No pending logbooks</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <!-- Applicants & Placements Trend -->
        <div class="col-xl-8 mb-4">
            <div class="card dashboard-card shadow-sm">
                <div class="card-header py-3 bg-transparent border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-chart-line mr-2"></i>Trend Analysis ({{ $year }})</h6>
                </div>
                <div class="card-body">
                    <canvas id="trendChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Department Distribution -->
        <div class="col-xl-4 mb-4">
            <div class="card dashboard-card shadow-sm">
                <div class="card-header py-3 bg-transparent border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-sitemap mr-2"></i>Active Interns by Department</h6>
                </div>
                <div class="card-body">
                    <canvas id="departmentChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Placements -->
    <div class="row">
        <div class="col-12">
            <div class="card dashboard-card shadow-sm mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center bg-transparent border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-users mr-2"></i>Active Placements Overview</h6>
                    <a href="{{ route('internship.admin.placements.index') }}" class="btn btn-sm btn-success rounded-pill px-3">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover border-0">
                            <thead class="bg-light text-muted">
                                <tr>
                                    <th class="border-0 rounded-left">Intern</th>
                                    <th class="border-0">Department</th>
                                    <th class="border-0">Position</th>
                                    <th class="border-0">Period</th>
                                    <th class="border-0">Attendance Rate</th>
                                    <th class="border-0 rounded-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($activePlacements as $placement)
                                <tr>
                                    <td class="border-bottom-0">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle bg-success text-white mr-2 shadow-sm">
                                                {{ substr($placement->intern->name, 0, 1) }}
                                            </div>
                                            <strong>{{ $placement->intern->name }}</strong>
                                        </div>
                                    </td>
                                    <td class="border-bottom-0">{{ $placement->application->position->department->name ?? 'N/A' }}</td>
                                    <td class="border-bottom-0">{{ $placement->application->position->title }}</td>
                                    <td class="border-bottom-0">
                                        <small class="text-muted">{{ $placement->start_date->format('d M') }} - {{ $placement->end_date->format('d M Y') }}</small>
                                    </td>
                                    <td class="border-bottom-0">
                                        @php
                                            $rateClass = $placement->attendance_rate >= 90 ? 'success' : ($placement->attendance_rate >= 75 ? 'warning' : 'danger');
                                        @endphp
                                        <div class="progress rounded-pill" style="height: 8px;">
                                            <div class="progress-bar bg-{{ $rateClass }}" role="progressbar" style="width: {{ $placement->attendance_rate }}%"></div>
                                        </div>
                                        <small class="text-muted mt-1 d-block">{{ number_format($placement->attendance_rate, 0) }}%</small>
                                    </td>
                                    <td class="border-bottom-0">
                                        <a href="{{ route('internship.admin.placements.show', $placement) }}" class="btn btn-sm btn-light rounded-circle">
                                            <i class="fas fa-eye text-success"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 border-bottom-0">
                                        <i class="fas fa-users fa-3x text-muted mb-3 opacity-50"></i>
                                        <p class="text-muted">No active placements</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.hover-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.2) !important;
}
.border-left-primary {
    border-left: 4px solid #4e73df !important;
}
.border-left-success {
    border-left: 4px solid #1cc88a !important;
}
.border-left-info {
    border-left: 4px solid #36b9cc !important;
}
.border-left-warning {
    border-left: 4px solid #f6c23e !important;
}
.border-left-danger {
    border-left: 4px solid #e74a3b !important;
}
.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 18px;
}
</style>
@endsection

@section('footjs')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Trend Chart (Applicants & Placements)
        const trendCanvas = document.getElementById('trendChart');
        if (trendCanvas) {
            const trendCtx = trendCanvas.getContext('2d');
            const monthlyApplications = {!! json_encode($monthlyApplications) !!};
            const monthlyPlacements = {!! json_encode($monthlyPlacements) !!};
            
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: monthlyApplications.map(stat => stat.month),
                    datasets: [
                        {
                            label: 'Applications',
                            data: monthlyApplications.map(stat => stat.count),
                            borderColor: 'rgb(78, 115, 223)',
                            backgroundColor: 'rgba(78, 115, 223, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: 'rgb(78, 115, 223)',
                            pointBorderColor: '#fff',
                            pointHoverBackgroundColor: '#fff',
                            pointHoverBorderColor: 'rgb(78, 115, 223)'
                        },
                        {
                            label: 'Placements',
                            data: monthlyPlacements.map(stat => stat.count),
                            borderColor: 'rgb(28, 200, 138)',
                            backgroundColor: 'rgba(28, 200, 138, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: 'rgb(28, 200, 138)',
                            pointBorderColor: '#fff',
                            pointHoverBackgroundColor: '#fff',
                            pointHoverBorderColor: 'rgb(28, 200, 138)'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                precision: 0
                            }
                        }
                    }
                }
            });
        }

        // Department Distribution Chart
        const deptCanvas = document.getElementById('departmentChart');
        if (deptCanvas) {
            const deptCtx = deptCanvas.getContext('2d');
            const departmentStats = {!! json_encode($departmentStats) !!};
            
            // Only create chart if we have data
            if (departmentStats && departmentStats.length > 0) {
                new Chart(deptCtx, {
                    type: 'doughnut',
                    data: {
                        labels: departmentStats.map(stat => stat.name),
                        datasets: [{
                            data: departmentStats.map(stat => stat.count),
                            backgroundColor: [
                                'rgb(78, 115, 223)',
                                'rgb(28, 200, 138)',
                                'rgb(54, 185, 204)',
                                'rgb(246, 194, 62)',
                                'rgb(231, 74, 59)',
                                'rgb(133, 135, 150)',
                                'rgb(94, 114, 228)',
                                'rgb(231, 145, 54)'
                            ],
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 15,
                                    boxWidth: 15
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.parsed || 0;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = ((value / total) * 100).toFixed(1);
                                        return label + ': ' + value + ' (' + percentage + '%)';
                                    }
                                }
                            }
                        }
                    }
                });
            } else {
                // Show no data message
                deptCanvas.parentElement.innerHTML = '<div class="text-center text-muted py-5"><i class="fas fa-chart-pie fa-3x mb-3"></i><p>No department data available</p></div>';
            }
        }
    });
</script>
@endsection
