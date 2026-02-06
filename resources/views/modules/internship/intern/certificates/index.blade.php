@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.intern.home')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-certificate mr-2"></i>My Certificates</h1>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if($certificates->count() > 0)
        @foreach($certificates as $certificate)
        <div class="card shadow mb-4 border-left-success">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-2 col-md-3 text-center mb-3 mb-md-0">
                        <div class="certificate-icon">
                            <i class="fas fa-award fa-5x text-warning"></i>
                        </div>
                        <div class="mt-2 text-white">
                            @if($certificate->certificate_type === 'completion')
                            <span class="badge bg-success">Completion</span>
                            @else
                            <span class="badge bg-info">Recommendation</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-5">
                        <h4 class="text-success font-weight-bold mb-3">
                            @if($certificate->certificate_type === 'completion')
                            <i class="fas fa-graduation-cap mr-2"></i>Certificate of Completion
                            @else
                            <i class="fas fa-file-signature mr-2"></i>Letter of Recommendation
                            @endif
                        </h4>
                        
                        <div class="row mb-2">
                            <div class="col-sm-4"><strong><i class="fas fa-hashtag mr-1 text-muted"></i>Certificate No:</strong></div>
                            <div class="col-sm-8"><code>{{ $certificate->certificate_number }}</code></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4"><strong><i class="fas fa-briefcase mr-1 text-muted"></i>Position:</strong></div>
                            <div class="col-sm-8">{{ $certificate->placement->position->title ?? '-' }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4"><strong><i class="fas fa-building mr-1 text-muted"></i>Department:</strong></div>
                            <div class="col-sm-8">{{ $certificate->placement->department->name ?? '-' }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4"><strong><i class="fas fa-calendar-alt mr-1 text-muted"></i>Period:</strong></div>
                            <div class="col-sm-8">
                                {{ $certificate->placement->start_date->format('d M Y') }} - {{ $certificate->placement->end_date->format('d M Y') }}
                                <small class="text-muted">({{ $certificate->placement->start_date->diffInMonths($certificate->placement->end_date) }} months)</small>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4"><strong><i class="fas fa-calendar-check mr-1 text-muted"></i>Issue Date:</strong></div>
                            <div class="col-sm-8">{{ $certificate->issue_date->format('d F Y') }}</div>
                        </div>
                        @if($certificate->achievement_notes)
                        <div class="row mb-2">
                            <div class="col-sm-4"><strong><i class="fas fa-trophy mr-1 text-muted"></i>Achievements:</strong></div>
                            <div class="col-sm-8"><em>{{ $certificate->achievement_notes }}</em></div>
                        </div>
                        @endif
                    </div>
                    <div class="col-lg-3 col-md-4 text-center d-flex flex-column justify-content-center">
                        <a href="{{ route('internship.intern.certificates.show', $certificate) }}" class="btn btn-primary btn-lg mb-2">
                            <i class="fas fa-eye mr-1"></i>View Details
                        </a>
                        <a href="{{ route('internship.intern.certificates.download', $certificate) }}" class="btn btn-success btn-lg">
                            <i class="fas fa-download mr-1"></i>Download PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    @else
        <!-- No Certificates Yet -->
        <div class="card shadow mb-4">
            <div class="card-body text-center py-5">
                <i class="fas fa-certificate fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No Certificates Available</h4>
                <p class="text-muted mb-0">
                    You don't have any certificates yet.<br>
                    Certificates will appear here once they are issued to you.
                </p>
            </div>
        </div>
    @endif
</div>

<style>
.certificate-icon {
    background: linear-gradient(135deg, #fff9e6 0%, #fff3cd 100%);
    border-radius: 50%;
    width: 120px;
    height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
}
.border-left-success {
    border-left: 4px solid #1cc88a !important;
}
</style>
@endsection
