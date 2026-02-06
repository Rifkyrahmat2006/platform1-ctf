@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-star me-2"></i>Evaluation Details</h1>
        <div>
            @if($evaluation->status == 'draft')
            <a href="{{ route('internship.admin.evaluations.edit', $evaluation) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
            @endif
            <a href="{{ route('internship.admin.evaluations.placement', $evaluation->placement) }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Back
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

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">{{ ucfirst($evaluation->evaluation_type) }} Evaluation - {{ $evaluation->intern->name }}</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <strong>Evaluation Period:</strong>
                            <p>{{ $evaluation->evaluation_period_start->format('M d, Y') }} - {{ $evaluation->evaluation_period_end->format('M d, Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Evaluated by:</strong>
                            <p>{{ $evaluation->evaluator->name }}</p>
                        </div>
                    </div>

                    <h5 class="mb-3">Performance Scores</h5>
                    <div class="row mb-4">
                        @if($evaluation->technical_skills_score)
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Technical Skills</label>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $evaluation->technical_skills_score }}%">
                                    {{ number_format($evaluation->technical_skills_score, 1) }}
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($evaluation->soft_skills_score)
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Soft Skills</label>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $evaluation->soft_skills_score }}%">
                                    {{ number_format($evaluation->soft_skills_score, 1) }}
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($evaluation->work_ethic_score)
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Work Ethic</label>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-info" role="progressbar" style="width: {{ $evaluation->work_ethic_score }}%">
                                    {{ number_format($evaluation->work_ethic_score, 1) }}
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($evaluation->communication_score)
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Communication</label>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $evaluation->communication_score }}%">
                                    {{ number_format($evaluation->communication_score, 1) }}
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($evaluation->teamwork_score)
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Teamwork</label>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $evaluation->teamwork_score }}%">
                                    {{ number_format($evaluation->teamwork_score, 1) }}
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($evaluation->initiative_score)
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Initiative</label>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-secondary" role="progressbar" style="width: {{ $evaluation->initiative_score }}%">
                                    {{ number_format($evaluation->initiative_score, 1) }}
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($evaluation->problem_solving_score)
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Problem Solving</label>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar" style="width: {{ $evaluation->problem_solving_score }}%; background-color: #5a5c69;">
                                    {{ number_format($evaluation->problem_solving_score, 1) }}
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($evaluation->attendance_score)
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold">Attendance</label>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar" style="width: {{ $evaluation->attendance_score }}%; background-color: #858796;">
                                    {{ number_format($evaluation->attendance_score, 1) }}
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    @if($evaluation->strengths)
                    <div class="mb-3">
                        <h6 class="font-weight-bold text-success"><i class="fas fa-plus-circle me-1"></i>Strengths</h6>
                        <p class="pl-4">{{ $evaluation->strengths }}</p>
                    </div>
                    @endif
                    @if($evaluation->weaknesses)
                    <div class="mb-3">
                        <h6 class="font-weight-bold text-danger"><i class="fas fa-minus-circle me-1"></i>Areas for Improvement</h6>
                        <p class="pl-4">{{ $evaluation->weaknesses }}</p>
                    </div>
                    @endif
                    @if($evaluation->recommendations)
                    <div class="mb-3">
                        <h6 class="font-weight-bold text-info"><i class="fas fa-lightbulb me-1"></i>Recommendations</h6>
                        <p class="pl-4">{{ $evaluation->recommendations }}</p>
                    </div>
                    @endif
                    @if($evaluation->comments)
                    <div class="mb-3">
                        <h6 class="font-weight-bold"><i class="fas fa-comment me-1"></i>Additional Comments</h6>
                        <p class="pl-4">{{ $evaluation->comments }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Overall Performance</h6>
                </div>
                <div class="card-body text-center">
                    @if($evaluation->total_score)
                    <div class="mb-3">
                        <h1 class="display-3 {{ $evaluation->total_score >= 75 ? 'text-success' : ($evaluation->total_score >= 50 ? 'text-warning' : 'text-danger') }}">
                            {{ number_format($evaluation->total_score, 1) }}
                        </h1>
                        <p class="text-muted">Total Score</p>
                    </div>
                    @endif
                    @if($evaluation->grade)
                    <div class="mb-3">
                        <div class="badge badge-primary" style="font-size: 2rem; padding: 1rem 2rem;">
                            Grade: {{ $evaluation->grade }}
                        </div>
                    </div>
                    @endif
                    <div class="border-top pt-3">
                        <p class="mb-1"><strong>Status:</strong></p>
                        @if($evaluation->status == 'draft')
                        <span class="badge badge-secondary badge-lg">Draft</span>
                        @elseif($evaluation->status == 'submitted')
                        <span class="badge badge-warning badge-lg">Submitted</span>
                        @elseif($evaluation->status == 'approved')
                        <span class="badge badge-success badge-lg">Approved</span>
                        @endif
                    </div>
                    @if($evaluation->approved_by)
                    <div class="mt-3 pt-3 border-top">
                        <small class="text-muted">Approved by</small>
                        <p class="font-weight-bold">{{ $evaluation->approver->name }}</p>
                        <small class="text-muted">{{ $evaluation->approved_at->diffForHumans() }}</small>
                    </div>
                    @endif
                </div>
            </div>

            @if($evaluation->status == 'draft')
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('internship.admin.evaluations.submit', $evaluation) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-block" onclick="return confirm('Submit this evaluation? This action cannot be undone.')">
                            <i class="fas fa-paper-plane me-1"></i>Submit Evaluation
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
