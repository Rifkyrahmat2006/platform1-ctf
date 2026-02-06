@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.intern.home')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <a href="{{ route('internship.intern.evaluations.index') }}" class="btn btn-link text-decoration-none p-0 mb-2">
                <i class="fas fa-arrow-left mr-1"></i>Back to Evaluations
            </a>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-chart-bar mr-2"></i>Evaluation Details
            </h1>
        </div>
        @php
            $scoreClass = $evaluation->total_score >= 75 ? 'success' : ($evaluation->total_score >= 50 ? 'warning' : 'danger');
        @endphp
        <div class="text-end">
            <div class="h2 mb-0 font-weight-bold text-{{ $scoreClass }}">
                {{ number_format($evaluation->total_score ?? 0, 1) }}
            </div>
            <span class="badge badge-{{ $scoreClass }} badge-lg">Grade {{ $evaluation->grade }}</span>
        </div>
    </div>

    <!-- Evaluation Info Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-success text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-info-circle mr-2"></i>{{ ucfirst($evaluation->evaluation_type) }} Evaluation
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <small class="text-muted d-block"><i class="fas fa-user mr-1"></i>Evaluator</small>
                    <strong>{{ $evaluation->evaluator->name ?? 'N/A' }}</strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block"><i class="fas fa-calendar mr-1"></i>Evaluation Period</small>
                    <strong>{{ $evaluation->evaluation_period_start->format('d M Y') }} - {{ $evaluation->evaluation_period_end->format('d M Y') }}</strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block"><i class="fas fa-check-circle mr-1"></i>Status</small>
                    <span class="badge badge-{{ $evaluation->status == 'approved' ? 'success' : ($evaluation->status == 'submitted' ? 'info' : 'secondary') }}">
                        {{ ucfirst($evaluation->status) }}
                    </span>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block"><i class="fas fa-clock mr-1"></i>Created</small>
                    <strong>{{ $evaluation->created_at->format('d M Y H:i') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Scores -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-chart-line mr-2"></i>Performance Scores</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Technical Skills -->
                <div class="col-md-6 mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fas fa-code mr-1 text-info"></i><strong>Technical Skills</strong></span>
                        <span class="font-weight-bold">{{ number_format($evaluation->technical_skills_score ?? 0, 1) }}/100</span>
                    </div>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ $evaluation->technical_skills_score ?? 0 }}%" aria-valuenow="{{ $evaluation->technical_skills_score ?? 0 }}" aria-valuemin="0" aria-valuemax="100">
                            {{ number_format($evaluation->technical_skills_score ?? 0, 0) }}%
                        </div>
                    </div>
                </div>

                <!-- Soft Skills -->
                <div class="col-md-6 mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fas fa-handshake mr-1 text-success"></i><strong>Soft Skills</strong></span>
                        <span class="font-weight-bold">{{ number_format($evaluation->soft_skills_score ?? 0, 1) }}/100</span>
                    </div>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $evaluation->soft_skills_score ?? 0 }}%" aria-valuenow="{{ $evaluation->soft_skills_score ?? 0 }}" aria-valuemin="0" aria-valuemax="100">
                            {{ number_format($evaluation->soft_skills_score ?? 0, 0) }}%
                        </div>
                    </div>
                </div>

                <!-- Work Ethic -->
                <div class="col-md-6 mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fas fa-briefcase mr-1 text-success"></i><strong>Work Ethic</strong></span>
                        <span class="font-weight-bold">{{ number_format($evaluation->work_ethic_score ?? 0, 1) }}/100</span>
                    </div>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $evaluation->work_ethic_score ?? 0 }}%" aria-valuenow="{{ $evaluation->work_ethic_score ?? 0 }}" aria-valuemin="0" aria-valuemax="100">
                            {{ number_format($evaluation->work_ethic_score ?? 0, 0) }}%
                        </div>
                    </div>
                </div>

                <!-- Communication -->
                <div class="col-md-6 mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fas fa-comments mr-1 text-warning"></i><strong>Communication</strong></span>
                        <span class="font-weight-bold">{{ number_format($evaluation->communication_score ?? 0, 1) }}/100</span>
                    </div>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $evaluation->communication_score ?? 0 }}%" aria-valuenow="{{ $evaluation->communication_score ?? 0 }}" aria-valuemin="0" aria-valuemax="100">
                            {{ number_format($evaluation->communication_score ?? 0, 0) }}%
                        </div>
                    </div>
                </div>

                <!-- Teamwork -->
                <div class="col-md-6 mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fas fa-users mr-1 text-info"></i><strong>Teamwork</strong></span>
                        <span class="font-weight-bold">{{ number_format($evaluation->teamwork_score ?? 0, 1) }}/100</span>
                    </div>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ $evaluation->teamwork_score ?? 0 }}%" aria-valuenow="{{ $evaluation->teamwork_score ?? 0 }}" aria-valuemin="0" aria-valuemax="100">
                            {{ number_format($evaluation->teamwork_score ?? 0, 0) }}%
                        </div>
                    </div>
                </div>

                <!-- Initiative -->
                <div class="col-md-6 mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fas fa-lightbulb mr-1 text-success"></i><strong>Initiative</strong></span>
                        <span class="font-weight-bold">{{ number_format($evaluation->initiative_score ?? 0, 1) }}/100</span>
                    </div>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $evaluation->initiative_score ?? 0 }}%" aria-valuenow="{{ $evaluation->initiative_score ?? 0 }}" aria-valuemin="0" aria-valuemax="100">
                            {{ number_format($evaluation->initiative_score ?? 0, 0) }}%
                        </div>
                    </div>
                </div>

                <!-- Problem Solving -->
                <div class="col-md-6 mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fas fa-puzzle-piece mr-1 text-success"></i><strong>Problem Solving</strong></span>
                        <span class="font-weight-bold">{{ number_format($evaluation->problem_solving_score ?? 0, 1) }}/100</span>
                    </div>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $evaluation->problem_solving_score ?? 0 }}%" aria-valuenow="{{ $evaluation->problem_solving_score ?? 0 }}" aria-valuemin="0" aria-valuemax="100">
                            {{ number_format($evaluation->problem_solving_score ?? 0, 0) }}%
                        </div>
                    </div>
                </div>

                <!-- Attendance -->
                <div class="col-md-6 mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="fas fa-clock mr-1 text-warning"></i><strong>Attendance</strong></span>
                        <span class="font-weight-bold">{{ number_format($evaluation->attendance_score ?? 0, 1) }}/100</span>
                    </div>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $evaluation->attendance_score ?? 0 }}%" aria-valuenow="{{ $evaluation->attendance_score ?? 0 }}" aria-valuemin="0" aria-valuemax="100">
                            {{ number_format($evaluation->attendance_score ?? 0, 0) }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Feedback Section -->
    <div class="row">
        @if($evaluation->strengths)
        <div class="col-md-6 mb-4">
            <div class="card shadow h-100 border-left-success">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-thumbs-up mr-2"></i>Strengths
                    </h6>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $evaluation->strengths }}</p>
                </div>
            </div>
        </div>
        @endif

        @if($evaluation->weaknesses)
        <div class="col-md-6 mb-4">
            <div class="card shadow h-100 border-left-warning">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Areas for Improvement
                    </h6>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $evaluation->weaknesses }}</p>
                </div>
            </div>
        </div>
        @endif

        @if($evaluation->recommendations)
        <div class="col-md-6 mb-4">
            <div class="card shadow h-100 border-left-info">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-lightbulb mr-2"></i>Recommendations
                    </h6>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $evaluation->recommendations }}</p>
                </div>
            </div>
        </div>
        @endif

        @if($evaluation->comments)
        <div class="col-md-6 mb-4">
            <div class="card shadow h-100 border-left-success">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-comment-alt mr-2"></i>Additional Comments
                    </h6>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $evaluation->comments }}</p>
                </div>
            </div>
        </div>
        @endif
    </div>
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
.bg-gradient-primary {
    background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
}
</style>
@endsection
