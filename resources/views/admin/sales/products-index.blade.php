@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.sales')
@endsection

@section('title')
  Daftar Produk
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
  </style>
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">Daftar Produk</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
      <li class="breadcrumb-item active" aria-current="page">Daftar Produk</li>
    </ol>
  </div>

  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">Data Produk</h6>
          <a class="m-0 float-right btn btn-primary btn-sm" href="{{ route('sales.products.create') }}">
            <i class="fas fa-plus-circle mr-2"></i>Tambah Produk
          </a>
        </div>

        <div class="card-body">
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

          <!-- Products Table -->
          <div class="table-responsive">
            <table class="table table-bordered" id="productsTable" style="width: 100%;">
              <thead class="table-light">
                <tr>
                  <th style="width: 50px">#</th>
                  <th>Kode Produk</th>
                  <th>Nama Produk</th>
                  <th>Kategori</th>
                  <th>Deskripsi</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($data as $product)
                  <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><code>{{ $product->product_code }}</code></td>
                    <td><strong>{{ $product->name }}</strong></td>
                    <td>
                      @if($product->category)
                        <span class="badge badge-info">{{ $product->category->name }}</span>
                      @else
                        <span class="text-muted">-</span>
                      @endif
                    </td>
                    <td>
                      <small class="text-truncate-lg" title="{{ $product->description }}">
                        {{ Str::limit($product->description, 40, '...') }}
                      </small>
                    </td>
                    <td>
                      @if($product->is_active)
                        <span class="badge badge-success badge-status">Aktif</span>
                      @else
                        <span class="badge badge-danger badge-status">Tidak Aktif</span>
                      @endif
                    </td>
                    <td>
                      <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-info btn-sm" onclick="viewProduct({{ $product->id }})"
                          title="Lihat Detail">
                          <i class="fas fa-eye"></i>
                        </button>
                        <a href="{{ route('sales.products.edit', $product->id) }}" class="btn btn-warning btn-sm"
                          title="Edit">
                          <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteProduct({{ $product->id }})"
                          title="Hapus">
                          <i class="fas fa-trash"></i>
                        </button>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                      <i class="fas fa-inbox fa-2x mb-2"></i>
                      <p>Belum ada produk</p>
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
@endsection

@section('footjs')
  <!-- jQuery -->
  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <!-- DataTables -->
  <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
  <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
  <!-- Bootstrap -->
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    $(document).ready(function() {
      $('#productsTable').DataTable({
        language: {
          url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json'
        },
        columnDefs: [
          { orderable: false, targets: 7 }
        ]
      });
    });

    function viewProduct(productId) {
      const products = {!! json_encode($data) !!};
      const product = products.find(p => p.id === productId);
      
      if (product) {
        let content = `
          <div class="text-left">
            ${product.image ? `
              <div class="row mb-3">
                <div class="col-md-12 text-center">
                  <img src="/${product.image}" alt="${product.name}" class="img-fluid rounded" style="max-height: 300px; object-fit: cover;">
                </div>
              </div>
            ` : ''}
            
            <div class="row mb-3">
              <div class="col-md-6">
                <h6 class="text-muted font-weight-bold">Kode Produk</h6>
                <p><code>${product.product_code}</code></p>
              </div>
              <div class="col-md-6">
                <h6 class="text-muted font-weight-bold">Nama Produk</h6>
                <p><strong>${product.name}</strong></p>
              </div>
            </div>
            
            <div class="row mb-3">
              <div class="col-md-6">
                <h6 class="text-muted font-weight-bold">Kategori</h6>
                <p>${product.category ? `<span class="badge badge-info">${product.category.name}</span>` : '-'}</p>
              </div>

            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <h6 class="text-muted font-weight-bold">Status</h6>
                <p>${product.is_active ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Tidak Aktif</span>'}</p>
              </div>
              <div class="col-md-6">
                <h6 class="text-muted font-weight-bold">Dibuat</h6>
                <p>${new Date(product.created_at).toLocaleString('id-ID')}</p>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-12">
                <h6 class="text-muted font-weight-bold">Deskripsi</h6>
                <p>${product.description || '-'}</p>
              </div>
            </div>

            ${product.technology_stack ? `
              <div class="row mb-3">
                <div class="col-md-12">
                  <h6 class="text-muted font-weight-bold">Technology Stack</h6>
                  <p>${Array.isArray(product.technology_stack) ? product.technology_stack.join(', ') : product.technology_stack}</p>
                </div>
              </div>
            ` : ''}

            ${product.dependencies ? `
              <div class="row mb-3">
                <div class="col-md-12">
                  <h6 class="text-muted font-weight-bold">Dependensi</h6>
                  <p>${Array.isArray(product.dependencies) ? product.dependencies.join(', ') : product.dependencies}</p>
                </div>
              </div>
            ` : ''}
          </div>
        `;

        Swal.fire({
          title: 'Detail Produk',
          html: content,
          icon: 'info',
          confirmButtonText: 'Edit',
          cancelButtonText: 'Tutup',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#6c757d',
          width: '600px'
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = `{{ route('sales.products.edit', '') }}/${productId}`;
          }
        });
      }
    }

    function deleteProduct(productId) {
      Swal.fire({
        title: 'Hapus Produk?',
        text: 'Tindakan ini tidak dapat dibatalkan!',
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
          form.action = `{{ route('sales.products.destroy', '') }}/${productId}`;
          
          const csrfToken = document.createElement('input');
          csrfToken.type = 'hidden';
          csrfToken.name = '_token';
          csrfToken.value = '{{ csrf_token() }}';
          
          const methodInput = document.createElement('input');
          methodInput.type = 'hidden';
          methodInput.name = '_method';
          methodInput.value = 'DELETE';
          
          form.appendChild(csrfToken);
          form.appendChild(methodInput);
          document.body.appendChild(form);
          form.submit();
        }
      });
    }

    function formatCurrency(value) {
      return new Intl.NumberFormat('id-ID', {
        style: 'decimal',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
      }).format(value);
    }
  </script>
@endsection
