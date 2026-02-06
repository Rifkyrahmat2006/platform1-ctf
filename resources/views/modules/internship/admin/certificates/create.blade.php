@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-plus me-2"></i>Issue Certificate</h1>
        <a href="{{ route('internship.admin.certificates.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Back
        </a>
    </div>

    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Certificate Information</h6>
        </div>
        <div class="card-body">
            @if($placements->isEmpty())
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                No completed internship placements available for certificate issuance. 
                All completed interns have already received their certificates.
            </div>
            @else
            <form action="{{ route('internship.admin.certificates.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Intern Placement <span class="text-danger">*</span></label>
                            <select name="placement_id" class="form-control @error('placement_id') is-invalid @enderror" required>
                                <option value="">-- Select Completed Intern --</option>
                                @foreach($placements as $placement)
                                <option value="{{ $placement->id }}" {{ old('placement_id') == $placement->id ? 'selected' : '' }}>
                                    {{ $placement->intern->name }} - {{ $placement->position->title ?? 'N/A' }}
                                    ({{ $placement->start_date->format('d M Y') }} - {{ $placement->end_date->format('d M Y') }})
                                </option>
                                @endforeach
                            </select>
                            @error('placement_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Certificate Type <span class="text-danger">*</span></label>
                            <select name="certificate_type" class="form-control @error('certificate_type') is-invalid @enderror" required>
                                <option value="">-- Select Type --</option>
                                <option value="completion" {{ old('certificate_type') == 'completion' ? 'selected' : '' }}>Certificate of Completion</option>
                                <option value="recommendation" {{ old('certificate_type') == 'recommendation' ? 'selected' : '' }}>Letter of Recommendation</option>
                            </select>
                            @error('certificate_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Issue Date <span class="text-danger">*</span></label>
                            <input type="date" name="issue_date" class="form-control @error('issue_date') is-invalid @enderror" 
                                   value="{{ old('issue_date', date('Y-m-d')) }}" required>
                            @error('issue_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Achievement Notes</label>
                    <textarea name="achievement_notes" class="form-control @error('achievement_notes') is-invalid @enderror" 
                              rows="4" placeholder="Enter any achievements, special recognitions, or notes about the intern's performance...">{{ old('achievement_notes') }}</textarea>
                    @error('achievement_notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Optional. This will not be displayed on the certificate.</small>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle mr-2"></i>
                    <strong>Note:</strong> The PDF certificate will be generated when you download it.
                    The certificate number will be auto-generated based on the current date.
                </div>

                <div class="text-end">
                    <a href="{{ route('internship.admin.certificates.index') }}" class="btn btn-secondary me-2">
                        <i class="fas fa-times me-1"></i>Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-certificate mr-1"></i>Issue Certificate
                    </button>
                </div>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
