@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.intern.home')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <a href="{{ route('internship.intern.logbooks.show', $logbook) }}" class="btn btn-link text-decoration-none p-0 mb-2">
                <i class="fas fa-arrow-left mr-1"></i>Back to Entry
            </a>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-edit mr-2"></i>Edit Logbook Entry
            </h1>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            @if($logbook->status == 'revision' && $logbook->feedback)
            <div class="alert alert-danger mb-4">
                <div class="d-flex">
                    <div class="mr-3">
                        <i class="fas fa-exclamation-circle fa-2x"></i>
                    </div>
                    <div>
                        <strong><i class="fas fa-redo mr-1"></i>Revision Required</strong>
                        <hr class="my-2">
                        <p class="mb-0">{{ $logbook->feedback }}</p>
                        @if($logbook->reviewer)
                        <small class="text-muted d-block mt-2">
                            Feedback by {{ $logbook->reviewer->name }} on {{ $logbook->reviewed_at->format('d M Y H:i') }}
                        </small>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Date Info -->
            <div class="card shadow mb-4 border-0">
                <div class="card-header bg-gradient-success text-white py-3">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-calendar-day mr-2"></i>{{ $logbook->log_date->format('l, d F Y') }}
                    </h6>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="card shadow border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-pencil-alt mr-2"></i>Edit Entry Details
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('internship.intern.logbooks.update', $logbook) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <input type="hidden" name="log_date" value="{{ $logbook->log_date->format('Y-m-d') }}">

                        <div class="form-group mb-4">
                            <label class="font-weight-bold mb-2">
                                <i class="fas fa-tasks mr-1"></i>Activity Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="activity_description" 
                                      class="form-control @error('activity_description') is-invalid @enderror" 
                                      rows="8" 
                                      required>{{ old('activity_description', $logbook->activity_description) }}</textarea>
                            @error('activity_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle mr-1"></i>Provide a detailed description of what you did.
                            </small>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold mb-2">
                                <i class="fas fa-lightbulb mr-1"></i>Learning Outcome
                            </label>
                            <textarea name="learning_outcome" 
                                      class="form-control @error('learning_outcome') is-invalid @enderror" 
                                      rows="5">{{ old('learning_outcome', $logbook->learning_outcome) }}</textarea>
                            @error('learning_outcome')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle mr-1"></i>Share key takeaways and insights gained.
                            </small>
                        </div>

                        @if($logbook->attachment_file)
                        <div class="form-group mb-3">
                            <label class="font-weight-bold mb-2">
                                <i class="fas fa-file mr-1"></i>Current Attachment
                            </label>
                            <div class="p-3 bg-light rounded">
                                <a href="{{ asset('storage/' . $logbook->attachment_file) }}" target="_blank" class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-download mr-1"></i>Download Current Attachment
                                </a>
                            </div>
                        </div>
                        @endif

                        <div class="form-group mb-4">
                            <label class="font-weight-bold mb-2">
                                <i class="fas fa-paperclip mr-1"></i>{{ $logbook->attachment_file ? 'Replace Attachment' : 'Add Attachment' }} (Optional)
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
                                <a href="{{ route('internship.intern.logbooks.show', $logbook) }}" class="btn btn-secondary btn-block btn-lg">
                                    <i class="fas fa-times mr-2"></i>Cancel
                                </a>
                            </div>
                            <div class="col-md-4 mb-2">
                                <button type="submit" name="status" value="draft" class="btn btn-outline-success btn-block btn-lg">
                                    <i class="fas fa-save mr-2"></i>Save as Draft
                                </button>
                            </div>
                            <div class="col-md-4 mb-2">
                                <button type="submit" name="status" value="submitted" class="btn btn-success btn-block btn-lg">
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
