@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <a href="{{ route('internship.admin.evaluations.index') }}" class="btn btn-link text-decoration-none p-0 mb-2">
                <i class="fas fa-arrow-left me-1"></i>Back to Evaluations
            </a>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-chart-line me-2"></i>{{ $placement->intern->name }}'s Evaluations
            </h1>
            <p class="text-muted mb-0">
                <i class="fas fa-sitemap me-1"></i>{{ $placement->application->position->department->name ?? 'N/A' }} • 
                {{ $placement->start_date->format('M d, Y') }} - {{ $placement->end_date->format('M d, Y') }}
            </p>
        </div>
        <a href="{{ route('internship.admin.evaluations.create') }}?placement_id={{ $placement->id }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Add Evaluation
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Evaluations</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $evaluations->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Average Score</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $evaluations->avg('total_score') ? number_format($evaluations->avg('total_score'), 1) : 'N/A' }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Latest Grade</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $evaluations->sortByDesc('created_at')->first()->grade ?? 'N/A' }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-award fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Status</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ ucfirst($placement->status) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-info-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Evaluations List -->
    <div class="row">
        @forelse($evaluations as $evaluation)
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="m-0 font-weight-bold">
                            <i class="fas fa-star me-1"></i>{{ ucfirst($evaluation->evaluation_type) }} Evaluation
                        </h6>
                        <small>{{ $evaluation->evaluation_period_start->format('M d') }} - {{ $evaluation->evaluation_period_end->format('M d, Y') }}</small>
                    </div>
                    <div class="text-right">
                        @if($evaluation->grade)
                        <div class="badge badge-light badge-lg" style="font-size: 1.2rem;">
                            Grade: {{ $evaluation->grade }}
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <!-- Score Breakdown -->
                    <div class="row mb-3">
                        @if($evaluation->technical_skills_score)
                        <div class="col-6 mb-2">
                            <small class="text-muted d-block">Technical Skills</small>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $evaluation->technical_skills_score }}%">
                                    {{ number_format($evaluation->technical_skills_score, 0) }}
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($evaluation->soft_skills_score)
                        <div class="col-6 mb-2">
                            <small class="text-muted d-block">Soft Skills</small>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $evaluation->soft_skills_score }}%">
                                    {{ number_format($evaluation->soft_skills_score, 0) }}
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($evaluation->communication_score)
                        <div class="col-6 mb-2">
                            <small class="text-muted d-block">Communication</small>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-info" role="progressbar" style="width: {{ $evaluation->communication_score }}%">
                                    {{ number_format($evaluation->communication_score, 0) }}
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($evaluation->teamwork_score)
                        <div class="col-6 mb-2">
                            <small class="text-muted d-block">Teamwork</small>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $evaluation->teamwork_score }}%">
                                    {{ number_format($evaluation->teamwork_score, 0) }}
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Total Score -->
                    @if($evaluation->total_score)
                    <div class="mb-3 text-center bg-light p-3 rounded">
                        <small class="text-muted d-block">Total Score</small>
                        <h2 class="mb-0 {{ $evaluation->total_score >= 75 ? 'text-success' : ($evaluation->total_score >= 50 ? 'text-warning' : 'text-danger') }}">
                            {{ number_format($evaluation->total_score, 1) }}<small class="text-muted">/100</small>
                        </h2>
                    </div>
                    @endif

                    <!-- Comments Preview -->
                    @if($evaluation->strengths || $evaluation->weaknesses)
                    <div class="mb-3">
                        @if($evaluation->strengths)
                        <div class="mb-2">
                            <small class="text-success font-weight-bold"><i class="fas fa-plus-circle me-1"></i>Strengths:</small>
                            <p class="small mb-0 text-muted">{{ Str::limit($evaluation->strengths, 100) }}</p>
                        </div>
                        @endif
                        @if($evaluation->weaknesses)
                        <div>
                            <small class="text-danger font-weight-bold"><i class="fas fa-minus-circle me-1"></i>Areas to Improve:</small>
                            <p class="small mb-0 text-muted">{{ Str::limit($evaluation->weaknesses, 100) }}</p>
                        </div>
                        @endif
                    </div>
                    @endif

                    <!-- Meta Information -->
                    <div class="border-top pt-3">
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted d-block">Evaluated by</small>
                                <strong class="small">{{ $evaluation->evaluator->name }}</strong>
                            </div>
                            <div class="col-6 text-right">
                                <small class="text-muted d-block">Status</small>
                                @if($evaluation->status == 'draft')
                                <span class="badge badge-secondary">Draft</span>
                                @elseif($evaluation->status == 'submitted')
                                <span class="badge badge-warning">Submitted</span>
                                @elseif($evaluation->status == 'approved')
                                <span class="badge badge-success">Approved</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-3 pt-3 border-top">
                        <div class="btn-group btn-block" role="group">
                            <a href="{{ route('internship.admin.evaluations.show', $evaluation) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye me-1"></i>View Details
                            </a>
                            <a href="{{ route('internship.admin.evaluations.edit', $evaluation) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            @if($evaluation->status == 'draft')
                            <form action="{{ route('internship.admin.evaluations.submit', $evaluation) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Submit this evaluation?')">
                                    <i class="fas fa-paper-plane me-1"></i>Submit
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-footer text-muted small">
                    <i class="fas fa-clock me-1"></i>Created {{ $evaluation->created_at->diffForHumans() }}
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No Evaluations Yet</h5>
                    <p class="text-muted">Start by creating an evaluation for this placement</p>
                    <a href="{{ route('internship.admin.evaluations.create') }}?placement_id={{ $placement->id }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Create First Evaluation
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
}
.card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
}
.progress-bar {
    font-size: 0.75rem;
    font-weight: bold;
}
.border-left-primary {
    border-left: 4px solid #4e73df !important;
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
@endsection
