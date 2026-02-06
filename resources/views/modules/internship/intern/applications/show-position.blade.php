@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.intern.home')
@endsection

@section('headmeta')
<style>
    .skill-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .skill-tag {
      background: linear-gradient(135deg, #e6f7f4 0%, #d4f1ec 100%);
      color: #0e7a69;
      padding: 8px 18px;
      border-radius: 25px;
      font-size: 0.9rem;
      font-weight: 500;
    }
    
    .content-block ul {
      padding-left: 20px;
      margin-bottom: 0;
    }

    .content-block ul li {
      margin-bottom: 10px;
      position: relative;
    }

    .content-block ul li::marker {
      color: #1cc88a;
    }

    .detail-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 20px;
      margin-bottom: 25px;
    }

    .detail-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding: 12px;
      background-color: #f8f9fc;
      border-radius: 10px;
      transition: all 0.3s;
    }

    .detail-item:hover {
      background-color: #fff;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      transform: translateY(-2px);
    }

    .detail-icon {
      width: 40px;
      height: 40px;
      background: white;
      color: #1cc88a;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1rem;
      flex-shrink: 0;
      box-shadow: 0 2px 10px rgba(28, 200, 138, 0.1);
    }

    .detail-content {
      flex: 1;
    }

    .detail-content strong {
      display: block;
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: #858796;
      margin-bottom: 2px;
    }

    .detail-content p {
      margin: 0;
      color: #2e343a;
      font-weight: 700;
      font-size: 0.95rem;
      line-height: 1.4;
    }

    /* Section Headers */
    .section-header {
        display: flex;
        align-items: center;
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 2px solid #e3e6f0;
    }
    .section-header i {
        font-size: 1.1rem;
        margin-right: 10px;
        color: #1cc88a;
    }
    .section-header h5 {
        margin: 0;
        font-weight: 700;
        color: #2e343a;
        font-size: 1rem;
    }

    /* Quick Info Stats */
    .quick-stat {
        background: #f8f9fc;
        padding: 15px;
        border-radius: 10px;
        text-align: center;
        border: 1px solid #e3e6f0;
        margin-bottom: 15px;
        transition: all 0.3s;
    }
    .quick-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border-color: #1cc88a;
    }
    .quick-stat h4 {
        color: #1cc88a;
        font-weight: 800;
        margin-bottom: 5px;
        font-size: 1.5rem;
    }
    .quick-stat small {
        text-transform: uppercase;
        font-weight: 700;
        font-size: 0.7rem;
        color: #858796;
        letter-spacing: 0.5px;
    }
    .quick-stat.deadline {
        background: linear-gradient(135deg, #fff5f5 0%, #ffe3e3 100%);
        border-color: #e74a3b;
    }
    .quick-stat.deadline h4 {
        color: #e74a3b;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-briefcase mr-2"></i>{{ $position->title }}</h1>
        <a href="{{ route('internship.intern.applications.positions') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i>Back to Positions
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Position Details</h6>
                </div>
                <div class="card-body">
                    <!-- Detail Grid -->
                    <div class="detail-grid">
                        <!-- Department -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <div class="detail-content">
                                <strong>Department</strong>
                                <p>{{ $position->department->name ?? '-' }}</p>
                            </div>
                        </div>

                        <!-- Duration -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="detail-content">
                                <strong>Duration</strong>
                                <p>{{ $position->duration_months }} Month(s)</p>
                            </div>
                        </div>

                        <!-- Work Type -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-laptop-house"></i>
                            </div>
                            <div class="detail-content">
                                <strong>Work Type</strong>
                                <p class="text-capitalize">{{ $position->work_type }}</p>
                            </div>
                        </div>

                        <!-- Location -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="detail-content">
                                <strong>Location</strong>
                                <p>{{ $position->work_location ?? '-' }}</p>
                            </div>
                        </div>

                        <!-- Payment -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div class="detail-content">
                                <strong>Payment</strong>
                                <p>{{ $position->is_paid ? 'Paid' : 'Unpaid' }}</p>
                            </div>
                        </div>

                        <!-- Allowance -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <div class="detail-content">
                                <strong>Allowance</strong>
                                <p>Rp {{ number_format($position->allowance_amount ?? 0, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Description -->
                    <div class="mb-4">
                        <div class="section-header">
                            <i class="fas fa-align-left"></i>
                            <h5>Description</h5>
                        </div>
                        <p class="text-muted mb-0">{{ $position->description }}</p>
                    </div>

                    <!-- Responsibilities -->
                    @if($position->responsibilities)
                    <div class="mb-4 content-block">
                        <div class="section-header">
                            <i class="fas fa-tasks"></i>
                            <h5>Responsibilities</h5>
                        </div>
                        <ul>
                          @foreach (explode("\n", $position->responsibilities) as $item)
                            @if (trim($item))
                              <li>{{ trim($item) }}</li>
                            @endif
                          @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Requirements -->
                    @if($position->requirements)
                    <div class="mb-4 content-block">
                        <div class="section-header">
                            <i class="fas fa-clipboard-list"></i>
                            <h5>Requirements</h5>
                        </div>
                        <ul>
                          @foreach (explode("\n", $position->requirements) as $item)
                            @if (trim($item))
                              <li>{{ trim($item) }}</li>
                            @endif
                          @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Qualifications -->
                    @if($position->qualifications)
                    <div class="mb-4 content-block">
                        <div class="section-header">
                            <i class="fas fa-graduation-cap"></i>
                            <h5>Qualifications</h5>
                        </div>
                        <ul>
                          @foreach (explode("\n", $position->qualifications) as $item)
                            @if (trim($item))
                              <li>{{ trim($item) }}</li>
                            @endif
                          @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Skills Required -->
                    @if($position->skills_required)
                    <div class="mb-3">
                        <div class="section-header">
                            <i class="fas fa-cogs"></i>
                            <h5>Skills Required</h5>
                        </div>
                        <div class="skill-tags">
                          @foreach (explode(',', $position->skills_required) as $skill)
                            <span class="skill-tag">{{ trim($skill) }}</span>
                          @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Application Form -->
            @if(!$hasApplied)
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-paper-plane mr-2"></i>Apply for This Position</h6>
                    @if($previousApplication)
                    <span class="badge badge-info"><i class="fas fa-magic mr-1"></i>Data dari lamaran sebelumnya</span>
                    @endif
                </div>
                <div class="card-body">
                    <form action="{{ route('internship.intern.applications.apply', $position) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" readonly name="full_name" class="form-control bg-light @error('full_name') is-invalid @enderror" value="{{ old('full_name', auth()->user()->name ?? '') }}" required>
                                @error('full_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Nickname <span class="text-danger">*</span></label>
                                <input type="text" name="nickname" class="form-control @error('nickname') is-invalid @enderror" value="{{ old('nickname', $previousApplication->nickname ?? '') }}" required placeholder="e.g., Alex">
                                @error('nickname')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="font-weight-bold">Email <span class="text-danger">*</span></label>
                            <input type="email" readonly name="email" class="form-control bg-light @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $previousApplication->phone ?? '') }}" required placeholder="e.g., 08123456789">
                                @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">University/Institution <span class="text-danger">*</span></label>
                                <input type="text" name="institution_name" class="form-control @error('institution_name') is-invalid @enderror" value="{{ old('institution_name', $previousApplication->institution_name ?? '') }}" required placeholder="e.g., Universitas Indonesia">
                                @error('institution_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Major <span class="text-danger">*</span></label>
                                <input type="text" name="major" class="form-control @error('major') is-invalid @enderror" value="{{ old('major', $previousApplication->major ?? '') }}" required placeholder="e.g., Computer Science">
                                @error('major')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">GPA <span class="text-danger">*</span></label>
                                <input type="number" name="gpa" class="form-control @error('gpa') is-invalid @enderror" value="{{ old('gpa', $previousApplication->gpa ?? '') }}" step="0.01" min="0" max="4" required placeholder="e.g., 3.75">
                                @error('gpa')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth', $previousApplication?->date_of_birth?->format('Y-m-d') ?? '') }}" required>
                                @error('date_of_birth')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Current Education Level <span class="text-danger">*</span></label>
                                <select name="education_level" class="form-control @error('education_level') is-invalid @enderror" required>
                                    <option value="">Select Education Level</option>
                                    @php $prevEdu = old('education_level', $previousApplication->education_level ?? ''); @endphp
                                    <option value="sma" {{ $prevEdu == 'sma' ? 'selected' : '' }}>SMA/SMK</option>
                                    <option value="d3" {{ $prevEdu == 'd3' ? 'selected' : '' }}>D3</option>
                                    <option value="s1" {{ $prevEdu == 's1' ? 'selected' : '' }}>S1</option>
                                    <option value="s2" {{ $prevEdu == 's2' ? 'selected' : '' }}>S2</option>
                                </select>
                                @error('education_level')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="font-weight-bold">Address <span class="text-danger">*</span></label>
                            <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2" required placeholder="Your complete address">{{ old('address', $previousApplication->address ?? '') }}</textarea>
                            @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Current Semester <span class="text-danger">*</span></label>
                                <input type="number" name="semester" class="form-control @error('semester') is-invalid @enderror" value="{{ old('semester', $previousApplication->semester ?? '') }}" min="1" max="14" required placeholder="e.g., 5">
                                @error('semester')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Available Start Date <span class="text-danger">*</span></label>
                                <input type="date" name="available_start_date" class="form-control @error('available_start_date') is-invalid @enderror" value="{{ old('available_start_date') }}" min="{{ date('Y-m-d') }}" required>
                                @error('available_start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="font-weight-bold">Cover Letter (PDF, max 100KB) <span class="text-danger">*</span></label>
                            <input type="file" name="cover_letter" class="form-control @error('cover_letter') is-invalid @enderror" accept=".pdf" required>
                            @error('cover_letter')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="font-weight-bold">Upload CV (PDF, max 2MB) @if(!$previousApplication || !$previousApplication->cv_file)<span class="text-danger">*</span>@endif</label>
                            @if($previousApplication && $previousApplication->cv_file)
                            <div class="card border-0 shadow-sm mb-3" style="background: linear-gradient(135deg, #f8f9fc 0%, #eef0f5 100%);">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="mr-3" style="width: 50px; height: 60px; background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-file-pdf text-white fa-2x"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 font-weight-bold text-dark">CV Sebelumnya</h6>
                                            <p class="mb-0 small text-muted">
                                                <i class="fas fa-calendar-alt mr-1"></i>Diupload {{ $previousApplication->created_at->format('d M Y') }}
                                            </p>
                                        </div>
                                        <div>
                                            <a href="{{ asset('storage/' . $previousApplication->cv_file) }}" target="_blank" class="btn btn-success btn-sm">
                                                <i class="fas fa-eye mr-1"></i>Lihat CV
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center p-2 mb-2 rounded" style="background: #fff3cd; border-left: 4px solid #ffc107;">
                                <i class="fas fa-lightbulb text-warning mr-2"></i>
                                <small class="text-dark"><strong>Tips:</strong> Pastikan CV Anda sudah diperbarui dengan pengalaman dan skill terbaru.</small>
                            </div>
                            <label class="small text-muted mb-1">Upload CV baru (opsional):</label>
                            <input type="file" name="cv" class="form-control @error('cv') is-invalid @enderror" accept=".pdf">
                            <small class="form-text text-muted"><i class="fas fa-info-circle mr-1"></i>Kosongkan jika ingin menggunakan CV sebelumnya</small>
                            @else
                            <input type="file" name="cv" class="form-control @error('cv') is-invalid @enderror" accept=".pdf" required>
                            <small class="form-text text-muted"><i class="fas fa-info-circle mr-1"></i>Format PDF, maksimal 2MB</small>
                            @endif
                            @error('cv')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-paper-plane mr-1"></i>Submit Application
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @else
            <div class="alert alert-info d-flex align-items-center">
                <i class="fas fa-info-circle fa-2x mr-3"></i>
                <div>
                    <strong>You have already applied for this position.</strong><br>
                    Check your <a href="{{ route('internship.intern.applications.index') }}" class="font-weight-bold">applications</a> to see the status.
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <!-- Quick Info Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-info-circle mr-2"></i>Quick Info</h6>
                </div>
                <div class="card-body">
                    <div class="quick-stat">
                        <h4>{{ $position->remaining_slots }}</h4>
                        <small>Available Slots</small>
                    </div>
                    <div class="quick-stat deadline">
                        <h4>{{ max(0, now()->diffInDays($position->application_deadline, false)) }}</h4>
                        <small>Days Remaining</small>
                    </div>
                    <div class="quick-stat">
                        <h4>{{ $position->application_deadline->format('d M') }}</h4>
                        <small>Deadline</small>
                    </div>
                    @if($position->work_start_time && $position->work_end_time)
                    <div class="quick-stat">
                        <h4 style="font-size: 1.1rem;">{{ $position->work_start_time }} - {{ $position->work_end_time }}</h4>
                        <small>Work Hours</small>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Tips Card -->
            <div class="card shadow mb-4 border-left-success">
                <div class="card-body">
                    <h6 class="font-weight-bold text-success mb-3"><i class="fas fa-lightbulb mr-2"></i>Application Tips</h6>
                    <ul class="mb-0 pl-3">
                        <li class="mb-2 small">Make sure your CV is up to date</li>
                        <li class="mb-2 small">Write a compelling cover letter</li>
                        <li class="mb-2 small">Double-check all your information</li>
                        <li class="small">Apply before the deadline!</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
