@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-chart-line me-2"></i>Performance Report</h1>
        <div>
            <button class="btn btn-success btn-sm" onclick="window.print()">
                <i class="fas fa-print me-1"></i>Print Report
            </button>
            <a href="{{ route('internship.admin.reports.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Back
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Evaluations</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalEvaluations }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-star fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Average Score</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($avgScore, 1) }}/100</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-trophy fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Task Completion</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $taskCompletionRate }}%</div>
                            <div class="progress mt-2" style="height: 5px;">
                                <div class="progress-bar bg-info" style="width: {{ $taskCompletionRate }}%"></div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tasks fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Logbook Approval</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $logbookApprovalRate }}%</div>
                            <div class="progress mt-2" style="height: 5px;">
                                <div class="progress-bar bg-warning" style="width: {{ $logbookApprovalRate }}%"></div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Grade Distribution -->
        <div class="col-xl-5 col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Grade Distribution</h6>
                </div>
                <div class="card-body">
                    <canvas id="gradeChart"></canvas>
                    <div class="mt-3">
                        @php $total = array_sum($gradeDistribution); @endphp
                        @foreach(['A' => 'success', 'B' => 'info', 'C' => 'warning', 'D' => 'danger', 'E' => 'secondary'] as $grade => $color)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-circle text-{{ $color }}"></i> Grade {{ $grade }}</span>
                            <div>
                                <strong>{{ $gradeDistribution[$grade] }}</strong>
                                <small class="text-muted">({{ $total > 0 ? number_format(($gradeDistribution[$grade] / $total) * 100, 1) : 0 }}%)</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance Trend -->
        <div class="col-xl-7 col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">6-Month Performance Trend</h6>
                </div>
                <div class="card-body">
                    <canvas id="performanceTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Department Performance -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Department Performance Comparison</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>#</th>
                            <th>Department</th>
                            <th class="text-center">Total Evaluations</th>
                            <th class="text-center">Average Score</th>
                            <th class="text-center">Task Completion</th>
                            <th>Performance Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departmentPerformance as $index => $dept)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $dept['name'] }}</strong></td>
                            <td class="text-center">{{ $dept['total_evaluations'] }}</td>
                            <td class="text-center">
                                <span class="badge badge-{{ $dept['avg_score'] >= 85 ? 'success' : ($dept['avg_score'] >= 70 ? 'info' : 'warning') }} badge-lg">
                                    {{ number_format($dept['avg_score'], 1) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <strong class="text-{{ $dept['task_completion'] >= 80 ? 'success' : ($dept['task_completion'] >= 60 ? 'warning' : 'danger') }}">
                                    {{ $dept['task_completion'] }}%
                                </strong>
                            </td>
                            <td>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-{{ $dept['avg_score'] >= 85 ? 'success' : ($dept['avg_score'] >= 70 ? 'info' : 'warning') }}" 
                                         style="width: {{ $dept['avg_score'] }}%">{{ number_format($dept['avg_score'], 1) }}</div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No data available</td>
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
            <h6 class="m-0 font-weight-bold text-primary">Top 10 Performance Leaders</h6>
        </div>
        <div class="card-body">
            <div class="row">
                @forelse($topPerformers as $index => $performer)
                <div class="col-xl-6 col-lg-12 mb-3">
                    <div class="card border-left-{{ $index < 3 ? 'success' : 'info' }} h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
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
                                    <div class="row mt-2">
                                        <div class="col-6">
                                            <small class="text-muted d-block">Average Score</small>
                                            <strong class="text-success">{{ number_format($performer['avg_score'], 1) }}/100</strong>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted d-block">Task Completion</small>
                                            <strong class="text-info">{{ $performer['task_completion'] }}%</strong>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted">Evaluations: {{ $performer['evaluations_count'] }}</small>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <h3 class="mb-0">
                                        <span class="badge badge-{{ $performer['latest_grade'] == 'A' ? 'success' : ($performer['latest_grade'] == 'B' ? 'info' : 'warning') }} badge-lg">
                                            {{ $performer['latest_grade'] }}
                                        </span>
                                    </h3>
                                    @if($index < 3)
                                    <i class="fas fa-trophy fa-2x text-{{ $index == 0 ? 'warning' : ($index == 1 ? 'secondary' : 'bronze') }}"></i>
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
    // Grade Distribution Chart
    const gradeCtx = document.getElementById('gradeChart');
    if (gradeCtx) {
        new Chart(gradeCtx, {
            type: 'bar',
            data: {
                labels: ['A', 'B', 'C', 'D', 'E'],
                datasets: [{
                    label: 'Number of Grades',
                    data: [
                        {{ $gradeDistribution['A'] }},
                        {{ $gradeDistribution['B'] }},
                        {{ $gradeDistribution['C'] }},
                        {{ $gradeDistribution['D'] }},
                        {{ $gradeDistribution['E'] }}
                    ],
                    backgroundColor: [
                        '#28a745',
                        '#17a2b8',
                        '#ffc107',
                        '#dc3545',
                        '#6c757d'
                    ]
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
                        display: false
                    }
                }
            }
        });
    }

    // Performance Trend Chart
    const trendCtx = document.getElementById('performanceTrendChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthlyPerformance->pluck('month')) !!},
                datasets: [{
                    label: 'Average Score',
                    data: {!! json_encode($monthlyPerformance->pluck('avg_score')) !!},
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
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
.badge-lg {
    font-size: 1.1rem;
    padding: 0.4rem 0.8rem;
}
.text-bronze {
    color: #cd7f32;
}
@media print {
    .btn, .sidebar, .navbar { display: none !important; }
}
</style>
@endsection
