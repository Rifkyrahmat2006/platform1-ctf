@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.crm')
@endsection

@section('title')
  {{ $active }}
@endsection

@section('headmeta')
  <!-- SweetAlert2 -->
  <link href="{{ asset('vendor/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">{{ $active }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('crm.index') }}">CRM</a></li>
      <li class="breadcrumb-item"><a href="{{ route('crm.positions.index') }}">Positions</a></li>
      <li class="breadcrumb-item active" aria-current="page">{{ $position->name }}</li>
    </ol>
  </div>

  <div class="row">
    <!-- Position Info Card -->
    <div class="col-xl-8 col-lg-7">
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">Detail Posisi</h6>
          <div>
            @can('crm.positions.edit')
            <a href="{{ route('crm.positions.edit', $position->id) }}" class="btn btn-sm btn-warning">
              <i class="mdi mdi-pencil"></i> Edit
            </a>
            @endcan
            @can('crm.positions.delete')
            <button type="button" class="btn btn-sm btn-danger btn-delete" 
                    data-id="{{ $position->id }}"
                    data-name="{{ $position->name }}"
                    data-url="{{ route('crm.positions.destroy', $position->id) }}">
              <i class="mdi mdi-delete"></i> Hapus
            </button>
            @endcan
          </div>
        </div>
        <div class="card-body">
          <div class="row mb-4">
            <div class="col-md-8">
              <h4 class="font-weight-bold text-gray-800">{{ $position->name }}</h4>
              <span class="badge badge-info">{{ $position->code }}</span>
              <span class="badge {{ $position->is_active ? 'badge-success' : 'badge-secondary' }}">
                {{ $position->is_active ? 'Active' : 'Inactive' }}
              </span>
            </div>
            <div class="col-md-4 text-md-right">
              <h4 class="font-weight-bold text-primary">{{ $position->project_pics_count }}</h4>
              <small class="text-muted">PIC menggunakan posisi ini</small>
            </div>
          </div>

          @if($position->description)
          <hr>
          <div class="mb-3">
            <strong><i class="mdi mdi-text"></i> Deskripsi</strong>
            <p class="mb-0">{{ $position->description }}</p>
          </div>
          @endif

          <hr>

          <div class="row">
            <div class="col-md-6">
              <small class="text-muted">
                <i class="mdi mdi-account-plus"></i> Dibuat oleh: {{ $position->createdBy->name ?? '-' }}
                <br>{{ $position->created_at->format('d M Y H:i') }}
              </small>
            </div>
            <div class="col-md-6">
              <small class="text-muted">
                <i class="mdi mdi-account-edit"></i> Terakhir diupdate: {{ $position->updatedBy->name ?? '-' }}
                <br>{{ $position->updated_at->format('d M Y H:i') }}
              </small>
            </div>
          </div>
        </div>
      </div>

      <!-- PICs using this position -->
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">
            <i class="mdi mdi-account-supervisor"></i> PIC yang menggunakan posisi ini
          </h6>
          <span class="badge badge-primary">{{ $position->project_pics_count }} PIC</span>
        </div>
        <div class="card-body">
          @if($position->projectPics->count() > 0)
            <div class="table-responsive">
              <table class="table table-bordered table-hover">
                <thead class="thead-light">
                  <tr>
                    <th>Nama PIC</th>
                    <th>Project</th>
                    <th>Client</th>
                    <th>SPK</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($position->projectPics as $pic)
                  <tr>
                    <td>
                      <strong>{{ $pic->name }}</strong>
                    </td>
                    <td>
                      @if($pic->project)
                        <a href="{{ route('crm.projects.show', $pic->project->id) }}">
                          {{ $pic->project->name }}
                        </a>
                        <br>
                        <small class="text-muted">
                          <span class="badge {{ $pic->project->status == 'running' ? 'badge-primary' : 'badge-secondary' }}">
                            {{ ucfirst($pic->project->status) }}
                          </span>
                        </small>
                      @else
                        <span class="text-muted">-</span>
                      @endif
                    </td>
                    <td>
                      @if($pic->project && $pic->project->client)
                        <a href="{{ route('crm.clients.show', $pic->project->client->id) }}">
                          {{ $pic->project->client->name }}
                        </a>
                      @else
                        <span class="text-muted">-</span>
                      @endif
                    </td>
                    <td>
                      @if($pic->spk_generated)
                        <span class="badge badge-success">
                          <i class="mdi mdi-check-circle"></i> {{ $pic->spk_number }}
                        </span>
                      @else
                        <span class="badge badge-warning">
                          <i class="mdi mdi-alert"></i> Belum dibuat
                        </span>
                      @endif
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <div class="text-center py-4">
              <i class="mdi mdi-account-off-outline mdi-48px text-gray-300"></i>
              <p class="text-muted mb-0">Belum ada PIC yang menggunakan posisi ini</p>
            </div>
          @endif
        </div>
      </div>
    </div>

    <!-- Quick Info Sidebar -->
    <div class="col-xl-4 col-lg-5">
      <!-- Stats Card -->
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Statistik</h6>
        </div>
        <div class="card-body">
          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <strong><i class="mdi mdi-account-supervisor"></i> Total PIC</strong>
              <span class="badge badge-primary badge-lg">{{ $position->project_pics_count }}</span>
            </div>
          </div>

          <hr>

          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <strong><i class="mdi mdi-file-document"></i> SPK Generated</strong>
              <span class="badge badge-success badge-lg">
                {{ $position->projectPics->where('spk_generated', true)->count() }}
              </span>
            </div>
          </div>

          <hr>

          <div class="mb-0">
            <div class="d-flex justify-content-between align-items-center">
              <strong><i class="mdi mdi-alert-circle"></i> SPK Pending</strong>
              <span class="badge badge-warning badge-lg">
                {{ $position->projectPics->where('spk_generated', false)->count() }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
        </div>
        <div class="card-body">
          <a href="{{ route('crm.positions.index') }}" class="btn btn-secondary btn-block mb-2">
            <i class="mdi mdi-arrow-left"></i> Kembali ke Daftar
          </a>
          @can('crm.positions.create')
          <a href="{{ route('crm.positions.create') }}" class="btn btn-primary btn-block">
            <i class="mdi mdi-plus"></i> Tambah Posisi Baru
          </a>
          @endcan
        </div>
      </div>
    </div>
  </div>
@endsection

@section('footjs')
  <!-- SweetAlert2 -->
  <script src="{{ asset('vendor/sweetalert2/sweetalert2.min.js') }}"></script>
  
  @include('template.footjs.global.tooltip')
  
  <script>
    $(document).ready(function() {
      // Handle delete button click
      $(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();
        
        var btn = $(this);
        var id = btn.data('id');
        var name = btn.data('name');
        var url = btn.data('url');

        Swal.fire({
          title: 'Hapus Posisi?',
          html: 'Yakin ingin menghapus posisi <strong>"' + name + '"</strong>?',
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
              method: 'DELETE',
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
                  window.location.href = '{{ route('crm.positions.index') }}';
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