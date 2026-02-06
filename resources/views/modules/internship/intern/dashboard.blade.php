@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.intern.home')
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-home mr-2"></i>Dashboard
        </h1>
        <div class="text-end">
            <small class="text-muted">Welcome back, <strong>{{ auth()->user()->name }}</strong>!</small>
        </div>
    </div>

    @if(!$application || in_array($application->status, ['rejected', 'withdrawn']))
    <!-- No Application - Show Available Positions -->
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle mr-2"></i>
                You haven't applied for any internship position yet. Browse available positions below!
            </div>
        </div>
    </div>

    <div class="row">
        @if($availablePositions && $availablePositions->count() > 0)
        @foreach($availablePositions as $position)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $position->title }}</h5>
                    <h6 class="card-subtitle mb-2 text-muted">{{ $position->department->name }}</h6>
                    <p class="card-text">{{ Str::limit($position->description, 100) }}</p>
                    <div class="mb-3 text-white">
                        <span class="badge bg-success">{{ $position->work_type }}</span>
                        @if($position->is_paid)
                        <span class="badge bg-success">Paid</span>
                        @endif
                        <span class="badge bg-info">{{ $position->remaining_slots }} slots left</span>
                    </div>
                    <p class="small text-muted mb-0">
                        <i class="fas fa-clock mr-1"></i>
                        Deadline: {{ $position->application_deadline->format('d M Y') }}
                    </p>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('internship.intern.applications.show-position', $position) }}"
                        class="btn btn-success btn-sm w-100">
                        View Details & Apply
                    </a>
                </div>
            </div>
        </div>
        @endforeach
        <div class="col-12 text-center mt-3">
            <a href="{{ route('internship.intern.applications.positions') }}" class="btn btn-outline-success">
                View All Positions
            </a>
        </div>
        @else
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                    <h5>No Available Positions</h5>
                    <p class="text-muted">There are currently no open internship positions. Please check back later.</p>
                </div>
            </div>
        </div>
        @endif
    </div>

    @elseif($application->status === 'pending' || $application->status === 'reviewed' || $application->status === 'interview')
    <!-- Application Pending -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="mb-2">
                                <i class="fas fa-hourglass-half text-warning mr-2"></i>
                                Application Status: <span class="badge bg-warning">{{ ucfirst($application->status) }}</span>
                            </h5>
                            <p class="mb-1">
                                <strong>Position:</strong> {{ $application->position->title }}
                            </p>
                            <p class="mb-1">
                                <strong>Department:</strong> {{ $application->position->department->name }}
                            </p>
                            <p class="mb-0">
                                <strong>Applied on:</strong> {{ $application->created_at->format('d M Y, H:i') }}
                            </p>
                            @if($application->interview_date)
                            <div class="alert alert-info mt-3">
                                <i class="fas fa-calendar-alt mr-2"></i>
                                <strong>Interview Scheduled:</strong> {{ $application->interview_date->format('d M Y, H:i') }}
                            </div>
                            @endif
                        </div>
                        <div class="col-md-4 text-center">
                            <i class="fas fa-file-alt fa-5x text-muted mb-3"></i>
                            <a href="{{ route('internship.intern.applications.show', $application) }}"
                                class="btn btn-success btn-sm w-100">
                                View Application
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @elseif($application->status === 'accepted' && $placement)
    <!-- Active Internship -->
    
    <!-- Welcome Banner -->
    <div class="card shadow mb-4 border-0 bg-gradient-success text-white">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="mb-2">👋 Welcome back, {{ auth()->user()->name }}!</h4>
                    <p class="mb-2"><strong>{{ $placement->application->position->title }}</strong> at {{ $placement->application->position->department->name ?? 'N/A' }}</p>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        <span>{{ $placement->start_date->format('M d, Y') }} - {{ $placement->end_date->format('M d, Y') }}</span>
                        <span class="mx-3">•</span>
                        <i class="fas fa-hourglass-half mr-2"></i>
                        <span>{{ $placement->days_remaining }} days remaining</span>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="progress-circle mb-2">
                        <div class="h2 mb-0">{{ number_format($placement->progress_percentage, 0) }}%</div>
                    </div>
                    <small>Internship Progress</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-success shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Attendance Rate
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statistics['attendance_rate'] }}%</div>
                            <div class="progress mt-2" style="height: 4px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $statistics['attendance_rate'] }}%"></div>
                            </div>
                            <div class="text-xs text-muted mt-1">{{ $statistics['present'] }} present, {{ $statistics['late'] }} late</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light text-center py-2">
                    <a href="{{ route('internship.intern.attendances.index') }}" class="small text-success">View Details →</a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-info shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Tasks Progress
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statistics['completed_tasks'] }}/{{ $statistics['total_tasks'] }}</div>
                            <div class="progress mt-2" style="height: 4px;">
                                <div class="progress-bar bg-info" role="progressbar" style="width: {{ $statistics['total_tasks'] > 0 ? ($statistics['completed_tasks'] / $statistics['total_tasks'] * 100) : 0 }}%"></div>
                            </div>
                            <div class="text-xs text-muted mt-1">
                                @if($statistics['overdue_tasks'] > 0)
                                <span class="text-danger">{{ $statistics['overdue_tasks'] }} overdue</span>
                                @else
                                <span class="text-success">On track!</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tasks fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light text-center py-2">
                    <a href="{{ route('internship.intern.tasks.index') }}" class="small text-info">View Tasks →</a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-success shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Logbook Status
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statistics['approved_logbooks'] }}/{{ $statistics['total_logbooks'] }}</div>
                            <div class="progress mt-2" style="height: 4px;">
                                <div class="progress-bar bg-success" style="width: {{ $statistics['total_logbooks'] > 0 ? ($statistics['approved_logbooks'] / $statistics['total_logbooks'] * 100) : 0 }}%"></div>
                                <div class="progress-bar bg-warning" style="width: {{ $statistics['total_logbooks'] > 0 ? ($statistics['submitted_logbooks'] / $statistics['total_logbooks'] * 100) : 0 }}%"></div>
                            </div>
                            <div class="text-xs text-muted mt-1">{{ $statistics['pending_logbooks'] }} draft, {{ $statistics['submitted_logbooks'] }} pending</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light text-center py-2">
                    <a href="{{ route('internship.intern.logbooks.index') }}" class="small text-success">View Logbooks →</a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-info shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Performance
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <span class="badge badge-{{ $statistics['latest_grade'] == 'A' ? 'success' : ($statistics['latest_grade'] == 'B' ? 'info' : ($statistics['latest_grade'] == 'C' ? 'warning' : 'secondary')) }} badge-lg">{{ $statistics['latest_grade'] }}</span>
                            </div>
                            <div class="text-xs text-muted mt-2">Latest: {{ number_format($statistics['latest_score'], 1) }}/100</div>
                            <div class="text-xs text-success">Avg: {{ number_format($statistics['average_score'], 1) }}/100</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-star fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light text-center py-2">
                    <a href="{{ route('internship.intern.evaluations.index') }}" class="small text-info">View Evaluations →</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 stat-card">
                <div class="card-body text-center">
                    <i class="fas fa-business-time fa-3x text-success mb-2"></i>
                    <h4 class="mb-0">{{ number_format($statistics['work_hours'], 1) }}</h4>
                    <small class="text-muted">Total Work Hours</small>
                    <div class="text-xs text-muted mt-1">Avg: {{ $statistics['avg_work_hours'] }}h/day</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 stat-card">
                <div class="card-body text-center">
                    <i class="fas fa-hourglass-half fa-3x text-warning mb-2"></i>
                    <h4 class="mb-0">{{ $statistics['pending_approval'] }}</h4>
                    <small class="text-muted">Pending Approvals</small>
                    <div class="text-xs text-muted mt-1">Attendance records</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 stat-card">
                <div class="card-body text-center">
                    <i class="fas fa-chart-line fa-3x text-success mb-2"></i>
                    <h4 class="mb-0">{{ $statistics['total_evaluations'] }}</h4>
                    <small class="text-muted">Evaluations</small>
                    <div class="text-xs text-muted mt-1">Received so far</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 stat-card">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-3x text-info mb-2"></i>
                    <h4 class="mb-0">{{ $statistics['active_tasks'] }}</h4>
                    <small class="text-muted">Active Tasks</small>
                    <div class="text-xs text-muted mt-1">In progress</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Internship Info & Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card shadow mb-4 info-card">
                <div class="card-header py-3 bg-success text-white">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-briefcase mr-2"></i>My Internship Information</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3 align-items-center">
                        <div class="col-sm-4 font-weight-bold text-muted"><i class="fas fa-id-card mr-2 text-success"></i>Position:</div>
                        <div class="col-sm-8"><span class="badge bg-success text-white">{{ $placement->application->position->title }}</span></div>
                    </div>
                    <div class="row mb-3 align-items-center">
                        <div class="col-sm-4 font-weight-bold text-muted"><i class="fas fa-building mr-2 text-info"></i>Department:</div>
                        <div class="col-sm-8">{{ $placement->application->position->department->name ?? 'N/A' }}</div>
                    </div>
                    <div class="row mb-3 align-items-center">
                        <div class="col-sm-4 font-weight-bold text-muted"><i class="fas fa-user-tie mr-2 text-success"></i>Supervisor:</div>
                        <div class="col-sm-8">{{ $placement->supervisor->name }}</div>
                    </div>
                    <div class="row mb-3 align-items-center">
                        <div class="col-sm-4 font-weight-bold text-muted"><i class="fas fa-calendar-alt mr-2 text-warning"></i>Period:</div>
                        <div class="col-sm-8">
                            {{ $placement->start_date->format('d M Y') }} - {{ $placement->end_date->format('d M Y') }}
                            <small class="text-muted d-block">{{ $placement->start_date->diffInDays($placement->end_date) }} days total</small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 font-weight-bold text-muted"><i class="fas fa-chart-line mr-2 text-danger"></i>Progress:</div>
                        <div class="col-sm-8">
                            <div class="d-flex align-items-center">
                                <div class="progress flex-grow-1" style="height: 25px;">
                                    <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar"
                                        style="width: {{ $placement->progress_percentage }}%"
                                        aria-valuenow="{{ $placement->progress_percentage }}"
                                        aria-valuemin="0" aria-valuemax="100">
                                        {{ number_format($placement->progress_percentage, 1) }}%
                                    </div>
                                </div>
                                <span class="ms-2 font-weight-bold">{{ number_format($placement->progress_percentage, 1) }}%</span>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-clock mr-1"></i>{{ $placement->days_remaining }} days remaining
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-4 info-card">
                <div class="card-header py-3 bg-success text-white">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-bolt mr-2"></i>Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-success quick-action-btn" id="btnCheckIn">
                            <i class="fas fa-sign-in-alt mr-2"></i>Check In Now
                        </button>
                        <a href="{{ route('internship.intern.tasks.index') }}" class="btn btn-info quick-action-btn">
                            <i class="fas fa-tasks mr-2"></i>My Tasks
                        </a>
                        <a href="{{ route('internship.intern.logbooks.index') }}" class="btn btn-success quick-action-btn">
                            <i class="fas fa-book mr-2"></i>My Logbooks
                        </a>
                        <a href="{{ route('internship.intern.attendances.index') }}" class="btn btn-warning text-white quick-action-btn">
                            <i class="fas fa-calendar mr-2"></i>Attendance
                        </a>
                        <a href="{{ route('internship.intern.evaluations.index') }}" class="btn btn-outline-success quick-action-btn">
                            <i class="fas fa-star mr-2"></i>Evaluations
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Tasks & Logbooks -->
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white">
                    <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-tasks mr-2"></i>Recent Tasks</h6>
                    <a href="{{ route('internship.intern.tasks.index') }}" class="btn btn-sm btn-success">View All <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
                <div class="card-body p-0">
                    @if($recentTasks->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentTasks as $task)
                        <div class="list-group-item task-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        <i class="fas fa-check-circle text-{{ $task->status == 'completed' ? 'success' : 'muted' }} mr-2"></i>
                                        {{ $task->title }}
                                    </h6>
                                    <p class="mb-1 small text-muted">{{ Str::limit($task->description, 80) }}</p>
                                    <div class="d-flex align-items-center mt-2">
                                        <small class="text-{{ $task->due_date->isPast() ? 'danger' : 'muted' }}">
                                            <i class="fas fa-clock mr-1"></i>Due: {{ $task->due_date->format('d M Y') }}
                                        </small>
                                        @if($task->priority)
                                        <span class="badge text-white bg-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'info') }} ms-2">{{ ucfirst($task->priority) }}</span>
                                        @endif
                                    </div>
                                </div>
                                @php
                                $statusBadges = [
                                    'assigned' => 'secondary',
                                    'in-progress' => 'primary',
                                    'submitted' => 'warning',
                                    'completed' => 'success'
                                ];
                                @endphp
                                <span class="badge text-white bg-{{ $statusBadges[$task->status] ?? 'secondary' }} ms-2">
                                    {{ ucfirst($task->status) }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-4x text-muted mb-3"></i>
                        <p class="text-muted">No active tasks</p>
                        <small class="text-muted">You're all caught up!</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white">
                    <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-book mr-2"></i>Recent Logbooks</h6>
                    <a href="{{ route('internship.intern.logbooks.index') }}" class="btn btn-sm btn-success">View All <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
                <div class="card-body p-0">
                    @if($recentLogbooks->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentLogbooks as $logbook)
                        <div class="list-group-item logbook-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        <i class="fas fa-file-alt text-{{ $logbook->status == 'approved' ? 'success' : 'muted' }} mr-2"></i>
                                        {{ $logbook->activity_title }}
                                    </h6>
                                    <p class="mb-1 small text-muted">{{ Str::limit($logbook->activity_description, 80) }}</p>
                                    <div class="d-flex align-items-center mt-2">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar mr-1"></i>{{ $logbook->log_date->format('d M Y') }}
                                        </small>
                                        @if($logbook->hours_spent)
                                        <small class="text-muted ms-3">
                                            <i class="fas fa-clock mr-1"></i>{{ $logbook->hours_spent }}h
                                        </small>
                                        @endif
                                    </div>
                                </div>
                                @php
                                $logbookBadges = [
                                    'draft' => 'secondary',
                                    'submitted' => 'warning',
                                    'approved' => 'success',
                                    'revision' => 'danger'
                                ];
                                @endphp
                                <span class="badge text-white bg-{{ $logbookBadges[$logbook->status] ?? 'secondary' }} ms-2">
                                    {{ ucfirst($logbook->status) }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-book-open fa-4x text-muted mb-3"></i>
                        <p class="text-muted">No logbooks yet</p>
                        <a href="{{ route('internship.intern.logbooks.index') }}" class="btn btn-sm btn-success">
                            <i class="fas fa-book mr-1"></i>View Logbooks
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @elseif($application->status === 'accepted' && $completedPlacement)
    <!-- Completed Internship Dashboard -->
    
    <!-- Congratulations Banner -->
    <div class="card shadow mb-4 border-0 bg-gradient-success text-white">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center mb-3">
                        <div class="celebration-icon mr-3">
                            <i class="fas fa-trophy fa-3x"></i>
                        </div>
                        <div>
                            <h3 class="mb-1">🎉 Congratulations, {{ auth()->user()->name }}!</h3>
                            <p class="mb-0 opacity-90">You have successfully completed your internship program!</p>
                        </div>
                    </div>
                    <div class="mt-3 p-3 rounded" style="background: rgba(255,255,255,0.15);">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><i class="fas fa-briefcase mr-2"></i><strong>Position:</strong> {{ $completedPlacement->position->title ?? '-' }}</p>
                                <p class="mb-0"><i class="fas fa-building mr-2"></i><strong>Department:</strong> {{ $completedPlacement->department->name ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><i class="fas fa-calendar-alt mr-2"></i><strong>Period:</strong> {{ $completedPlacement->start_date->format('d M Y') }} - {{ $completedPlacement->end_date->format('d M Y') }}</p>
                                <p class="mb-0"><i class="fas fa-clock mr-2"></i><strong>Duration:</strong> {{ $statistics['internship_duration'] ?? 0 }} days</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="completion-badge">
                        <i class="fas fa-award fa-4x mb-2"></i>
                        <h4 class="mb-0">COMPLETED</h4>
                        <small>{{ $completedPlacement->end_date->format('M Y') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Certificate Section -->
    <div class="row mb-4">
        <div class="col-12">
            @if($certificate && $certificate->is_sent)
            <div class="card shadow border-0 certificate-card">
                <div class="card-body p-0">
                    <div class="row g-0">
                        <div class="col-md-4 bg-gradient-warning text-white d-flex align-items-center justify-content-center p-4">
                            <div class="text-center">
                                <div class="certificate-icon-lg mb-3">
                                    <i class="fas fa-certificate fa-5x"></i>
                                </div>
                                <h4 class="mb-1">Certificate Ready!</h4>
                                <p class="mb-0 opacity-90">Your official certificate is available</p>
                            </div>
                        </div>
                        <div class="col-md-8 p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="text-primary font-weight-bold mb-1">
                                        @if($certificate->certificate_type === 'completion')
                                        <i class="fas fa-graduation-cap mr-2"></i>Certificate of Completion
                                        @else
                                        <i class="fas fa-file-signature mr-2"></i>Letter of Recommendation
                                        @endif
                                    </h5>
                                    <p class="text-muted mb-0">Issued on {{ $certificate->issue_date->format('d F Y') }}</p>
                                </div>
                                <span class="badge bg-success text-white"><i class="fas fa-check-circle mr-1"></i>Verified</span>
                            </div>
                            <div class="mb-3 p-3 bg-light rounded">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-2"><strong><i class="fas fa-hashtag text-muted mr-2"></i>Certificate No:</strong></p>
                                        <code class="d-block p-2 bg-white rounded border">{{ $certificate->certificate_number }}</code>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-2"><strong><i class="fas fa-user-check text-muted mr-2"></i>Issued By:</strong></p>
                                        <p class="mb-0">{{ $certificate->issuer->name ?? 'Administrator' }}</p>
                                    </div>
                                </div>
                            </div>
                            @if($certificate->achievement_notes)
                            <div class="mb-3 p-3 bg-warning bg-opacity-10 rounded border-start border-warning border-3">
                                <p class="mb-0 text-white"><i class="fas fa-trophy mr-2"></i><strong>Achievements:</strong> {{ $certificate->achievement_notes }}</p>
                            </div>
                            @endif
                            <div class="d-flex gap-2">
                                <a href="{{ route('internship.intern.certificates.show', $certificate) }}" class="btn btn-primary">
                                    <i class="fas fa-eye mr-1"></i>View Details
                                </a>
                                <a href="{{ route('internship.intern.certificates.download', $certificate) }}" class="btn btn-success">
                                    <i class="fas fa-download mr-1"></i>Download PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @elseif($certificate && !$certificate->is_sent)
            <div class="card shadow border-0 border-start border-warning border-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <i class="fas fa-hourglass-half fa-4x text-warning"></i>
                        </div>
                        <div class="col-md-10">
                            <h5 class="text-warning mb-2"><i class="fas fa-clock mr-2"></i>Certificate Being Processed</h5>
                            <p class="mb-2">Your certificate has been generated and is awaiting delivery. You will be notified once it's ready for download.</p>
                            <div class="d-flex align-items-center">
                                <div class="spinner-grow spinner-grow-sm text-warning mr-2" role="status"></div>
                                <span class="text-muted">Processing...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="card shadow border-0 border-start border-info border-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <i class="fas fa-file-certificate fa-4x text-info"></i>
                        </div>
                        <div class="col-md-10">
                            <h5 class="text-info mb-2"><i class="fas fa-info-circle mr-2"></i>Certificate Pending</h5>
                            <p class="mb-0">Your certificate is being prepared by the administrator. Please check back later or contact your supervisor for more information.</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Final Statistics -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-success shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Final Score</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">{{ number_format($statistics['final_score'] ?? 0, 1) }}</div>
                            <div class="text-xs text-muted mt-1">out of 100 points</div>
                        </div>
                        <div class="col-auto">
                            <span class="badge badge-{{ ($statistics['final_grade'] ?? 'N/A') == 'A' ? 'success' : (($statistics['final_grade'] ?? 'N/A') == 'B' ? 'primary' : (($statistics['final_grade'] ?? 'N/A') == 'C' ? 'warning' : 'secondary')) }} badge-lg p-3">
                                <span class="h4 mb-0">{{ $statistics['final_grade'] ?? 'N/A' }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-success shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Attendance Rate</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $statistics['attendance_rate'] ?? 0 }}%</div>
                            <div class="progress mt-2" style="height: 4px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $statistics['attendance_rate'] ?? 0 }}%"></div>
                            </div>
                            <div class="text-xs text-muted mt-1">{{ $statistics['present'] ?? 0 }} present, {{ $statistics['late'] ?? 0 }} late</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-info shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Work Hours</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">{{ number_format($statistics['work_hours'] ?? 0, 1) }}</div>
                            <div class="text-xs text-muted mt-1">hours completed</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-business-time fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-warning shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Tasks Completed</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $statistics['completed_tasks'] ?? 0 }}/{{ $statistics['total_tasks'] ?? 0 }}</div>
                            <div class="progress mt-2" style="height: 4px;">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: {{ ($statistics['total_tasks'] ?? 0) > 0 ? (($statistics['completed_tasks'] ?? 0) / ($statistics['total_tasks'] ?? 1) * 100) : 0 }}%"></div>
                            </div>
                            <div class="text-xs text-muted mt-1">tasks accomplished</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tasks fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Internship Summary & Quick Links -->
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-success text-white">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-chart-bar mr-2"></i>Internship Summary</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="summary-item mb-4">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="icon-circle bg-primary text-white mr-3">
                                        <i class="fas fa-user-tie"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Supervisor</small>
                                        <strong>{{ $completedPlacement->supervisor->name ?? '-' }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="summary-item mb-4">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="icon-circle bg-success text-white mr-3">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Total Attendance</small>
                                        <strong>{{ $statistics['total_attendance'] ?? 0 }} days</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="summary-item mb-4">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="icon-circle bg-info text-white mr-3">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Logbooks Submitted</small>
                                        <strong>{{ $statistics['total_logbooks'] ?? 0 }} entries ({{ $statistics['approved_logbooks'] ?? 0 }} approved)</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="summary-item mb-4">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="icon-circle bg-warning text-white mr-3">
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Average Score</small>
                                        <strong>{{ number_format($statistics['average_score'] ?? 0, 1) }} / 100</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="summary-item mb-4">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="icon-circle bg-danger text-white mr-3">
                                        <i class="fas fa-clipboard-check"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Evaluations Received</small>
                                        <strong>{{ $statistics['total_evaluations'] ?? 0 }} evaluations</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="summary-item mb-4">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="icon-circle bg-secondary text-white mr-3">
                                        <i class="fas fa-check-double"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Tasks Completed</small>
                                        <strong>{{ $statistics['completed_tasks'] ?? 0 }} of {{ $statistics['total_tasks'] ?? 0 }} tasks</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-success text-white">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-link mr-2"></i>Quick Links</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('internship.intern.certificates.index') }}" class="btn btn-outline-success quick-action-btn">
                            <i class="fas fa-certificate mr-2"></i>My Certificates
                        </a>
                        <a href="{{ route('internship.intern.attendances.index') }}" class="btn btn-outline-success quick-action-btn">
                            <i class="fas fa-calendar-alt mr-2"></i>Attendance History
                        </a>
                        <a href="{{ route('internship.intern.logbooks.index') }}" class="btn btn-outline-success quick-action-btn">
                            <i class="fas fa-book mr-2"></i>My Logbooks
                        </a>
                        <a href="{{ route('internship.intern.tasks.index') }}" class="btn btn-outline-info quick-action-btn">
                            <i class="fas fa-tasks mr-2"></i>Task History
                        </a>
                        <a href="{{ route('internship.intern.evaluations.index') }}" class="btn btn-outline-danger quick-action-btn">
                            <i class="fas fa-star mr-2"></i>My Evaluations
                        </a>
                    </div>
                </div>
            </div>

            <!-- Thank You Card -->
            <div class="card shadow mb-4 bg-light">
                <div class="card-body text-center py-4">
                    <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                    <h5>Thank You!</h5>
                    <p class="text-muted small mb-0">Thank you for being part of our team. We wish you the best in your future endeavors!</p>
                </div>
            </div>
        </div>
    </div>

    @endif
</div>
@endsection

@section('footjs')
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
    }

    .bg-gradient-success {
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
    }

    .bg-gradient-warning {
        background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
    }
    
    .hover-card {
        transition: all 0.3s ease;
    }
    
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.15)!important;
    }
    
    .stat-card {
        transition: all 0.3s ease;
        border-left: 4px solid #1cc88a;
    }
    
    .stat-card:hover {
        transform: scale(1.05);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    
    .progress-circle {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 3px solid rgba(255,255,255,0.5);
    }
    
    .badge-lg {
        font-size: 1.2rem;
        padding: 0.5rem 1rem;
    }
    
    .task-card, .logbook-card {
        transition: all 0.2s ease;
        border-left: 3px solid transparent;
    }
    
    .task-card:hover, .logbook-card:hover {
        background-color: #f8f9fc;
        border-left-color: #1cc88a;
        transform: translateX(5px);
    }
    
    .info-card {
        border-radius: 10px;
        overflow: hidden;
    }
    
    .info-card .card-body {
        padding: 1.5rem;
    }
    
    .quick-action-btn {
        transition: all 0.3s ease;
    }
    
    .quick-action-btn:hover {
        transform: translateX(5px);
    }
    
    .card-footer a:hover {
        text-decoration: none;
        font-weight: bold;
    }

    /* Completed Internship Styles */
    .celebration-icon {
        background: rgba(255,255,255,0.2);
        padding: 15px;
        border-radius: 50%;
    }

    .completion-badge {
        background: rgba(255,255,255,0.15);
        padding: 20px;
        border-radius: 15px;
        border: 2px dashed rgba(255,255,255,0.5);
    }

    .certificate-card {
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .certificate-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important;
    }

    .certificate-icon-lg {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .icon-circle {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .summary-item {
        transition: all 0.2s ease;
        padding: 10px;
        border-radius: 8px;
    }

    .summary-item:hover {
        background: #f8f9fc;
    }

    .border-left-primary {
        border-left: 4px solid #1cc88a !important;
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
</style>

<script>
    document.getElementById('btnCheckIn')?.addEventListener('click', function() {
        fetch('{{ route("internship.intern.can-check-in") }}')
            .then(response => response.json())
            .then(data => {
                if (data.can_check_in) {
                    window.location.href = '{{ route("internship.intern.attendances.index") }}';
                } else {
                    alert(data.message);
                }
            });
    });
</script>
@endsection
