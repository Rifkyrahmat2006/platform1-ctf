@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-calendar-check me-2"></i>Attendance Details
        </h1>
        <a href="{{ route('internship.admin.attendances.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{ $placement->intern->name }} - Attendance History</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Status</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attendances as $att)
                                <tr>
                                    <td>{{ $att->attendance_date->format('d M Y') }}</td>
                                    <td>{{ $att->check_in_time }}</td>
                                    <td>{{ $att->check_out_time ?? '-' }}</td>
                                    <td>
                                        @if($att->status == 'present')
                                        <span class="badge badge-success">Present</span>
                                        @elseif($att->status == 'late')
                                        <span class="badge badge-warning">Late</span>
                                        @else
                                        <span class="badge badge-danger">{{ ucfirst($att->status) }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $att->notes }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Summary</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small>Total Days</small>
                        <h4>{{ $attendances->count() }}</h4>
                    </div>
                    <div class="mb-3">
                        <small>Present</small>
                        <h4>{{ $attendances->where('status', 'present')->count() }}</h4>
                    </div>
                    <div class="mb-3">
                        <small>Late</small>
                        <h4>{{ $attendances->where('status', 'late')->count() }}</h4>
                    </div>
                    <div>
                        <small>Absent</small>
                        <h4>{{ $attendances->where('status', 'absent')->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
