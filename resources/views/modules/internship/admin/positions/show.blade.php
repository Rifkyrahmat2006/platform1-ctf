@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.internship')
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
    }

    .content-block ul li {
      margin-bottom: 10px;
      position: relative;
    }

    .content-block ul li::marker {
      color: #16b69c;
    }

    .detail-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 25px;
      margin-bottom: 30px;
    }

    .detail-item {
      display: flex;
      align-items: flex-start;
      gap: 15px;
      padding: 15px;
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
      width: 45px;
      height: 45px;
      background: white;
      color: #16b69c;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      flex-shrink: 0;
      box-shadow: 0 2px 10px rgba(22, 182, 156, 0.1);
    }

    .detail-content {
      flex: 1;
    }

    .detail-content strong {
      display: block;
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: #858796;
      margin-bottom: 4px;
    }

    .detail-content p {
      margin: 0;
      color: #2e343a;
      font-weight: 700;
      font-size: 1rem;
      line-height: 1.4;
    }

    /* Statistics */
    .stat-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }
    .stat-item {
        background: #f8f9fc;
        padding: 15px;
        border-radius: 10px;
        text-align: center;
        border: 1px solid #e3e6f0;
        transition: all 0.3s;
    }
    .stat-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border-color: #1cc88a;
    }
    .stat-item h4 {
        color: #1cc88a;
        font-weight: 800;
        margin-bottom: 5px;
        font-size: 1.5rem;
    }
    .stat-item small {
        text-transform: uppercase;
        font-weight: 700;
        font-size: 0.7rem;
        color: #858796;
        letter-spacing: 0.5px;
    }
    .stat-item.full-width {
        grid-column: span 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 25px;
    }
    
    /* Recent Apps */
    .app-item {
        padding: 15px 20px;
        border-bottom: 1px solid #e3e6f0;
        transition: background 0.2s;
        display: flex;
        align-items: center;
    }
    .app-item:last-child {
        border-bottom: none;
    }
    .app-item:hover {
        background: #f8f9fc;
    }
    .app-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-right: 15px;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    /* Section Headers */
    .section-header {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e3e6f0;
    }
    .section-header i {
        font-size: 1.2rem;
        margin-right: 10px;
        color: #16b69c;
    }
    .section-header h5 {
        margin: 0;
        font-weight: 700;
        color: #2e343a;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-briefcase mr-2"></i>{{ $position->title }}
        </h1>
        <div>
            <a href="{{ route('internship.admin.positions.edit', $position) }}" class="btn btn-warning btn-sm shadow-sm">
                <i class="fas fa-edit fa-sm mr-1"></i> Edit
            </a>
            <a href="{{ route('internship.admin.positions.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left fa-sm mr-1"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Position Details -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-success">Position Details</h6>
                    <div>
                        @if($position->status == 'draft')
                        <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#publishModal">
                            <i class="fas fa-check mr-1"></i>Publish
                        </button>
                        @elseif($position->status == 'open')
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#closeModal">
                            <i class="fas fa-times mr-1"></i>Close
                        </button>
                        @elseif($position->status == 'closed')
                        <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#reopenModal">
                            <i class="fas fa-redo mr-1"></i>Reopen
                        </button>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="detail-grid">
                        <!-- Code -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-hashtag"></i>
                            </div>
                            <div class="detail-content">
                                <strong>Position Code</strong>
                                <p>{{ $position->code }}</p>
                            </div>
                        </div>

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

                        <!-- Start Date -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="detail-content">
                                <strong>Start Date</strong>
                                <p>{{ $position->start_date ? $position->start_date->format('d M Y') : '-' }}</p>
                            </div>
                        </div>

                        <!-- End Date -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="detail-content">
                                <strong>End Date</strong>
                                <p>{{ $position->end_date ? $position->end_date->format('d M Y') : '-' }}</p>
                            </div>
                        </div>

                        <!-- App Deadline -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-hourglass-end"></i>
                            </div>
                            <div class="detail-content">
                                <strong>App Deadline</strong>
                                <p>{{ $position->application_deadline ? $position->application_deadline->format('d M Y') : '-' }}</p>
                            </div>
                        </div>

                        <!-- Slots -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="detail-content">
                                <strong>Available Slots</strong>
                                <p>{{ $position->remaining_slots }}</p>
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
                        <p class="text-muted">{{ $position->description }}</p>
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
        </div>

        <!-- Statistics & Applications -->
        <div class="col-lg-4">
            <!-- Statistics Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Statistics</h6>
                </div>
                <div class="card-body">
                    <div class="stat-grid">
                        <div class="stat-item">
                            <h4>{{ $position->applications->count() }}</h4>
                            <small>Total Apps</small>
                        </div>
                        <div class="stat-item">
                            <h4>{{ $position->applications->where('status', 'pending')->count() }}</h4>
                            <small>Pending</small>
                        </div>
                        <div class="stat-item">
                            <h4>{{ $position->applications->where('status', 'accepted')->count() }}</h4>
                            <small>Accepted</small>
                        </div>
                        <div class="stat-item">
                            <h4>{{ $position->applications->where('status', 'rejected')->count() }}</h4>
                            <small>Rejected</small>
                        </div>
                        <div class="stat-item full-width">
                            <small class="mb-0 text-dark font-weight-bold" style="font-size: 0.8rem;">STATUS</small>
                            @if($position->status == 'open')
                            <span class="badge badge-success px-3 py-2">Open</span>
                            @elseif($position->status == 'closed')
                            <span class="badge badge-danger px-3 py-2">Closed</span>
                            @else
                            <span class="badge badge-secondary px-3 py-2">Draft</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Applications -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-success">Recent Applications</h6>
                    @if($position->applications->count() > 5)
                    <a href="{{ route('internship.admin.applications.index', ['position_id' => $position->id]) }}" class="small text-primary font-weight-bold">
                        View All
                    </a>
                    @endif
                </div>
                <div class="card-body p-0">
                    @forelse($position->applications->take(5) as $app)
                    <div class="app-item">
                        <div class="app-avatar">
                            {{ strtoupper(substr($app->user->name, 0, 1)) }}
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-0 font-weight-bold text-dark">{{ $app->user->name }}</h6>
                                    <p class="mb-0 small text-muted">{{ $app->user->email }}</p>
                                </div>
                                <div>
                                    @if($app->status == 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                    @elseif($app->status == 'accepted')
                                    <span class="badge badge-success">Accepted</span>
                                    @elseif($app->status == 'rejected')
                                    <span class="badge badge-danger">Rejected</span>
                                    @endif
                                </div>
                            </div>
                            <small class="text-muted mt-1 d-block">
                                <i class="far fa-clock mr-1"></i> {{ $app->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-center text-muted">
                        <i class="fas fa-inbox fa-3x mb-3 text-gray-300"></i>
                        <p class="mb-0">No applications yet</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Publish Modal -->
<div class="modal fade" id="publishModal" tabindex="-1" role="dialog" aria-labelledby="publishModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="publishModalLabel">
                    <i class="fas fa-check-circle mr-2"></i>Publish Position
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-globe fa-4x text-success mb-3"></i>
                    <h5>Are you sure you want to publish this position?</h5>
                    <p class="text-muted">This position will be visible to the public and candidates can start applying.</p>
                </div>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle mr-2"></i>
                    <strong>{{ $position->title }}</strong> will be published immediately.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i>Cancel
                </button>
                <form action="{{ route('internship.admin.positions.publish', $position) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check mr-1"></i>Yes, Publish
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Close Modal -->
<div class="modal fade" id="closeModal" tabindex="-1" role="dialog" aria-labelledby="closeModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="closeModalLabel">
                    <i class="fas fa-ban mr-2"></i>Close Position
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-door-closed fa-4x text-danger mb-3"></i>
                    <h5>Are you sure you want to close this position?</h5>
                    <p class="text-muted">Candidates will no longer be able to apply for this position.</p>
                </div>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>{{ $position->title }}</strong> will be closed. You can reopen it later if needed.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i>Cancel
                </button>
                <form action="{{ route('internship.admin.positions.close', $position) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-ban mr-1"></i>Yes, Close
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Reopen Modal -->
<div class="modal fade" id="reopenModal" tabindex="-1" role="dialog" aria-labelledby="reopenModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="reopenModalLabel">
                    <i class="fas fa-redo mr-2"></i>Reopen Position
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-door-open fa-4x text-success mb-3"></i>
                    <h5>Are you sure you want to reopen this position?</h5>
                    <p class="text-muted">This position will be visible again and candidates can apply.</p>
                </div>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle mr-2"></i>
                    <strong>{{ $position->title }}</strong> will be reopened and accepting applications.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i>Cancel
                </button>
                <form action="{{ route('internship.admin.positions.publish', $position) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-redo mr-1"></i>Yes, Reopen
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection