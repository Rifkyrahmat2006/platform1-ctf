@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
@endsection

@section('headmeta')
  <!-- Bootstrap Tagsinput -->
  <link href="{{ asset('vendor/bootstrap4-tagsinput/bootstrap4-tagsinput.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-plus mr-2"></i>Create New Position
        </h1>
        <a href="{{ route('internship.admin.positions.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm me-1"></i> Back to List
        </a>
    </div>

    <!-- Form Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">Position Information</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('internship.admin.positions.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Position Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                               value="{{ old('title') }}" required>
                        @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Department <span class="text-danger">*</span></label>
                        <select name="department_id" class="form-control @error('department_id') is-invalid @enderror" required>
                            <option value="">Select Department</option>
                            @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('department_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description <span class="text-danger">*</span></label>
                    <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Responsibilities -->
                <div class="mb-3">
                    <label class="form-label">Responsibilities</label>
                    <div id="responsibilities-container">
                        @if(old('responsibilities'))
                            @foreach(old('responsibilities') as $key => $value)
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-right-0"><i class="fas fa-circle" style="font-size: 8px;"></i></span>
                                    </div>
                                    <input type="text" name="responsibilities[]" class="form-control border-left-0" value="{{ $value }}" placeholder="Enter responsibility">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-danger" onclick="removeRow(this)">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        @if($loop->last)
                                            <button type="button" class="btn btn-outline-success" onclick="addRow(this)">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0"><i class="fas fa-circle" style="font-size: 8px;"></i></span>
                                </div>
                                <input type="text" name="responsibilities[]" class="form-control border-left-0" placeholder="Enter responsibility">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-danger" onclick="removeRow(this)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-success" onclick="addRow(this)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                    @error('responsibilities')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Requirements -->
                <div class="mb-3">
                    <label class="form-label">Requirements</label>
                    <div id="requirements-container">
                        @if(old('requirements'))
                            @foreach(old('requirements') as $key => $value)
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-right-0"><i class="fas fa-circle" style="font-size: 8px;"></i></span>
                                    </div>
                                    <input type="text" name="requirements[]" class="form-control border-left-0" value="{{ $value }}" placeholder="Enter requirement">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-danger" onclick="removeRow(this)">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        @if($loop->last)
                                            <button type="button" class="btn btn-outline-success" onclick="addRow(this)">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0"><i class="fas fa-circle" style="font-size: 8px;"></i></span>
                                </div>
                                <input type="text" name="requirements[]" class="form-control border-left-0" placeholder="Enter requirement">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-danger" onclick="removeRow(this)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-success" onclick="addRow(this)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                    @error('requirements')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Qualifications -->
                <div class="mb-3">
                    <label class="form-label">Qualifications</label>
                    <div id="qualifications-container">
                        @if(old('qualifications'))
                            @foreach(old('qualifications') as $key => $value)
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-right-0"><i class="fas fa-circle" style="font-size: 8px;"></i></span>
                                    </div>
                                    <input type="text" name="qualifications[]" class="form-control border-left-0" value="{{ $value }}" placeholder="Enter qualification">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-danger" onclick="removeRow(this)">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        @if($loop->last)
                                            <button type="button" class="btn btn-outline-success" onclick="addRow(this)">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0"><i class="fas fa-circle" style="font-size: 8px;"></i></span>
                                </div>
                                <input type="text" name="qualifications[]" class="form-control border-left-0" placeholder="Enter qualification">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-danger" onclick="removeRow(this)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-success" onclick="addRow(this)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                    @error('qualifications')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Skills Required</label>
                    <input type="text" name="skills_required" class="form-control @error('skills_required') is-invalid @enderror" 
                           value="{{ old('skills_required') }}" data-role="tagsinput" placeholder="e.g., PHP, Laravel, MySQL, JavaScript, HTML/CSS">
                    <small class="form-text text-muted">Gunakan Koma Untuk Menambah Kata baru</small>
                    @error('skills_required')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Duration (months) <span class="text-danger">*</span></label>
                        <input type="number" name="duration_months" id="duration_months" class="form-control @error('duration_months') is-invalid @enderror" 
                               value="{{ old('duration_months', 3) }}" min="1" required>
                        @error('duration_months')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Total Slots <span class="text-danger">*</span></label>
                        <input type="number" name="available_slots" class="form-control @error('available_slots') is-invalid @enderror" 
                               value="{{ old('available_slots', 1) }}" min="1" required>
                        @error('available_slots')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Application Deadline <span class="text-danger">*</span></label>
                        <input type="date" name="application_deadline" class="form-control @error('application_deadline') is-invalid @enderror" 
                               value="{{ old('application_deadline') }}" min="{{ date('Y-m-d') }}" required>
                        @error('application_deadline')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Internship Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" 
                               value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}" required>
                        @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Internship End Date <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" 
                               value="{{ old('end_date') }}" required readonly>
                        @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Work Type <span class="text-danger">*</span></label>
                        <select name="work_type" class="form-control @error('work_type') is-invalid @enderror" required>
                            <option value="">Select Work Type</option>
                            <option value="onsite" {{ old('work_type') == 'onsite' ? 'selected' : '' }}>Onsite</option>
                            <option value="remote" {{ old('work_type') == 'remote' ? 'selected' : '' }}>Remote</option>
                            <option value="hybrid" {{ old('work_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                        </select>
                        @error('work_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Is Paid <span class="text-danger">*</span></label>
                        <select name="is_paid" id="is_paid" class="form-control @error('is_paid') is-invalid @enderror" required>
                            <option value="">Select Payment Type</option>
                            <option value="1" {{ old('is_paid') == '1' ? 'selected' : '' }}>Paid</option>
                            <option value="0" {{ old('is_paid') == '0' ? 'selected' : '' }}>Unpaid</option>
                        </select>
                        @error('is_paid')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Allowance (Rp)</label>
                        <input type="number" name="allowance_amount" id="allowance_amount" class="form-control @error('allowance_amount') is-invalid @enderror" 
                               value="{{ old('allowance_amount', 0) }}" min="0">
                        @error('allowance_amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Work Location</label>
                        <input type="text" name="work_location" class="form-control @error('work_location') is-invalid @enderror" 
                               value="{{ old('work_location') }}">
                        @error('work_location')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1 mr-2"></i>Next
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('footjs')
  <!-- Bootstrap Tagsinput -->
  <script src="{{ asset('vendor/bootstrap4-tagsinput/bootstrap4-tagsinput.js') }}"></script>
  
  <script>
    function addRow(btn) {
        const currentRow = btn.closest('.input-group');
        const container = currentRow.parentElement;
        
        // Clone the current row
        const newRow = currentRow.cloneNode(true);
        
        // Clear the input value in the new row
        const input = newRow.querySelector('input');
        input.value = '';
        
        // Remove the plus button from the current row (the one we clicked)
        btn.remove();
        
        // Append the new row to the container
        container.appendChild(newRow);
        
        // Focus the new input
        input.focus();
    }

    function removeRow(btn) {
        const currentRow = btn.closest('.input-group');
        const container = currentRow.parentElement;
        const isLastRow = currentRow.querySelector('.btn-outline-success') !== null;
        
        // If there's only one row, just clear it, don't remove
        if (container.children.length === 1) {
            currentRow.querySelector('input').value = '';
            return;
        }
        
        // If we are removing the last row (which has the plus button)
        if (isLastRow) {
            // Find the previous row
            const prevRow = currentRow.previousElementSibling;
            if (prevRow) {
                // Add the plus button to the previous row
                const appendDiv = prevRow.querySelector('.input-group-append');
                const plusBtn = document.createElement('button');
                plusBtn.type = 'button';
                plusBtn.className = 'btn btn-outline-success';
                plusBtn.onclick = function() { addRow(this); };
                plusBtn.innerHTML = '<i class="fas fa-plus"></i>';
                appendDiv.appendChild(plusBtn);
            }
        }
        
        currentRow.remove();
    }

    // Handle Paid/Unpaid logic
    document.addEventListener('DOMContentLoaded', function() {
        const isPaidSelect = document.getElementById('is_paid');
        const allowanceInput = document.getElementById('allowance_amount');

        function toggleAllowance() {
            if (isPaidSelect.value === '0') { // Unpaid
                allowanceInput.value = 0;
                allowanceInput.setAttribute('readonly', true);
                allowanceInput.classList.add('bg-light');
            } else {
                allowanceInput.removeAttribute('readonly');
                allowanceInput.classList.remove('bg-light');
            }
        }

        // Run on load
        toggleAllowance();

        // Run on change
        isPaidSelect.addEventListener('change', toggleAllowance);
    });

    // Auto-calculate End Date
    document.addEventListener('DOMContentLoaded', function() {
        const startDateInput = document.getElementById('start_date');
        const durationInput = document.getElementById('duration_months');
        const endDateInput = document.getElementById('end_date');

        function calculateEndDate() {
            const startDate = new Date(startDateInput.value);
            const duration = parseInt(durationInput.value);

            if (!isNaN(startDate.getTime()) && !isNaN(duration)) {
                // Add months to start date
                const endDate = new Date(startDate);
                endDate.setMonth(endDate.getMonth() + duration);
                
                // Format to YYYY-MM-DD
                const yyyy = endDate.getFullYear();
                const mm = String(endDate.getMonth() + 1).padStart(2, '0');
                const dd = String(endDate.getDate()).padStart(2, '0');
                
                endDateInput.value = `${yyyy}-${mm}-${dd}`;
            }
        }

        startDateInput.addEventListener('change', calculateEndDate);
        durationInput.addEventListener('input', calculateEndDate);
    });
  </script>
@endsection
