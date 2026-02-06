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
      <li class="breadcrumb-item active" aria-current="page">Positions</li>
    </ol>
  </div>

  {{-- Stats Cards --}}
  <div class="row mb-4">
    <div class="col-xl-4 col-md-6 mb-4">
      <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Positions</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $positionStats['total'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-account-tie mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
      <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $positionStats['active'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-check-circle mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
      <div class="card border-left-secondary shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Inactive</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $positionStats['inactive'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-close-circle mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
      <h6 class="m-0 font-weight-bold text-primary">Daftar Posisi PIC</h6>
      @can('crm.positions.create')
      <a href="{{ route('crm.positions.create') }}" class="btn btn-primary btn-sm">
        <i class="mdi mdi-plus"></i> Tambah Posisi
      </a>
      @endcan
    </div>
    <div class="card-body">
      {{-- Search & Filter --}}
      <form action="{{ route('crm.positions.index') }}" method="GET" class="mb-4">
        <div class="row">
          <div class="col-md-4 mb-2">
            <input type="text" class="form-control" name="search" placeholder="Cari nama atau kode posisi..." value="{{ request('search') }}">
          </div>
          <div class="col-md-3 mb-2">
            <select class="form-control" name="is_active">
              <option value="">-- Semua Status --</option>
              <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Aktif</option>
              <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
          </div>
          <div class="col-md-3 mb-2">
            <button type="submit" class="btn btn-primary">
              <i class="mdi mdi-magnify"></i> Cari
            </button>
            <a href="{{ route('crm.positions.index') }}" class="btn btn-secondary">
              <i class="mdi mdi-refresh"></i> Reset
            </a>
          </div>
        </div>
      </form>

      @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      @endif

      @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      @endif

      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="thead-light">
            <tr>
              <th width="5%">No</th>
              <th>Nama Posisi</th>
              <th width="10%">Kode</th>
              <th>Deskripsi</th>
              <th width="10%">Jumlah PIC</th>
              <th width="10%">Status</th>
              <th width="15%">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($positions as $index => $position)
            <tr>
              <td>{{ $positions->firstItem() + $index }}</td>
              <td>
                <a href="{{ route('crm.positions.show', $position->id) }}">
                  <strong>{{ $position->name }}</strong>
                </a>
              </td>
              <td>
                <span class="badge badge-info">{{ $position->code }}</span>
              </td>
              <td>
                @if($position->description)
                  <small>{{ Str::limit($position->description, 50) }}</small>
                @else
                  <small class="text-muted">-</small>
                @endif
              </td>
              <td class="text-center">
                <span class="badge badge-primary">{{ $position->project_pics_count }}</span>
              </td>
              <td class="text-center">
                @can('crm.positions.edit')
                <button type="button" class="btn btn-sm btn-toggle-status {{ $position->is_active ? 'btn-success' : 'btn-secondary' }}"
                        data-id="{{ $position->id }}"
                        data-toggle="tooltip"
                        title="Klik untuk {{ $position->is_active ? 'menonaktifkan' : 'mengaktifkan' }}">
                  {{ $position->is_active ? 'Active' : 'Inactive' }}
                </button>
                @else
                <span class="badge {{ $position->is_active ? 'badge-success' : 'badge-secondary' }}">
                  {{ $position->is_active ? 'Active' : 'Inactive' }}
                </span>
                @endcan
              </td>
              <td class="text-center">
                <a href="{{ route('crm.positions.show', $position->id) }}" class="btn btn-info btn-sm" data-toggle="tooltip" title="Detail">
                  <i class="mdi mdi-eye"></i>
                </a>
                @can('crm.positions.edit')
                <a href="{{ route('crm.positions.edit', $position->id) }}" class="btn btn-warning btn-sm" data-toggle="tooltip" title="Edit">
                  <i class="mdi mdi-pencil"></i>
                </a>
                @endcan
                @can('crm.positions.delete')
                <button type="button" class="btn btn-danger btn-sm btn-delete" 
                        data-id="{{ $position->id }}" 
                        data-name="{{ $position->name }}"
                        data-toggle="tooltip" 
                        title="Hapus">
                  <i class="mdi mdi-delete"></i>
                </button>
                @endcan
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="text-center text-muted">Tidak ada data posisi.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{-- Pagination --}}
      <div class="d-flex justify-content-between align-items-center mt-3">
        <div>
          Menampilkan {{ $positions->firstItem() ?? 0 }} - {{ $positions->lastItem() ?? 0 }} dari {{ $positions->total() }} data
        </div>
        <div>
          {{ $positions->links() }}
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
      // Delete confirmation
      $('.btn-delete').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        
        Swal.fire({
          title: 'Hapus Posisi?',
          html: `Apakah Anda yakin ingin menghapus posisi <strong>${name}</strong>?`,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#3085d6',
          confirmButtonText: 'Ya, Hapus!',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              url: '{{ route("crm.positions.destroy", ":id") }}'.replace(':id', id),
              type: 'DELETE',
              data: {
                _token: '{{ csrf_token() }}'
              },
              success: function(response) {
                if (response.success) {
                  Swal.fire({
                    title: 'Berhasil!',
                    text: response.message,
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                  }).then(() => {
                    window.location.reload();
                  });
                } else {
                  Swal.fire('Gagal!', response.message, 'error');
                }
              },
              error: function(xhr) {
                const response = xhr.responseJSON;
                Swal.fire('Gagal!', response?.message || 'Terjadi kesalahan.', 'error');
              }
            });
          }
        });
      });

      // Toggle status
      $('.btn-toggle-status').on('click', function() {
        const btn = $(this);
        const id = btn.data('id');
        
        $.ajax({
          url: '{{ route("crm.positions.toggle-status", ":id") }}'.replace(':id', id),
          type: 'POST',
          data: {
            _token: '{{ csrf_token() }}'
          },
          success: function(response) {
            if (response.success) {
              if (response.is_active) {
                btn.removeClass('btn-secondary').addClass('btn-success').text('Active');
                btn.attr('title', 'Klik untuk menonaktifkan');
              } else {
                btn.removeClass('btn-success').addClass('btn-secondary').text('Inactive');
                btn.attr('title', 'Klik untuk mengaktifkan');
              }
              
              Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: response.message,
                showConfirmButton: false,
                timer: 1500
              });
            }
          },
          error: function(xhr) {
            const response = xhr.responseJSON;
            Swal.fire('Gagal!', response?.message || 'Terjadi kesalahan.', 'error');
          }
        });
      });
    });
  </script>
@endsection