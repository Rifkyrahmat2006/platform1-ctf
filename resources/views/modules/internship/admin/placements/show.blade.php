@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user me-2"></i>Placement Details
        </h1>
        <div>
            <a href="{{ route('internship.admin.placements.edit', $placement) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
            <a href="{{ route('internship.admin.placements.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Back
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Placement Information</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Intern:</strong>
                            <p>{{ $placement->intern->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Position:</strong>
                            <p>{{ $placement->position->title }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Department:</strong>
                            <p>{{ $placement->department->name ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Supervisor:</strong>
                            <p>{{ $placement->supervisor->name ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Start Date:</strong>
                            <p>{{ $placement->start_date->format('d M Y') }}</p>
                        </div>
                        <div class="col-md-4">
                            <strong>End Date:</strong>
                            <p>{{ $placement->end_date->format('d M Y') }}</p>
                        </div>
                        <div class="col-md-4">
                            <strong>Duration:</strong>
                            <p>{{ $placement->duration_days }} days</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <strong>Progress:</strong>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar" role="progressbar" style="width: {{ $placement->progress_percentage }}%">
                                {{ $placement->progress_percentage }}%
                            </div>
                        </div>
                    </div>
                    @if($placement->status == 'active')
                    <div class="mt-4">
                        <form action="{{ route('internship.admin.placements.complete', $placement) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success" onclick="return confirm('Mark as completed?')">
                                <i class="fas fa-check me-1"></i>Complete Placement
                            </button>
                        </form>
                        <form action="{{ route('internship.admin.placements.terminate', $placement) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Terminate placement?')">
                                <i class="fas fa-times me-1"></i>Terminate Placement
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistics</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small>Total Tasks</small>
                        <h4>{{ $placement->tasks->count() }}</h4>
                    </div>
                    <div class="mb-3">
                        <small>Completed Tasks</small>
                        <h4>{{ $placement->tasks->where('status', 'completed')->count() }}</h4>
                    </div>
                    <div class="mb-3">
                        <small>Logbook Entries</small>
                        <h4>{{ $placement->logbooks->count() }}</h4>
                    </div>
                    <div>
                        <small>Evaluations</small>
                        <h4>{{ $placement->evaluations->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
