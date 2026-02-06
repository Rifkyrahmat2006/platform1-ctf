@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-star me-2"></i>Intern Evaluations</h1>
        <a href="{{ route('internship.admin.evaluations.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>New Evaluation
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

    <div class="row">
        @forelse($placements as $item)
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="font-weight-bold text-primary mb-1">{{ $item['placement']->intern->name }}</h5>
                            <p class="text-muted mb-0 small">
                                <i class="fas fa-sitemap me-1"></i>{{ $item['placement']->application->position->department->name ?? 'N/A' }}
                            </p>
                        </div>
                        <div class="text-right">
                            @if($item['avg_score'])
                            <div class="h4 mb-0 font-weight-bold {{ $item['avg_score'] >= 75 ? 'text-success' : ($item['avg_score'] >= 50 ? 'text-warning' : 'text-danger') }}">
                                {{ number_format($item['avg_score'], 1) }}
                            </div>
                            <small class="text-muted">Avg Score</small>
                            @else
                            <span class="badge badge-secondary">No Score</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <div class="border-left border-primary pl-2">
                                <small class="text-muted d-block">Period</small>
                                <strong>{{ $item['placement']->start_date->format('M Y') }} - {{ $item['placement']->end_date->format('M Y') }}</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border-left border-info pl-2">
                                <small class="text-muted d-block">Evaluations</small>
                                <strong>{{ $item['total_evaluations'] }} Total</strong>
                            </div>
                        </div>
                    </div>

                    @if($item['latest_evaluation'])
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Latest Evaluation</small>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge badge-info">{{ ucfirst($item['latest_evaluation']->evaluation_type) }}</span>
                            <small class="text-muted">{{ $item['latest_evaluation']->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    @endif

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Evaluation Types</small>
                        <div>
                            @foreach($item['evaluation_types'] as $type)
                            <span class="badge badge-secondary mr-1">{{ ucfirst($type) }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top">
                        <a href="{{ route('internship.admin.evaluations.placement', $item['placement']) }}" class="btn btn-primary btn-sm btn-block">
                            <i class="fas fa-eye me-1"></i>View All Evaluations
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No Evaluations Found</h5>
                    <p class="text-muted">Start by creating evaluations for intern placements</p>
                    <a href="{{ route('internship.admin.evaluations.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Create First Evaluation
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>

<style>
.card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}
.border-left-primary {
    border-left: 4px solid #4e73df !important;
}
</style>
@endsection
