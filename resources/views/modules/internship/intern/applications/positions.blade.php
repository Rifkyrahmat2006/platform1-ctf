@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.intern.home')
@endsection

@section('headmeta')
<style>
    .position-card {
        transition: all 0.3s ease;
        border: none;
        border-radius: 12px;
        overflow: hidden;
    }
    .position-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.12) !important;
    }
    .position-card .card-body {
        padding: 1.5rem;
    }
    .position-card .card-title {
        color: #1cc88a;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 0.75rem;
    }
    .position-card .department-text {
        color: #5a5c69;
        font-size: 0.9rem;
    }
    .position-card .info-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 0;
        font-size: 0.85rem;
        color: #6c757d;
    }
    .position-card .info-item i {
        width: 16px;
        color: #1cc88a;
    }
    .badge-type {
        padding: 6px 12px;
        font-size: 0.75rem;
        font-weight: 600;
        border-radius: 20px;
    }
    .badge-onsite { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); color: white; }
    .badge-remote { background: linear-gradient(135deg, #36b9cc 0%, #258391 100%); color: white; }
    .badge-hybrid { background: linear-gradient(135deg, #858796 0%, #5a5c69 100%); color: white; }
    .badge-allowance { background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); color: white; }
    .btn-apply {
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 8px;
        transition: all 0.3s;
    }
    .btn-apply:hover {
        background: linear-gradient(135deg, #17a673 0%, #0f6848 100%);
        color: white;
        transform: scale(1.02);
    }
    .filter-card {
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #f8f9fc 0%, #eef0f5 100%);
    }
    .filter-card .form-control, .filter-card .form-select {
        border-radius: 8px;
        border: 1px solid #e3e6f0;
    }
    .filter-card .form-control:focus, .filter-card .form-select:focus {
        border-color: #1cc88a;
        box-shadow: 0 0 0 0.2rem rgba(28, 200, 138, 0.25);
    }
    .btn-filter {
        background: #1cc88a;
        border: none;
        color: white;
        font-weight: 600;
        border-radius: 8px;
    }
    .btn-filter:hover {
        background: #17a673;
        color: white;
    }
    .page-title {
        color: #1cc88a;
        font-weight: 700;
    }
    .page-title i {
        margin-right: 10px;
    }
    .empty-state {
        padding: 4rem 2rem;
    }
    .empty-state i {
        color: #d1d3e2;
        margin-bottom: 1rem;
    }
    .deadline-badge {
        background: #fff3cd;
        color: #856404;
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 page-title"><i class="fas fa-briefcase"></i>Available Positions</h1>
    </div>

    <!-- Filters -->
    <div class="card filter-card shadow mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label font-weight-bold small text-uppercase text-muted">Department</label>
                    <select name="department" class="form-control">
                        <option value="">All Departments</option>
                        <!-- Add department options -->
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label font-weight-bold small text-uppercase text-muted">Work Type</label>
                    <select name="work_type" class="form-control">
                        <option value="">All Types</option>
                        <option value="onsite">Onsite</option>
                        <option value="remote">Remote</option>
                        <option value="hybrid">Hybrid</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-filter w-100">
                        <i class="fas fa-search mr-1"></i>Search Positions
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Positions Grid -->
    <div class="row">
        @forelse($positions as $position)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card position-card shadow h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $position->title }}</h5>
                    <p class="department-text mb-3">
                        <i class="fas fa-building mr-1"></i>{{ $position->department->name ?? '-' }}
                    </p>
                    <p class="text-muted small mb-3">{{ Str::limit($position->description, 100) }}</p>
                    
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <span>Duration: {{ $position->duration_months }} months</span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-users"></i>
                        <span>Available Slots: {{ $position->remaining_slots }}</span>
                    </div>
                    <div class="info-item mb-3">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Deadline: <span class="deadline-badge">{{ $position->application_deadline->format('d M Y') }}</span></span>
                    </div>
                    
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @if($position->work_type == 'onsite')
                        <span class="badge badge-type badge-onsite"><i class="fas fa-building mr-1"></i>Onsite</span>
                        @elseif($position->work_type == 'remote')
                        <span class="badge badge-type badge-remote"><i class="fas fa-home mr-1"></i>Remote</span>
                        @else
                        <span class="badge badge-type badge-hybrid"><i class="fas fa-random mr-1"></i>Hybrid</span>
                        @endif
                        @if($position->allowance_amount > 0)
                        <span class="badge badge-type badge-allowance"><i class="fas fa-wallet mr-1"></i>Rp {{ number_format($position->allowance_amount, 0, ',', '.') }}</span>
                        @endif
                    </div>
                    
                    <div class="mt-auto">
                        <a href="{{ route('internship.intern.applications.show-position', $position) }}" class="btn btn-apply w-100">
                            <i class="fas fa-eye mr-1"></i>View Details & Apply
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body text-center empty-state">
                    <i class="fas fa-inbox fa-4x"></i>
                    <h5 class="text-muted mt-3">No Positions Available</h5>
                    <p class="text-muted">Check back later for new internship opportunities!</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($positions->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $positions->links() }}
    </div>
    @endif
</div>
@endsection
