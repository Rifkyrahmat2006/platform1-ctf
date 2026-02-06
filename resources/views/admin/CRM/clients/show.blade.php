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
      <li class="breadcrumb-item"><a href="{{ route('crm.clients.index') }}">Clients</a></li>
      <li class="breadcrumb-item active" aria-current="page">{{ $client->name }}</li>
    </ol>
  </div>

  <div class="row">
    <!-- Client Info Card -->
    <div class="col-xl-4 col-lg-5">
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">Informasi Client</h6>
          <div>
            @can('crm.clients.edit')
            <a href="{{ route('crm.clients.edit', $client->id) }}" class="btn btn-sm btn-warning">
              <i class="mdi mdi-pencil"></i>
            </a>
            @endcan
          </div>
        </div>
        <div class="card-body">
          <div class="text-center mb-4">
            <div class="icon-circle bg-primary text-white mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem; line-height: 80px;">
              {{ strtoupper(substr($client->name, 0, 1)) }}
            </div>
            <h5 class="font-weight-bold mb-1">{{ $client->name }}</h5>
            @if($client->company)
            <p class="text-muted mb-0">{{ $client->company }}</p>
            @endif
          </div>

          <hr>

          <div class="mb-3">
            <strong><i class="mdi mdi-whatsapp text-success"></i> WhatsApp</strong>
            <p class="mb-0">
              <a href="{{ $client->whatsapp_url }}" target="_blank" class="btn btn-sm btn-success">
                <i class="mdi mdi-whatsapp"></i> {{ $client->whatsapp_number }}
              </a>
            </p>
          </div>

          @if($client->email)
          <div class="mb-3">
            <strong><i class="mdi mdi-email"></i> Email</strong>
            <p class="mb-0">{{ $client->email }}</p>
          </div>
          @endif

          @if($client->address)
          <div class="mb-3">
            <strong><i class="mdi mdi-map-marker"></i> Alamat</strong>
            <p class="mb-0">{{ $client->address }}</p>
          </div>
          @endif

          @if($client->notes)
          <div class="mb-3">
            <strong><i class="mdi mdi-note"></i> Catatan</strong>
            <p class="mb-0">{{ $client->notes }}</p>
          </div>
          @endif

          <hr>

          <div class="mb-3">
            <strong><i class="mdi mdi-calendar"></i> Hubungan Dimulai</strong>
            <p class="mb-0">
              @if($client->relationship_started_at)
              {{ $client->relationship_started_at->format('d M Y') }}
              <br><small class="text-muted">({{ $client->relationship_duration }})</small>
              @else
              <span class="text-muted">-</span>
              @endif
            </p>
          </div>

          <div class="mb-3">
            <strong>Status</strong>
            <p class="mb-0">
              @if($client->is_active)
              <span class="badge badge-success">Active</span>
              @else
              <span class="badge badge-warning">Dormant</span>
              @endif
            </p>
          </div>
        </div>
      </div>

      <!-- WhatsApp Quick Action -->
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-success"><i class="mdi mdi-whatsapp"></i> WhatsApp Quick Action</h6>
        </div>
        <div class="card-body">
          @if($whatsappTemplates->count() > 0)
          <div class="form-group">
            <label for="template_select">Pilih Template</label>
            <select id="template_select" class="form-control">
              <option value="">-- Pilih Template --</option>
              @foreach($whatsappTemplates as $template)
              <option value="{{ $template->id }}" data-message="{{ $template->message }}">
                {{ $template->name }} ({{ $template->category_label }})
              </option>
              @endforeach
            </select>
          </div>
          <div id="message_preview" class="alert alert-light d-none">
            <small class="text-muted">Preview:</small>
            <p id="preview_text" class="mb-0 mt-2"></p>
          </div>
          <button id="btn_send_wa" class="btn btn-success btn-block" disabled>
            <i class="mdi mdi-whatsapp"></i> Kirim WhatsApp
          </button>
          @else
          <p class="text-muted text-center mb-2">Belum ada template WhatsApp</p>
          <a href="{{ $client->whatsapp_url }}" target="_blank" class="btn btn-success btn-block">
            <i class="mdi mdi-whatsapp"></i> Buka WhatsApp
          </a>
          @endif
        </div>
      </div>
    </div>

    <!-- Projects Card -->
    <div class="col-xl-8 col-lg-7">
      <!-- Project Stats -->
      <div class="row mb-4">
        <div class="col-md-3">
          <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body py-2">
              <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $projectStats['total'] }}</div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body py-2">
              <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pipeline</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $projectStats['pipeline'] }}</div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body py-2">
              <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Running</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $projectStats['running'] }}</div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body py-2">
              <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Done</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $projectStats['done'] }}</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Projects List -->
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">Daftar Projects</h6>
          @can('crm.projects.create')
          <a href="{{ route('crm.projects.create', ['client_id' => $client->id]) }}" class="btn btn-sm btn-primary">
            <i class="mdi mdi-plus"></i> Tambah Project
          </a>
          @endcan
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered table-hover">
              <thead class="thead-light">
                <tr>
                  <th>Project</th>
                  <th>Kategori</th>
                  <th>Budget</th>
                  <th>Tanggal</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($client->projects as $project)
                <tr data-project-id="{{ $project->id }}">
                  <td>
                    <a href="{{ route('crm.projects.show', $project->id) }}" class="font-weight-bold text-primary">
                      {{ $project->name }}
                    </a>
                    @if($project->description)
                    <br><small class="text-muted">{{ Str::limit($project->description, 50) }}</small>
                    @endif
                  </td>
                  <td>{{ $project->category ?? '-' }}</td>
                  <td>{{ $project->formatted_budget }}</td>
                  <td>
                    {{ $project->start_date->format('d M Y') }}
                    @if($project->end_date)
                    <br><small class="text-muted">s/d {{ $project->end_date->format('d M Y') }}</small>
                    @endif
                  </td>
                  <td>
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
                    @if($project->is_overdue)
                    <span class="badge badge-danger">Overdue</span>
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
                    <button type="button" class="btn btn-sm btn-danger btn-delete-project" 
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
                  <td colspan="6" class="text-center text-muted">Belum ada project untuk client ini</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('footjs')
  @include('template.footjs.global.tooltip')
  
  <script>
    $(document).ready(function() {
      // Handle delete project button click
      $(document).on('click', '.btn-delete-project', function(e) {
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
                // Remove row from table
                row.fadeOut(300, function() {
                  $(this).remove();
                  
                  // Check if no more projects
                  if ($('tbody tr').length === 0) {
                    $('tbody').html('<tr><td colspan="6" class="text-center text-muted">Belum ada project untuk client ini</td></tr>');
                  }
                });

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

      // WhatsApp Template Handler
      $('#template_select').on('change', function() {
        var templateId = $(this).val();
        var btnSend = $('#btn_send_wa');
        var previewDiv = $('#message_preview');
        var previewText = $('#preview_text');
        
        if (templateId) {
          // Fetch preview from server
          $.ajax({
            url: '{{ route("crm.whatsapp-templates.preview") }}',
            method: 'POST',
            data: {
              _token: '{{ csrf_token() }}',
              template_id: templateId,
              client_id: {{ $client->id }}
            },
            success: function(data) {
              previewText.text(data.message);
              previewDiv.removeClass('d-none');
              btnSend.prop('disabled', false);
              btnSend.off('click').on('click', function() {
                window.open(data.whatsapp_url, '_blank');
              });
            },
            error: function() {
              previewDiv.addClass('d-none');
              btnSend.prop('disabled', true);
            }
          });
        } else {
          previewDiv.addClass('d-none');
          btnSend.prop('disabled', true);
        }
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