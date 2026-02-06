@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-calendar-check me-2"></i>Attendance Report</h1>
        <div>
            <button class="btn btn-success btn-sm" onclick="window.print()">
                <i class="fas fa-print me-1"></i>Print Report
            </button>
            <a href="{{ route('internship.admin.reports.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Back
            </a>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Active Interns</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalInterns }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Attendance</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalAttendances) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Overall Rate</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $overallRate }}%</div>
                            <div class="progress mt-2" style="height: 5px;">
                                <div class="progress-bar bg-info" style="width: {{ $overallRate }}%"></div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Absent Total</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statusBreakdown['absent'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-times fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Status Breakdown -->
        <div class="col-xl-4 col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Attendance Status Breakdown</h6>
                </div>
                <div class="card-body">
                    <canvas id="statusChart"></canvas>
                    <div class="mt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="fas fa-circle text-success"></i> Present</span>
                            <strong>{{ $statusBreakdown['present'] }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="fas fa-circle text-warning"></i> Late</span>
                            <strong>{{ $statusBreakdown['late'] }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="fas fa-circle text-danger"></i> Absent</span>
                            <strong>{{ $statusBreakdown['absent'] }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="fas fa-circle text-info"></i> Sick</span>
                            <strong>{{ $statusBreakdown['sick'] }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="fas fa-circle text-primary"></i> Permission</span>
                            <strong>{{ $statusBreakdown['permission'] }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span><i class="fas fa-circle text-secondary"></i> Excused</span>
                            <strong>{{ $statusBreakdown['excused'] }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Trend -->
        <div class="col-xl-8 col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">6-Month Attendance Trend</h6>
                </div>
                <div class="card-body">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Department Statistics -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Department-wise Attendance</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>#</th>
                            <th>Department</th>
                            <th class="text-center">Total Records</th>
                            <th class="text-center">Present</th>
                            <th class="text-center">Absent</th>
                            <th class="text-center">Attendance Rate</th>
                            <th>Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departmentStats as $index => $dept)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $dept['name'] }}</strong></td>
                            <td class="text-center">{{ $dept['total'] }}</td>
                            <td class="text-center"><span class="badge badge-success">{{ $dept['present'] }}</span></td>
                            <td class="text-center"><span class="badge badge-danger">{{ $dept['absent'] }}</span></td>
                            <td class="text-center">
                                <strong class="text-{{ $dept['rate'] >= 90 ? 'success' : ($dept['rate'] >= 75 ? 'warning' : 'danger') }}">
                                    {{ $dept['rate'] }}%
                                </strong>
                            </td>
                            <td>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-{{ $dept['rate'] >= 90 ? 'success' : ($dept['rate'] >= 75 ? 'warning' : 'danger') }}" 
                                         style="width: {{ $dept['rate'] }}%">{{ $dept['rate'] }}%</div>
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

    <!-- Top Performers -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Top 10 Attendance Performers</h6>
        </div>
        <div class="card-body">
            <div class="row">
                @forelse($topPerformers as $index => $performer)
                <div class="col-xl-6 col-lg-12 mb-3">
                    <div class="card border-left-{{ $index < 3 ? 'success' : 'info' }} h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="mr-2">
                                            <div class="badge badge-{{ $index < 3 ? 'success' : 'secondary' }} badge-circle">{{ $index + 1 }}</div>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 font-weight-bold">{{ $performer['placement']->intern->name }}</h6>
                                            <small class="text-muted">{{ $performer['placement']->application->position->department->name ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <small class="text-muted">Total: {{ $performer['total'] }} days</small>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-success">Present: {{ $performer['present'] }} days</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <h4 class="mb-0 font-weight-bold text-{{ $performer['rate'] >= 90 ? 'success' : ($performer['rate'] >= 75 ? 'warning' : 'danger') }}">
                                        {{ $performer['rate'] }}%
                                    </h4>
                                    @if($index < 3)
                                    <i class="fas fa-trophy text-{{ $index == 0 ? 'warning' : ($index == 1 ? 'secondary' : 'bronze') }}"></i>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center text-muted py-3">No data available</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@section('footjs')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status Breakdown Chart
    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Present', 'Late', 'Absent', 'Sick', 'Permission', 'Excused'],
                datasets: [{
                    data: [
                        {{ $statusBreakdown['present'] }},
                        {{ $statusBreakdown['late'] }},
                        {{ $statusBreakdown['absent'] }},
                        {{ $statusBreakdown['sick'] }},
                        {{ $statusBreakdown['permission'] }},
                        {{ $statusBreakdown['excused'] }}
                    ],
                    backgroundColor: [
                        '#28a745',
                        '#ffc107',
                        '#dc3545',
                        '#17a2b8',
                        '#007bff',
                        '#6c757d'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

    // Monthly Trend Chart
    const trendCtx = document.getElementById('trendChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthlyTrend->pluck('month')) !!},
                datasets: [{
                    label: 'Attendance Rate (%)',
                    data: {!! json_encode($monthlyTrend->pluck('rate')) !!},
                    borderColor: '#4e73df',
                    backgroundColor: 'rgba(78, 115, 223, 0.1)',
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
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
});
</script>

<style>
.badge-circle {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}
.text-bronze {
    color: #cd7f32;
}
@media print {
    .btn, .sidebar, .navbar { display: none !important; }
}
</style>
@endsection
