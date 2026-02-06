@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.intern.home')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <a href="{{ route('internship.intern.logbooks.index') }}" class="btn btn-link text-decoration-none p-0 mb-2">
                <i class="fas fa-arrow-left mr-1"></i>Back to Logbook
            </a>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-book mr-2"></i>Logbook Entry
            </h1>
        </div>
        <div>
            @if(in_array($logbook->status, ['draft', 'revision']))
            <a href="{{ route('internship.intern.logbooks.edit', $logbook) }}" class="btn btn-warning">
                <i class="fas fa-edit mr-1"></i>Edit
            </a>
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
            <!-- Date Header -->
            <div class="card shadow mb-4 border-0">
                <div class="card-header bg-gradient-success text-white py-3">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-calendar-day mr-2"></i>{{ $logbook->log_date->format('l, d F Y') }}
                    </h6>
                </div>
                <div class="card-body p-4">
                    <!-- Activity Description -->
                    <div class="mb-4">
                        <label class="font-weight-bold text-success mb-2">
                            <i class="fas fa-tasks mr-1"></i>Activity Description
                        </label>
                        <div class="content-box p-3 bg-light rounded">
                            {!! nl2br(e($logbook->activity_description)) !!}
                        </div>
                    </div>
                    
                    @if($logbook->learning_outcome)
                    <div class="mb-4">
                        <label class="font-weight-bold text-info mb-2">
                            <i class="fas fa-lightbulb mr-1"></i>Learning Outcome
                        </label>
                        <div class="content-box p-3 bg-light rounded">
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
                        <div class="attachment-preview p-3 bg-light rounded">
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
                    <hr>
                    <div class="mb-3">
                        <label class="font-weight-bold text-{{ $logbook->status == 'revision' ? 'danger' : 'success' }} mb-2">
                            <i class="fas fa-comment-dots mr-1"></i>Feedback from Reviewer
                        </label>
                        <div class="alert alert-{{ $logbook->status == 'revision' ? 'danger' : 'success' }}">
                            @if($logbook->reviewer)
                            <small class="text-muted d-block mb-2">
                                <strong>{{ $logbook->reviewer->name }}</strong> • {{ $logbook->reviewed_at->format('d M Y H:i') }}
                            </small>
                            @endif
                            {!! nl2br(e($logbook->feedback)) !!}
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
                        <i class="fas fa-info-circle mr-1"></i>Status
                    </h6>
                </div>
                <div class="card-body text-center">
                    @if($logbook->status == 'draft')
                    <div class="status-icon mb-3">
                        <i class="fas fa-file-alt fa-3x text-secondary"></i>
                    </div>
                    <span class="badge badge-secondary badge-lg px-4 py-2">Draft</span>
                    <p class="text-muted mt-3 small">This entry is saved as draft. Submit it for review when ready.</p>
                    @elseif($logbook->status == 'submitted')
                    <div class="status-icon mb-3">
                        <i class="fas fa-hourglass-half fa-3x text-warning"></i>
                    </div>
                    <span class="badge badge-warning badge-lg px-4 py-2">Pending Review</span>
                    <p class="text-muted mt-3 small">Your entry is awaiting supervisor review.</p>
                    @elseif($logbook->status == 'approved')
                    <div class="status-icon mb-3">
                        <i class="fas fa-check-circle fa-3x text-success"></i>
                    </div>
                    <span class="badge badge-success badge-lg px-4 py-2">Approved</span>
                    <p class="text-muted mt-3 small">This entry has been approved!</p>
                    @elseif($logbook->status == 'revision')
                    <div class="status-icon mb-3">
                        <i class="fas fa-redo fa-3x text-danger"></i>
                    </div>
                    <span class="badge badge-danger badge-lg px-4 py-2">Needs Revision</span>
                    <p class="text-muted mt-3 small">Please review the feedback and update this entry.</p>
                    @else
                    <span class="badge badge-dark badge-lg px-4 py-2">{{ ucfirst($logbook->status) }}</span>
                    @endif
                    
                    @if($logbook->submitted_at)
                    <hr>
                    <div class="text-left">
                        <small class="text-muted d-block"><i class="fas fa-paper-plane mr-1"></i>Submitted</small>
                        <span>{{ $logbook->submitted_at->format('d M Y H:i') }}</span>
                    </div>
                    @endif
                    
                    @if($logbook->reviewed_at)
                    <hr>
                    <div class="text-left">
                        <small class="text-muted d-block"><i class="fas fa-check-double mr-1"></i>Reviewed</small>
                        <span>{{ $logbook->reviewed_at->format('d M Y H:i') }}</span>
                        @if($logbook->reviewer)
                        <small class="text-muted d-block">by {{ $logbook->reviewer->name }}</small>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Action Button -->
            @if($logbook->status == 'draft')
            <div class="card shadow mb-4 border-0">
                <div class="card-body">
                    <form action="{{ route('internship.intern.logbooks.submit', $logbook) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-block btn-lg">
                            <i class="fas fa-paper-plane mr-1"></i>Submit for Review
                        </button>
                    </form>
                    <small class="text-muted d-block text-center mt-2">
                        After submission, you cannot edit this entry until reviewed.
                    </small>
                </div>
            </div>
            @endif

            @if($logbook->status == 'revision')
            <div class="card shadow mb-4 border-0 border-left-danger">
                <div class="card-body">
                    <a href="{{ route('internship.intern.logbooks.edit', $logbook) }}" class="btn btn-warning btn-block btn-lg">
                        <i class="fas fa-edit mr-1"></i>Edit & Resubmit
                    </a>
                    <small class="text-muted d-block text-center mt-2">
                        Make the required changes based on feedback.
                    </small>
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
.border-left-danger {
    border-left: 4px solid #e74a3b !important;
}
.content-box {
    border: 1px solid #e3e6f0;
    white-space: pre-wrap;
    word-wrap: break-word;
}
.badge-lg {
    font-size: 0.9rem;
}
.status-icon {
    opacity: 0.8;
}
</style>
@endsection
