@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-certificate me-2"></i>Certificates</h1>
        <a href="{{ route('internship.admin.certificates.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Issue Certificate
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Certificate List</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Certificate No.</th>
                            <th>Intern</th>
                            <th>Position</th>
                            <th>Type</th>
                            <th>Issue Date</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($certificates as $certificate)
                        <tr>
                            <td>
                                <strong class="text-primary">{{ $certificate->certificate_number }}</strong>
                            </td>
                            <td>{{ $certificate->intern->name }}</td>
                            <td>{{ $certificate->placement->position->title ?? '-' }}</td>
                            <td>
                                @if($certificate->certificate_type === 'completion')
                                <span class="badge badge-primary">Completion</span>
                                @elseif($certificate->certificate_type === 'recommendation')
                                <span class="badge badge-info">Recommendation</span>
                                @else
                                <span class="badge badge-secondary">{{ ucfirst($certificate->certificate_type ?? 'N/A') }}</span>
                                @endif
                            </td>
                            <td>{{ $certificate->issue_date->format('d M Y') }}</td>
                            <td>
                                @if($certificate->is_sent)
                                <span class="badge badge-success"><i class="fas fa-check me-1"></i>Sent</span>
                                @else
                                <span class="badge badge-warning"><i class="fas fa-clock me-1"></i>Not Sent</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('internship.admin.certificates.show', $certificate) }}" class="btn btn-info btn-sm" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('internship.admin.certificates.download', $certificate) }}" class="btn btn-primary btn-sm" title="Download PDF">
                                    <i class="fas fa-download"></i>
                                </a>
                                @if(!$certificate->is_sent)
                                <form action="{{ route('internship.admin.certificates.send', $certificate) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" title="Send to Intern">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted mb-3">No certificates found</p>
                                <a href="{{ route('internship.admin.certificates.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i>Issue First Certificate
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($certificates->hasPages())
            <div class="mt-3">{{ $certificates->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
