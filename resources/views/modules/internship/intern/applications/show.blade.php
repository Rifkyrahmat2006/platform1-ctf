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
    .btn-back {
        background: #f8f9fc;
        border: 1px solid #e3e6f0;
        color: #5a5c69;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 8px;
    }
    .btn-back:hover {
        background: #eaecf4;
        color: #3a3b45;
    }
    
    .main-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
    }
    .main-card .card-header {
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        color: white;
        padding: 1.25rem 1.5rem;
    }
    .main-card .card-header h6 {
        font-weight: 700;
        font-size: 1rem;
    }
    .main-card .card-body {
        padding: 1.5rem;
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
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .info-item {
        background: #f8f9fc;
        padding: 1rem;
        border-radius: 10px;
        border-left: 4px solid #1cc88a;
    }
    .info-item label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #858796;
        font-weight: 700;
        margin-bottom: 0.25rem;
        display: block;
    }
    .info-item p {
        margin: 0;
        font-weight: 600;
        color: #3a3b45;
        font-size: 0.95rem;
    }
    
    .position-card {
        background: linear-gradient(135deg, #f8f9fc 0%, #eef0f5 100%);
        border: none;
        border-radius: 12px;
        margin-bottom: 1.5rem;
    }
    .position-card .card-body {
        padding: 1.25rem;
    }
    .position-card h6 {
        color: #1cc88a;
        font-weight: 700;
        margin-bottom: 0.75rem;
    }
    .position-card .detail-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 4px 0;
        font-size: 0.9rem;
        color: #5a5c69;
    }
    .position-card .detail-item i {
        color: #1cc88a;
        width: 18px;
    }
    
    .document-section {
        margin-bottom: 1.5rem;
    }
    .document-section label {
        font-weight: 700;
        color: #3a3b45;
        margin-bottom: 0.75rem;
        display: block;
    }
    .btn-document {
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 8px;
        transition: all 0.3s;
    }
    .btn-document:hover {
        background: linear-gradient(135deg, #17a673 0%, #0f6848 100%);
        color: white;
        transform: scale(1.02);
    }
    
    .alert-success-custom {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        border: none;
        border-left: 5px solid #1cc88a;
        border-radius: 10px;
        padding: 1.25rem;
    }
    .alert-success-custom i {
        color: #1cc88a;
        font-size: 1.5rem;
    }
    
    .alert-danger-custom {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        border: none;
        border-left: 5px solid #e74a3b;
        border-radius: 10px;
        padding: 1.25rem;
    }
    .alert-danger-custom i {
        color: #e74a3b;
        font-size: 1.5rem;
    }
    
    .btn-withdraw {
        background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 12px 24px;
        border-radius: 8px;
    }
    .btn-withdraw:hover {
        background: linear-gradient(135deg, #c82333 0%, #a71d2a 100%);
        color: white;
    }
    
    .interview-section {
        background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        color: white;
        position: relative;
        overflow: hidden;
    }
    .interview-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }
    .interview-section .interview-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 1rem;
    }
    .interview-section .interview-icon {
        width: 50px;
        height: 50px;
        background: rgba(255,255,255,0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
    }
    .interview-section .interview-title {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.85;
    }
    .interview-section .interview-label {
        font-size: 1.1rem;
        font-weight: 700;
    }
    .interview-section .interview-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .interview-section .detail-box {
        background: rgba(255,255,255,0.15);
        border-radius: 8px;
        padding: 0.75rem;
        text-align: center;
    }
    .interview-section .detail-box .label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        opacity: 0.85;
    }
    .interview-section .detail-box .value {
        font-size: 1rem;
        font-weight: 700;
    }
    .btn-join-meeting {
        background: white;
        color: #f6c23e;
        font-weight: 700;
        padding: 12px 24px;
        border-radius: 25px;
        border: none;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-join-meeting:hover {
        background: #f8f9fc;
        color: #dda20a;
        transform: scale(1.03);
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 page-title"><i class="fas fa-file-alt"></i>Application Details</h1>
        <a href="{{ route('internship.intern.applications.index') }}" class="btn btn-back">
            <i class="fas fa-arrow-left mr-1"></i>Back to Applications
        </a>
    </div>

    <div class="card main-card shadow mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="m-0"><i class="fas fa-briefcase mr-2"></i>{{ $application->position->title }}</h6>
            <div>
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
        </div>
        <div class="card-body">
            <!-- Application Info Grid -->
            <div class="info-grid">
                <div class="info-item">
                    <label><i class="fas fa-hashtag mr-1"></i>Application Number</label>
                    <p>{{ $application->application_number }}</p>
                </div>
                <div class="info-item">
                    <label><i class="fas fa-user mr-1"></i>Nickname</label>
                    <p>{{ $application->nickname ?? '-' }}</p>
                </div>
                <div class="info-item">
                    <label><i class="fas fa-calendar-check mr-1"></i>Submitted Date</label>
                    <p>{{ $application->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
            
            <!-- Position Details -->
            <div class="document-section">
                <label><i class="fas fa-briefcase mr-2"></i>Position Details</label>
                <div class="card position-card">
                    <div class="card-body">
                        <h6>{{ $application->position->title }}</h6>
                        <div class="detail-item">
                            <i class="fas fa-building"></i>
                            <span>{{ $application->position->department->name ?? '-' }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>Duration: {{ $application->position->duration_months }} months</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-wallet"></i>
                            <span>Allowance: Rp {{ number_format($application->position->allowance_amount ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Interview Section -->
            @if($application->status == 'interview' && $application->interview_date)
            <div class="interview-section">
                <div class="interview-header">
                    <div class="interview-icon">
                        <i class="fas fa-video"></i>
                    </div>
                    <div>
                        <div class="interview-title">Upcoming Interview</div>
                        <div class="interview-label">You have been scheduled for an interview!</div>
                    </div>
                </div>
                <div class="interview-details">
                    <div class="detail-box">
                        <div class="label"><i class="fas fa-calendar-alt mr-1"></i> Date</div>
                        <div class="value">{{ $application->interview_date->format('d M Y') }}</div>
                    </div>
                    <div class="detail-box">
                        <div class="label"><i class="fas fa-clock mr-1"></i> Time</div>
                        <div class="value">{{ $application->interview_date->format('H:i') }} WIB</div>
                    </div>
                    <div class="detail-box">
                        <div class="label"><i class="fas fa-hourglass-half mr-1"></i> Day</div>
                        <div class="value">{{ $application->interview_date->format('l') }}</div>
                    </div>
                </div>
                @if($application->interview_notes)
                <div class="text-center">
                    <a href="{{ $application->interview_notes }}" target="_blank" class="btn btn-join-meeting">
                        <i class="fas fa-video"></i> Join Google Meet
                    </a>
                </div>
                @endif
            </div>
            @endif

            <!-- Documents Section -->
            <div class="row">
                <div class="col-md-6">
                    <div class="document-section">
                        <label><i class="fas fa-envelope-open-text mr-2"></i>Cover Letter</label>
                        <a href="{{ Storage::url($application->cover_letter) }}" target="_blank" class="btn btn-document">
                            <i class="fas fa-file-pdf mr-1"></i>View Cover Letter
                        </a>
                    </div>
                </div>
                @if($application->cv_file)
                <div class="col-md-6">
                    <div class="document-section">
                        <label><i class="fas fa-file-alt mr-2"></i>Curriculum Vitae</label>
                        <a href="{{ Storage::url($application->cv_file) }}" target="_blank" class="btn btn-document">
                            <i class="fas fa-download mr-1"></i>Download CV
                        </a>
                    </div>
                </div>
                @endif
            </div>

            <!-- Status Alerts -->
            @if($application->status == 'accepted')
            <div class="alert alert-success-custom d-flex align-items-center">
                <i class="fas fa-check-circle mr-3"></i>
                <div>
                    <strong>Congratulations!</strong><br>
                    Your application has been accepted. Please wait for further instructions from the HR team.
                </div>
            </div>
            @elseif($application->status == 'rejected')
            <div class="alert alert-danger-custom d-flex align-items-center">
                <i class="fas fa-times-circle mr-3"></i>
                <div>
                    <strong>Application Not Successful</strong><br>
                    Unfortunately, your application was not successful this time. Please feel free to apply for other positions.
                </div>
            </div>
            @endif

            <!-- Withdraw Button -->
            @if(in_array($application->status, ['pending', 'reviewed']))
            <div class="mt-4 pt-3 border-top">
                <button type="button" class="btn btn-withdraw" data-toggle="modal" data-target="#withdrawModal">
                    <i class="fas fa-times mr-1"></i>Withdraw Application
                </button>

                <!-- Withdraw Modal -->
                <div class="modal fade" id="withdrawModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title"><i class="fas fa-exclamation-triangle mr-2"></i>Confirm Withdrawal</h5>
                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <p>Are you sure you want to withdraw your application for <strong>{{ $application->position->title }}</strong>?</p>
                                <p class="small text-muted mb-0">This action cannot be undone. You will need to re-apply if you change your mind.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <form action="{{ route('internship.intern.applications.withdraw', $application) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">Yes, Withdraw Application</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
