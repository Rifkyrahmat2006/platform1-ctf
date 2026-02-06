@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.intern.home')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-tasks me-2"></i>My Tasks</h1>
    </div>

    @if($placement)
    <!-- Task Statistics -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Tasks</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $tasks->total() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tasks fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">In Progress</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $tasks->where('status', 'in-progress')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-spinner fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Submitted</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $tasks->where('status', 'submitted')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-paper-plane fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Completed</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $tasks->where('status', 'completed')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Task List</h6>
        </div>
        <div class="card-body">
            @forelse($tasks as $task)
            <div class="card mb-3 border-left-{{ $task->status == 'completed' ? 'success' : ($task->isOverdue() ? 'danger' : ($task->status == 'submitted' ? 'warning' : 'primary')) }}">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="mb-0">{{ $task->title }}</h5>
                                @if($task->priority == 'critical')
                                <span class="badge badge-danger">Critical</span>
                                @elseif($task->priority == 'high')
                                <span class="badge badge-warning">High</span>
                                @elseif($task->priority == 'medium')
                                <span class="badge badge-info">Medium</span>
                                @else
                                <span class="badge badge-secondary">Low</span>
                                @endif
                            </div>
                            <p class="text-muted mb-2">{{ Str::limit($task->description, 150) }}</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <i class="fas fa-user"></i> <strong>Assigned By:</strong> {{ $task->assigner->name ?? '-' }}
                                    </small>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar"></i> <strong>Assigned:</strong> {{ $task->assigned_date->format('d M Y') }}
                                    </small>
                                </div>
                            </div>
                            <div class="row mt-1">
                                <div class="col-md-6">
                                    <small class="{{ $task->isOverdue() ? 'text-danger' : 'text-muted' }}">
                                        <i class="fas fa-clock"></i> <strong>Due:</strong> {{ $task->due_date->format('d M Y') }}
                                        @if($task->isOverdue())
                                        <span class="badge badge-danger ml-1">Overdue</span>
                                        @endif
                                    </small>
                                </div>
                                @if($task->score)
                                <div class="col-md-6">
                                    <small class="text-success">
                                        <i class="fas fa-star"></i> <strong>Score:</strong> {{ $task->score }}/100
                                    </small>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4 text-end d-flex flex-column justify-content-between">
                            <div class="mb-2">
                                @if($task->status == 'assigned')
                                <span class="badge badge-secondary badge-lg">Assigned</span>
                                @elseif($task->status == 'in-progress')
                                <span class="badge badge-info badge-lg">In Progress</span>
                                @elseif($task->status == 'submitted')
                                <span class="badge badge-warning badge-lg">Submitted</span>
                                @elseif($task->status == 'completed')
                                <span class="badge badge-success badge-lg">Completed</span>
                                @elseif($task->status == 'revision')
                                <span class="badge badge-danger badge-lg">Revision Needed</span>
                                @else
                                <span class="badge badge-dark badge-lg">{{ ucfirst($task->status) }}</span>
                                @endif
                            </div>
                            <div>
                                <a href="{{ route('internship.intern.tasks.show', $task) }}" class="btn btn-primary btn-sm btn-block">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <p class="text-muted">No tasks assigned yet</p>
            </div>
            @endforelse
            
            <div class="mt-3">{{ $tasks->links() }}</div>
        </div>
    </div>
    @else
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle me-2"></i>
        No active placement found. You need to be accepted as an intern to view tasks.
    </div>
    @endif
</div>
@endsection
