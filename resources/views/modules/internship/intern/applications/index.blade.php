@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.intern.home')
@endsection

@section('headmeta')
<style>
    .page-title {
        color: #1cc88a;
        font-weight: 700;
    }
    .page-title i {
        margin-right: 10px;
    }
    .application-card {
        border: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        overflow: hidden;
        margin-bottom: 1rem;
    }
    .application-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    }
    .application-card .card-body {
        padding: 1.5rem;
    }
    .application-card.border-left-success { border-left: 5px solid #1cc88a !important; }
    .application-card.border-left-danger { border-left: 5px solid #e74a3b !important; }
    .application-card.border-left-warning { border-left: 5px solid #f6c23e !important; }
    .application-card.border-left-info { border-left: 5px solid #36b9cc !important; }
    
    .application-title {
        color: #1cc88a;
        font-weight: 700;
        font-size: 1.15rem;
        margin-bottom: 0.5rem;
    }
    .application-dept {
        color: #5a5c69;
        font-size: 0.9rem;
    }
    .application-info {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 4px 0;
        font-size: 0.85rem;
        color: #6c757d;
    }
    .application-info strong {
        color: #5a5c69;
    }
    
    .status-badge {
        padding: 8px 16px;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 25px;
    }
    .status-badge.badge-pending { background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); color: #fff; }
    .status-badge.badge-reviewed { background: linear-gradient(135deg, #36b9cc 0%, #258391 100%); color: #fff; }
    .status-badge.badge-interview { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); color: #fff; }
    .status-badge.badge-accepted { background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); color: #fff; }
    .status-badge.badge-rejected { background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%); color: #fff; }
    .status-badge.badge-withdrawn { background: linear-gradient(135deg, #858796 0%, #5a5c69 100%); color: #fff; }
    
    .btn-view {
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 8px;
        transition: all 0.3s;
    }
    .btn-view:hover {
        background: linear-gradient(135deg, #17a673 0%, #0f6848 100%);
        color: white;
        transform: scale(1.02);
    }
    .btn-withdraw {
        background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 8px;
        transition: all 0.3s;
    }
    .btn-withdraw:hover {
        background: linear-gradient(135deg, #c82333 0%, #a71d2a 100%);
        color: white;
    }
    
    .empty-state {
        padding: 4rem 2rem;
    }
    .empty-state i {
        color: #d1d3e2;
        margin-bottom: 1rem;
    }
    .btn-browse {
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 12px 24px;
        border-radius: 8px;
    }
    .btn-browse:hover {
        background: linear-gradient(135deg, #17a673 0%, #0f6848 100%);
        color: white;
    }
    
    .main-card {
        border: none;
        border-radius: 12px;
    }
    .main-card .card-header {
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        color: white;
        border-radius: 12px 12px 0 0 !important;
        padding: 1rem 1.5rem;
    }
    .main-card .card-header h6 {
        margin: 0;
        font-weight: 700;
    }
    
    .interview-card {
        background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
        border-radius: 10px;
        padding: 1rem;
        margin-top: 1rem;
        color: white;
    }
    .interview-card .interview-title {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.9;
        margin-bottom: 0.5rem;
    }
    .interview-card .interview-date {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    .btn-join-meet {
        background: rgba(255,255,255,0.2);
        border: 2px solid rgba(255,255,255,0.4);
        color: white;
        font-weight: 600;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.8rem;
        transition: all 0.3s;
    }
    .btn-join-meet:hover {
        background: white;
        color: #f6c23e;
        border-color: white;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 page-title"><i class="fas fa-file-alt"></i>My Applications</h1>
        <a href="{{ route('internship.intern.applications.positions') }}" class="btn btn-browse btn-sm">
            <i class="fas fa-plus mr-1"></i>Apply New Position
        </a>
    </div>

    <div class="card main-card shadow mb-4">
        <div class="card-header">
            <h6><i class="fas fa-list mr-2"></i>Application History</h6>
        </div>
        <div class="card-body">
            @forelse($applications as $application)
            <div class="card application-card shadow-sm border-left-{{ $application->status == 'accepted' ? 'success' : ($application->status == 'rejected' ? 'danger' : ($application->status == 'withdrawn' ? 'secondary' : 'warning')) }}">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <h5 class="application-title">{{ $application->position->title }}</h5>
                            <p class="application-dept mb-2">
                                <i class="fas fa-building mr-1"></i>{{ $application->position->department->name ?? '-' }}
                            </p>
                            <div class="application-info">
                                <i class="fas fa-hashtag text-muted"></i>
                                <strong>Application No:</strong> {{ $application->application_number }}
                            </div>
                            <div class="application-info">
                                <i class="fas fa-calendar-check text-muted"></i>
                                <strong>Applied:</strong> {{ $application->created_at->format('d M Y, H:i') }}
                            </div>
                            @if($application->status == 'interview' && $application->interview_date)
                            <div class="interview-card">
                                <div class="interview-title"><i class="fas fa-video mr-1"></i> Interview Scheduled</div>
                                <div class="interview-date">
                                    <i class="fas fa-calendar-alt mr-1"></i> {{ $application->interview_date->format('l, d F Y') }}
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span><i class="fas fa-clock mr-1"></i> {{ $application->interview_date->format('H:i') }} WIB</span>
                                    @if($application->interview_notes)
                                    <a href="{{ $application->interview_notes }}" target="_blank" class="btn btn-join-meet">
                                        <i class="fas fa-video mr-1"></i> Join Meet
                                    </a>
                                    @endif
                                </div>
                            </div>
                            @endif
                        </div>
                        <div class="col-md-5 text-md-right mt-3 mt-md-0">
                            <div class="mb-3">
                                @if($application->status == 'pending')
                                <span class="status-badge badge-pending"><i class="fas fa-clock mr-1"></i>Pending Review</span>
                                @elseif($application->status == 'reviewed')
                                <span class="status-badge badge-reviewed"><i class="fas fa-eye mr-1"></i>Reviewed</span>
                                @elseif($application->status == 'interview')
                                <span class="status-badge badge-interview"><i class="fas fa-calendar-alt mr-1"></i>Interview Scheduled</span>
                                @elseif($application->status == 'accepted')
                                <span class="status-badge badge-accepted"><i class="fas fa-check-circle mr-1"></i>Accepted</span>
                                @elseif($application->status == 'rejected')
                                <span class="status-badge badge-rejected"><i class="fas fa-times-circle mr-1"></i>Rejected</span>
                                @else
                                <span class="status-badge badge-withdrawn"><i class="fas fa-undo mr-1"></i>{{ ucfirst($application->status) }}</span>
                                @endif
                            </div>
                            <div class="d-flex justify-content-md-end gap-2">
                                <a href="{{ route('internship.intern.applications.show', $application) }}" class="btn btn-view btn-sm">
                                    <i class="fas fa-eye mr-1"></i>View Details
                                </a>
                                @if(in_array($application->status, ['pending', 'reviewed']))
                                <button type="button" class="btn btn-withdraw btn-sm ml-2" data-toggle="modal" data-target="#withdrawModal-{{ $application->id }}">
                                    <i class="fas fa-times mr-1"></i>Withdraw
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Withdraw Modal (outside card for proper rendering) -->
            @if(in_array($application->status, ['pending', 'reviewed']))
            <div class="modal fade" id="withdrawModal-{{ $application->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title"><i class="fas fa-exclamation-triangle mr-2"></i>Confirm Withdrawal</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="text-center mb-3">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center bg-danger text-white" style="width: 60px; height: 60px;">
                                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                                </div>
                            </div>
                            <p class="text-center">Are you sure you want to withdraw your application for <strong>{{ $application->position->title }}</strong>?</p>
                            <p class="small text-muted text-center mb-0">This action cannot be undone. You will need to re-apply if you change your mind.</p>
                        </div>
                        <div class="modal-footer justify-content-center">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <form action="{{ route('internship.intern.applications.withdraw', $application) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger">Yes, Withdraw Application</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            @empty
            <div class="text-center empty-state">
                <i class="fas fa-inbox fa-4x"></i>
                <h5 class="text-muted mt-3">No Applications Yet</h5>
                <p class="text-muted mb-4">You haven't submitted any applications yet. Start exploring available positions!</p>
                <a href="{{ route('internship.intern.applications.positions') }}" class="btn btn-browse">
                    <i class="fas fa-search mr-1"></i>Browse Positions
                </a>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
