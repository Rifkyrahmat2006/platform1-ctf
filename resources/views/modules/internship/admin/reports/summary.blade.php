@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-file-alt me-2"></i>Internship Program Summary Report</h1>
        <div>
            <button class="btn btn-success btn-sm" onclick="window.print()">
                <i class="fas fa-print me-1"></i>Print Report
            </button>
            <a href="{{ route('internship.admin.reports.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Back
            </a>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Acceptance Rate</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $keyMetrics['acceptance_rate'] }}%</div>
                            <div class="progress mt-2" style="height: 5px;">
                                <div class="progress-bar bg-success" style="width: {{ $keyMetrics['acceptance_rate'] }}%"></div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Completion Rate</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $keyMetrics['completion_rate'] }}%</div>
                            <div class="progress mt-2" style="height: 5px;">
                                <div class="progress-bar bg-primary" style="width: {{ $keyMetrics['completion_rate'] }}%"></div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Avg Attendance</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $keyMetrics['avg_attendance'] }}%</div>
                            <div class="progress mt-2" style="height: 5px;">
                                <div class="progress-bar bg-info" style="width: {{ $keyMetrics['avg_attendance'] }}%"></div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Avg Performance</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($keyMetrics['avg_performance'], 1) }}/100</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-star fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Program Overview -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">Positions Overview</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <h2 class="font-weight-bold text-primary">{{ $totalPositions }}</h2>
                        <p class="text-muted mb-0">Total Positions</p>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-circle text-success"></i> Active/Open</span>
                        <strong>{{ $activePositions }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span><i class="fas fa-circle text-secondary"></i> Filled/Closed</span>
                        <strong>{{ $totalPositions - $activePositions }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 bg-success text-white">
                    <h6 class="m-0 font-weight-bold">Applications Status</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <h2 class="font-weight-bold text-success">{{ $totalApplications }}</h2>
                        <p class="text-muted mb-0">Total Applications</p>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-circle text-warning"></i> Pending</span>
                        <strong>{{ $applicationStatus['pending'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-circle text-info"></i> Interview</span>
                        <strong>{{ $applicationStatus['interview'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-circle text-success"></i> Accepted</span>
                        <strong>{{ $applicationStatus['accepted'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span><i class="fas fa-circle text-danger"></i> Rejected</span>
                        <strong>{{ $applicationStatus['rejected'] }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-12 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 bg-info text-white">
                    <h6 class="m-0 font-weight-bold">Placements Status</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <h2 class="font-weight-bold text-info">{{ $totalPlacements }}</h2>
                        <p class="text-muted mb-0">Total Placements</p>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-circle text-success"></i> Active</span>
                        <strong>{{ $activePlacements }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-circle text-primary"></i> Completed</span>
                        <strong>{{ $completedPlacements }}</strong>
                    </div>
                    <div class="progress mt-3" style="height: 20px;">
                        <div class="progress-bar bg-success" style="width: {{ $totalPlacements > 0 ? ($activePlacements / $totalPlacements * 100) : 0 }}%">
                            Active: {{ $totalPlacements > 0 ? number_format(($activePlacements / $totalPlacements * 100), 1) : 0 }}%
                        </div>
                        <div class="progress-bar bg-primary" style="width: {{ $totalPlacements > 0 ? ($completedPlacements / $totalPlacements * 100) : 0 }}%">
                            Done: {{ $totalPlacements > 0 ? number_format(($completedPlacements / $totalPlacements * 100), 1) : 0 }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Placement Trend -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">6-Month Placement Trend</h6>
        </div>
        <div class="card-body">
            <canvas id="placementTrendChart"></canvas>
        </div>
    </div>

    <!-- Department Summary -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Department-wise Summary</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>#</th>
                            <th>Department</th>
                            <th class="text-center">Active Interns</th>
                            <th class="text-center">Completed</th>
                            <th class="text-center">Attendance Rate</th>
                            <th class="text-center">Avg Performance</th>
                            <th>Overall Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departmentSummary as $index => $dept)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $dept['name'] }}</strong></td>
                            <td class="text-center"><span class="badge badge-success">{{ $dept['total_interns'] }}</span></td>
                            <td class="text-center"><span class="badge badge-primary">{{ $dept['completed'] }}</span></td>
                            <td class="text-center">
                                <strong class="text-{{ $dept['attendance_rate'] >= 90 ? 'success' : ($dept['attendance_rate'] >= 75 ? 'warning' : 'danger') }}">
                                    {{ $dept['attendance_rate'] }}%
                                </strong>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-{{ $dept['avg_score'] >= 85 ? 'success' : ($dept['avg_score'] >= 70 ? 'info' : 'warning') }}">
                                    {{ number_format($dept['avg_score'], 1) }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $overallScore = ($dept['attendance_rate'] + $dept['avg_score']) / 2;
                                @endphp
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-{{ $overallScore >= 85 ? 'success' : ($overallScore >= 70 ? 'info' : 'warning') }}" 
                                         style="width: {{ $overallScore }}%">{{ number_format($overallScore, 1) }}%</div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No data available</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Application Status Chart -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Application Status Distribution</h6>
                </div>
                <div class="card-body">
                    <canvas id="applicationChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('footjs')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Placement Trend Chart
    const placementCtx = document.getElementById('placementTrendChart');
    if (placementCtx) {
        new Chart(placementCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($monthlyPlacements->pluck('month')) !!},
                datasets: [{
                    label: 'New Placements',
                    data: {!! json_encode($monthlyPlacements->pluck('count')) !!},
                    backgroundColor: 'rgba(78, 115, 223, 0.8)',
                    borderColor: '#4e73df',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: true
                    }
                }
            }
        });
    }

    // Application Status Chart
    const appCtx = document.getElementById('applicationChart');
    if (appCtx) {
        new Chart(appCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Reviewed', 'Interview', 'Accepted', 'Rejected'],
                datasets: [{
                    data: [
                        {{ $applicationStatus['pending'] }},
                        {{ $applicationStatus['reviewed'] }},
                        {{ $applicationStatus['interview'] }},
                        {{ $applicationStatus['accepted'] }},
                        {{ $applicationStatus['rejected'] }}
                    ],
                    backgroundColor: [
                        '#ffc107',
                        '#17a2b8',
                        '#007bff',
                        '#28a745',
                        '#dc3545'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });
    }
});
</script>

<style>
@media print {
    .btn, .sidebar, .navbar { display: none !important; }
}
</style>
@endsection
