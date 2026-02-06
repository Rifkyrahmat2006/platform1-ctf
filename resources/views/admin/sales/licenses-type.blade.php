@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.sales')
@endsection

@section('title')
  Daftar Tipe Lisensi
@endsection

@section('headmeta')
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <style>
    .badge-status {
      font-size: 0.875rem;
      padding: 0.5rem 0.75rem;
    }
    .text-truncate-lg {
      max-width: 300px;
    }
  </style>
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">Daftar Tipe Lisensi</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
      <li class="breadcrumb-item active" aria-current="page">Daftar Tipe Lisensi</li>
    </ol>
  </div>

  @if ($message = Session::get('success'))
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
          icon: 'success',
          title: 'Sukses!',
          text: '{{ $message }}',
          showConfirmButton: true,
          confirmButtonColor: '#28a745'
        });
      });
    </script>
  @endif

  @if ($message = Session::get('error'))
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
          icon: 'error',
          title: 'Gagal!',
          text: '{{ $message }}',
          showConfirmButton: true,
          confirmButtonColor: '#dc3545'
        });
      });
    </script>
  @endif

  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">Data Tipe Lisensi</h6>
          {{-- <button type="button" class="m-0 float-right btn btn-primary btn-sm" onclick="openCreateModal()">
            <i class="fas fa-plus-circle mr-2"></i>Tambah Tipe Lisensi
          </button> --}}
        </div>

        <div class="card-body">
          <!-- License Types Table -->
          <div class="table-responsive">
            <table class="table table-bordered" id="licenseTypesTable" style="width: 100%;">
              <thead class="table-light">
                <tr>
                  <th style="width: 50px">#</th>
                  <th>Nama Tipe</th>
                  <th>Deskripsi</th>
                  <th>Status</th>
                  {{-- <th style="width: 150px">Aksi</th> --}}
                </tr>
              </thead>
              <tbody>
                @forelse ($data as $licenseType)
                  <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $licenseType->name }}</strong></td>
                    <td>
                      <small class="text-truncate-lg" title="{{ $licenseType->description }}">
                        {{ Str::limit($licenseType->description, 50, '...') ?? '-' }}
                      </small>
                    </td>
                    <td>
                      @if($licenseType->is_active)
                        <span class="badge badge-success badge-status">Aktif</span>
                      @else
                        <span class="badge badge-danger badge-status">Tidak Aktif</span>
                      @endif
                    </td>
                    {{-- <td>
                      <div class="btn-group" role="group">
                        <button type="button" class="btn btn-warning btn-sm" title="Edit"
                          onclick="editLicenseType({{ $licenseType->id }})">
                          <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" title="Hapus"
                          onclick="deleteLicenseType({{ $licenseType->id }}, '{{ $licenseType->name }}')">
                          <i class="fas fa-trash"></i>
                        </button>
                      </div>
                    </td> --}}
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-center py-4 text-muted">
                      <i class="fas fa-inbox fa-2x mb-2"></i>
                      <p>Belum ada tipe lisensi</p>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Create/Edit Modal -->
  <div class="modal fade" id="licenseTypeModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Tambah Tipe Lisensi</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="licenseTypeForm" method="POST">
          @csrf
          <div class="modal-body">
            <div class="form-group">
              <label for="name">Nama Tipe Lisensi *</label>
              <input type="text" class="form-control" id="name" name="name" 
                placeholder="Contoh: Perpetual, Subscription" required>
              <small class="form-text text-muted">Contoh: perpetual, subscription, seat-based, usage-based</small>
            </div>

            <div class="form-group">
              <label for="description">Deskripsi</label>
              <textarea class="form-control" id="description" name="description" 
                rows="3" placeholder="Jelaskan tipe lisensi ini..."></textarea>
            </div>

            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
              <label class="form-check-label" for="is_active">
                Aktif
              </label>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

@endsection

@section('footjs')
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

  <script>
    let isEditMode = false;
    let editingId = null;

    function openCreateModal() {
      isEditMode = false;
      editingId = null;
      document.getElementById('licenseTypeForm').reset();
      document.getElementById('licenseTypeForm').action = "{{ route('sales.licenses-type.store') }}";
      document.getElementById('licenseTypeForm').method = 'POST';
      document.getElementById('modalTitle').textContent = 'Tambah Tipe Lisensi';
      document.querySelector('input[name="_method"]')?.remove();
      $('#licenseTypeModal').modal('show');
    }

    function editLicenseType(id) {
      fetch(`/sales/license-types/${id}/edit`)
        .then(response => response.json())
        .then(data => {
          isEditMode = true;
          editingId = id;
          document.getElementById('name').value = data.name;
          document.getElementById('description').value = data.description || '';
          document.getElementById('is_active').checked = data.is_active;
          
          const form = document.getElementById('licenseTypeForm');
          form.action = `/sales/license-types/${id}`;
          
          // Add method field for PUT request
          if (form.querySelector('input[name="_method"]')) {
            form.querySelector('input[name="_method"]').value = 'PUT';
          } else {
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'PUT';
            form.appendChild(methodInput);
          }
          
          document.getElementById('modalTitle').textContent = 'Edit Tipe Lisensi';
          $('#licenseTypeModal').modal('show');
        })
        .catch(error => {
          Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal memuat data tipe lisensi',
            confirmButtonColor: '#dc3545'
          });
        });
    }

    function deleteLicenseType(id, name) {
      Swal.fire({
        title: 'Hapus Tipe Lisensi?',
        text: `Apakah Anda yakin ingin menghapus tipe lisensi "${name}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          const form = document.createElement('form');
          form.method = 'POST';
          form.action = `/sales/license-types/${id}`;
          form.innerHTML = `
            @csrf
            @method('DELETE')
          `;
          document.body.appendChild(form);
          form.submit();
        }
      });
    }

    document.getElementById('licenseTypeForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const name = document.getElementById('name').value.trim();
      if (!name) {
        Swal.fire({
          icon: 'warning',
          title: 'Validasi!',
          text: 'Nama tipe lisensi harus diisi',
          confirmButtonColor: '#ffc107'
        });
        return;
      }

      this.submit();
    });
  </script>
@endsection

