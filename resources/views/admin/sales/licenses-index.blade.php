@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.sales')
@endsection

@section('title')
  Daftar Lisensi Produk
@endsection

@section('headmeta')
  <!-- DataTables -->
  <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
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
    .table tbody tr {
      vertical-align: middle;
    }
    .table tbody tr:hover {
      background-color: #f8f9fa;
    }
  </style>
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">Daftar Lisensi Produk</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
      <li class="breadcrumb-item active" aria-current="page">Daftar Lisensi Produk</li>
    </ol>
  </div>

  @if ($message = Session::get('success'))
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
          icon: 'success',
          title: 'Sukses!',
          text: '{!! $message !!}',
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
          text: '{!! $message !!}',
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
          <h6 class="m-0 font-weight-bold text-primary">Data Lisensi Produk</h6>
          <a class="m-0 float-right btn btn-primary btn-sm" href="{{ route('sales.licenses.create') }}">
            <i class="fas fa-plus-circle mr-2"></i>Tambah Lisensi
          </a>
        </div>

        <div class="card-body">
          <!-- Product Licenses Table -->
          <div class="table-responsive">
            <table class="table table-bordered table-hover" id="licensesTable" style="width: 100%;">
              <thead class="table-light">
                <tr>
                  <th style="width: 20px">#</th>
                  <th>Produk</th>
                  <th>Tipe Lisensi</th>
                  <th>Harga</th>
                  <th>Trial (hari)</th>
                  <th>Batas Pengguna</th>
                  <th>Diskon (%)</th>
                  <th>Status</th>
                  <th style="width: 60px">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($data as $license)
                  <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>
                      <strong class="text-dark">{{ $license->product->name ?? 'N/A' }}</strong><br>
                      <small class="text-muted">{{ $license->product->product_code ?? '' }}</small>
                    </td>
                    <td>
                      <span class="badge badge-primary">{{ ucfirst($license->licenseType->name ?? 'N/A') }}</span>
                    </td>
                    <td>
                      @if(!is_null($license->price))
                        <strong>Rp {{ number_format($license->price, 0, ',', '.') }}</strong>
                      @else
                        <small class="text-muted">-</small>
                      @endif
                    </td>
                    <td class="text-center">
                      @if(!is_null($license->trial_duration) && $license->trial_duration > 0)
                        <span class="badge badge-warning">{{ $license->trial_duration }} hari</span>
                      @else
                        <small class="text-muted">-</small>
                      @endif
                    </td>
                    <td class="text-center">
                      @if($license->seat_limit)
                        <span class="badge badge-info">{{ $license->seat_limit }} seats</span>
                      @else
                        <small class="text-muted">Unlimited</small>
                      @endif
                    </td>
                    <td class="text-primary">
                      @if (!is_null($license->discount) && $license->discount > 0)
                        {{ (int) $license->discount }}%
                      @else
                        -
                      @endif
                    </td>
                    <td class="text-center">
                      @if($license->is_active)
                        <span class="badge badge-success badge-status">Aktif</span>
                      @else
                        <span class="badge badge-danger badge-status">Nonaktif</span>
                      @endif
                    </td>
                    <td>
                      <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-info btn-sm" title="Lihat Detail"
                          onclick="viewLicenseDetail({{ $license->id }})">
                          <i class="fas fa-eye"></i>
                        </button>
                        <button type="button" class="btn btn-warning btn-sm" title="Edit"
                          onclick="editLicense({{ $license->id }})">
                          <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" title="Hapus"
                          onclick="deleteLicense({{ $license->id }}, '{{ $license->product->name ?? 'N/A' }}')">
                          <i class="fas fa-trash"></i>
                        </button>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                      <i class="fas fa-inbox fa-2x mb-2"></i>
                      <p>Belum ada lisensi produk</p>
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

  <!-- Detail Modal -->
  <div class="modal fade" id="detailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Detail Lisensi Produk</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body" id="detailContent">
          <!-- Detail akan dimuat di sini -->
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

@endsection

@section('footjs')
  <!-- DataTables -->
  <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
  <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

  <script>
    let licensesTable;
    let isEditMode = false;
    let editingId = null;

    document.addEventListener('DOMContentLoaded', function() {
      licensesTable = $('#licensesTable').DataTable({
        language: {
          url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json'
        },
        order: [[0, 'asc']]
      });
    });

    function viewLicenseDetail(id) {
      fetch(`/admin/licenses/${id}`, {
        headers: {
          "X-Requested-With": "XMLHttpRequest",
          "Accept": "application/json"
        }
      })
        .then(response => response.json())
        .then(data => {
          const priceInfo = `
              <div class="row mb-3">
                <div class="col-md-6">
                  <small class="text-muted">Harga:</small><br>
                  <strong class="text-primary">Rp ${new Intl.NumberFormat('id-ID').format(data.price || 0)}</strong>
                </div>
                <div class="col-md-6">
                  <small class="text-muted">Diskon:</small><br>
                  <strong>${new Intl.NumberFormat('id-ID').format(data.discount || 0)}%</strong>
                </div>
              </div>
              <div class="row mb-3">
                <div class="col-md-6">
                  <small class="text-muted">Trial:</small><br>
                  <strong>${data.trial_duration || 0} hari</strong>
                </div>
                <div class="col-md-6">
                  <small class="text-muted">Batas Pengguna:</small><br>
                  <strong>${data.seat_limit ? data.seat_limit + ' seats' : 'Unlimited'}</strong>
                </div>
              </div>`;

          let detailHtml = `
            <div class="card-body">
              <h6 class="font-weight-bold mb-3 border-bottom pb-2">Informasi Dasar</h6>
              <div class="row mb-3">
                <div class="col-md-6">
                  <small class="text-muted d-block">Produk</small>
                  <strong>${data.product?.name ?? 'N/A'}</strong><br>
                  <small class="text-muted">${data.product?.product_code || ''}</small>
                </div>
                <div class="col-md-6">
                  <small class="text-muted d-block">Tipe Lisensi</small>
                  <span class="badge badge-primary">${(data.license_type?.name || 'N/A').toUpperCase()}</span>
                </div>
              </div>

              <h6 class="font-weight-bold mb-3 border-bottom pb-2">Konfigurasi & Ketentuan</h6>
              ${priceInfo}
              <div class="row mb-3">
                <div class="col-md-6">
                  <small class="text-muted">Status:</small><br>
                  <span class="badge badge-${data.is_active ? 'success' : 'danger'}">${data.is_active ? 'Aktif' : 'Nonaktif'}</span>
                </div>
              </div>

              ${data.terms_and_conditions ? `
                <h6 class="font-weight-bold mb-3 border-bottom pb-2">Syarat & Ketentuan</h6>
                <p class="text-muted">${data.terms_and_conditions}</p>
              ` : ''}

              <hr>
              <small class="text-muted">
                <i class="fas fa-clock"></i> Dibuat: ${new Date(data.created_at).toLocaleString('id-ID')}<br>
                <i class="fas fa-sync"></i> Diperbarui: ${new Date(data.updated_at).toLocaleString('id-ID')}
              </small>
            </div>
          `;
          document.getElementById('detailContent').innerHTML = detailHtml;
          $('#detailModal').modal('show');
        })
        .catch(error => {
          Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal memuat detail lisensi',
            confirmButtonColor: '#dc3545'
          });
        });
    }

    function deleteLicense(id, productName) {
      Swal.fire({
        title: 'Hapus Lisensi?',
        text: `Apakah Anda yakin ingin menghapus lisensi dari produk "${productName}"?`,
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
          form.action = `/sales/licenses/${id}`;
          form.innerHTML = `
            @csrf
            @method('DELETE')
          `;
          document.body.appendChild(form);
          form.submit();
        }
      });
    }

    function editLicense(id) {
      window.location.href = `/sales/licenses/${id}/edit`;
    }
  </script>
@endsection

