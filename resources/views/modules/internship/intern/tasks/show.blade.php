@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.intern.home')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-tasks me-2"></i>{{ $task->title }}</h1>
        <a href="{{ route('internship.intern.tasks.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Back to Tasks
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
                            <strong>Assigned By:</strong>
                            <p class="text-muted">{{ $task->assigner->name ?? '-' }}</p>
                        </div>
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
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Assigned Date:</strong>
                            <p class="text-muted">{{ $task->assigned_date->format('d M Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Due Date:</strong>
                            <p class="{{ $task->isOverdue() ? 'text-danger' : 'text-muted' }}">
                                {{ $task->due_date->format('d M Y') }}
                                @if($task->isOverdue() && !in_array($task->status, ['completed', 'submitted']))
                                <span class="badge badge-danger">Overdue</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <strong>Description:</strong>
                        <div class="card bg-light">
                            <div class="card-body">
                                {!! nl2br(e($task->description)) !!}
                            </div>
                        </div>
                    </div>

                    @if($task->submission_date)
                    <hr>
                    <h5 class="mb-3"><i class="fas fa-paper-plane text-primary"></i> My Submission</h5>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <strong>Submitted At:</strong>
                            <p class="text-muted">{{ $task->submission_date->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <strong>Submission Notes:</strong>
                        <div class="card bg-light">
                            <div class="card-body">
                                {!! nl2br(e($task->submission_notes ?? '-')) !!}
                            </div>
                        </div>
                    </div>
                    @if($task->submission_file)
                    <div class="mb-3">
                        <strong>Attached File:</strong>
                        <div class="mt-2">
                            <a href="{{ asset('storage/' . $task->submission_file) }}" target="_blank" class="btn btn-outline-primary">
                                <i class="fas fa-download me-1"></i>Download Submission File
                            </a>
                        </div>
                    </div>
                    @endif
                    @endif

                    @if($task->feedback)
                    <hr>
                    <h5 class="mb-3"><i class="fas fa-comment-dots text-info"></i> Feedback from Reviewer</h5>
                    <div class="alert alert-info">
                        <strong>{{ $task->reviewer->name ?? 'Reviewer' }}</strong>
                        <small class="text-muted d-block">{{ $task->reviewed_at ? $task->reviewed_at->format('d M Y H:i') : '' }}</small>
                        <hr>
                        {!! nl2br(e($task->feedback)) !!}
                    </div>
                    @endif

                    @if($task->score)
                    <div class="alert alert-success">
                        <h4 class="alert-heading"><i class="fas fa-star"></i> Your Score</h4>
                        <hr>
                        <h2 class="mb-0">{{ $task->score }} <small class="text-muted">/ 100</small></h2>
                    </div>
                    @endif

                    @if(in_array($task->status, ['assigned', 'in-progress', 'revision']))
                    <hr id="submit">
                    <h5 class="mb-3">
                        <i class="fas fa-upload text-success"></i> 
                        {{ $task->status == 'revision' ? 'Resubmit Your Work' : 'Submit Your Work' }}
                    </h5>
                    @if($task->status == 'revision')
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle"></i> Your submission needs revision. Please review the feedback above and resubmit your work.
                    </div>
                    @endif
                    <form action="{{ route('internship.intern.tasks.submit', $task) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Submission Notes <span class="text-danger">*</span></label>
                            <textarea name="submission_notes" class="form-control @error('submission_notes') is-invalid @enderror" rows="5" required placeholder="Describe what you have done, challenges faced, and any notes for the reviewer...">{{ old('submission_notes') }}</textarea>
                            @error('submission_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Be detailed about your work, approach, and any decisions you made.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Attach File (optional)</label>
                            <input type="file" name="submission_file" class="form-control @error('submission_file') is-invalid @enderror">
                            @error('submission_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Supported: PDF, DOC, DOCX, ZIP, JPG, JPEG, PNG | Max: 5MB</small>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-paper-plane me-1"></i>{{ $task->status == 'revision' ? 'Resubmit Task' : 'Submit Task' }}
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Status & Progress</h6>
                </div>
                <div class="card-body text-center">
                    <h6 class="mb-3">Current Status</h6>
                    @if($task->status == 'assigned')
                    <span class="badge badge-secondary badge-lg p-3">Assigned</span>
                    <p class="text-muted mt-3 small">Task has been assigned to you. Start working on it!</p>
                    @elseif($task->status == 'in-progress')
                    <span class="badge badge-info badge-lg p-3">In Progress</span>
                    <p class="text-muted mt-3 small">You are currently working on this task.</p>
                    @elseif($task->status == 'submitted')
                    <span class="badge badge-warning badge-lg p-3">Awaiting Review</span>
                    <p class="text-muted mt-3 small">Your submission is being reviewed.</p>
                    @elseif($task->status == 'completed')
                    <span class="badge badge-success badge-lg p-3">Completed</span>
                    <p class="text-muted mt-3 small">Task has been reviewed and completed!</p>
                    @elseif($task->status == 'revision')
                    <span class="badge badge-danger badge-lg p-3">Revision Needed</span>
                    <p class="text-muted mt-3 small">Please review feedback and resubmit.</p>
                    @else
                    <span class="badge badge-dark badge-lg p-3">{{ ucfirst($task->status) }}</span>
                    @endif

                    @if($task->isOverdue() && !in_array($task->status, ['completed', 'submitted']))
                    <hr>
                    <div class="alert alert-danger mb-0">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Overdue!</strong>
                        <p class="mb-0 small">This task is past its due date.</p>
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

            <!-- Task Timeline -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Timeline</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <i class="fas fa-check-circle text-success"></i>
                            <div class="timeline-content">
                                <small class="text-muted">Assigned</small>
                                <p class="mb-0">{{ $task->assigned_date->format('d M Y') }}</p>
                            </div>
                        </div>
                        @if($task->submission_date)
                        <div class="timeline-item">
                            <i class="fas fa-check-circle text-success"></i>
                            <div class="timeline-content">
                                <small class="text-muted">Submitted</small>
                                <p class="mb-0">{{ $task->submission_date->format('d M Y') }}</p>
                            </div>
                        </div>
                        @endif
                        @if($task->reviewed_at)
                        <div class="timeline-item">
                            <i class="fas fa-check-circle text-success"></i>
                            <div class="timeline-content">
                                <small class="text-muted">Reviewed</small>
                                <p class="mb-0">{{ $task->reviewed_at->format('d M Y') }}</p>
                            </div>
                        </div>
                        @endif
                        <div class="timeline-item {{ $task->isOverdue() && !in_array($task->status, ['completed']) ? 'text-danger' : '' }}">
                            <i class="fas fa-{{ in_array($task->status, ['completed']) ? 'check-circle text-success' : 'clock text-warning' }}"></i>
                            <div class="timeline-content">
                                <small class="text-muted">Due Date</small>
                                <p class="mb-0">{{ $task->due_date->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}
.timeline-item {
    position: relative;
    padding-bottom: 20px;
}
.timeline-item:last-child {
    padding-bottom: 0;
}
.timeline-item i {
    position: absolute;
    left: -30px;
    top: 0;
}
.timeline-item:not(:last-child):before {
    content: '';
    position: absolute;
    left: -23px;
    top: 20px;
    height: calc(100% - 10px);
    width: 2px;
    background: #e3e6f0;
}
.timeline-content small {
    display: block;
    font-weight: 600;
}
</style>
@endsection
