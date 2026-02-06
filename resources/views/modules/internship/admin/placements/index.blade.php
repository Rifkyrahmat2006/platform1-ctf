@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users me-2"></i>Intern Placements
        </h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Active & Completed Placements</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Intern</th>
                            <th>Position</th>
                            <th>Department</th>
                            <th>Supervisor</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($placements as $placement)
                        <tr>
                            <td>{{ $placement->intern->name }}</td>
                            <td>{{ $placement->position->title }}</td>
                            <td>{{ $placement->department->name ?? '-' }}</td>
                            <td>{{ $placement->supervisor->name ?? '-' }}</td>
                            <td>{{ $placement->start_date->format('d M Y') }}</td>
                            <td>{{ $placement->end_date->format('d M Y') }}</td>
                            <td>
                                @if($placement->status == 'active')
                                <span class="badge badge-success">Active</span>
                                @elseif($placement->status == 'completed')
                                <span class="badge badge-primary">Completed</span>
                                @else
                                <span class="badge badge-danger">Terminated</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('internship.admin.placements.show', $placement) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('internship.admin.placements.edit', $placement) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No placements found</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $placements->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
