@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-certificate me-2"></i>Certificate Details</h1>
        <a href="{{ route('internship.admin.certificates.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Certificate Information</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Certificate Number:</strong>
                            <p class="text-primary font-weight-bold">{{ $certificate->certificate_number }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Certificate Type:</strong>
                            <p>
                                @if($certificate->certificate_type === 'completion')
                                <span class="badge badge-primary">Certificate of Completion</span>
                                @elseif($certificate->certificate_type === 'recommendation')
                                <span class="badge badge-info">Letter of Recommendation</span>
                                @else
                                <span class="badge badge-secondary">{{ ucfirst($certificate->certificate_type ?? 'N/A') }}</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Issue Date:</strong>
                            <p>{{ $certificate->issue_date->format('d M Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            <p>
                                @if($certificate->is_sent)
                                <span class="badge badge-success"><i class="fas fa-check me-1"></i>Sent</span>
                                @if($certificate->sent_at)
                                <small class="text-muted d-block">{{ $certificate->sent_at->format('d M Y H:i') }}</small>
                                @endif
                                @else
                                <span class="badge badge-warning"><i class="fas fa-clock me-1"></i>Not Sent</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <hr>
                    <h6 class="font-weight-bold text-gray-800 mb-3">Intern Information</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Intern Name:</strong>
                            <p>{{ $certificate->intern->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Email:</strong>
                            <p>{{ $certificate->intern->email ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Position:</strong>
                            <p>{{ $certificate->placement->position->title ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Department:</strong>
                            <p>{{ $certificate->placement->department->name ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Internship Period:</strong>
                            <p>{{ $certificate->placement->start_date->format('d M Y') }} - {{ $certificate->placement->end_date->format('d M Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Duration:</strong>
                            <p>{{ $certificate->placement->start_date->diffInMonths($certificate->placement->end_date) }} Month(s)</p>
                        </div>
                    </div>
                    @if($certificate->placement->final_score)
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Final Score:</strong>
                            <p>{{ number_format($certificate->placement->final_score, 2) }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Supervisor:</strong>
                            <p>{{ $certificate->placement->supervisor->name ?? '-' }}</p>
                        </div>
                    </div>
                    @endif
                    @if($certificate->achievement_notes)
                    <hr>
                    <div class="mb-3">
                        <strong>Achievement Notes:</strong>
                        <p class="text-muted fst-italic">{{ $certificate->achievement_notes }}</p>
                    </div>
                    @endif
                    @if($certificate->issuer)
                    <hr>
                    <div class="mb-3">
                        <strong>Issued By:</strong>
                        <p>{{ $certificate->issuer->name }} <small class="text-muted">on {{ $certificate->created_at->format('d M Y H:i') }}</small></p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('internship.admin.certificates.download', $certificate) }}" class="btn btn-primary">
                            <i class="fas fa-download me-1"></i>Download PDF
                        </a>
                        <a href="{{ route('internship.admin.certificates.preview', $certificate) }}" class="btn btn-info" target="_blank">
                            <i class="fas fa-eye me-1"></i>Preview PDF
                        </a>
                        <a href="{{ route('certificate.verify', $certificate->certificate_number) }}" class="btn btn-secondary" target="_blank">
                            <i class="fas fa-qrcode me-1"></i>Verification Page
                        </a>
                        @if(!$certificate->is_sent)
                        <form action="{{ route('internship.admin.certificates.send', $certificate) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-paper-plane me-1"></i>Send to Intern
                            </button>
                        </form>
                        @else
                        <button class="btn btn-secondary" disabled>
                            <i class="fas fa-check-circle me-1"></i>Already Sent
                        </button>
                        @endif
                        <form action="{{ route('internship.admin.certificates.regenerate', $certificate) }}" method="POST" 
                              onsubmit="return confirm('Are you sure you want to regenerate the PDF? This will replace the existing file.')">
                            @csrf
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="fas fa-sync-alt me-1"></i>Regenerate PDF
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            @if($certificate->file_path)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">File Information</h6>
                </div>
                <div class="card-body">
                    <p><strong>File Path:</strong></p>
                    <p class="text-muted small">{{ $certificate->file_path }}</p>
                    <p><strong>File URL:</strong></p>
                    <p><a href="{{ $certificate->file_url }}" target="_blank" class="small">{{ $certificate->file_url }}</a></p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
