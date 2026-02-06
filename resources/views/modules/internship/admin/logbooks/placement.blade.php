@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <a href="{{ route('internship.admin.logbooks.index') }}" class="btn btn-link text-decoration-none p-0 mb-2">
                <i class="fas fa-arrow-left mr-1"></i>Back to Logbooks
            </a>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-book mr-2"></i>{{ $placement->intern->name }}'s Logbooks
            </h1>
            <p class="text-muted mb-0">
                <i class="fas fa-sitemap mr-1"></i>{{ $placement->application->position->department->name ?? 'N/A' }} • 
                {{ $placement->start_date->format('M d, Y') }} - {{ $placement->end_date->format('M d, Y') }}
            </p>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Entries</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $logbooks->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book fa-2x text-gray-300"></i>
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
            <div class="card border-left-warning shadow h-100 py-2">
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
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Revision</div>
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

    <!-- Logbook Entries -->
    @forelse($logbooks as $logbook)
    <div class="card shadow mb-3 hover-card border-0">
        <div class="card-header bg-gradient-success text-white py-3 d-flex justify-content-between align-items-center">
            <div>
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-calendar-day mr-2"></i>{{ $logbook->log_date->format('l, d F Y') }}
                </h6>
            </div>
            <div>
                @if($logbook->status == 'draft')
                <span class="badge badge-secondary px-3 py-2">Draft</span>
                @elseif($logbook->status == 'submitted')
                <span class="badge badge-warning px-3 py-2">Pending Review</span>
                @elseif($logbook->status == 'approved')
                <span class="badge badge-light text-success px-3 py-2"><i class="fas fa-check mr-1"></i>Approved</span>
                @else
                <span class="badge badge-danger px-3 py-2">Revision Requested</span>
                @endif
            </div>
        </div>
        <div class="card-body p-4">
            <div class="mb-3">
                <strong class="text-success"><i class="fas fa-tasks mr-1"></i>Activity Description:</strong>
                <div class="mt-2 p-3 bg-light rounded">
                    {!! nl2br(e($logbook->activity_description)) !!}
                </div>
            </div>
            
            @if($logbook->learning_outcome)
            <div class="mb-3">
                <strong class="text-info"><i class="fas fa-lightbulb mr-1"></i>Learning Outcome:</strong>
                <div class="mt-2 p-3 bg-light rounded">
                    {!! nl2br(e($logbook->learning_outcome)) !!}
                </div>
            </div>
            @endif

            @if($logbook->attachment_file)
            <div class="mb-3">
                <strong><i class="fas fa-paperclip mr-1"></i>Attachment:</strong>
                @php
                    $extension = strtolower(pathinfo($logbook->attachment_file, PATHINFO_EXTENSION));
                    $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                @endphp
                
                @if($isImage)
                <div class="mt-2 p-3 bg-light rounded">
                    <a href="{{ asset('storage/' . $logbook->attachment_file) }}" target="_blank">
                        <img src="{{ asset('storage/' . $logbook->attachment_file) }}" 
                             alt="Attachment" 
                             class="img-fluid rounded shadow-sm" 
                             style="max-height: 300px;">
                    </a>
                </div>
                @else
                <div class="mt-2">
                    <a href="{{ asset('storage/' . $logbook->attachment_file) }}" target="_blank" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-download mr-1"></i>Download Attachment
                    </a>
                </div>
                @endif
            </div>
            @endif

            @if($logbook->feedback)
            <div class="alert alert-{{ $logbook->status == 'revision' ? 'danger' : 'success' }} mb-3">
                <strong><i class="fas fa-comment mr-1"></i>Supervisor Feedback:</strong>
                <p class="mb-0 mt-1">{!! nl2br(e($logbook->feedback)) !!}</p>
                @if($logbook->reviewer)
                <small class="text-muted d-block mt-1">
                    By {{ $logbook->reviewer->name }} • {{ $logbook->reviewed_at->format('d M Y H:i') }}
                </small>
                @endif
            </div>
            @endif

            <hr>

            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">
                        <i class="fas fa-clock mr-1"></i>Submitted {{ $logbook->created_at->diffForHumans() }}
                    </small>
                </div>
                <div class="btn-group">
                    <a href="{{ route('internship.admin.logbooks.show', $logbook) }}" class="btn btn-success btn-sm">
                        <i class="fas fa-eye mr-1"></i>Details
                    </a>
                    @if($logbook->status == 'submitted')
                    <form action="{{ route('internship.admin.logbooks.approve', $logbook) }}" method="POST" class="d-inline" onsubmit="return confirm('Approve this logbook entry?')">
                        @csrf
                        <button type="submit" class="btn btn-info btn-sm">
                            <i class="fas fa-check mr-1"></i>Approve
                        </button>
                    </form>
                    <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#revisionModal{{ $logbook->id }}">
                        <i class="fas fa-redo mr-1"></i>Revision
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Revision Modal -->
    @if($logbook->status == 'submitted')
    <div class="modal fade" id="revisionModal{{ $logbook->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title"><i class="fas fa-redo mr-2"></i>Request Revision</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form action="{{ route('internship.admin.logbooks.request-revision', $logbook) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="font-weight-bold">Feedback for Intern</label>
                            <textarea name="feedback" class="form-control" rows="4" required 
                                      placeholder="Explain what needs to be revised..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Request Revision</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
    @empty
    <div class="card shadow border-0">
        <div class="card-body text-center py-5">
            <i class="fas fa-book fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">No Logbook Entries Found</h5>
            <p class="text-muted">This intern hasn't submitted any logbook entries yet</p>
        </div>
    </div>
    @endforelse
</div>

<style>
.bg-gradient-success {
    background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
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
.border-left-danger {
    border-left: 4px solid #e74a3b !important;
}
.hover-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.hover-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}
</style>
@endsection
