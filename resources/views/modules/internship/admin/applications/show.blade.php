@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('headmeta')
<style>
    .profile-header {
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        border-radius: 10px;
        padding: 25px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .profile-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: bold;
        border: 3px solid rgba(255,255,255,0.4);
        text-transform: uppercase;
        color: white;
    }
    .status-badge-lg {
        font-size: 0.75rem;
        padding: 6px 15px;
        border-radius: 50px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .info-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        margin-bottom: 1.5rem;
    }
    .info-card .card-header {
        background: #fff;
        border-bottom: 1px solid #e3e6f0;
        padding: 1rem 1.25rem;
    }
    .info-card .card-header h5,
    .info-card .card-header h6 {
        margin: 0;
        font-weight: 700;
        /* color: #1cc88a; */
    }
    .info-card .card-body {
        padding: 1.25rem;
    }
    .info-item {
        padding: 12px 15px;
        border-radius: 8px;
        background: #f8f9fc;
        margin-bottom: 12px;
    }
    .info-item .label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #858796;
        margin-bottom: 4px;
        font-weight: 600;
    }
    .info-item .value {
        font-size: 0.95rem;
        font-weight: 600;
        color: #3a3b45;
        word-break: break-word;
    }
    .stat-card {
        border-radius: 8px;
        padding: 20px 15px;
        text-align: center;
        color: white;
        position: relative;
        overflow: hidden;
        height: 100%;
    }
    .stat-card.bg-primary { background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%) !important; }
    .stat-card.bg-success { background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%) !important; }
    .stat-card.bg-info { background: linear-gradient(135deg, #36b9cc 0%, #258391 100%) !important; }
    .stat-card.bg-warning { background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%) !important; }
    .stat-card .stat-icon {
        font-size: 2rem;
        opacity: 0.3;
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
    }
    .stat-card .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        position: relative;
        z-index: 1;
    }
    .stat-card .stat-label {
        font-size: 0.7rem;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
        z-index: 1;
    }
    .document-card {
        border: 2px dashed #d1d3e2;
        border-radius: 8px;
        padding: 20px 15px;
        text-align: center;
        transition: all 0.2s ease;
        background: #f8f9fc;
        height: 100%;
    }
    .document-card:hover {
        border-color: #1cc88a;
        background: #eaecf4;
    }
    .document-card .doc-icon {
        font-size: 2rem;
        color: #1cc88a;
        margin-bottom: 10px;
    }
    .document-card .doc-name {
        font-weight: 600;
        color: #3a3b45;
        margin-bottom: 5px;
        font-size: 0.9rem;
    }
    .document-card .doc-size {
        font-size: 0.75rem;
        color: #858796;
    }
    .timeline {
        position: relative;
        padding-left: 25px;
    }
    .timeline::before {
        content: '';
        position: absolute;
        left: 8px;
        top: 5px;
        bottom: 5px;
        width: 2px;
        background: #e3e6f0;
    }
    .timeline-item {
        position: relative;
        padding-bottom: 15px;
        padding-left: 5px;
    }
    .timeline-item:last-child {
        padding-bottom: 0;
    }
    .timeline-item::before {
        content: '';
        position: absolute;
        left: -21px;
        top: 5px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #1cc88a;
        border: 2px solid white;
        box-shadow: 0 0 0 2px #1cc88a;
    }
    .timeline-item.completed::before { background: #1cc88a; box-shadow: 0 0 0 2px #1cc88a; }
    .timeline-item.rejected::before { background: #e74a3b; box-shadow: 0 0 0 2px #e74a3b; }
    .timeline-item.current::before { background: #f6c23e; box-shadow: 0 0 0 2px #f6c23e; }
    .timeline-item strong {
        font-size: 0.85rem;
        color: #3a3b45;
    }
    .timeline-item p {
        font-size: 0.75rem;
        color: #858796;
        margin: 0;
    }
    .action-btn {
        border-radius: 8px;
        padding: 10px 15px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.2s ease;
    }
    .action-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }
    .motivation-letter {
        background: #f8f9fc;
        border-left: 4px solid #1cc88a;
        border-radius: 0 8px 8px 0;
        padding: 20px;
        font-style: italic;
        line-height: 1.7;
        color: #5a5c69;
    }
    .gpa-circle {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        font-weight: 700;
        margin: 0 auto;
        color: white;
    }
    .gpa-excellent { background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); }
    .gpa-good { background: linear-gradient(135deg, #36b9cc 0%, #258391 100%); }
    .gpa-average { background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); }
    .placement-progress {
        height: 8px;
        border-radius: 4px;
        background: #e3e6f0;
        overflow: hidden;
    }
    .placement-progress .progress-bar {
        border-radius: 4px;
        background: linear-gradient(90deg, #1cc88a 0%, #13855c 100%);
    }
    .opacity-75 {
        opacity: 0.75;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Back Button -->
    <div class="mb-3">
        <a href="{{ route('internship.admin.applications.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Back to Applications
        </a>
    </div>

    <!-- Profile Header -->
    <div class="profile-header">
        <div class="row align-items-center">
            <div class="col-auto">
                <div class="profile-avatar">
                    {{ strtoupper(substr($application->nickname ?? $application->user->name ?? 'U', 0, 1)) }}
                </div>
            </div>
            <div class="col">
                <h4 class="mb-1 font-weight-bold text-white">{{ $application->nickname ?? $application->user->name }}</h4>
                <p class="mb-2 small opacity-75">
                    <a href="mailto:{{ $application->email ?? $application->user->email }}" class="text-white text-decoration-none">
                        <i class="fas fa-envelope mr-1"></i> {{ $application->email ?? $application->user->email }}
                    </a>
                    @if($application->phone)
                    <span class="mx-2">|</span>
                    @php
                        $phone = preg_replace('/[^0-9]/', '', $application->phone);
                        if (substr($phone, 0, 1) == '0') {
                            $phone = '62' . substr($phone, 1);
                        }
                    @endphp
                    <a href="https://wa.me/{{ $phone }}" target="_blank" class="text-white text-decoration-none">
                        <i class="fab fa-whatsapp mr-1"></i> {{ $application->phone }}
                    </a>
                    @endif
                </p>
                <div class="d-flex align-items-center flex-wrap small">
                    <span class="mr-3">
                        <i class="fas fa-hashtag mr-1"></i>{{ $application->application_number }}
                    </span>
                    <span class="mr-3">
                        <i class="fas fa-calendar mr-1"></i>Applied {{ $application->created_at->diffForHumans() }}
                    </span>
                    @php
                        $statusClasses = [
                            'pending' => 'badge-warning',
                            'reviewed' => 'badge-info', 
                            'interview' => 'badge-primary',
                            'accepted' => 'badge-success',
                            'rejected' => 'badge-danger'
                        ];
                        $statusLabels = [
                            'pending' => 'Pending Review',
                            'reviewed' => 'Under Review',
                            'interview' => 'Interview Scheduled',
                            'accepted' => 'Accepted',
                            'rejected' => 'Rejected'
                        ];
                    @endphp
                    <span class="badge {{ $statusClasses[$application->status] ?? 'badge-secondary' }} status-badge-lg">
                        {{ $statusLabels[$application->status] ?? ucfirst($application->status) }}
                    </span>
                </div>
            </div>
            <div class="col-auto text-right d-none d-lg-block">
                <div class="text-center text-white">
                    <div class="h5 mb-0 font-weight-bold">{{ $application->position->title ?? 'N/A' }}</div>
                    <small class="opacity-75">Applied Position</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row">
        <div class="col-6 col-md-3 mb-3">
            <div class="stat-card bg-primary">
                <i class="fas fa-clock stat-icon"></i>
                <div class="stat-value">{{ $application->created_at->diffInDays(now()) }}</div>
                <div class="stat-label">Days Since Applied</div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="stat-card bg-success">
                <i class="fas fa-graduation-cap stat-icon"></i>
                @php
                    $gpa = $application->gpa ?? 0;
                @endphp
                <div class="stat-value">{{ number_format($gpa, 2) }}</div>
                <div class="stat-label">GPA Score</div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="stat-card bg-info">
                <i class="fas fa-book stat-icon"></i>
                <div class="stat-value">{{ $application->semester ?? '-' }}</div>
                <div class="stat-label">Semester</div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="stat-card bg-warning">
                <i class="fas fa-calendar-check stat-icon"></i>
                <div class="stat-value">{{ $application->available_start_date ? $application->available_start_date->format('d M') : '-' }}</div>
                <div class="stat-label">Available Start</div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Personal Information -->
            <div class="card info-card">
                <div class="card-header">
                    <h6 class="font-weight-bold text-success mb-0">
                        <i class="fas fa-user-circle mr-2"></i>Personal Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="label">Full Name</div>
                                <div class="value">{{ $application->full_name ?? $application->user->name ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="label">Date of Birth</div>
                                <div class="value">
                                    @if($application->date_of_birth)
                                        {{ $application->date_of_birth->format('d M Y') }}
                                        <small class="text-muted">({{ $application->date_of_birth->age }} years old)</small>
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="info-item">
                                <div class="label">Address</div>
                                <div class="value">{{ $application->address ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Education Information -->
            <div class="card info-card mb-4">
                <div class="card-header">
                    <h6 class="font-weight-bold text-success mb-0">
                        <i class="fas fa-graduation-cap mr-2"></i>Education Background
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center mb-3">
                            @php
                                $gpa = $application->gpa ?? 0;
                                $gpaClass = $gpa >= 3.5 ? 'gpa-excellent' : ($gpa >= 3.0 ? 'gpa-good' : 'gpa-average');
                            @endphp
                            <div class="gpa-circle {{ $gpaClass }}">
                                {{ number_format($gpa, 2) }}
                            </div>
                            <small class="text-muted mt-2 d-block">GPA Score</small>
                        </div>
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <div class="label">Education Level</div>
                                        <div class="value">{{ ucfirst($application->education_level ?? '-') }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <div class="label">Current Semester</div>
                                        <div class="value">Semester {{ $application->semester ?? '-' }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <div class="label">Institution</div>
                                        <div class="value">{{ $application->institution_name ?? '-' }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <div class="label">Major / Program</div>
                                        <div class="value">{{ $application->major ?? '-' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Motivation Letter -->
            @if($application->motivation_letter)
            <div class="card info-card mb-4">
                <div class="card-header">
                    <h6 class="font-weight-bold text-primary mb-0">
                        <i class="fas fa-heart mr-2"></i>Motivation Letter
                    </h6>
                </div>
                <div class="card-body">
                    <div class="motivation-letter">
                        {{ $application->motivation_letter }}
                    </div>
                </div>
            </div>
            @endif

            <!-- Documents -->
            <div class="card info-card mb-4">
                <div class="card-header">
                    <h6 class="font-weight-bold text-success mb-0">
                        <i class="fas fa-folder-open mr-2"></i>Submitted Documents
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if($application->cv_file)
                        <div class="col-md-4 mb-3">
                            <a href="{{ Storage::url($application->cv_file) }}" target="_blank" class="text-decoration-none">
                                <div class="document-card">
                                    <i class="fas fa-file-pdf doc-icon"></i>
                                    <div class="doc-name">Curriculum Vitae</div>
                                    <div class="doc-size">PDF Document</div>
                                    <span class="badge badge-primary mt-2">
                                        <i class="fas fa-download mr-1"></i>Download
                                    </span>
                                </div>
                            </a>
                        </div>
                        @endif

                        @if($application->cover_letter)
                        <div class="col-md-4 mb-3">
                            <a href="{{ Storage::url($application->cover_letter) }}" target="_blank" class="text-decoration-none">
                                <div class="document-card">
                                    <i class="fas fa-file-alt doc-icon"></i>
                                    <div class="doc-name">Cover Letter</div>
                                    <div class="doc-size">PDF Document</div>
                                    <span class="badge badge-primary mt-2">
                                        <i class="fas fa-download mr-1"></i>Download
                                    </span>
                                </div>
                            </a>
                        </div>
                        @endif

                        @if($application->transcript_file)
                        <div class="col-md-4 mb-3">
                            <a href="{{ Storage::url($application->transcript_file) }}" target="_blank" class="text-decoration-none">
                                <div class="document-card">
                                    <i class="fas fa-file-invoice doc-icon"></i>
                                    <div class="doc-name">Academic Transcript</div>
                                    <div class="doc-size">PDF Document</div>
                                    <span class="badge badge-primary mt-2">
                                        <i class="fas fa-download mr-1"></i>Download
                                    </span>
                                </div>
                            </a>
                        </div>
                        @endif

                        @if($application->certificate_file)
                        <div class="col-md-4 mb-3">
                            <a href="{{ Storage::url($application->certificate_file) }}" target="_blank" class="text-decoration-none">
                                <div class="document-card">
                                    <i class="fas fa-certificate doc-icon"></i>
                                    <div class="doc-name">Certificates</div>
                                    <div class="doc-size">PDF Document</div>
                                    <span class="badge badge-primary mt-2">
                                        <i class="fas fa-download mr-1"></i>Download
                                    </span>
                                </div>
                            </a>
                        </div>
                        @endif

                        @if($application->portfolio_url)
                        <div class="col-md-4 mb-3">
                            <a href="{{ $application->portfolio_url }}" target="_blank" class="text-decoration-none">
                                <div class="document-card">
                                    <i class="fas fa-globe doc-icon"></i>
                                    <div class="doc-name">Portfolio Website</div>
                                    <div class="doc-size">External Link</div>
                                    <span class="badge badge-info mt-2">
                                        <i class="fas fa-external-link-alt mr-1"></i>Visit
                                    </span>
                                </div>
                            </a>
                        </div>
                        @endif

                        @if(!$application->cv_file && !$application->cover_letter_file && !$application->transcript_file && !$application->certificate_file && !$application->portfolio_url)
                        <div class="col-12 text-center py-4">
                            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No documents submitted</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Placement Information (if accepted) -->
            @if($application->status == 'accepted' && $application->placement)
            <div class="card info-card mb-4 border-left-success" style="border-left: 4px solid #1cc88a;">
                <div class="card-header bg-success text-white">
                    <h6 class="font-weight-bold mb-0">
                        <i class="fas fa-briefcase mr-2"></i>Internship Placement
                    </h6>
                </div>
                <div class="card-body">
                    @php
                        $startDate = $application->placement->start_date ? \Carbon\Carbon::parse($application->placement->start_date) : null;
                        $endDate = $application->placement->end_date ? \Carbon\Carbon::parse($application->placement->end_date) : null;
                        $today = now();
                        
                        $totalDays = $startDate && $endDate ? $startDate->diffInDays($endDate) : 1;
                        $elapsedDays = $startDate ? $startDate->diffInDays($today) : 0;
                        $progress = $totalDays > 0 ? min(100, round(($elapsedDays / $totalDays) * 100)) : 0;
                        $remainingDays = $endDate && $endDate->isFuture() ? $today->diffInDays($endDate) : 0;
                    @endphp
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="label">Supervisor</div>
                                <div class="value">
                                    <i class="fas fa-user-tie mr-2 text-primary"></i>
                                    {{ $application->placement->supervisor->name ?? '-' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="label">Department</div>
                                <div class="value">
                                    <i class="fas fa-building mr-2 text-primary"></i>
                                    {{ $application->placement->department->name ?? '-' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="label">Start Date</div>
                                <div class="value">
                                    <i class="fas fa-calendar-alt mr-2 text-success"></i>
                                    {{ $startDate ? $startDate->format('d M Y') : '-' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="label">End Date</div>
                                <div class="value">
                                    <i class="fas fa-calendar-check mr-2 text-danger"></i>
                                    {{ $endDate ? $endDate->format('d M Y') : '-' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="font-weight-bold">Internship Progress</span>
                            <span class="badge badge-{{ $progress >= 100 ? 'success' : 'primary' }}">{{ $progress }}%</span>
                        </div>
                        <div class="placement-progress">
                            <div class="progress-bar" style="width: {{ $progress }}%"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <small class="text-muted">{{ $elapsedDays }} days completed</small>
                            <small class="text-muted">{{ $remainingDays }} days remaining</small>
                        </div>
                    </div>

                    <div class="text-center">
                        <a href="{{ route('internship.admin.placements.show', $application->placement) }}" class="btn btn-success action-btn">
                            <i class="fas fa-eye mr-2"></i>View Full Placement Details
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Rejection Reason (if rejected) -->
            @if($application->status == 'rejected' && $application->rejected_reason)
            <div class="card info-card mb-4 border-left-danger" style="border-left: 4px solid #e74a3b;">
                <div class="card-header bg-danger text-white">
                    <h6 class="font-weight-bold mb-0">
                        <i class="fas fa-times-circle mr-2"></i>Rejection Details
                    </h6>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $application->rejected_reason }}</p>
                </div>
            </div>
            @endif

            <!-- Internal Notes -->
            @if($application->review_notes)
            <div class="card info-card mb-4">
                <div class="card-header">
                    <h6 class="font-weight-bold text-primary mb-0">
                        <i class="fas fa-sticky-note mr-2"></i>Internal Notes
                    </h6>
                </div>
                <div class="card-body">
                    <div class="bg-light p-3 rounded">
                        {{ $application->review_notes }}
                    </div>
                    @if($application->reviewer)
                    <small class="text-muted mt-2 d-block">
                        <i class="fas fa-user mr-1"></i>Reviewed by {{ $application->reviewer->name }} 
                        @if($application->reviewed_at)
                        on {{ $application->reviewed_at->format('d M Y H:i') }}
                        @endif
                    </small>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Actions Card -->
            <div class="card info-card mb-4">
                <div class="card-header">
                    <h6 class="font-weight-bold text-success mb-0">
                        <i class="fas fa-cogs mr-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    @if(in_array($application->status, ['pending', 'reviewed', 'interview']))
                    <button type="button" class="btn btn-success w-100 mb-3 action-btn" data-toggle="modal" data-target="#acceptApplicationModal">
                        <i class="fas fa-check-circle mr-2"></i>Accept Application
                    </button>

                    @if($application->status != 'interview')
                    <button type="button" class="btn btn-info w-100 mb-3 action-btn" data-toggle="modal" data-target="#scheduleInterviewModal">
                        <i class="fas fa-calendar-alt mr-2"></i>Schedule Interview
                    </button>
                    @endif

                    <button type="button" class="btn btn-danger w-100 mb-3 action-btn" data-toggle="modal" data-target="#rejectApplicationModal">
                        <i class="fas fa-times-circle mr-2"></i>Reject Application
                    </button>
                    @endif

                    @if($application->status == 'pending')
                    <form action="{{ route('internship.admin.applications.review', $application) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-info w-100 action-btn">
                            <i class="fas fa-search mr-2"></i>Mark as Reviewed
                        </button>
                    </form>
                    @endif

                    @if($application->status == 'accepted')
                    <div class="alert alert-success text-center mb-3">
                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                        <p class="mb-0 font-weight-bold">Application Accepted</p>
                        <small>{{ $application->accepted_at ? $application->accepted_at->format('d M Y H:i') : '' }}</small>
                    </div>
                    <hr>
                    <p class="small text-muted text-center mb-2"><i class="fas fa-undo mr-1"></i>Reverse Decision (Optional)</p>
                    <button type="button" class="btn btn-outline-danger w-100 action-btn" data-toggle="modal" data-target="#rejectApplicationModal">
                        <i class="fas fa-times-circle mr-2"></i>Reject Instead
                    </button>
                    @endif

                    @if($application->status == 'rejected')
                    <div class="alert alert-danger text-center mb-3">
                        <i class="fas fa-times-circle fa-2x mb-2"></i>
                        <p class="mb-0 font-weight-bold">Application Rejected</p>
                    </div>
                    <hr>
                    <p class="small text-muted text-center mb-2"><i class="fas fa-undo mr-1"></i>Reverse Decision (Optional)</p>
                    <button type="button" class="btn btn-outline-success w-100 action-btn" data-toggle="modal" data-target="#acceptApplicationModal">
                        <i class="fas fa-check-circle mr-2"></i>Accept Instead
                    </button>
                    @endif
                </div>
            </div>

            <!-- Position Details -->
            <div class="card info-card mb-4">
                <div class="card-header">
                    <h6 class="font-weight-bold text-success mb-0">
                        <i class="fas fa-briefcase mr-2"></i>Position Details
                    </h6>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold mb-3">{{ $application->position->title ?? 'N/A' }}</h6>
                    
                    <div class="info-item">
                        <div class="label">Department</div>
                        <div class="value">{{ $application->position->department->name ?? '-' }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="label">Duration</div>
                        <div class="value">{{ $application->position->duration_months ?? '-' }} Months</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="label">Available Slots</div>
                        <div class="value">
                            <span class="badge badge-{{ ($application->position->available_slots ?? 0) > 0 ? 'success' : 'danger' }}">
                                {{ $application->position->available_slots ?? 0 }} remaining
                            </span>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="label">Monthly Allowance</div>
                        <div class="value text-success font-weight-bold">
                            Rp {{ number_format($application->position->allowance_amount ?? 0, 0, ',', '.') }}
                        </div>
                    </div>

                    @if($application->position->application_deadline)
                    <div class="info-item">
                        <div class="label">Application Deadline</div>
                        <div class="value">
                            {{ \Carbon\Carbon::parse($application->position->application_deadline)->format('d M Y') }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Application Timeline -->
            <div class="card info-card mb-4">
                <div class="card-header">
                    <h6 class="font-weight-bold text-success mb-0">
                        <i class="fas fa-history mr-2"></i>Application Timeline
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item {{ $application->status != 'pending' ? 'completed' : 'current' }}">
                            <strong>Application Submitted</strong>
                            <p class="text-muted mb-0 small">{{ $application->created_at->format('d M Y H:i') }}</p>
                        </div>
                        
                        @if($application->reviewed_at || in_array($application->status, ['reviewed', 'interview', 'accepted', 'rejected']))
                        <div class="timeline-item {{ in_array($application->status, ['interview', 'accepted']) ? 'completed' : ($application->status == 'rejected' ? 'rejected' : 'current') }}">
                            <strong>Application Reviewed</strong>
                            <p class="text-muted mb-0 small">
                                {{ $application->reviewed_at ? $application->reviewed_at->format('d M Y H:i') : 'Processing...' }}
                            </p>
                        </div>
                        @endif

                        @if($application->interview_date)
                        <div class="timeline-item {{ $application->status == 'accepted' ? 'completed' : 'current' }}">
                            <strong>Interview Scheduled</strong>
                            <p class="text-muted mb-0 small">{{ $application->interview_date->format('d M Y H:i') }}</p>
                        </div>
                        @endif

                        @if($application->status == 'accepted')
                        <div class="timeline-item completed">
                            <strong>Application Accepted</strong>
                            <p class="text-muted mb-0 small">
                                {{ $application->accepted_at ? $application->accepted_at->format('d M Y H:i') : '' }}
                            </p>
                        </div>
                        @endif

                        @if($application->status == 'rejected')
                        <div class="timeline-item rejected">
                            <strong>Application Rejected</strong>
                            <p class="text-muted mb-0 small">Rejected</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Interview Info -->
            @if($application->interview_date)
            <div class="card info-card mb-4 border-left-primary" style="border-left: 4px solid #4e73df;">
                <div class="card-header bg-primary text-white">
                    <h6 class="font-weight-bold mb-0">
                        <i class="fas fa-calendar-check mr-2"></i>Interview Schedule
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-video fa-3x text-primary mb-2"></i>
                        <h4 class="font-weight-bold">{{ $application->interview_date->format('d M Y') }}</h4>
                        <p class="text-muted mb-0">{{ $application->interview_date->format('H:i') }} WIB</p>
                    </div>
                    @if($application->interview_notes)
                    <div class="bg-light p-3 rounded">
                        <small class="text-muted d-block mb-1">Notes:</small>
                        {{ $application->interview_notes }}
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Accept Application Modal -->
<div class="modal fade" id="acceptApplicationModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-check-circle mr-2"></i>Accept Application</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('internship.admin.applications.accept', $application) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(28, 200, 138, 0.1);">
                            <i class="fas fa-user-check fa-2x text-success"></i>
                        </div>
                        <h6 class="mt-3 font-weight-bold">{{ $application->full_name ?? $application->user->name }}</h6>
                        <p class="text-muted small mb-0">{{ $application->position->title ?? 'N/A' }}</p>
                    </div>
                    
                    <div class="alert alert-info small py-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        This will create a placement record and assign the intern to the selected supervisor.
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Assign Supervisor <span class="text-danger">*</span></label>
                        <select name="supervisor_id" class="form-control form-control-sm" required>
                            <option value="">-- Select Supervisor --</option>
                            @php
                                $supervisors = \App\Models\User::whereHas('roles', function($q) {
                                    $q->where('name', 'Supervisor');
                                })->get();
                            @endphp
                            @foreach($supervisors as $supervisor)
                            <option value="{{ $supervisor->id }}">{{ $supervisor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fas fa-check mr-1"></i>Accept & Create Placement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Application Modal -->
<div class="modal fade" id="rejectApplicationModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-times-circle mr-2"></i>Reject Application</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('internship.admin.applications.reject', $application) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(231, 74, 59, 0.1);">
                            <i class="fas fa-user-times fa-2x text-danger"></i>
                        </div>
                        <h6 class="mt-3 font-weight-bold">{{ $application->full_name ?? $application->user->name }}</h6>
                        <p class="text-muted small mb-0">{{ $application->position->title ?? 'N/A' }}</p>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Rejection Reason <span class="text-danger">*</span></label>
                        <textarea name="reason" class="form-control form-control-sm" rows="4" placeholder="Please provide a clear reason for rejection..." required></textarea>
                        <small class="text-muted">This will be recorded for internal reference.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-times mr-1"></i>Reject Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Schedule Interview Modal -->
<div class="modal fade" id="scheduleInterviewModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);">
                <h5 class="modal-title text-white"><i class="fas fa-calendar-alt  mr-2"></i>Schedule Interview</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('internship.admin.applications.schedule-interview', $application) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(28, 200, 138, 0.1);">
                            <i class="fas fa-video fa-2x text-success"></i>
                        </div>
                        <h6 class="mt-3 font-weight-bold">{{ $application->full_name ?? $application->user->name }}</h6>
                        <p class="text-muted small mb-0">{{ $application->position->title ?? 'N/A' }}</p>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Interview Date & Time <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="interview_date" class="form-control form-control-sm" required min="{{ now()->format('Y-m-d\TH:i') }}">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Link Meet <span class="text-danger">*</span></label>
                        <input type="url" name="interview_notes" class="form-control form-control-sm" placeholder="https://meet.google.com/..." required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fas fa-calendar-check mr-1"></i>Schedule Interview
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
