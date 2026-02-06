@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.intern.home')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-calendar-check mr-2"></i>My Attendance
        </h1>
        <div>
            @if($placement)
            <a href="{{ route('internship.intern.attendances.request-leave.form') }}" class="btn btn-success shadow-sm">
                <i class="fas fa-file-medical mr-2"></i>Request Leave
            </a>
            <div class="text-muted small mt-2">
                <i class="fas fa-briefcase mr-1"></i>{{ $placement->application->position->title ?? 'N/A' }}
                <span class="mx-2">•</span>
                <i class="fas fa-building mr-1"></i>{{ $placement->application->position->department->name ?? 'N/A' }}
            </div>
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

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <!-- @if($placement) -->
    <!-- Pending Approval Alert -->
    <!-- @php
        $pendingApprovals = $attendances->where('is_approved', false);
    @endphp
    @if($pendingApprovals->count() > 0)
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-hourglass-half fa-2x mr-3"></i>
            <div>
                <strong>Pending Approvals:</strong> You have {{ $pendingApprovals->count() }} attendance record(s) awaiting admin approval.
                <div class="mt-1">
                    @foreach($pendingApprovals->take(5) as $pending)
                    <span class="badge badge-info mr-2">
                        {{ $pending->attendance_date->format('d M') }} - {{ ucfirst($pending->status) }}
                    </span>
                    @endforeach
                    @if($pendingApprovals->count() > 5)
                    <span class="badge badge-secondary">+{{ $pendingApprovals->count() - 5 }} more</span>
                    @endif
                </div>
            </div>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif -->

    <!-- Today's Check In/Out Card -->
    <div class="card shadow mb-4 border-0">
        <div class="card-header bg-gradient-success text-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-calendar-day mr-2"></i>Today's Attendance
                </h6>
                <span class="badge badge-light">{{ now()->format('l, d F Y') }}</span>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="row">
                <!-- Check In -->
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="card border-0 shadow-sm h-100 check-card">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <div class="icon-circle bg-success-soft mx-auto mb-3">
                                    <i class="fas fa-sign-in-alt fa-2x text-success"></i>
                                </div>
                                <h5 class="font-weight-bold mb-1">Check In</h5>
                                @if($todayAttendance && $todayAttendance->check_in_time)
                                <div class="display-4 text-success mb-2">{{ substr($todayAttendance->check_in_time, 0, 5) }}</div>
                                <span class="badge badge-success px-3 py-2">
                                    <i class="fas fa-check-circle mr-1"></i>Already checked in
                                </span>
                                <div class="mt-3 text-muted small">
                                    <i class="fas fa-map-marker-alt mr-1"></i>{{ $todayAttendance->location ?? 'Office' }}
                                    @if($todayAttendance->status == 'late')
                                    <div class="mt-1">
                                        <span class="badge badge-warning">Arrived Late</span>
                                    </div>
                                    @endif
                                </div>
                                @else
                                <p class="text-muted mb-3">You haven't checked in yet today</p>
                                <form action="{{ route('internship.intern.attendances.check-in') }}" method="POST" id="checkInForm">
                                    @csrf
                                    <input type="hidden" name="latitude" id="checkInLat">
                                    <input type="hidden" name="longitude" id="checkInLng">
                                    <input type="hidden" name="location" id="checkInLocation">
                                    <button type="button" class="btn btn-success btn-lg px-5 shadow-sm" id="checkInBtn" onclick="getLocationAndCheckIn()">
                                        <i class="fas fa-sign-in-alt mr-2"></i>Check In Now
                                    </button>
                                </form>
                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-clock mr-1"></i>Work starts at 08:00
                                </small>
                                <small class="text-muted d-block mt-1" id="locationStatus">
                                    <i class="fas fa-map-marker-alt mr-1"></i>Getting your location...
                                </small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Check Out -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100 check-card">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <div class="icon-circle bg-danger-soft mx-auto mb-3">
                                    <i class="fas fa-sign-out-alt fa-2x text-danger"></i>
                                </div>
                                <h5 class="font-weight-bold mb-1">Check Out</h5>
                                @if($todayAttendance && $todayAttendance->check_out_time)
                                <div class="display-4 text-danger mb-2">{{ substr($todayAttendance->check_out_time, 0, 5) }}</div>
                                <span class="badge badge-danger px-3 py-2">
                                    <i class="fas fa-check-circle mr-1"></i>Already checked out
                                </span>
                                @if($todayAttendance->work_hours)
                                <div class="mt-3">
                                    <div class="font-weight-bold text-dark">Work Duration</div>
                                    <div class="h4 text-success mb-0">{{ number_format($todayAttendance->work_hours, 1) }} hours</div>
                                </div>
                                @endif
                                @elseif($todayAttendance && $todayAttendance->check_in_time)
                                @php
                                    $checkIn = \Carbon\Carbon::parse($todayAttendance->check_in_time);
                                    $now = \Carbon\Carbon::now();
                                    $currentWorkHours = $now->diffInMinutes($checkIn) / 60;
                                @endphp
                                <p class="text-muted mb-2">Current work time</p>
                                <div class="h4 text-info mb-3">{{ number_format($currentWorkHours, 1) }} hours</div>
                                <form action="{{ route('internship.intern.attendances.check-out') }}" method="POST" id="checkOutForm">
                                    @csrf
                                    <input type="hidden" name="latitude" id="checkOutLat">
                                    <input type="hidden" name="longitude" id="checkOutLng">
                                    <input type="hidden" name="checkout_location" id="checkOutLocation">
                                    <button type="button" class="btn btn-danger btn-lg px-5 shadow-sm" onclick="getLocationAndCheckOut()">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Check Out Now
                                    </button>
                                </form>
                                @else
                                <p class="text-muted mb-3">Please check in first</p>
                                <button class="btn btn-secondary btn-lg px-5" disabled>
                                    <i class="fas fa-sign-out-alt mr-2"></i>Check Out
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Overview -->
    <div class="row mb-4">
        <!-- Attendance Rate -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Attendance Rate</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['attendance_rate'] }}%</div>
                            <div class="progress mt-2" style="height: 4px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $stats['attendance_rate'] }}%" aria-valuenow="{{ $stats['attendance_rate'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Days -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Days</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_days'] }}</div>
                            <small class="text-muted">
                                <i class="fas fa-calendar-week mr-1"></i>This week: {{ $stats['this_week'] }}
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Work Hours -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Work Hours</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_work_hours'], 1) }}</div>
                            <small class="text-muted">
                                <i class="fas fa-clock mr-1"></i>Avg: {{ $stats['avg_work_hours'] }}h/day
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-business-time fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- This Month -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2 hover-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">This Month</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['this_month'] }} days</div>
                            <small class="text-muted">
                                <i class="fas fa-calendar-alt mr-1"></i>{{ now()->format('F Y') }}
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Status Breakdown -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-chart-bar mr-2"></i>Attendance Status Breakdown
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-2 mb-3">
                            <div class="status-box border-success">
                                <div class="status-icon bg-success-soft">
                                    <i class="fas fa-check fa-2x text-success"></i>
                                </div>
                                <h4 class="font-weight-bold mt-2">{{ $stats['present'] }}</h4>
                                <small class="text-muted">Present</small>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="status-box border-warning">
                                <div class="status-icon bg-warning-soft">
                                    <i class="fas fa-clock fa-2x text-warning"></i>
                                </div>
                                <h4 class="font-weight-bold mt-2">{{ $stats['late'] }}</h4>
                                <small class="text-muted">Late</small>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="status-box border-danger">
                                <div class="status-icon bg-danger-soft">
                                    <i class="fas fa-times fa-2x text-danger"></i>
                                </div>
                                <h4 class="font-weight-bold mt-2">{{ $stats['absent'] }}</h4>
                                <small class="text-muted">Absent</small>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="status-box border-info">
                                <div class="status-icon bg-info-soft">
                                    <i class="fas fa-file-medical fa-2x text-info"></i>
                                </div>
                                <h4 class="font-weight-bold mt-2">{{ $stats['sick'] }}</h4>
                                <small class="text-muted">Sick</small>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="status-box border-primary">
                                <div class="status-icon bg-primary-soft">
                                    <i class="fas fa-file-signature fa-2x text-primary"></i>
                                </div>
                                <h4 class="font-weight-bold mt-2">{{ $stats['permission'] }}</h4>
                                <small class="text-muted">Permission</small>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="status-box border-secondary">
                                <div class="status-icon bg-secondary-soft">
                                    <i class="fas fa-user-shield fa-2x text-secondary"></i>
                                </div>
                                <h4 class="font-weight-bold mt-2">{{ $stats['excused'] }}</h4>
                                <small class="text-muted">Excused</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance History -->
    <div class="card shadow mb-4 border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-success">
                <i class="fas fa-history mr-2"></i>Attendance History
            </h6>
            <span class="badge badge-success">{{ $attendances->count() }} Records</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th><i class="fas fa-calendar mr-1"></i>Date</th>
                            <th><i class="fas fa-sign-in-alt mr-1"></i>Check In</th>
                            <th><i class="fas fa-sign-out-alt mr-1"></i>Check Out</th>
                            <th><i class="fas fa-business-time mr-1"></i>Work Hours</th>
                            <th><i class="fas fa-info-circle mr-1"></i>Status</th>
                            <th><i class="fas fa-check-double mr-1"></i>Approval</th>
                            <th><i class="fas fa-map-marker-alt mr-1"></i>Location</th>
                            <th><i class="fas fa-sticky-note mr-1"></i>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $att)
                        <tr>
                            <td>
                                <strong>{{ $att->attendance_date->format('d M Y') }}</strong>
                                <br>
                                <small class="text-muted">{{ $att->attendance_date->format('l') }}</small>
                            </td>
                            <td>
                                @if($att->check_in_time)
                                <span class="badge badge-success">{{ substr($att->check_in_time, 0, 5) }}</span>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($att->check_out_time)
                                <span class="badge badge-danger">{{ substr($att->check_out_time, 0, 5) }}</span>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($att->work_hours)
                                <strong>{{ number_format($att->work_hours, 1) }}</strong> hrs
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($att->status == 'present')
                                <span class="badge badge-success">
                                    <i class="fas fa-check mr-1"></i>Present
                                </span>
                                @elseif($att->status == 'late')
                                <span class="badge badge-warning">
                                    <i class="fas fa-clock mr-1"></i>Late
                                </span>
                                @elseif($att->status == 'absent')
                                <span class="badge badge-danger">
                                    <i class="fas fa-times mr-1"></i>Absent
                                </span>
                                @elseif($att->status == 'sick')
                                <span class="badge badge-info">
                                    <i class="fas fa-file-medical mr-1"></i>Sick
                                </span>
                                @elseif($att->status == 'permission')
                                <span class="badge badge-primary">
                                    <i class="fas fa-file-signature mr-1"></i>Permission
                                </span>
                                @elseif($att->status == 'excused')
                                <span class="badge badge-secondary">
                                    <i class="fas fa-user-shield mr-1"></i>Excused
                                </span>
                                @else
                                <span class="badge badge-light">{{ ucfirst($att->status) }}</span>
                                @endif
                            </td>
                            <td>
                                @if(!$att->is_approved)
                                    <span class="badge badge-warning">
                                        <i class="fas fa-hourglass-half mr-1"></i>Pending
                                    </span>
                                @else
                                    <span class="badge badge-success">
                                        <i class="fas fa-check-circle mr-1"></i>Approved
                                    </span>
                                    @if($att->approver)
                                    <small class="d-block text-muted mt-1">
                                        by {{ $att->approver->name }}
                                    </small>
                                    @endif
                                @endif
                            </td>
                            <td>
                                @if($att->location)
                                <small><i class="fas fa-map-marker-alt mr-1"></i>{{ $att->location }}</small>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($att->notes)
                                <small class="text-muted">{{ Str::limit($att->notes, 30) }}</small>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                                    <h5 class="text-muted">No Attendance Records Yet</h5>
                                    <p class="text-muted">Start by checking in today!</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @else
    <!-- No Active Placement -->
    <div class="card shadow border-0">
        <div class="card-body text-center py-5">
            <div class="empty-state">
                <i class="fas fa-user-clock fa-5x text-muted mb-4"></i>
                <h3 class="text-gray-800">No Active Placement Found</h3>
                <p class="text-muted mb-4">You need to be accepted as an intern to record attendance.</p>
                <a href="{{ route('internship.intern.dashboard') }}" class="btn btn-success">
                    <i class="fas fa-home mr-2"></i>Go to Dashboard
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
.bg-gradient-success {
    background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
}
.check-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.check-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
}
.icon-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.bg-success-soft {
    background-color: rgba(28, 200, 138, 0.1);
}
.bg-danger-soft {
    background-color: rgba(231, 74, 59, 0.1);
}
.bg-warning-soft {
    background-color: rgba(246, 194, 62, 0.1);
}
.bg-info-soft {
    background-color: rgba(54, 185, 204, 0.1);
}
.bg-primary-soft {
    background-color: rgba(78, 115, 223, 0.1);
}
.bg-secondary-soft {
    background-color: rgba(133, 135, 150, 0.1);
}
.hover-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.hover-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.2) !important;
}
.border-left-success {
    border-left: 4px solid #1cc88a !important;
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
.status-box {
    padding: 20px;
    border-radius: 10px;
    border: 2px solid #e3e6f0;
    transition: all 0.3s;
}
.status-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.status-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}
.border-success {
    border-color: #1cc88a !important;
}
.border-warning {
    border-color: #f6c23e !important;
}
.border-danger {
    border-color: #e74a3b !important;
}
.border-info {
    border-color: #36b9cc !important;
}
.border-primary {
    border-color: #4e73df !important;
}
.border-secondary {
    border-color: #858796 !important;
}
.empty-state {
    padding: 40px 20px;
}
</style>

<script>
// Initialize geolocation on page load
document.addEventListener('DOMContentLoaded', function() {
    initGeolocation();
});

function initGeolocation() {
    updateLocationStatus('Detecting location...', true);
    
    // Try GPS first, then fallback to IP-based location
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            handleGeoSuccess,
            handleGeoError,
            { enableHighAccuracy: false, timeout: 15000, maximumAge: 300000 }
        );
    } else {
        // Fallback to IP-based geolocation
        getLocationByIP();
    }
}

function handleGeoSuccess(position) {
    const lat = position.coords.latitude;
    const lng = position.coords.longitude;
    
    // Set form values
    setFormCoords(lat, lng);
    
    // Get address from coordinates
    getAddressFromCoords(lat, lng);
}

function handleGeoError(error) {
    console.log('GPS unavailable, using IP-based location');
    // Fallback to IP-based geolocation
    getLocationByIP();
}

function getLocationByIP() {
    // Using free IP geolocation API
    fetch('https://ipapi.co/json/')
        .then(response => response.json())
        .then(data => {
            if (data.latitude && data.longitude) {
                setFormCoords(data.latitude, data.longitude);
                
                // Build location string from IP data
                const parts = [];
                if (data.city) parts.push(data.city);
                if (data.region) parts.push(data.region);
                const locationName = parts.join(', ') || 'Indonesia';
                
                if (document.getElementById('checkInLocation')) {
                    document.getElementById('checkInLocation').value = locationName;
                }
                updateLocationStatus(locationName + ' (via IP)', true);
            } else {
                setDefaultLocation();
            }
        })
        .catch(error => {
            console.log('IP geolocation failed:', error);
            setDefaultLocation();
        });
}

function setFormCoords(lat, lng) {
    if (document.getElementById('checkInLat')) {
        document.getElementById('checkInLat').value = lat;
        document.getElementById('checkInLng').value = lng;
    }
    if (document.getElementById('checkOutLat')) {
        document.getElementById('checkOutLat').value = lat;
        document.getElementById('checkOutLng').value = lng;
    }
}

function setDefaultLocation() {
    if (document.getElementById('checkInLocation')) {
        document.getElementById('checkInLocation').value = 'Office';
    }
    if (document.getElementById('checkOutLocation')) {
        document.getElementById('checkOutLocation').value = 'Office';
    }
    updateLocationStatus('Office (default)', true);
}

function getAddressFromCoords(lat, lng) {
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`)
        .then(response => response.json())
        .then(data => {
            let locationName = 'Unknown Location';
            if (data.address) {
                const parts = [];
                if (data.address.road) parts.push(data.address.road);
                if (data.address.suburb) parts.push(data.address.suburb);
                if (data.address.city || data.address.town || data.address.village) {
                    parts.push(data.address.city || data.address.town || data.address.village);
                }
                locationName = parts.join(', ') || data.display_name.substring(0, 50);
            }
            
            if (document.getElementById('checkInLocation')) {
                document.getElementById('checkInLocation').value = locationName;
            }
            if (document.getElementById('checkOutLocation')) {
                document.getElementById('checkOutLocation').value = locationName;
            }
            updateLocationStatus(locationName, true);
        })
        .catch(error => {
            console.log('Geocoding error:', error);
            const fallback = `${lat.toFixed(4)}, ${lng.toFixed(4)}`;
            if (document.getElementById('checkInLocation')) {
                document.getElementById('checkInLocation').value = fallback;
            }
            if (document.getElementById('checkOutLocation')) {
                document.getElementById('checkOutLocation').value = fallback;
            }
            updateLocationStatus(fallback, true);
        });
}

function updateLocationStatus(message, success) {
    const statusEl = document.getElementById('locationStatus');
    if (statusEl) {
        statusEl.innerHTML = `<i class="fas fa-map-marker-alt mr-1"></i>${message}`;
        statusEl.className = success ? 'text-success d-block mt-1 small' : 'text-warning d-block mt-1 small';
    }
}

function getLocationAndCheckIn() {
    const btn = document.getElementById('checkInBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
    
    // Get current location value or use default
    const locationField = document.getElementById('checkInLocation');
    if (!locationField.value || locationField.value === '') {
        locationField.value = 'Office';
    }
    
    // Submit the form
    document.getElementById('checkInForm').submit();
}

function getLocationAndCheckOut() {
    const form = document.getElementById('checkOutForm');
    
    // Get current location value or use default
    const locationField = document.getElementById('checkOutLocation');
    if (!locationField.value || locationField.value === '') {
        locationField.value = 'Office';
    }
    
    form.submit();
}
</script>
@endsection
