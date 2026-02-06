@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-plus me-2"></i>Create Evaluation</h1>
        <a href="{{ route('internship.admin.evaluations.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Back
        </a>
    </div>

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Validation Errors:</strong>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('internship.admin.evaluations.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Intern Placement <span class="text-danger">*</span></label>
                        <select name="placement_id" class="form-control @error('placement_id') is-invalid @enderror" required>
                            <option value="">Select Placement</option>
                            @php
                            $placements = \App\Modules\Internship\Models\InternshipPlacement::with(['intern', 'application.position.department'])
                                ->where('status', 'active')
                                ->get();
                            @endphp
                            @foreach($placements as $placement)
                            <option value="{{ $placement->id }}" {{ old('placement_id', request('placement_id')) == $placement->id ? 'selected' : '' }}>
                                {{ $placement->intern->name }} - {{ $placement->application->position->department->name ?? 'N/A' }}
                            </option>
                            @endforeach
                        </select>
                        @error('placement_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Evaluation Type <span class="text-danger">*</span></label>
                        <select name="evaluation_type" class="form-control @error('evaluation_type') is-invalid @enderror" required>
                            <option value="">Select Type</option>
                            <option value="weekly" {{ old('evaluation_type') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                            <option value="monthly" {{ old('evaluation_type') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                            <option value="midterm" {{ old('evaluation_type') == 'midterm' ? 'selected' : '' }}>Midterm</option>
                            <option value="final" {{ old('evaluation_type') == 'final' ? 'selected' : '' }}>Final</option>
                        </select>
                        @error('evaluation_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Period Start <span class="text-danger">*</span></label>
                        <input type="date" name="evaluation_period_start" class="form-control @error('evaluation_period_start') is-invalid @enderror" value="{{ old('evaluation_period_start') }}" required>
                        @error('evaluation_period_start')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Period End <span class="text-danger">*</span></label>
                        <input type="date" name="evaluation_period_end" class="form-control @error('evaluation_period_end') is-invalid @enderror" value="{{ old('evaluation_period_end') }}" required>
                        @error('evaluation_period_end')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <h5 class="mb-3 mt-4">Performance Scores (0-100)</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Technical Skills Score</label>
                        <input type="number" name="technical_skills_score" class="form-control @error('technical_skills_score') is-invalid @enderror" min="0" max="100" step="1" value="{{ old('technical_skills_score') }}">
                        @error('technical_skills_score')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Soft Skills Score</label>
                        <input type="number" name="soft_skills_score" class="form-control @error('soft_skills_score') is-invalid @enderror" min="0" max="100" step="1" value="{{ old('soft_skills_score') }}">
                        @error('soft_skills_score')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Work Ethic Score</label>
                        <input type="number" name="work_ethic_score" class="form-control @error('work_ethic_score') is-invalid @enderror" min="0" max="100" step="1" value="{{ old('work_ethic_score') }}">
                        @error('work_ethic_score')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Communication Score</label>
                        <input type="number" name="communication_score" class="form-control @error('communication_score') is-invalid @enderror" min="0" max="100" step="1" value="{{ old('communication_score') }}">
                        @error('communication_score')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Teamwork Score</label>
                        <input type="number" name="teamwork_score" class="form-control @error('teamwork_score') is-invalid @enderror" min="0" max="100" step="1" value="{{ old('teamwork_score') }}">
                        @error('teamwork_score')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Initiative Score</label>
                        <input type="number" name="initiative_score" class="form-control @error('initiative_score') is-invalid @enderror" min="0" max="100" step="1" value="{{ old('initiative_score') }}">
                        @error('initiative_score')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Problem Solving Score</label>
                        <input type="number" name="problem_solving_score" class="form-control @error('problem_solving_score') is-invalid @enderror" min="0" max="100" step="1" value="{{ old('problem_solving_score') }}">
                        @error('problem_solving_score')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Attendance Score</label>
                        <input type="number" name="attendance_score" class="form-control @error('attendance_score') is-invalid @enderror" min="0" max="100" step="1" value="{{ old('attendance_score') }}">
                        @error('attendance_score')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <h5 class="mb-3 mt-4">Feedback & Comments</h5>
                <div class="mb-3">
                    <label>Strengths</label>
                    <textarea name="strengths" class="form-control @error('strengths') is-invalid @enderror" rows="3">{{ old('strengths') }}</textarea>
                    @error('strengths')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label>Areas for Improvement</label>
                    <textarea name="weaknesses" class="form-control @error('weaknesses') is-invalid @enderror" rows="3">{{ old('weaknesses') }}</textarea>
                    @error('weaknesses')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label>Recommendations</label>
                    <textarea name="recommendations" class="form-control @error('recommendations') is-invalid @enderror" rows="3">{{ old('recommendations') }}</textarea>
                    @error('recommendations')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label>Additional Comments</label>
                    <textarea name="comments" class="form-control @error('comments') is-invalid @enderror" rows="3">{{ old('comments') }}</textarea>
                    @error('comments')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Save Evaluation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
