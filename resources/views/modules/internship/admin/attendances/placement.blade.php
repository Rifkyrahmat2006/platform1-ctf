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
                <i class="fas fa-calendar-check me-2"></i>{{ $placement->intern->name }}'s Attendance
            </h1>
            <p class="text-muted mb-0">
                <i class="fas fa-sitemap me-1"></i>{{ $placement->application->position->department->name ?? 'N/A' }} • 
                {{ $placement->start_date->format('M d, Y') }} - {{ $placement->end_date->format('M d, Y') }}
            </p>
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

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Days</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $attendances->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Present</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $attendances->where('status', 'present')->count() }}</div>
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
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Late</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $attendances->where('status', 'late')->count() }}</div>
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
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Absent</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $attendances->where('status', 'absent')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Progress -->
    @php
        $present = $attendances->whereIn('status', ['present', 'late'])->count();
        $total = $attendances->count();
        $rate = $total > 0 ? ($present / $total) * 100 : 0;
        $rateClass = $rate >= 90 ? 'success' : ($rate >= 75 ? 'warning' : 'danger');
    @endphp
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Attendance Rate</h6>
        </div>
        <div class="card-body">
            <h4 class="small font-weight-bold">Attendance Performance 
                <span class="float-right">{{ number_format($rate, 1) }}%</span>
            </h4>
            <div class="progress mb-4" style="height: 25px;">
                <div class="progress-bar bg-{{ $rateClass }}" role="progressbar" style="width: {{ $rate }}%" aria-valuenow="{{ $rate }}" aria-valuemin="0" aria-valuemax="100">
                    {{ number_format($rate, 1) }}%
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Records -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Attendance History</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th>Date</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Work Hours</th>
                            <th>Status</th>
                            <th>Approval</th>
                            <th>Location</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $att)
                        <tr>
                            <td>
                                <strong>{{ $att->attendance_date->format('d M Y') }}</strong><br>
                                <small class="text-muted">{{ $att->attendance_date->format('l') }}</small>
                            </td>
                            <td>
                                @if($att->check_in_time)
                                <i class="fas fa-sign-in-alt text-success me-1"></i>
                                {{ \Carbon\Carbon::parse($att->check_in_time)->format('H:i') }}
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($att->check_out_time)
                                <i class="fas fa-sign-out-alt text-danger me-1"></i>
                                {{ \Carbon\Carbon::parse($att->check_out_time)->format('H:i') }}
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($att->work_hours)
                                <span class="badge badge-info">{{ number_format($att->work_hours, 1) }} hrs</span>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($att->status == 'present')
                                <span class="badge badge-success"><i class="fas fa-check me-1"></i>Present</span>
                                @elseif($att->status == 'late')
                                <span class="badge badge-warning"><i class="fas fa-clock me-1"></i>Late</span>
                                @elseif($att->status == 'absent')
                                <span class="badge badge-danger"><i class="fas fa-times me-1"></i>Absent</span>
                                @elseif($att->status == 'sick')
                                <span class="badge badge-info"><i class="fas fa-file-medical me-1"></i>Sick</span>
                                @elseif($att->status == 'permission')
                                <span class="badge badge-primary"><i class="fas fa-file-signature me-1"></i>Permission</span>
                                @elseif($att->status == 'excused')
                                <span class="badge badge-secondary"><i class="fas fa-user-shield me-1"></i>Excused</span>
                                @else
                                <span class="badge badge-secondary">{{ ucfirst($att->status) }}</span>
                                @endif
                            </td>
                            <td>
                                @if(!$att->is_approved)
                                    <span class="badge badge-warning">
                                        <i class="fas fa-hourglass-half me-1"></i>Pending
                                    </span>
                                @else
                                    <span class="badge badge-success">
                                        <i class="fas fa-check-circle me-1"></i>Approved
                                    </span>
                                    @if($att->approver)
                                    <small class="d-block text-muted mt-1">
                                        {{ $att->approver->name }}
                                    </small>
                                    @endif
                                @endif
                            </td>
                            <td>
                                @if($att->location)
                                <small><i class="fas fa-map-marker-alt text-muted me-1"></i>{{ $att->location }}</small>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($att->notes)
                                <small>{{ Str::limit($att->notes, 30) }}</small>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if(!$att->is_approved)
                                <div class="btn-group btn-group-sm">
                                    <form action="{{ route('internship.admin.attendances.approve', $att) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm" title="Approve" onclick="return confirm('Approve this attendance?')">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    @if(in_array($att->status, ['sick', 'permission', 'excused']))
                                    <form action="{{ route('internship.admin.attendances.reject', $att) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm" title="Reject" onclick="return confirm('Reject this request? This will delete the record.')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                                @else
                                <span class="text-success">
                                    <i class="fas fa-check-circle"></i>
                                </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No attendance records found</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary {
    border-left: 4px solid #4e73df !important;
}
.border-left-success {
    border-left: 4px solid #1cc88a !important;
}
.border-left-warning {
    border-left: 4px solid #f6c23e !important;
}
.border-left-danger {
    border-left: 4px solid #e74a3b !important;
}
</style>
@endsection
