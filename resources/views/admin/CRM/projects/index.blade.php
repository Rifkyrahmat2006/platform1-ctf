@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.crm')
@endsection

@section('title')
  {{ $active }}
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">{{ $active }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('crm.index') }}">CRM</a></li>
      <li class="breadcrumb-item active" aria-current="page">Projects</li>
    </ol>
  </div>

  <!-- Stats Cards -->
  <div class="row mb-4">
    <div class="col-xl mb-4">
      <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800" id="stat-total">{{ $projectStats['total'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-briefcase mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl mb-4">
      <div class="card border-left-info shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pipeline</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800" id="stat-pipeline">{{ $projectStats['pipeline'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-clipboard-list mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl mb-4">
      <div class="card border-left-warning shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Running</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800" id="stat-running">{{ $projectStats['running'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-run-fast mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl mb-4">
      <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Done</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800" id="stat-done">{{ $projectStats['done'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-check-circle mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl mb-4">
      <div class="card border-left-danger shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Cancelled</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800" id="stat-cancelled">{{ $projectStats['cancelled'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-close-circle mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Card -->
  <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
      <h6 class="m-0 font-weight-bold text-primary">Daftar Projects</h6>
      @can('crm.projects.create')
      <a href="{{ route('crm.projects.create') }}" class="btn btn-primary btn-sm">
        <i class="mdi mdi-plus"></i> Tambah Project
      </a>
      @endcan
    </div>
    <div class="card-body">
      <!-- Filter & Search -->
      <form method="GET" action="{{ route('crm.projects.index') }}" class="mb-4">
        <div class="row">
          <div class="col-md-3 mb-2">
            <input type="text" name="search" class="form-control" placeholder="Cari nama project..." value="{{ request('search') }}">
          </div>
          <div class="col-md-2 mb-2">
            <select name="status" class="form-control">
              <option value="">Semua Status</option>
              <option value="pipeline" {{ request('status') == 'pipeline' ? 'selected' : '' }}>Pipeline</option>
              <option value="running" {{ request('status') == 'running' ? 'selected' : '' }}>Running</option>
              <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Done</option>
              <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
          </div>
          <div class="col-md-2 mb-2">
            <select name="client_id" class="form-control">
              <option value="">Semua Client</option>
              @foreach($clients as $client)
              <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>
                {{ $client->name }}
              </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-2 mb-2">
            <select name="category" class="form-control">
              <option value="">Semua Kategori</option>
              @foreach($categories as $category)
              <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                {{ $category }}
              </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-2 mb-2">
            <select name="sort_by" class="form-control">
              <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Tanggal Dibuat</option>
              <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Nama</option>
              <option value="start_date" {{ request('sort_by') == 'start_date' ? 'selected' : '' }}>Tanggal Mulai</option>
              <option value="budget" {{ request('sort_by') == 'budget' ? 'selected' : '' }}>Budget</option>
              <option value="status" {{ request('sort_by') == 'status' ? 'selected' : '' }}>Status</option>
            </select>
          </div>
          <div class="col-md-1 mb-2">
            <button type="submit" class="btn btn-primary btn-block">
              <i class="mdi mdi-magnify"></i>
            </button>
          </div>
        </div>
      </form>

      <!-- Table -->
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="thead-light">
            <tr>
              <th width="5%">#</th>
              <th>Project</th>
              <th>Client</th>
              <th>Kategori</th>
              <th>Budget</th>
              <th>Tanggal</th>
              <th width="15%">Status</th>
              <th width="12%">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($projects as $index => $project)
            <tr data-project-id="{{ $project->id }}">
              <td>{{ $projects->firstItem() + $index }}</td>
              <td>
                <a href="{{ route('crm.projects.show', $project->id) }}" class="font-weight-bold text-primary">
                  {{ $project->name }}
                </a>
                @if($project->description)
                <br><small class="text-muted">{{ Str::limit($project->description, 50) }}</small>
                @endif
                @if($project->has_pic)
                <br>
                <span class="badge badge-info badge-sm mt-1">
                  <i class="mdi mdi-account-supervisor"></i> {{ $project->pic_count }} PIC
                </span>
                @if($project->all_spk_generated)
                <span class="badge badge-success badge-sm mt-1">
                  <i class="mdi mdi-check-all"></i> SPK Complete
                </span>
                @elseif($project->pics_without_spk > 0)
                <span class="badge badge-warning badge-sm mt-1">
                  <i class="mdi mdi-alert"></i> {{ $project->pics_without_spk }} SPK Pending
                </span>
                @endif
                @endif
              </td>
              <td>
                <a href="{{ route('crm.clients.show', $project->client_id) }}" class="text-dark">
                  {{ $project->client->name ?? '-' }}
                </a>
                @if($project->client && $project->client->company)
                <br><small class="text-muted">{{ $project->client->company }}</small>
                @endif
              </td>
              <td>
                @if($project->category)
                <span class="badge badge-secondary">{{ $project->category }}</span>
                @else
                <span class="text-muted">-</span>
                @endif
              </td>
              <td>{{ $project->formatted_budget }}</td>
              <td>
                <small>
                  <i class="mdi mdi-calendar-start text-success"></i> {{ $project->start_date->format('d M Y') }}
                  @if($project->end_date)
                  <br><i class="mdi mdi-calendar-end text-danger"></i> {{ $project->end_date->format('d M Y') }}
                  @endif
                </small>
              </td>
              <td>
                @can('crm.projects.edit')
                <div class="dropdown status-dropdown">
                  @php
                    $badgeClass = match($project->status) {
                      'pipeline' => 'btn-info',
                      'running' => 'btn-warning',
                      'done' => 'btn-success',
                      'cancelled' => 'btn-danger',
                      default => 'btn-secondary'
                    };
                    $statusIcon = match($project->status) {
                      'pipeline' => 'mdi-clipboard-list',
                      'running' => 'mdi-run-fast',
                      'done' => 'mdi-check-circle',
                      'cancelled' => 'mdi-close-circle',
                      default => 'mdi-help-circle'
                    };
                  @endphp
                  <button class="btn btn-sm {{ $badgeClass }} dropdown-toggle status-btn" type="button" 
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                          data-project-id="{{ $project->id }}"
                          data-current-status="{{ $project->status }}">
                    <i class="mdi {{ $statusIcon }}"></i> {{ ucfirst($project->status) }}
                  </button>
                  <div class="dropdown-menu dropdown-menu-right shadow">
                    <h6 class="dropdown-header">
                      <i class="mdi mdi-swap-horizontal"></i> Ubah Status
                    </h6>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item status-option {{ $project->status == 'pipeline' ? 'active disabled' : '' }}" 
                       href="#" data-status="pipeline">
                      <i class="mdi mdi-clipboard-list text-info"></i> Pipeline
                      @if($project->status == 'pipeline')
                      <i class="mdi mdi-check float-right text-success"></i>
                      @endif
                    </a>
                    <a class="dropdown-item status-option {{ $project->status == 'running' ? 'active disabled' : '' }}" 
                       href="#" data-status="running">
                      <i class="mdi mdi-run-fast text-warning"></i> Running
                      @if($project->status == 'running')
                      <i class="mdi mdi-check float-right text-success"></i>
                      @endif
                    </a>
                    <a class="dropdown-item status-option {{ $project->status == 'done' ? 'active disabled' : '' }}" 
                       href="#" data-status="done">
                      <i class="mdi mdi-check-circle text-success"></i> Done
                      @if($project->status == 'done')
                      <i class="mdi mdi-check float-right text-success"></i>
                      @endif
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item status-option {{ $project->status == 'cancelled' ? 'active disabled' : '' }}" 
                       href="#" data-status="cancelled">
                      <i class="mdi mdi-close-circle text-danger"></i> Cancelled
                      @if($project->status == 'cancelled')
                      <i class="mdi mdi-check float-right text-success"></i>
                      @endif
                    </a>
                  </div>
                </div>
                @else
                @php
                  $badgeClass = match($project->status) {
                    'pipeline' => 'badge-info',
                    'running' => 'badge-warning',
                    'done' => 'badge-success',
                    'cancelled' => 'badge-danger',
                    default => 'badge-secondary'
                  };
                @endphp
                <span class="badge {{ $badgeClass }}">{{ ucfirst($project->status) }}</span>
                @endcan
                @if($project->is_overdue)
                <br><span class="badge badge-danger mt-1">Overdue</span>
                @endif
              </td>
              <td>
                <a href="{{ route('crm.projects.show', $project->id) }}" class="btn btn-sm btn-info" title="Detail">
                  <i class="mdi mdi-eye"></i>
                </a>
                @can('crm.projects.edit')
                <a href="{{ route('crm.projects.edit', $project->id) }}" class="btn btn-sm btn-warning" title="Edit">
                  <i class="mdi mdi-pencil"></i>
                </a>
                @endcan
                @can('crm.projects.delete')
                <button type="button" class="btn btn-sm btn-danger btn-delete" 
                        data-id="{{ $project->id }}"
                        data-name="{{ $project->name }}"
                        data-url="{{ route('crm.projects.destroy', $project->id) }}"
                        title="Hapus">
                  <i class="mdi mdi-delete"></i>
                </button>
                @endcan
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="8" class="text-center text-muted">Belum ada data project</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="d-flex justify-content-end">
        {{ $projects->links() }}
      </div>
    </div>
  </div>
@endsection

@section('footjs')
  @include('template.footjs.global.tooltip')
  
  <script>
    $(document).ready(function() {
      // Handle status change
      $(document).on('click', '.status-option', function(e) {
        e.preventDefault();
        
        var $this = $(this);
        
        // Skip if already active/disabled
        if ($this.hasClass('disabled')) {
          return;
        }
        
        var $dropdown = $this.closest('.status-dropdown');
        var $btn = $dropdown.find('.status-btn');
        var projectId = $btn.data('project-id');
        var currentStatus = $btn.data('current-status');
        var newStatus = $this.data('status');
        var projectName = $this.closest('tr').find('a.text-primary').first().text().trim();

        // Status labels and classes
        var statusConfig = {
          'pipeline': { label: 'Pipeline', btnClass: 'btn-info', icon: 'mdi-clipboard-list' },
          'running': { label: 'Running', btnClass: 'btn-warning', icon: 'mdi-run-fast' },
          'done': { label: 'Done', btnClass: 'btn-success', icon: 'mdi-check-circle' },
          'cancelled': { label: 'Cancelled', btnClass: 'btn-danger', icon: 'mdi-close-circle' }
        };

        // Confirmation for cancelled status
        if (newStatus === 'cancelled') {
          Swal.fire({
            title: 'Batalkan Project?',
            html: 'Yakin ingin mengubah status project <strong>"' + projectName + '"</strong> menjadi <span class="text-danger">Cancelled</span>?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Ya, Batalkan!',
            cancelButtonText: 'Tidak'
          }).then((result) => {
            if (result.isConfirmed) {
              updateStatus(projectId, newStatus, $btn, $dropdown, statusConfig, projectName);
            }
          });
        } else {
          updateStatus(projectId, newStatus, $btn, $dropdown, statusConfig, projectName);
        }
      });

      // Function to update status via AJAX
      function updateStatus(projectId, newStatus, $btn, $dropdown, statusConfig, projectName) {
        // Show loading on button
        var originalHtml = $btn.html();
        $btn.html('<i class="mdi mdi-loading mdi-spin"></i> Updating...').prop('disabled', true);

        $.ajax({
          url: '{{ route("crm.projects.update-status") }}',
          method: 'POST',
          data: {
            _token: '{{ csrf_token() }}',
            project_id: projectId,
            status: newStatus
          },
          success: function(response) {
            if (response.success) {
              // Update button appearance
              var config = statusConfig[newStatus];
              $btn.removeClass('btn-info btn-warning btn-success btn-danger btn-secondary')
                  .addClass(config.btnClass)
                  .html('<i class="mdi ' + config.icon + '"></i> ' + config.label)
                  .data('current-status', newStatus)
                  .prop('disabled', false);

              // Update dropdown menu items
              $dropdown.find('.status-option').each(function() {
                var $item = $(this);
                var itemStatus = $item.data('status');
                
                // Remove all active states and check marks
                $item.removeClass('active disabled');
                $item.find('.mdi-check').remove();
                
                // Add active state and check mark to new status
                if (itemStatus === newStatus) {
                  $item.addClass('active disabled');
                  $item.append(' <i class="mdi mdi-check float-right text-success"></i>');
                }
              });

              // Update stats if provided
              if (response.stats) {
                $('#stat-total').text(response.stats.total);
                $('#stat-pipeline').text(response.stats.pipeline);
                $('#stat-running').text(response.stats.running);
                $('#stat-done').text(response.stats.done);
                $('#stat-cancelled').text(response.stats.cancelled);
              }

              // Show success toast
              Swal.fire({
                icon: 'success',
                title: 'Status Diperbarui!',
                html: 'Project <strong>"' + projectName + '"</strong> diubah menjadi <span class="badge badge-' + (newStatus === 'cancelled' ? 'danger' : (newStatus === 'done' ? 'success' : (newStatus === 'running' ? 'warning' : 'info'))) + '">' + config.label + '</span>',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
              });
            } else {
              // Restore original button
              $btn.html(originalHtml).prop('disabled', false);
              
              Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: response.message || 'Terjadi kesalahan saat mengubah status',
              });
            }
          },
          error: function(xhr) {
            // Restore original button
            $btn.html(originalHtml).prop('disabled', false);
            
            var errorMsg = 'Terjadi kesalahan saat mengubah status';
            if (xhr.responseJSON && xhr.responseJSON.message) {
              errorMsg = xhr.responseJSON.message;
            }
            
            Swal.fire({
              icon: 'error',
              title: 'Gagal!',
              text: errorMsg
            });
          }
        });
      }

      // Handle delete button click
      $(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();
        
        var btn = $(this);
        var id = btn.data('id');
        var name = btn.data('name');
        var url = btn.data('url');
        var row = btn.closest('tr');

        Swal.fire({
          title: 'Hapus Project?',
          html: 'Yakin ingin menghapus project <strong>"' + name + '"</strong>?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#e74a3b',
          cancelButtonColor: '#858796',
          confirmButtonText: 'Ya, Hapus!',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            // Show loading
            Swal.fire({
              title: 'Menghapus...',
              text: 'Mohon tunggu',
              allowOutsideClick: false,
              allowEscapeKey: false,
              didOpen: () => {
                Swal.showLoading();
              }
            });

            // Send AJAX request
            $.ajax({
              url: url,
              method: 'POST',
              data: {
                _token: '{{ csrf_token() }}',
                _method: 'DELETE'
              },
              success: function(response) {
                // Hapus row dari tabel
                row.fadeOut(300, function() {
                  $(this).remove();
                  
                  // Cek jika tidak ada data lagi
                  if ($('tbody tr').length === 0) {
                    $('tbody').html('<tr><td colspan="8" class="text-center text-muted">Belum ada data project</td></tr>');
                  }
                });

                // Update stats if provided
                if (response.stats) {
                  $('#stat-total').text(response.stats.total);
                  $('#stat-pipeline').text(response.stats.pipeline);
                  $('#stat-running').text(response.stats.running);
                  $('#stat-done').text(response.stats.done);
                  $('#stat-cancelled').text(response.stats.cancelled);
                }

                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil!',
                  text: 'Project "' + name + '" berhasil dihapus',
                  timer: 2000,
                  showConfirmButton: false
                });
              },
              error: function(xhr) {
                var errorMsg = 'Terjadi kesalahan saat menghapus data';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                  errorMsg = xhr.responseJSON.message;
                }
                
                Swal.fire({
                  icon: 'error',
                  title: 'Gagal!',
                  text: errorMsg
                });
              }
            });
          }
        });
      });
    });
  </script>
  
  @if(session('success'))
  <script>
    $(document).ready(function() {
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        timer: 3000,
        showConfirmButton: false
      });
    });
  </script>
  @endif

  @if(session('error'))
  <script>
    $(document).ready(function() {
      Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '{{ session('error') }}',
        timer: 3000,
        showConfirmButton: false
      });
    });
  </script>
  @endif
@endsection