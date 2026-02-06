@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.intern.home')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <a href="{{ route('internship.intern.logbooks.index') }}" class="btn btn-link text-decoration-none p-0 mb-2">
                <i class="fas fa-arrow-left mr-1"></i>Back to Logbook
            </a>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-plus-circle mr-2"></i>New Logbook Entry
            </h1>
        </div>
    </div>

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-10">
            @if($attendance)
            <!-- Selected Date Info -->
            <div class="card shadow mb-4 border-0">
                <div class="card-header bg-gradient-success text-white py-3">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-calendar-check mr-2"></i>Logbook for Approved Attendance
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="date-display mr-4 text-center">
                                    <div class="date-day h1 mb-0 text-success font-weight-bold">{{ $attendance->attendance_date->format('d') }}</div>
                                    <div class="date-month text-muted">{{ $attendance->attendance_date->format('M Y') }}</div>
                                </div>
                                <div>
                                    <h5 class="mb-1">{{ $attendance->attendance_date->format('l') }}</h5>
                                    <div class="text-muted">
                                        <span class="badge badge-{{ $attendance->status == 'present' ? 'success' : 'warning' }} mr-2">
                                            <i class="fas fa-check-circle mr-1"></i>{{ ucfirst($attendance->status) }}
                                        </span>
                                        @if($attendance->check_in_time)
                                        <span class="mr-2"><i class="fas fa-sign-in-alt mr-1"></i>{{ substr($attendance->check_in_time, 0, 5) }}</span>
                                        @endif
                                        @if($attendance->check_out_time)
                                        <span class="mr-2"><i class="fas fa-sign-out-alt mr-1"></i>{{ substr($attendance->check_out_time, 0, 5) }}</span>
                                        @endif
                                        @if($attendance->work_hours)
                                        <span><i class="fas fa-clock mr-1"></i>{{ number_format($attendance->work_hours, 1) }}h</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 text-right">
                            <span class="badge badge-success px-3 py-2">
                                <i class="fas fa-check-double mr-1"></i>Attendance Approved
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Logbook Form -->
            <div class="card shadow border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-edit mr-2"></i>Entry Details
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('internship.intern.logbooks.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        @if($attendance)
                        <input type="hidden" name="log_date" value="{{ $attendance->attendance_date->format('Y-m-d') }}">
                        @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <strong>No date selected.</strong> Please go back and select an eligible date.
                        </div>
                        @endif

                        <div class="form-group mb-4">
                            <label class="font-weight-bold mb-2">
                                <i class="fas fa-tasks mr-1"></i>Activity Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="activity_description" 
                                      class="form-control @error('activity_description') is-invalid @enderror" 
                                      rows="8" 
                                      required 
                                      placeholder="Describe your daily activities in detail...

Example:
• Morning: Attended team meeting and discussed project requirements
• Afternoon: Worked on implementing user authentication feature
• Evening: Conducted code review with senior developer">{{ old('activity_description') }}</textarea>
                            @error('activity_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle mr-1"></i>Provide a detailed description of what you did. Be specific about tasks, meetings, and achievements.
                            </small>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold mb-2">
                                <i class="fas fa-lightbulb mr-1"></i>Learning Outcome
                            </label>
                            <textarea name="learning_outcome" 
                                      class="form-control @error('learning_outcome') is-invalid @enderror" 
                                      rows="5" 
                                      placeholder="What did you learn today?

Example:
• Learned how to implement JWT authentication
• Understood the importance of code documentation
• Gained experience in team collaboration">{{ old('learning_outcome') }}</textarea>
                            @error('learning_outcome')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle mr-1"></i>Share key takeaways, new skills acquired, or insights gained.
                            </small>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold mb-2">
                                <i class="fas fa-paperclip mr-1"></i>Attachment (Optional)
                            </label>
                            <div class="custom-file">
                                <input type="file" name="attachment" 
                                       class="custom-file-input @error('attachment') is-invalid @enderror" 
                                       id="attachmentFile"
                                       accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                <label class="custom-file-label" for="attachmentFile">Choose file...</label>
                            </div>
                            @error('attachment')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle mr-1"></i>Supported: PDF, JPG, PNG, DOC, DOCX | Max: 5MB
                            </small>
                        </div>

                        <hr class="my-4">

                        <!-- Action Buttons -->
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <a href="{{ route('internship.intern.logbooks.index') }}" class="btn btn-secondary btn-block btn-lg">
                                    <i class="fas fa-times mr-2"></i>Cancel
                                </a>
                            </div>
                            <div class="col-md-4 mb-2">
                                <button type="submit" name="status" value="draft" class="btn btn-outline-success btn-block btn-lg" {{ !$attendance ? 'disabled' : '' }}>
                                    <i class="fas fa-save mr-2"></i>Save as Draft
                                </button>
                            </div>
                            <div class="col-md-4 mb-2">
                                <button type="submit" name="status" value="submitted" class="btn btn-success btn-block btn-lg" {{ !$attendance ? 'disabled' : '' }}>
                                    <i class="fas fa-paper-plane mr-2"></i>Submit for Review
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-success {
    background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
}
.date-display {
    background: linear-gradient(135deg, #e8f8f5 0%, #d4f4eb 100%);
    border-radius: 10px;
    padding: 15px 25px;
    border: 2px solid #1cc88a;
}
.custom-file-label::after {
    content: "Browse";
    background: #1cc88a;
    color: white;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update file input label
    document.querySelector('.custom-file-input').addEventListener('change', function(e) {
        var fileName = e.target.files[0] ? e.target.files[0].name : 'Choose file...';
        e.target.nextElementSibling.textContent = fileName;
    });
});
</script>
@endsection
