@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.crm')
@endsection

@section('title')
  {{ $active }}
@endsection

@section('headmeta')
  <style>
    .document-item {
      display: flex;
      align-items: center;
      padding: 0.75rem;
      background: #f8f9fc;
      border: 1px solid #e3e6f0;
      border-radius: 0.35rem;
      margin-bottom: 0.5rem;
      transition: all 0.2s;
    }
    .document-item:hover {
      background: #eaecf4;
      border-color: #d1d3e2;
    }
    .document-item .doc-icon {
      font-size: 2rem;
      margin-right: 1rem;
    }
    .document-item .doc-info {
      flex: 1;
    }
    .document-item .doc-name {
      font-weight: 600;
      margin-bottom: 0;
      color: #3a3b45;
    }
    .document-item .doc-meta {
      font-size: 0.75rem;
      color: #858796;
    }
    .document-item .doc-actions {
      display: flex;
      gap: 0.25rem;
    }
    .pic-card {
      border-left: 3px solid #4e73df;
      transition: all 0.2s;
    }
    .pic-card:hover {
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
    }
    .pic-card.spk-generated {
      border-left-color: #1cc88a;
    }
    .pic-card.spk-pending {
      border-left-color: #f6c23e;
    }
  </style>
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">{{ $active }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('crm.index') }}">CRM</a></li>
      <li class="breadcrumb-item"><a href="{{ route('crm.projects.index') }}">Projects</a></li>
      <li class="breadcrumb-item active" aria-current="page">{{ $project->name }}</li>
    </ol>
  </div>

  <div class="row">
    <!-- Project Info Card -->
    <div class="col-xl-8 col-lg-7">
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">Detail Project</h6>
          <div>
            @can('crm.projects.edit')
            <a href="{{ route('crm.projects.edit', $project->id) }}" class="btn btn-sm btn-warning">
              <i class="mdi mdi-pencil"></i> Edit
            </a>
            @endcan
            @can('crm.projects.delete')
            <button type="button" class="btn btn-sm btn-danger btn-delete" 
                    data-id="{{ $project->id }}"
                    data-name="{{ $project->name }}"
                    data-url="{{ route('crm.projects.destroy', $project->id) }}">
              <i class="mdi mdi-delete"></i> Hapus
            </button>
            @endcan
          </div>
        </div>
        <div class="card-body">
          <div class="row mb-4">
            <div class="col-md-6">
              <h4 class="font-weight-bold text-gray-800">{{ $project->name }}</h4>
              @if($project->service)
              <span class="badge badge-secondary">{{ $project->service->name }} ({{ $project->service->service_number }})</span>
              @elseif($project->category)
              <span class="badge badge-secondary">{{ $project->category }}</span>
              @endif
              
              @php
                $badgeClass = match($project->status) {
                  'pipeline' => 'badge-info',
                  'running' => 'badge-primary',
                  'done' => 'badge-success',
                  'cancelled' => 'badge-danger',
                  default => 'badge-secondary',
                };
              @endphp
              <span class="badge {{ $badgeClass }}">{{ ucfirst($project->status) }}</span>
              @if($project->is_overdue)
              <span class="badge badge-danger">Overdue</span>
              @endif
            </div>
            <div class="col-md-6 text-md-right">
              <h4 class="font-weight-bold text-primary">{{ $project->formatted_budget }}</h4>
              <small class="text-muted">Budget</small>
            </div>
          </div>

          <hr>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <strong><i class="mdi mdi-calendar-start text-success"></i> Tanggal Mulai</strong>
                <p class="mb-0">{{ $project->start_date->format('d F Y') }}</p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <strong><i class="mdi mdi-calendar-end text-danger"></i> Tanggal Selesai</strong>
                <p class="mb-0">
                  @if($project->end_date)
                    {{ $project->end_date->format('d F Y') }}
                    @if($project->status == 'done' && $project->completed_at)
                      <br><small class="text-muted">(Selesai: {{ $project->completed_at->format('d F Y') }})</small>
                    @endif
                  @else
                    <span class="text-muted">Belum ditentukan</span>
                  @endif
                </p>
              </div>
            </div>
          </div>

          @if($project->description)
          <hr>
          <div class="mb-3">
            <strong><i class="mdi mdi-text"></i> Deskripsi</strong>
            <p class="mb-0">{{ $project->description }}</p>
          </div>
          @endif

          @if($project->notes)
          <hr>
          <div class="mb-3">
            <strong><i class="mdi mdi-note"></i> Catatan</strong>
            <p class="mb-0">{{ $project->notes }}</p>
          </div>
          @endif

          @if($project->status == 'done' && $project->has_output)
          <hr>
          <div class="mb-3">
            <div class="d-flex align-items-center mb-2">
              <span class="badge badge-success mr-2"><i class="mdi mdi-check-circle"></i> Project Selesai</span>
              @if($project->completed_at)
              <small class="text-muted">Diselesaikan pada {{ $project->completed_at->format('d F Y') }}</small>
              @endif
            </div>
            
            @if($project->output_url)
            <div class="mb-2">
              <strong><i class="mdi mdi-link text-primary"></i> URL Output</strong>
              <p class="mb-0">
                <a href="{{ $project->formatted_output_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                  <i class="mdi mdi-open-in-new"></i> Buka URL
                </a>
              </p>
            </div>
            @endif
            
            @if($project->project_output)
            <div class="mb-0">
              <strong><i class="mdi mdi-text-box-check text-success"></i> Deskripsi Output</strong>
              <p class="mb-0">{{ $project->project_output }}</p>
            </div>
            @endif
          </div>
          @elseif($project->status == 'done' && !$project->has_output)
          <hr>
          <div class="alert alert-warning mb-3">
            <i class="mdi mdi-alert"></i> Project sudah selesai tapi belum ada informasi output.
            @can('crm.projects.edit')
            <a href="{{ route('crm.projects.edit', $project->id) }}" class="alert-link">Tambahkan output sekarang</a>
            @endcan
          </div>
          @endif

          <hr>

          <div class="row">
            <div class="col-md-6">
              <small class="text-muted">
                <i class="mdi mdi-account-plus"></i> Dibuat oleh: {{ $project->createdBy->name ?? '-' }}
                <br>{{ $project->created_at->format('d M Y H:i') }}
              </small>
            </div>
            <div class="col-md-6">
              <small class="text-muted">
                <i class="mdi mdi-account-edit"></i> Terakhir diupdate: {{ $project->updatedBy->name ?? '-' }}
                <br>{{ $project->updated_at->format('d M Y H:i') }}
              </small>
            </div>
          </div>
        </div>
      </div>

      <!-- Documents Card -->
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">
            <i class="mdi mdi-file-document-multiple"></i> Dokumen Kontrak
          </h6>
          <span class="badge badge-primary">{{ $project->documents->count() }} file</span>
        </div>
        <div class="card-body">
          @if($project->documents->count() > 0)
            @foreach($project->documents as $document)
            <div class="document-item">
              <i class="mdi {{ $document->file_icon }} doc-icon"></i>
              <div class="doc-info">
                <p class="doc-name">{{ $document->name }}</p>
                <span class="doc-meta">
                  {{ $document->formatted_size }}
                  @if($document->uploaded_at)
                    • Diupload {{ $document->uploaded_at->format('d M Y') }}
                  @endif
                  • oleh {{ $document->uploadedBy->name ?? 'System' }}
                </span>
              </div>
              <div class="doc-actions">
                <a href="{{ $document->file_url }}" target="_blank" class="btn btn-sm btn-outline-info" title="Lihat">
                  <i class="mdi mdi-eye"></i>
                </a>
                <a href="{{ $document->file_url }}" download="{{ $document->name }}" class="btn btn-sm btn-outline-primary" title="Download">
                  <i class="mdi mdi-download"></i>
                </a>
              </div>
            </div>
            @endforeach
          @else
            <div class="text-center py-4">
              <i class="mdi mdi-file-document-outline mdi-48px text-gray-300"></i>
              <p class="text-muted mb-0">Belum ada dokumen yang diupload</p>
              @can('crm.projects.edit')
              <a href="{{ route('crm.projects.edit', $project->id) }}" class="btn btn-sm btn-outline-primary mt-2">
                <i class="mdi mdi-plus"></i> Tambah Dokumen
              </a>
              @endcan
            </div>
          @endif
        </div>
      </div>

      <!-- PICs & SPK Card -->
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">
            <i class="mdi mdi-account-supervisor"></i> Person In Charge (PIC) & SPK
          </h6>
          <div>
            <span class="badge badge-primary">{{ $project->pics->count() }} PIC</span>
            @if($project->status == 'running' && $project->pics->count() > 0)
              @can('crm.projects.edit')
              <button type="button" id="generate-all-spk-btn" class="btn btn-sm btn-success ml-2">
                <i class="mdi mdi-file-document-multiple"></i> Generate Semua SPK
              </button>
              @endcan
            @endif
          </div>
        </div>
        <div class="card-body">
          @if($project->pics->count() > 0)
            @foreach($project->picsWithPosition as $pic)
            <div class="card pic-card mb-3 {{ $pic->spk_generated ? 'spk-generated' : 'spk-pending' }}">
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-md-5">
                    <h6 class="font-weight-bold mb-1">
                      <i class="mdi mdi-account-circle text-primary"></i> {{ $pic->name }}
                    </h6>
                    <span class="badge badge-info">{{ $pic->position_name }}</span>
                  </div>
                  <div class="col-md-4">
                    @if($pic->spk_generated && $pic->spk_number)
                      <div class="mb-2">
                        <small class="text-muted d-block">Nomor SPK:</small>
                        <strong class="text-success">{{ $pic->spk_number }}</strong>
                      </div>
                      @if($pic->spk_date)
                      <small class="text-muted">
                        <i class="mdi mdi-calendar"></i> {{ $pic->spk_date->format('d M Y') }}
                      </small>
                      @endif
                    @else
                      <span class="badge badge-warning">
                        <i class="mdi mdi-alert-circle"></i> SPK Belum Dibuat
                      </span>
                    @endif
                  </div>
                  <div class="col-md-3 text-right">
                    @if($pic->spk_generated && $pic->spk_file_path)
                      <!-- Download Button -->
                      <a href="{{ $pic->spk_file_url }}" 
                        download="SPK_{{ $pic->name }}_{{ $project->name }}.pdf" 
                        class="btn btn-sm btn-success mb-1" 
                        title="Download SPK">
                        <i class="mdi mdi-download"></i> Download
                      </a>
                      @can('crm.projects.edit')
                      @if($project->status == 'running')
                      <!-- Regenerate Button -->
                      <button type="button" 
                              class="btn btn-sm btn-warning mb-1 regenerate-spk-btn" 
                              data-pic-id="{{ $pic->id }}"
                              title="Generate Ulang SPK">
                        <i class="mdi mdi-refresh"></i>
                      </button>
                      @endif
                      @endcan
                    @else
                      @can('crm.projects.edit')
                      @if($project->status == 'running')
                      <!-- Generate Button -->
                      <button type="button" 
                              class="btn btn-sm btn-primary generate-spk-btn" 
                              data-pic-id="{{ $pic->id }}"
                              title="Generate SPK">
                        <i class="mdi mdi-file-document"></i> Generate SPK
                      </button>
                      @endif
                      @endcan
                    @endif
                  </div>
                </div>
              </div>
            </div>
            @endforeach
            
            @if($project->status == 'running' && !$project->all_spk_generated)
            <div class="alert alert-info mb-0 mt-3">
              <i class="mdi mdi-information"></i> 
              Masih ada {{ $project->pics_without_spk }} PIC yang belum memiliki SPK.
              @can('crm.projects.edit')
              Klik tombol "Generate SPK" atau "Generate Semua SPK" untuk membuat dokumen SPK.
              @endcan
            </div>
            @elseif($project->status == 'running' && $project->all_spk_generated)
            <div class="alert alert-success mb-0 mt-3">
              <i class="mdi mdi-check-circle"></i> Semua PIC sudah memiliki SPK
            </div>
            @elseif($project->status != 'running')
            <div class="alert alert-warning mb-0 mt-3">
              <i class="mdi mdi-alert"></i> SPK hanya dapat di-generate ketika status project adalah <strong>Running</strong>
            </div>
            @endif
          @else
            <div class="text-center py-4">
              <i class="mdi mdi-account-off-outline mdi-48px text-gray-300"></i>
              <p class="text-muted mb-0">Belum ada PIC untuk project ini</p>
              @can('crm.projects.edit')
              <a href="{{ route('crm.projects.edit', $project->id) }}" class="btn btn-sm btn-outline-primary mt-2">
                <i class="mdi mdi-plus"></i> Tambah PIC
              </a>
              @endcan
            </div>
          @endif
        </div>
      </div>
    </div>

    <!-- Client Info Card -->
    <div class="col-xl-4 col-lg-5">
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Informasi Client</h6>
        </div>
        <div class="card-body">
          @if($project->client)
          <div class="text-center mb-3">
            <div class="icon-circle bg-primary text-white mx-auto mb-3" style="width: 60px; height: 60px; font-size: 1.5rem; line-height: 60px;">
              {{ strtoupper(substr($project->client->name, 0, 1)) }}
            </div>
            <h5 class="font-weight-bold mb-1">
              <a href="{{ route('crm.clients.show', $project->client->id) }}" class="text-primary">
                {{ $project->client->name }}
              </a>
            </h5>
            @if($project->client->company)
            <p class="text-muted mb-0">{{ $project->client->company }}</p>
            @endif
          </div>

          <hr>

          <div class="mb-3">
            <strong><i class="mdi mdi-whatsapp text-success"></i> WhatsApp</strong>
            <p class="mb-0">
              <a href="{{ $project->client->whatsapp_url }}" target="_blank" class="btn btn-sm btn-success">
                <i class="mdi mdi-whatsapp"></i> {{ $project->client->whatsapp_number }}
              </a>
            </p>
          </div>

          @if($project->client->email)
          <div class="mb-3">
            <strong><i class="mdi mdi-email"></i> Email</strong>
            <p class="mb-0">{{ $project->client->email }}</p>
          </div>
          @endif

          <hr>

          <a href="{{ route('crm.clients.show', $project->client->id) }}" class="btn btn-outline-primary btn-block">
            <i class="mdi mdi-eye"></i> Lihat Detail Client
          </a>
          @else
          <p class="text-muted text-center mb-0">Client tidak ditemukan</p>
          @endif
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
        </div>
        <div class="card-body">
          <a href="{{ route('crm.projects.index') }}" class="btn btn-secondary btn-block mb-2">
            <i class="mdi mdi-arrow-left"></i> Kembali ke Daftar
          </a>
          @can('crm.projects.create')
          <a href="{{ route('crm.projects.create', ['client_id' => $project->client_id]) }}" class="btn btn-primary btn-block">
            <i class="mdi mdi-plus"></i> Project Baru untuk Client Ini
          </a>
          @endcan
        </div>
      </div>
    </div>
  </div>
@endsection

@section('footjs')
  @include('template.footjs.global.tooltip')
  
  <script>
    const projectId = {{ $project->id }};

    $(document).ready(function() {
      // Handle delete button click
      $(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();
        
        var btn = $(this);
        var id = btn.data('id');
        var name = btn.data('name');
        var url = btn.data('url');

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
                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil!',
                  text: response.message,
                  timer: 2000,
                  showConfirmButton: false
                }).then(() => {
                  window.location.href = '{{ route('crm.projects.index') }}';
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

      // Generate SPK for single PIC
      $(document).on('click', '.generate-spk-btn', function() {
        const picId = $(this).data('pic-id');
        const $btn = $(this);
        
        Swal.fire({
          title: 'Generate SPK?',
          text: 'Membuat dokumen SPK untuk PIC ini.',
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#4e73df',
          cancelButtonColor: '#858796',
          confirmButtonText: 'Ya, Generate!',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            Swal.fire({
              title: 'Generating SPK...',
              text: 'Mohon tunggu',
              allowOutsideClick: false,
              allowEscapeKey: false,
              didOpen: () => { Swal.showLoading(); }
            });
            
            $.ajax({
              url: '{{ route("crm.projects.generate-spk", ["projectId" => $project->id, "picId" => "__PIC_ID__"]) }}'.replace('__PIC_ID__', picId),
              method: 'POST',
              data: {
                _token: '{{ csrf_token() }}'
              },
              success: function(response) {
                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil!',
                  text: response.message,
                  timer: 2000,
                  showConfirmButton: false
                }).then(() => {
                  location.reload();
                });
              },
              error: function(xhr) {
                var errorMsg = 'Terjadi kesalahan saat generate SPK';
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

      // Regenerate SPK
      $(document).on('click', '.regenerate-spk-btn', function() {
        const picId = $(this).data('pic-id');
        
        Swal.fire({
          title: 'Generate Ulang SPK?',
          text: 'SPK lama akan dihapus dan diganti dengan yang baru.',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#f6c23e',
          cancelButtonColor: '#858796',
          confirmButtonText: 'Ya, Generate Ulang!',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            Swal.fire({
              title: 'Regenerating SPK...',
              text: 'Mohon tunggu',
              allowOutsideClick: false,
              allowEscapeKey: false,
              didOpen: () => { Swal.showLoading(); }
            });
            
            $.ajax({
              url: '{{ route("crm.projects.regenerate-spk", ["projectId" => $project->id, "picId" => "__PIC_ID__"]) }}'.replace('__PIC_ID__', picId),
              method: 'POST',
              data: {
                _token: '{{ csrf_token() }}'
              },
              success: function(response) {
                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil!',
                  text: response.message,
                  timer: 2000,
                  showConfirmButton: false
                }).then(() => {
                  location.reload();
                });
              },
              error: function(xhr) {
                var errorMsg = 'Terjadi kesalahan saat regenerate SPK';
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

      // Generate All SPK
      $('#generate-all-spk-btn').on('click', function() {
        Swal.fire({
          title: 'Generate Semua SPK?',
          text: 'Membuat SPK untuk semua PIC yang belum memiliki SPK.',
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#1cc88a',
          cancelButtonColor: '#858796',
          confirmButtonText: 'Ya, Generate Semua!',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            Swal.fire({
              title: 'Generating SPK...',
              text: 'Mohon tunggu',
              allowOutsideClick: false,
              allowEscapeKey: false,
              didOpen: () => { Swal.showLoading(); }
            });
            
            $.ajax({
              url: '{{ route("crm.projects.generate-all-spk", $project->id) }}',
              method: 'POST',
              data: {
                _token: '{{ csrf_token() }}'
              },
              success: function(response) {
                let message = response.message;
                if (response.results) {
                  const generated = response.results.filter(r => r.success).length;
                  const failed = response.results.filter(r => !r.success).length;
                  message += `\n\nBerhasil: ${generated}, Gagal: ${failed}`;
                }

                Swal.fire({
                  icon: response.results && response.results.some(r => !r.success) ? 'warning' : 'success',
                  title: 'Selesai!',
                  text: message,
                  timer: 3000,
                  showConfirmButton: false
                }).then(() => {
                  location.reload();
                });
              },
              error: function(xhr) {
                var errorMsg = 'Terjadi kesalahan saat generate SPK';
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