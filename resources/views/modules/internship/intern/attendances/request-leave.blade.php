@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.intern.home')
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <a href="{{ route('internship.intern.attendances.index') }}" class="btn btn-link text-decoration-none p-0 mb-2">
                <i class="fas fa-arrow-left mr-1"></i>Back to Attendance
            </a>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-file-medical mr-2"></i>Request Leave / Permission
            </h1>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-header bg-gradient-success text-white py-3">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-clipboard-list mr-2"></i>Submit Leave Request
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-info mb-4">
                        <i class="fas fa-info-circle mr-2"></i>
                        <strong>Important:</strong> Please submit your leave request with a valid reason. Your request will be reviewed by the admin.
                    </div>

                    <form action="{{ route('internship.intern.attendances.request-leave') }}" method="POST">
                        @csrf

                        <!-- Date Selection -->
                        <div class="form-group mb-4">
                            <label class="font-weight-bold mb-2">
                                <i class="fas fa-calendar mr-1"></i>Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   name="attendance_date" 
                                   class="form-control form-control-lg @error('attendance_date') is-invalid @enderror" 
                                   value="{{ old('attendance_date') }}"
                                   min="{{ now()->format('Y-m-d') }}"
                                   required>
                            @error('attendance_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Select the date you need to be absent</small>
                        </div>

                        <!-- Leave Type -->
                        <div class="form-group mb-4">
                            <label class="font-weight-bold mb-2">
                                <i class="fas fa-clipboard-check mr-1"></i>Leave Type <span class="text-danger">*</span>
                            </label>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <div class="custom-control custom-radio leave-option">
                                        <input type="radio" 
                                               id="sick" 
                                               name="status" 
                                               value="sick" 
                                               class="custom-control-input @error('status') is-invalid @enderror"
                                               {{ old('status') == 'sick' ? 'checked' : '' }}
                                               required>
                                        <label class="custom-control-label w-100" for="sick">
                                            <div class="leave-card p-3 text-center">
                                                <i class="fas fa-file-medical fa-2x text-info mb-2"></i>
                                                <h6 class="mb-0">Sick Leave</h6>
                                                <small class="text-muted">Medical reasons</small>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="custom-control custom-radio leave-option">
                                        <input type="radio" 
                                               id="permission" 
                                               name="status" 
                                               value="permission" 
                                               class="custom-control-input @error('status') is-invalid @enderror"
                                               {{ old('status') == 'permission' ? 'checked' : '' }}
                                               required>
                                        <label class="custom-control-label w-100" for="permission">
                                            <div class="leave-card p-3 text-center">
                                                <i class="fas fa-file-signature fa-2x text-success mb-2"></i>
                                                <h6 class="mb-0">Permission</h6>
                                                <small class="text-muted">Personal matters</small>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="custom-control custom-radio leave-option">
                                        <input type="radio" 
                                               id="excused" 
                                               name="status" 
                                               value="excused" 
                                               class="custom-control-input @error('status') is-invalid @enderror"
                                               {{ old('status') == 'excused' ? 'checked' : '' }}
                                               required>
                                        <label class="custom-control-label w-100" for="excused">
                                            <div class="leave-card p-3 text-center">
                                                <i class="fas fa-user-shield fa-2x text-secondary mb-2"></i>
                                                <h6 class="mb-0">Excused</h6>
                                                <small class="text-muted">Official excuse</small>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('status')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Reason -->
                        <div class="form-group mb-4">
                            <label class="font-weight-bold mb-2">
                                <i class="fas fa-comment-alt mr-1"></i>Reason / Notes <span class="text-danger">*</span>
                            </label>
                            <textarea name="notes" 
                                      rows="5" 
                                      class="form-control @error('notes') is-invalid @enderror" 
                                      placeholder="Please provide a detailed reason for your leave request (minimum 10 characters)..."
                                      required>{{ old('notes') }}</textarea>
                            @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                <i class="fas fa-exclamation-circle mr-1"></i>Please provide a clear and detailed explanation
                            </small>
                        </div>

                        <!-- Action Buttons -->
                        <div class="form-group mb-0">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <a href="{{ route('internship.intern.attendances.index') }}" class="btn btn-secondary btn-block btn-lg">
                                        <i class="fas fa-times mr-2"></i>Cancel
                                    </a>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <button type="submit" class="btn btn-success btn-block btn-lg">
                                        <i class="fas fa-paper-plane mr-2"></i>Submit Request
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Guidelines Card -->
            <div class="card shadow border-0 mt-4">
                <div class="card-header bg-light">
                    <h6 class="m-0 font-weight-bold text-dark">
                        <i class="fas fa-info-circle mr-2"></i>Leave Request Guidelines
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li class="mb-2">
                            <strong>Sick Leave:</strong> For medical reasons. You may be asked to provide a doctor's note.
                        </li>
                        <li class="mb-2">
                            <strong>Permission:</strong> For personal matters that require your immediate attention.
                        </li>
                        <li class="mb-2">
                            <strong>Excused:</strong> For official reasons approved by your supervisor.
                        </li>
                        <li class="mb-2">
                            Submit your request as early as possible for timely approval.
                        </li>
                        <li class="mb-0">
                            You will be notified once your request is reviewed.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-success {
    background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
}
.leave-option {
    cursor: pointer;
}
.leave-card {
    border: 2px solid #e3e6f0;
    border-radius: 10px;
    transition: all 0.3s;
    cursor: pointer;
}
.leave-card:hover {
    border-color: #1cc88a;
    background-color: #f8f9fc;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
.custom-control-input:checked ~ .custom-control-label .leave-card {
    border-color: #1cc88a;
    background-color: #e8f8f5;
    box-shadow: 0 4px 12px rgba(28, 200, 138, 0.3);
}
</style>
@endsection
