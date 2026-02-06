@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <a href="{{ route('internship.admin.attendances.index') }}" class="btn btn-link text-decoration-none p-0 mb-2">
                <i class="fas fa-arrow-left me-1"></i>Back to Attendance
            </a>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-clipboard-list me-2"></i>Pending Attendance Approvals
            </h1>
        </div>
        <div>
            <span class="badge badge-warning badge-lg px-3 py-2">
                {{ $pendingRequests->count() }} Pending
            </span>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <div class="row">
        @forelse($pendingRequests as $request)
        <div class="col-lg-6 mb-4">
            <div class="card shadow border-0 h-100 request-card">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-user me-2"></i>{{ $request->placement->intern->name }}
                            </h6>
                            <small class="text-muted">
                                <i class="fas fa-building me-1"></i>{{ $request->placement->application->position->department->name ?? 'N/A' }}
                            </small>
                        </div>
                        <div>
                            @if($request->status == 'sick')
                            <span class="badge badge-info badge-lg px-3 py-2">
                                <i class="fas fa-file-medical me-1"></i>Sick Leave
                            </span>
                            @elseif($request->status == 'permission')
                            <span class="badge badge-primary badge-lg px-3 py-2">
                                <i class="fas fa-file-signature me-1"></i>Permission
                            </span>
                            @elseif($request->status == 'excused')
                            <span class="badge badge-secondary badge-lg px-3 py-2">
                                <i class="fas fa-user-shield me-1"></i>Excused
                            </span>
                            @elseif($request->status == 'present')
                            <span class="badge badge-success badge-lg px-3 py-2">
                                <i class="fas fa-check me-1"></i>Present
                            </span>
                            @elseif($request->status == 'late')
                            <span class="badge badge-warning badge-lg px-3 py-2">
                                <i class="fas fa-clock me-1"></i>Late
                            </span>
                            @else
                            <span class="badge badge-light badge-lg px-3 py-2">
                                {{ ucfirst($request->status) }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Date Info -->
                    <div class="mb-3 p-3 bg-light rounded">
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted d-block mb-1"><i class="fas fa-calendar-day me-1"></i>Requested Date</small>
                                <strong class="text-dark">{{ $request->attendance_date->format('l, d F Y') }}</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block mb-1"><i class="fas fa-clock me-1"></i>Submitted</small>
                                <strong class="text-dark">{{ $request->created_at->diffForHumans() }}</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Reason -->
                    @if($request->notes)
                    <div class="mb-3">
                        <label class="font-weight-bold text-dark mb-2">
                            <i class="fas fa-comment-alt me-1"></i>Reason/Notes:
                        </label>
                        <div class="p-3 bg-light rounded">
                            <p class="mb-0 text-dark">{{ $request->notes }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Attendance Details for Check-in/out -->
                    @if($request->check_in_time || $request->check_out_time)
                    <div class="mb-3">
                        <label class="font-weight-bold text-dark mb-2">
                            <i class="fas fa-clock me-1"></i>Time Details:
                        </label>
                        <div class="row">
                            @if($request->check_in_time)
                            <div class="col-6">
                                <small class="text-muted d-block">Check In</small>
                                <strong>{{ \Carbon\Carbon::parse($request->check_in_time)->format('H:i') }}</strong>
                            </div>
                            @endif
                            @if($request->check_out_time)
                            <div class="col-6">
                                <small class="text-muted d-block">Check Out</small>
                                <strong>{{ \Carbon\Carbon::parse($request->check_out_time)->format('H:i') }}</strong>
                            </div>
                            @endif
                            @if($request->work_hours)
                            <div class="col-12 mt-2">
                                <small class="text-muted d-block">Work Hours</small>
                                <strong>{{ number_format($request->work_hours, 1) }} hours</strong>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Additional Info -->
                    <div class="row mb-3">
                        <div class="col-6">
                            <small class="text-muted d-block"><i class="fas fa-network-wired me-1"></i>IP Address</small>
                            <span class="text-dark">{{ $request->check_in_ip ?? 'N/A' }}</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block"><i class="fas fa-calendar-plus me-1"></i>Created</small>
                            <span class="text-dark">{{ $request->created_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-top">
                    <div class="row">
                        <div class="col-6">
                            <form action="{{ route('internship.admin.attendances.reject', $request) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" 
                                        class="btn btn-danger btn-block"
                                        onclick="return confirm('Are you sure you want to reject this request? This action cannot be undone.')">
                                    <i class="fas fa-times-circle me-1"></i>Reject
                                </button>
                            </form>
                        </div>
                        <div class="col-6">
                            <form action="{{ route('internship.admin.attendances.approve', $request) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" 
                                        class="btn btn-success btn-block"
                                        onclick="return confirm('Approve this leave request?')">
                                    <i class="fas fa-check-circle me-1"></i>Approve
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
                <div class="card shadow border-0">
                <div class="card-body text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-check-double fa-5x text-success mb-4"></i>
                        <h3 class="text-gray-800">No Pending Approvals</h3>
                        <p class="text-muted mb-0">All attendance records have been approved.</p>
                    </div>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>

<style>
.request-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.request-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
}
.badge-lg {
    font-size: 0.85rem;
}
.empty-state {
    padding: 40px 20px;
}
</style>
@endsection
