@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-tasks me-2"></i>Task Management
        </h1>
        @can('internship.tasks.create')
        <a href="{{ route('internship.admin.tasks.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Create New Task
        </a>
        @endcan
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Assigned Tasks
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $tasks->where('status', 'assigned')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                In Progress
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $tasks->where('status', 'in-progress')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-spinner fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Awaiting Review
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $tasks->where('status', 'submitted')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Completed
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $tasks->where('status', 'completed')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-double fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-filter me-1"></i>Filter Tasks
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('internship.admin.tasks.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Intern / Placement</label>
                    <select name="placement_id" class="form-control">
                        <option value="">All Interns</option>
                        @foreach($placements as $placement)
                        <option value="{{ $placement->id }}" {{ request('placement_id') == $placement->id ? 'selected' : '' }}>
                            {{ $placement->intern->name }} - {{ $placement->position->title ?? 'N/A' }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-control">
                        <option value="">All Priorities</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                        <option value="critical" {{ request('priority') == 'critical' ? 'selected' : '' }}>Critical</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                        <option value="in-progress" {{ request('status') == 'in-progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                        <option value="revision" {{ request('status') == 'revision' ? 'selected' : '' }}>Revision</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                        @if(request()->hasAny(['placement_id', 'priority', 'status']))
                        <a href="{{ route('internship.admin.tasks.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-redo me-1"></i>Reset
                        </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tasks Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list me-1"></i>Tasks List
            </h6>
            <span class="badge badge-secondary">Total: {{ $tasks->total() }} tasks</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="20%">Task Title</th>
                            <th width="15%">Intern</th>
                            <th width="10%">Priority</th>
                            <th width="12%">Due Date</th>
                            <th width="10%">Status</th>
                            <th width="8%">Score</th>
                            <th width="10%">Assigned By</th>
                            <th width="10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $index => $task)
                        <tr class="{{ $task->isOverdue() && in_array($task->status, ['assigned', 'in-progress', 'revision']) ? 'table-danger' : '' }}">
                            <td>{{ $tasks->firstItem() + $index }}</td>
                            <td>
                                <strong>{{ $task->title }}</strong>
                                @if($task->isOverdue() && in_array($task->status, ['assigned', 'in-progress', 'revision']))
                                <br><small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Overdue</small>
                                @endif
                            </td>
                            <td>
                                <div>{{ $task->intern->name }}</div>
                                <small class="text-muted">{{ $task->placement->position->title ?? 'N/A' }}</small>
                            </td>
                            <td>
                                @if($task->priority == 'critical')
                                <span class="badge badge-danger"><i class="fas fa-exclamation-circle"></i> Critical</span>
                                @elseif($task->priority == 'high')
                                <span class="badge badge-warning"><i class="fas fa-arrow-up"></i> High</span>
                                @elseif($task->priority == 'medium')
                                <span class="badge badge-info"><i class="fas fa-minus"></i> Medium</span>
                                @else
                                <span class="badge badge-secondary"><i class="fas fa-arrow-down"></i> Low</span>
                                @endif
                            </td>
                            <td>
                                <div>{{ $task->due_date->format('d M Y') }}</div>
                                @if($task->isOverdue() && in_array($task->status, ['assigned', 'in-progress', 'revision']))
                                <small class="text-danger">
                                    {{ $task->due_date->diffForHumans() }}
                                </small>
                                @else
                                <small class="text-muted">
                                    {{ $task->due_date->diffForHumans() }}
                                </small>
                                @endif
                            </td>
                            <td>
                                @if($task->status == 'assigned')
                                <span class="badge badge-secondary">Assigned</span>
                                @elseif($task->status == 'in-progress')
                                <span class="badge badge-info">In Progress</span>
                                @elseif($task->status == 'submitted')
                                <span class="badge badge-warning">Submitted</span>
                                @elseif($task->status == 'completed')
                                <span class="badge badge-success">Completed</span>
                                @elseif($task->status == 'revision')
                                <span class="badge badge-danger">Revision</span>
                                @elseif($task->status == 'cancelled')
                                <span class="badge badge-dark">Cancelled</span>
                                @else
                                <span class="badge badge-secondary">{{ ucfirst($task->status) }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($task->score)
                                <span class="badge {{ $task->score >= 80 ? 'badge-success' : ($task->score >= 60 ? 'badge-info' : 'badge-warning') }}">
                                    {{ number_format($task->score, 1) }}
                                </span>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div>{{ $task->assigner->name ?? '-' }}</div>
                                <small class="text-muted">{{ $task->assigned_date->format('d M Y') }}</small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('internship.admin.tasks.show', $task) }}" class="btn btn-info btn-sm" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @can('internship.tasks.update')
                                    @if(in_array($task->status, ['assigned', 'in-progress', 'revision']))
                                    <a href="{{ route('internship.admin.tasks.edit', $task) }}" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @endif
                                    @endcan
                                    @can('internship.tasks.delete')
                                    <form action="{{ route('internship.admin.tasks.destroy', $task) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="fas fa-tasks fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted mb-0">No tasks found</p>
                                @if(request()->hasAny(['placement_id', 'priority', 'status']))
                                <small class="text-muted">Try adjusting your filters</small>
                                @else
                                <small class="text-muted">Create your first task to get started</small>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($tasks->hasPages())
            <div class="mt-3 d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Showing {{ $tasks->firstItem() }} to {{ $tasks->lastItem() }} of {{ $tasks->total() }} tasks
                </div>
                <div>
                    {{ $tasks->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Quick Stats by Priority -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-pie me-1"></i>Tasks by Priority
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span><span class="badge badge-danger">Critical</span></span>
                        <strong>{{ $tasks->where('priority', 'critical')->count() }} tasks</strong>
                    </div>
                    <div class="progress mb-3" style="height: 20px;">
                        <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $tasks->count() > 0 ? ($tasks->where('priority', 'critical')->count() / $tasks->count() * 100) : 0 }}%">
                            {{ $tasks->count() > 0 ? number_format($tasks->where('priority', 'critical')->count() / $tasks->count() * 100, 1) : 0 }}%
                        </div>
                    </div>

                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span><span class="badge badge-warning">High</span></span>
                        <strong>{{ $tasks->where('priority', 'high')->count() }} tasks</strong>
                    </div>
                    <div class="progress mb-3" style="height: 20px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $tasks->count() > 0 ? ($tasks->where('priority', 'high')->count() / $tasks->count() * 100) : 0 }}%">
                            {{ $tasks->count() > 0 ? number_format($tasks->where('priority', 'high')->count() / $tasks->count() * 100, 1) : 0 }}%
                        </div>
                    </div>

                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span><span class="badge badge-info">Medium</span></span>
                        <strong>{{ $tasks->where('priority', 'medium')->count() }} tasks</strong>
                    </div>
                    <div class="progress mb-3" style="height: 20px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ $tasks->count() > 0 ? ($tasks->where('priority', 'medium')->count() / $tasks->count() * 100) : 0 }}%">
                            {{ $tasks->count() > 0 ? number_format($tasks->where('priority', 'medium')->count() / $tasks->count() * 100, 1) : 0 }}%
                        </div>
                    </div>

                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span><span class="badge badge-secondary">Low</span></span>
                        <strong>{{ $tasks->where('priority', 'low')->count() }} tasks</strong>
                    </div>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar bg-secondary" role="progressbar" style="width: {{ $tasks->count() > 0 ? ($tasks->where('priority', 'low')->count() / $tasks->count() * 100) : 0 }}%">
                            {{ $tasks->count() > 0 ? number_format($tasks->where('priority', 'low')->count() / $tasks->count() * 100, 1) : 0 }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-exclamation-triangle me-1"></i>Important Alerts
                    </h6>
                </div>
                <div class="card-body">
                    @php
                        $overdueTasks = $tasks->filter(function($task) {
                            return $task->isOverdue() && in_array($task->status, ['assigned', 'in-progress', 'revision']);
                        });
                        $submittedTasks = $tasks->where('status', 'submitted');
                        $revisionTasks = $tasks->where('status', 'revision');
                    @endphp

                    @if($overdueTasks->count() > 0)
                    <div class="alert alert-danger mb-3">
                        <h6 class="alert-heading mb-2">
                            <i class="fas fa-exclamation-circle"></i> Overdue Tasks
                        </h6>
                        <p class="mb-0">
                            <strong>{{ $overdueTasks->count() }}</strong> task(s) are overdue and need immediate attention.
                        </p>
                    </div>
                    @endif

                    @if($submittedTasks->count() > 0)
                    <div class="alert alert-warning mb-3">
                        <h6 class="alert-heading mb-2">
                            <i class="fas fa-clock"></i> Pending Review
                        </h6>
                        <p class="mb-0">
                            <strong>{{ $submittedTasks->count() }}</strong> task(s) are waiting for your review.
                        </p>
                    </div>
                    @endif

                    @if($revisionTasks->count() > 0)
                    <div class="alert alert-info mb-3">
                        <h6 class="alert-heading mb-2">
                            <i class="fas fa-redo"></i> Revision Requested
                        </h6>
                        <p class="mb-0">
                            <strong>{{ $revisionTasks->count() }}</strong> task(s) need revision from interns.
                        </p>
                    </div>
                    @endif

                    @if($overdueTasks->count() == 0 && $submittedTasks->count() == 0 && $revisionTasks->count() == 0)
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <p class="text-muted mb-0">All tasks are on track!</p>
                        <small class="text-muted">No urgent actions required at the moment.</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        alert('{{ session('success') }}');
    });
</script>
@endif
@endsection
