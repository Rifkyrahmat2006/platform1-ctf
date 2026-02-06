@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <a href="{{ route('internship.admin.logbooks.placement', $logbook->placement_id) }}" class="btn btn-link text-decoration-none p-0 mb-2">
                <i class="fas fa-arrow-left mr-1"></i>Back to Logbooks
            </a>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-book mr-2"></i>Logbook Review
            </h1>
        </div>
        <div>
            @if($logbook->status == 'draft')
            <span class="badge badge-secondary px-3 py-2">Draft</span>
            @elseif($logbook->status == 'submitted')
            <span class="badge badge-warning px-3 py-2">Pending Review</span>
            @elseif($logbook->status == 'approved')
            <span class="badge badge-success px-3 py-2"><i class="fas fa-check mr-1"></i>Approved</span>
            @else
            <span class="badge badge-danger px-3 py-2">Revision Requested</span>
            @endif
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

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4 border-0">
                <div class="card-header bg-gradient-success text-white py-3">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-calendar-day mr-2"></i>{{ $logbook->log_date->format('l, d F Y') }}
                    </h6>
                </div>
                <div class="card-body p-4">
                    <!-- Intern Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="border-left border-success pl-3">
                                <small class="text-muted d-block">Intern</small>
                                <strong>{{ $logbook->intern->name }}</strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border-left border-success pl-3">
                                <small class="text-muted d-block">Department</small>
                                <strong>{{ $logbook->placement->application->position->department->name ?? 'N/A' }}</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Activity Description -->
                    <div class="mb-4">
                        <label class="font-weight-bold text-success mb-2">
                            <i class="fas fa-tasks mr-1"></i>Activity Description
                        </label>
                        <div class="p-3 bg-light rounded">
                            {!! nl2br(e($logbook->activity_description)) !!}
                        </div>
                    </div>
                    
                    @if($logbook->learning_outcome)
                    <div class="mb-4">
                        <label class="font-weight-bold text-info mb-2">
                            <i class="fas fa-lightbulb mr-1"></i>Learning Outcome
                        </label>
                        <div class="p-3 bg-light rounded">
                            {!! nl2br(e($logbook->learning_outcome)) !!}
                        </div>
                    </div>
                    @endif
                    
                    @if($logbook->attachment_file)
                    <div class="mb-4">
                        <label class="font-weight-bold mb-2">
                            <i class="fas fa-paperclip mr-1"></i>Attachment
                        </label>
                        @php
                            $extension = strtolower(pathinfo($logbook->attachment_file, PATHINFO_EXTENSION));
                            $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                        @endphp
                        
                        @if($isImage)
                        <div class="p-3 bg-light rounded">
                            <a href="{{ asset('storage/' . $logbook->attachment_file) }}" target="_blank">
                                <img src="{{ asset('storage/' . $logbook->attachment_file) }}" 
                                     alt="Attachment" 
                                     class="img-fluid rounded shadow-sm" 
                                     style="max-height: 400px; cursor: zoom-in;">
                            </a>
                            <div class="mt-2">
                                <a href="{{ asset('storage/' . $logbook->attachment_file) }}" 
                                   target="_blank" 
                                   class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-expand mr-1"></i>View Full Size
                                </a>
                                <a href="{{ asset('storage/' . $logbook->attachment_file) }}" 
                                   download 
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-download mr-1"></i>Download
                                </a>
                            </div>
                        </div>
                        @else
                        <div class="p-3 bg-light rounded">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-file-{{ $extension == 'pdf' ? 'pdf text-danger' : 'alt text-secondary' }} fa-2x mr-3"></i>
                                <div>
                                    <div class="font-weight-bold">{{ basename($logbook->attachment_file) }}</div>
                                    <small class="text-muted">{{ strtoupper($extension) }} file</small>
                                </div>
                            </div>
                            <div class="mt-2">
                                <a href="{{ asset('storage/' . $logbook->attachment_file) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-external-link-alt mr-1"></i>Open
                                </a>
                                <a href="{{ asset('storage/' . $logbook->attachment_file) }}" download class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-download mr-1"></i>Download
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif
                    
                    @if($logbook->feedback)
                    <div class="mb-4">
                        <label class="font-weight-bold text-{{ $logbook->status == 'revision' ? 'danger' : 'success' }} mb-2">
                            <i class="fas fa-comment-dots mr-1"></i>Feedback
                        </label>
                        <div class="alert alert-{{ $logbook->status == 'revision' ? 'danger' : 'success' }}">
                            {!! nl2br(e($logbook->feedback)) !!}
                            @if($logbook->reviewer)
                            <small class="text-muted d-block mt-2">
                                By {{ $logbook->reviewer->name }} • {{ $logbook->reviewed_at->format('d M Y H:i') }}
                            </small>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Status Card -->
            <div class="card shadow mb-4 border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-info-circle mr-1"></i>Status Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block"><i class="fas fa-paper-plane mr-1"></i>Submitted</small>
                        <span>{{ $logbook->submitted_at ? $logbook->submitted_at->format('d M Y H:i') : '-' }}</span>
                    </div>
                    @if($logbook->reviewed_at)
                    <div class="mb-3">
                        <small class="text-muted d-block"><i class="fas fa-check-double mr-1"></i>Reviewed</small>
                        <span>{{ $logbook->reviewed_at->format('d M Y H:i') }}</span>
                        @if($logbook->reviewer)
                        <small class="text-muted d-block">by {{ $logbook->reviewer->name }}</small>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            <!-- Action Card -->
            @if($logbook->status == 'submitted')
            <div class="card shadow mb-4 border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-cog mr-1"></i>Actions
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('internship.admin.logbooks.approve', $logbook) }}" method="POST" class="mb-3">
                        @csrf
                        <button type="submit" class="btn btn-success btn-block" onclick="return confirm('Approve this logbook entry?')">
                            <i class="fas fa-check mr-1"></i>Approve Entry
                        </button>
                    </form>
                    
                    <button type="button" class="btn btn-warning btn-block" data-toggle="modal" data-target="#revisionModal">
                        <i class="fas fa-redo mr-1"></i>Request Revision
                    </button>
                </div>
            </div>

            <!-- Revision Modal -->
            <div class="modal fade" id="revisionModal" tabindex="-1" role="dialog">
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
        </div>
    </div>
</div>

<style>
.bg-gradient-success {
    background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
}
.border-success {
    border-color: #1cc88a !important;
}
</style>
@endsection
