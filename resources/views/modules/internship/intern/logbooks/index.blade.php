@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.intern.home')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-book mr-2"></i>My Logbook</h1>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    @if($placement)
    <!-- Logbook Statistics -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Entries</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $logbooks->total() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Review</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $logbooks->where('status', 'submitted')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Approved</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $logbooks->where('status', 'approved')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Needs Revision</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $logbooks->where('status', 'revision')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-redo fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Eligible Dates for New Logbook -->
    @if($eligibleDates->count() > 0)
    <div class="card shadow mb-4 border-0">
        <div class="card-header bg-gradient-success text-white py-3">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-calendar-plus mr-2"></i>Create New Logbook Entry
            </h6>
        </div>
        <div class="card-body">
            <div class="alert alert-info mb-3">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>Info:</strong> You can only create logbook entries for dates when your attendance has been approved.
            </div>
            <div class="row">
                @foreach($eligibleDates as $attendance)
                <div class="col-md-4 col-lg-3 mb-3">
                    <div class="card date-card h-100 border-left-success">
                        <div class="card-body text-center py-3">
                            <div class="date-icon mb-2">
                                <i class="fas fa-calendar-day fa-2x text-success"></i>
                            </div>
                            <h6 class="font-weight-bold mb-1">{{ $attendance->attendance_date->format('d M Y') }}</h6>
                            <small class="text-muted d-block mb-2">{{ $attendance->attendance_date->format('l') }}</small>
                            <div class="mb-2">
                                <span class="badge badge-{{ $attendance->status == 'present' ? 'success' : 'warning' }}">
                                    {{ ucfirst($attendance->status) }}
                                </span>
                                @if($attendance->work_hours)
                                <span class="badge badge-info">{{ number_format($attendance->work_hours, 1) }}h</span>
                                @endif
                            </div>
                            <a href="{{ route('internship.intern.logbooks.create', ['date' => $attendance->attendance_date->format('Y-m-d')]) }}" 
                               class="btn btn-success btn-sm btn-block">
                                <i class="fas fa-plus mr-1"></i>Create Entry
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-warning mb-4">
        <i class="fas fa-exclamation-triangle mr-2"></i>
        <strong>No eligible dates available.</strong> You need approved attendance records to create logbook entries. 
        Make sure you check in and wait for admin approval.
    </div>
    @endif

    <!-- Logbook Entries -->
    <div class="card shadow mb-4 border-0">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 font-weight-bold text-success">
                <i class="fas fa-list mr-2"></i>Logbook Entries
            </h6>
        </div>
        <div class="card-body">
            @forelse($logbooks as $logbook)
            <div class="card mb-3 logbook-card border-left-{{ $logbook->status == 'approved' ? 'success' : ($logbook->status == 'revision' ? 'danger' : ($logbook->status == 'submitted' ? 'warning' : 'secondary')) }}">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center mb-2">
                                <h5 class="mb-0 mr-3">
                                    <i class="fas fa-calendar-day text-success"></i>
                                    {{ $logbook->log_date->format('l, d M Y') }}
                                </h5>
                            </div>
                            <p class="text-muted mb-2">{{ Str::limit($logbook->activity_description, 200) }}</p>
                            @if($logbook->learning_outcome)
                            <div class="mt-2">
                                <small class="text-info">
                                    <i class="fas fa-lightbulb mr-1"></i> <strong>Learning:</strong> {{ Str::limit($logbook->learning_outcome, 150) }}
                                </small>
                            </div>
                            @endif
                            @if($logbook->attachment_file)
                            <div class="mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-paperclip mr-1"></i> Has attachment
                                </small>
                            </div>
                            @endif
                            @if($logbook->submitted_at)
                            <div class="mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-clock mr-1"></i> Submitted: {{ $logbook->submitted_at->format('d M Y H:i') }}
                                </small>
                            </div>
                            @endif
                            @if($logbook->feedback)
                            <div class="mt-2 p-2 bg-light rounded">
                                <small class="text-{{ $logbook->status == 'revision' ? 'danger' : 'success' }}">
                                    <i class="fas fa-comment mr-1"></i> <strong>Feedback:</strong> {{ $logbook->feedback }}
                                </small>
                            </div>
                            @endif
                        </div>
                        <div class="col-md-4 text-right d-flex flex-column justify-content-between">
                            <div class="mb-2">
                                @if($logbook->status == 'draft')
                                <span class="badge badge-secondary badge-lg px-3 py-2">
                                    <i class="fas fa-file-alt mr-1"></i>Draft
                                </span>
                                @elseif($logbook->status == 'submitted')
                                <span class="badge badge-warning badge-lg px-3 py-2">
                                    <i class="fas fa-hourglass-half mr-1"></i>Pending Review
                                </span>
                                @elseif($logbook->status == 'approved')
                                <span class="badge badge-success badge-lg px-3 py-2">
                                    <i class="fas fa-check-circle mr-1"></i>Approved
                                </span>
                                @elseif($logbook->status == 'revision')
                                <span class="badge badge-danger badge-lg px-3 py-2">
                                    <i class="fas fa-redo mr-1"></i>Needs Revision
                                </span>
                                @else
                                <span class="badge badge-dark badge-lg px-3 py-2">{{ ucfirst($logbook->status) }}</span>
                                @endif
                            </div>
                            <div>
                                <a href="{{ route('internship.intern.logbooks.show', $logbook) }}" class="btn btn-success btn-sm">
                                    <i class="fas fa-eye mr-1"></i>View
                                </a>
                                @if(in_array($logbook->status, ['draft', 'revision']))
                                <a href="{{ route('internship.intern.logbooks.edit', $logbook) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">No logbook entries yet</h5>
                <p class="text-muted">Create your first logbook entry from the eligible dates above.</p>
            </div>
            @endforelse
            
            @if($logbooks->hasPages())
            <div class="mt-3 d-flex justify-content-center">
                {{ $logbooks->links() }}
            </div>
            @endif
        </div>
    </div>
    @else
    <div class="card shadow border-0">
        <div class="card-body text-center py-5">
            <i class="fas fa-user-clock fa-5x text-muted mb-4"></i>
            <h3 class="text-gray-800">No Active Placement Found</h3>
            <p class="text-muted mb-4">You need to be accepted as an intern to create logbook entries.</p>
            <a href="{{ route('internship.intern.dashboard') }}" class="btn btn-success">
                <i class="fas fa-home mr-2"></i>Go to Dashboard
            </a>
        </div>
    </div>
    @endif
</div>

<style>
.bg-gradient-success {
    background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
}
.border-left-success {
    border-left: 4px solid #1cc88a !important;
}
.border-left-warning {
    border-left: 4px solid #f6c23e !important;
}
.border-left-info {
    border-left: 4px solid #36b9cc !important;
}
.border-left-danger {
    border-left: 4px solid #e74a3b !important;
}
.border-left-secondary {
    border-left: 4px solid #858796 !important;
}
.hover-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.hover-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}
.date-card {
    transition: all 0.3s ease;
    border: 1px solid #e3e6f0;
}
.date-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(28, 200, 138, 0.2);
    border-color: #1cc88a;
}
.logbook-card {
    transition: all 0.2s ease;
}
.logbook-card:hover {
    box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1);
}
.badge-lg {
    font-size: 0.85rem;
}
</style>
@endsection
