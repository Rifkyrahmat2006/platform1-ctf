@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.intern.home')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-chart-line mr-2"></i>My Evaluations</h1>
    </div>

    @if($placement)
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Evaluations</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $evaluations->total() }}</div>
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
                                {{ $evaluations->avg('total_score') ? number_format($evaluations->avg('total_score'), 1) : '-' }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-star fa-2x text-gray-300"></i>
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
                                {{ $evaluations->first()->grade ?? '-' }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-trophy fa-2x text-gray-300"></i>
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
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Evaluations List -->
    @forelse($evaluations as $evaluation)
    <div class="card shadow mb-4 hover-card">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <div>
                <h6 class="m-0 font-weight-bold text-success">
                    <i class="fas fa-clipboard-check mr-2"></i>{{ ucfirst($evaluation->evaluation_type) }} Evaluation
                </h6>
                <small class="text-muted">
                    <i class="fas fa-calendar mr-1"></i>{{ $evaluation->evaluation_period_start->format('d M Y') }} - {{ $evaluation->evaluation_period_end->format('d M Y') }}
                </small>
            </div>
            <div class="text-end">
                @php
                    $scoreClass = $evaluation->total_score >= 75 ? 'success' : ($evaluation->total_score >= 50 ? 'warning' : 'danger');
                @endphp
                <div class="h3 mb-0 font-weight-bold text-{{ $scoreClass }}">
                    {{ number_format($evaluation->total_score ?? 0, 1) }}
                </div>
                <span class="badge badge-{{ $scoreClass }}">Grade {{ $evaluation->grade }}</span>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3 col-6 mb-3">
                    <small class="text-muted d-block mb-1"><i class="fas fa-code mr-1"></i>Technical Skills</small>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ $evaluation->technical_skills_score ?? 0 }}%" aria-valuenow="{{ $evaluation->technical_skills_score ?? 0 }}" aria-valuemin="0" aria-valuemax="100">
                            {{ number_format($evaluation->technical_skills_score ?? 0, 0) }}
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <small class="text-muted d-block mb-1"><i class="fas fa-handshake mr-1"></i>Soft Skills</small>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $evaluation->soft_skills_score ?? 0 }}%" aria-valuenow="{{ $evaluation->soft_skills_score ?? 0 }}" aria-valuemin="0" aria-valuemax="100">
                            {{ number_format($evaluation->soft_skills_score ?? 0, 0) }}
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <small class="text-muted d-block mb-1"><i class="fas fa-comments mr-1"></i>Communication</small>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $evaluation->communication_score ?? 0 }}%" aria-valuenow="{{ $evaluation->communication_score ?? 0 }}" aria-valuemin="0" aria-valuemax="100">
                            {{ number_format($evaluation->communication_score ?? 0, 0) }}
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <small class="text-muted d-block mb-1"><i class="fas fa-clock mr-1"></i>Attendance</small>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $evaluation->attendance_score ?? 0 }}%" aria-valuenow="{{ $evaluation->attendance_score ?? 0 }}" aria-valuemin="0" aria-valuemax="100">
                            {{ number_format($evaluation->attendance_score ?? 0, 0) }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted"><i class="fas fa-user mr-1"></i>Evaluated by: <strong>{{ $evaluation->evaluator->name ?? 'N/A' }}</strong></small>
                </div>
                <a href="{{ route('internship.intern.evaluations.show', $evaluation) }}" class="btn btn-success btn-sm">
                    <i class="fas fa-eye mr-1"></i>View Details
                </a>
            </div>
        </div>
        <div class="card-footer bg-light text-muted small">
            <i class="fas fa-clock mr-1"></i>Evaluated {{ $evaluation->created_at->diffForHumans() }}
        </div>
    </div>
    @empty
    <div class="card shadow">
        <div class="card-body text-center py-5">
            <i class="fas fa-clipboard-list fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">No Evaluations Yet</h5>
            <p class="text-muted">Your evaluations will appear here once your supervisor submits them.</p>
        </div>
    </div>
    @endforelse

    <!-- Pagination -->
    @if($evaluations->hasPages())
    <div class="d-flex justify-content-center">
        {{ $evaluations->links() }}
    </div>
    @endif

    @else
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle mr-2"></i>
        No active placement found. You need to be accepted as an intern to view evaluations.
    </div>
    @endif
</div>

<style>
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
.hover-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.hover-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}
</style>
@endsection
