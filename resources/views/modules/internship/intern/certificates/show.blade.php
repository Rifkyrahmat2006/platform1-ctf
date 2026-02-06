@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.intern.home')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-certificate mr-2"></i>Certificate Details</h1>
        <div>
            @if($certificate->is_sent)
            <a href="{{ route('certificate.verify', $certificate->certificate_number) }}" class="btn btn-info btn-sm" target="_blank">
                <i class="fas fa-qrcode mr-1"></i>Verify
            </a>
            <a href="{{ route('internship.intern.certificates.download', $certificate) }}" class="btn btn-success btn-sm">
                <i class="fas fa-download mr-1"></i>Download PDF
            </a>
            @endif
            <a href="{{ route('internship.intern.certificates.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i>Back
            </a>
        </div>
    </div>

    @if(!$certificate->is_sent)
    <div class="alert alert-warning" role="alert">
        <i class="fas fa-clock mr-2"></i>
        <strong>Certificate Pending</strong> - Your certificate is being processed and will be available for download once it has been sent by the administrator.
    </div>
    @endif

    <div class="row">
        <div class="col-lg-6">
            <!-- Certificate Info Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-gradient-success text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-info-circle mr-2"></i>Certificate Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="certificate-badge mb-3">
                            <i class="fas fa-award fa-4x text-warning"></i>
                        </div>
                        <h5 class="text-success font-weight-bold">
                            @if($certificate->certificate_type === 'completion')
                            Certificate of Completion
                            @else
                            Letter of Recommendation
                            @endif
                        </h5>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="text-muted small">Certificate Number</label>
                        <p class="mb-0"><code class="bg-light p-2 d-block rounded text-center" style="font-size: 1rem;">{{ $certificate->certificate_number }}</code></p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Certificate Type</label>
                        <p class="mb-0 text-white">
                            @if($certificate->certificate_type === 'completion')
                            <span class="badge bg-success"><i class="fas fa-graduation-cap mr-1"></i>Completion</span>
                            @else
                            <span class="badge bg-info"><i class="fas fa-file-signature mr-1"></i>Recommendation</span>
                            @endif
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Issue Date</label>
                        <p class="mb-0"><i class="fas fa-calendar-check text-success mr-2"></i>{{ $certificate->issue_date->format('d F Y') }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Status</label>
                        <p class="mb-0 text-white">
                            @if($certificate->is_sent)
                            <span class="badge bg-success"><i class="fas fa-check mr-1"></i>Delivered</span>
                            @if($certificate->sent_at)
                            <small class="text-muted d-block mt-1">{{ $certificate->sent_at->format('d M Y H:i') }}</small>
                            @endif
                            @else
                            <span class="badge bg-warning"><i class="fas fa-clock mr-1"></i>Pending Delivery</span>
                            @endif
                        </p>
                    </div>
                    @if($certificate->placement->final_score)
                    <div class="mb-3">
                        <label class="text-muted small">Final Score</label>
                        <p class="mb-0">
                            <span class="h4 text-success font-weight-bold">{{ number_format($certificate->placement->final_score, 1) }}</span>
                            <small class="text-muted">/ 100</small>
                        </p>
                    </div>
                    @endif
                </div>
            </div>

        </div>

        <div class="col-lg-6">
            <!-- Internship Summary Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-briefcase mr-2"></i>Internship Summary
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Intern Name</label>
                        <p class="mb-0 font-weight-bold">{{ $certificate->intern->name }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Position</label>
                        <p class="mb-0 font-weight-bold">{{ $certificate->placement->position->title ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Department</label>
                        <p class="mb-0">{{ $certificate->placement->department->name ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Supervisor</label>
                        <p class="mb-0">{{ $certificate->placement->supervisor->name ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Internship Period</label>
                        <p class="mb-0">
                            {{ $certificate->placement->start_date->format('d M Y') }} - {{ $certificate->placement->end_date->format('d M Y') }}
                            <small class="text-muted d-block">({{ $certificate->placement->start_date->diffInMonths($certificate->placement->end_date) }} months / {{ $certificate->placement->start_date->diffInDays($certificate->placement->end_date) }} days)</small>
                        </p>
                    </div>
                    @if($certificate->achievement_notes)
                    <div class="mb-3">
                        <label class="text-muted small">Achievement Notes</label>
                        <p class="mb-0 fst-italic"><i class="fas fa-trophy text-warning mr-2"></i>{{ $certificate->achievement_notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Download Actions -->
            @if($certificate->is_sent)
            <div class="card shadow mb-4 border-left-success">
                <div class="card-body text-center">
                    <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                    <h5>Download Your Certificate</h5>
                    <p class="text-muted small">Get a PDF copy of your official certificate</p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('internship.intern.certificates.download', $certificate) }}" class="btn btn-success btn-lg flex-fill">
                            <i class="fas fa-download mr-2"></i>Download PDF
                        </a>
                        <a href="{{ route('certificate.verify', $certificate->certificate_number) }}" class="btn btn-info btn-lg flex-fill" target="_blank">
                            <i class="fas fa-qrcode mr-2"></i>Verify
                        </a>
                    </div>
                </div>
            </div>
            @else
            <div class="card shadow mb-4 border-left-warning">
                <div class="card-body text-center">
                    <i class="fas fa-hourglass-half fa-3x text-warning mb-3"></i>
                    <h5>Certificate Pending</h5>
                    <p class="text-muted small">Your certificate is being processed. You will be able to download it once it has been sent by the administrator.</p>
                    <button class="btn btn-secondary btn-lg w-100" disabled>
                        <i class="fas fa-clock mr-2"></i>Awaiting Delivery
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.certificate-badge {
    background: linear-gradient(135deg, #fff9e6 0%, #fff3cd 100%);
    border-radius: 50%;
    width: 100px;
    height: 100px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
}
.border-left-success {
    border-left: 4px solid #1cc88a !important;
}
.border-left-warning {
    border-left: 4px solid #f6c23e !important;
}
.bg-gradient-primary {
    background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
}
</style>
@endsection
