@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-calendar-check me-2"></i>Attendance Monitoring
        </h1>
        <div>
            <a href="{{ route('internship.admin.attendances.pending-requests') }}" class="btn btn-warning shadow-sm">
                <i class="fas fa-clipboard-list me-2"></i>Pending Approvals
                @php
                    $pendingCount = \App\Modules\Internship\Models\InternAttendance::where('is_approved', false)->count();
                @endphp
                @if($pendingCount > 0)
                <span class="badge badge-danger ml-1">{{ $pendingCount }}</span>
                @endif
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <!-- Filter & Search -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('internship.admin.attendances.index') }}" class="row align-items-end">
                <div class="col-md-3 mb-2">
                    <label class="small mb-1">Search Intern</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" name="search" class="form-control" placeholder="Search by intern name..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="small mb-1">Attendance Rate</label>
                    <select name="attendance_rate" class="form-control">
                        <option value="">All Rates</option>
                        <option value="high" {{ request('attendance_rate') == 'high' ? 'selected' : '' }}>High (≥90%)</option>
                        <option value="medium" {{ request('attendance_rate') == 'medium' ? 'selected' : '' }}>Medium (75-89%)</option>
                        <option value="low" {{ request('attendance_rate') == 'low' ? 'selected' : '' }}>Low (<75%)</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="small mb-1">Department</label>
                    <select name="department" class="form-control">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <button type="submit" class="btn btn-success btn-block">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                </div>
            </form>
            @if(request()->hasAny(['search', 'attendance_rate', 'department']))
            <div class="mt-2">
                <a href="{{ route('internship.admin.attendances.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-times me-1"></i>Clear Filters
                </a>
            </div>
            @endif
        </div>
    </div>

    <div class="row">
        @forelse($placements as $item)
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 hover-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="font-weight-bold text-success mb-1">
                                <i class="fas fa-user me-1"></i>{{ $item['placement']->intern->name }}
                            </h5>
                            <p class="text-muted mb-0 small">
                                <i class="fas fa-sitemap me-1"></i>{{ $item['placement']->application->position->department->name ?? 'N/A' }}
                            </p>
                        </div>
                        <div class="text-center">
                            @php
                                $rateClass = $item['attendance_rate'] >= 90 ? 'success' : ($item['attendance_rate'] >= 75 ? 'warning' : 'danger');
                            @endphp
                            <div class="h4 mb-0 font-weight-bold text-{{ $rateClass }}">
                                {{ number_format($item['attendance_rate'], 0) }}%
                            </div>
                            <small class="text-muted">Rate</small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <div class="border-left border-success pl-2">
                                <small class="text-muted d-block">Period</small>
                                <strong>{{ $item['placement']->start_date->format('M Y') }} - {{ $item['placement']->end_date->format('M Y') }}</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border-left border-success pl-2">
                                <small class="text-muted d-block">Total Days</small>
                                <strong>{{ $item['total_days'] }} Days</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Statistics -->
                    <div class="row mb-3">
                        <div class="col-4 text-center">
                            <div class="border rounded py-2 bg-light">
                                <div class="h4 mb-0 text-success">{{ $item['present'] }}</div>
                                <small class="text-muted">Present</small>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="border rounded py-2 bg-light">
                                <div class="h4 mb-0 text-warning">{{ $item['late'] }}</div>
                                <small class="text-muted">Late</small>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="border rounded py-2 bg-light">
                                <div class="h4 mb-0 text-danger">{{ $item['absent'] }}</div>
                                <small class="text-muted">Absent</small>
                            </div>
                        </div>
                    </div>

                    @if($item['latest_attendance'])
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Latest Check-in</small>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge badge-info">{{ $item['latest_attendance']->attendance_date->format('d M Y') }}</span>
                            <small class="text-muted">
                                @if($item['latest_attendance']->check_in_time)
                                {{ \Carbon\Carbon::parse($item['latest_attendance']->check_in_time)->format('H:i') }}
                                @else
                                -
                                @endif
                            </small>
                        </div>
                    </div>
                    @endif

                    <!-- Progress Bar -->
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Attendance Progress</small>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-{{ $rateClass }}" role="progressbar" style="width: {{ $item['attendance_rate'] }}%" aria-valuenow="{{ $item['attendance_rate'] }}" aria-valuemin="0" aria-valuemax="100">
                                {{ number_format($item['attendance_rate'], 0) }}%
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top">
                        <a href="{{ route('internship.admin.attendances.placement', $item['placement']) }}" class="btn btn-success btn-sm btn-block">
                            <i class="fas fa-eye me-1"></i>View Attendance Records
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <i class="fas fa-calendar-check fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No Attendance Records Found</h5>
                    <p class="text-muted">Attendance records will appear here once interns start checking in</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>

<style>
.hover-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}
.border-left-success {
    border-left: 4px solid #1cc88a !important;
}
</style>
@endsection
