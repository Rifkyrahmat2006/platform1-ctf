@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-tasks me-2"></i>{{ $task->title }}</h1>
        <a href="{{ route('internship.admin.tasks.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Task Details</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Assigned To:</strong>
                            <p class="text-muted">{{ $task->intern->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Assigned By:</strong>
                            <p class="text-muted">{{ $task->assigner->name ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Priority:</strong>
                            <p>
                                @if($task->priority == 'critical')
                                <span class="badge badge-danger">Critical</span>
                                @elseif($task->priority == 'high')
                                <span class="badge badge-warning">High</span>
                                @elseif($task->priority == 'medium')
                                <span class="badge badge-info">Medium</span>
                                @else
                                <span class="badge badge-secondary">Low</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <strong>Due Date:</strong>
                            <p class="text-muted">
                                {{ $task->due_date->format('d M Y') }}
                                @if($task->isOverdue())
                                <span class="badge badge-danger">Overdue</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Assigned Date:</strong>
                            <p class="text-muted">{{ $task->assigned_date->format('d M Y') }}</p>
                        </div>
                        @if($task->submission_date)
                        <div class="col-md-6">
                            <strong>Submission Date:</strong>
                            <p class="text-muted">{{ $task->submission_date->format('d M Y H:i') }}</p>
                        </div>
                        @endif
                    </div>

                    <hr>

                    <div class="mb-3">
                        <strong>Description:</strong>
                        <div class="card bg-light">
                            <div class="card-body">
                                {{ $task->description }}
                            </div>
                        </div>
                    </div>

                    @if($task->submission_notes)
                    <div class="mb-3">
                        <strong>Submission Notes:</strong>
                        <div class="card bg-light">
                            <div class="card-body">
                                {{ $task->submission_notes }}
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($task->submission_file)
                    <div class="mb-3">
                        <strong>Submission File:</strong>
                        <div class="mt-2">
                            <a href="{{ asset('storage/' . $task->submission_file) }}" target="_blank" class="btn btn-outline-primary">
                                <i class="fas fa-download me-1"></i>Download Submission
                            </a>
                        </div>
                    </div>
                    @endif

                    @if($task->feedback)
                    <div class="mb-3">
                        <strong>Feedback:</strong>
                        <div class="card bg-light">
                            <div class="card-body">
                                {{ $task->feedback }}
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($task->status == 'submitted')
                    <hr>
                    <h5 class="mb-3">Review Task</h5>
                    <form action="{{ route('internship.admin.tasks.review', $task) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Score (0-100)</label>
                            <input type="number" name="score" class="form-control" min="0" max="100" step="0.01" placeholder="Enter score">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Feedback</label>
                            <textarea name="feedback" class="form-control" rows="3" placeholder="Provide feedback to the intern..."></textarea>
                        </div>
                        <div class="btn-group" role="group">
                            <button type="submit" name="status" value="completed" class="btn btn-success">
                                <i class="fas fa-check me-1"></i>Approve & Complete
                            </button>
                            <button type="submit" name="status" value="revision" class="btn btn-warning">
                                <i class="fas fa-redo me-1"></i>Request Revision
                            </button>
                        </div>
                    </form>
                    @endif
                </div>
            </div>

            <!-- Related Tasks -->
            @if($relatedTasks->count() > 0)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Other Tasks from {{ $task->intern->name }}</h6>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach($relatedTasks as $relatedTask)
                        <a href="{{ route('internship.admin.tasks.show', $relatedTask) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $relatedTask->title }}</h6>
                                @if($relatedTask->priority == 'critical')
                                <span class="badge badge-danger">Critical</span>
                                @elseif($relatedTask->priority == 'high')
                                <span class="badge badge-warning">High</span>
                                @elseif($relatedTask->priority == 'medium')
                                <span class="badge badge-info">Medium</span>
                                @else
                                <span class="badge badge-secondary">Low</span>
                                @endif
                            </div>
                            <div class="d-flex w-100 justify-content-between">
                                <small class="text-muted">
                                    <i class="fas fa-calendar"></i> {{ $relatedTask->due_date->format('d M Y') }}
                                    @if($relatedTask->isOverdue())
                                    <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> Overdue</span>
                                    @endif
                                </small>
                                @if($relatedTask->status == 'assigned')
                                <span class="badge badge-secondary">Assigned</span>
                                @elseif($relatedTask->status == 'in-progress')
                                <span class="badge badge-info">In Progress</span>
                                @elseif($relatedTask->status == 'submitted')
                                <span class="badge badge-warning">Submitted</span>
                                @elseif($relatedTask->status == 'completed')
                                <span class="badge badge-success">Completed</span>
                                @elseif($relatedTask->status == 'revision')
                                <span class="badge badge-danger">Revision</span>
                                @endif
                            </div>
                        </a>
                        @endforeach
                    </div>
                    <div class="mt-3 text-center">
                        <a href="{{ route('internship.admin.tasks.index', ['placement_id' => $task->placement_id]) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-list me-1"></i>View All Tasks for This Intern
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Status</h6>
                </div>
                <div class="card-body text-center">
                    <h6 class="mb-3">Current Status</h6>
                    @if($task->status == 'assigned')
                    <span class="badge badge-secondary badge-lg">Assigned</span>
                    @elseif($task->status == 'in-progress')
                    <span class="badge badge-info badge-lg">In Progress</span>
                    @elseif($task->status == 'submitted')
                    <span class="badge badge-warning badge-lg">Awaiting Review</span>
                    @elseif($task->status == 'completed')
                    <span class="badge badge-success badge-lg">Completed</span>
                    @elseif($task->status == 'revision')
                    <span class="badge badge-danger badge-lg">Revision Requested</span>
                    @else
                    <span class="badge badge-dark badge-lg">{{ ucfirst($task->status) }}</span>
                    @endif

                    @if($task->score)
                    <hr>
                    <div class="mt-3">
                        <small class="text-muted">Score</small>
                        <h2 class="text-primary">{{ $task->score }}</h2>
                        <small class="text-muted">out of 100</small>
                    </div>
                    @endif

                    @if($task->reviewed_by)
                    <hr>
                    <div class="mt-3">
                        <small class="text-muted">Reviewed By</small>
                        <p class="mb-0">{{ $task->reviewer->name }}</p>
                        <small class="text-muted">{{ $task->reviewed_at->format('d M Y H:i') }}</small>
                    </div>
                    @endif

                    @if($task->completed_at)
                    <hr>
                    <div class="mt-3">
                        <small class="text-muted">Completed At</small>
                        <p class="mb-0">{{ $task->completed_at->format('d M Y H:i') }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
