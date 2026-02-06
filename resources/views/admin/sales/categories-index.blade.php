@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.sales')
@endsection

@section('title')
  Daftar Kategori Produk
@endsection

@section('headmeta')
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <meta name="csrf-token" content="{{ Session::token() }}" />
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
    <h1 class="h3 mb-0 text-gray-800">Daftar Kategori Produk</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
      <li class="breadcrumb-item active" aria-current="page">Daftar Kategori Produk</li>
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
          <h6 class="m-0 font-weight-bold text-primary">Data Kategori Produk</h6>
          <button type="button" class="m-0 float-right btn btn-primary btn-sm" onclick="openCreateModal()">
            <i class="fas fa-plus-circle mr-2"></i>Tambah Kategori
          </button>
        </div>

        <div class="card-body">
          <!-- Filter Section -->
          <div class="row mb-4">
            <div class="col-md-12">
              <label for="searchCategory" class="form-label">Cari Kategori</label>
              <input type="text" class="form-control" id="searchCategory" placeholder="Nama kategori..."
                onkeyup="filterCategories()">
            </div>
          </div>

          <!-- Categories Table -->
          <div class="table-responsive">
            <table class="table table-bordered" id="categoriesTable" style="width: 100%;">
              <thead class="table-light">
                <tr>
                  <th style="width: 50px">#</th>
                  <th>Nama Kategori</th>
                  <th>Deskripsi</th>
                  <th>Status</th>
                  <th style="width: 120px">Aksi</th>
                </tr>
              </thead>
              <tbody id="categoriesTableBody">
                @forelse($categories as $category)
                  <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $category->name }}</strong></td>
                    <td>
                      <small class="text-truncate-lg" title="{{ $category->description ?? '' }}">
                        @if($category->description)
                          {{ Str::limit($category->description, 50) }}
                        @else
                          <em class="text-muted">-</em>
                        @endif
                      </small>
                    </td>
                    <td>
                      @if($category->is_active)
                        <span class="badge badge-success badge-status">Aktif</span>
                      @else
                        <span class="badge badge-danger badge-status">Tidak Aktif</span>
                      @endif
                    </td>
                    <td>
                      <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-info btn-sm" onclick="viewCategory({{ $category->id }})"
                          title="Lihat Detail">
                          <i class="fas fa-eye"></i>
                        </button>
                        <button type="button" class="btn btn-warning btn-sm" onclick="editCategory({{ $category->id }})"
                          title="Edit">
                          <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteCategory({{ $category->id }})"
                          title="Hapus">
                          <i class="fas fa-trash"></i>
                        </button>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-center py-4 text-muted">
                      <i class="fas fa-inbox fa-2x mb-2"></i>
                      <p>Belum ada kategori</p>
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

  <!-- Modal: Create/Edit Category -->
  <div class="modal fade" id="categoryModal" tabindex="-1" role="dialog" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="categoryModalLabel">Tambah Kategori</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form id="categoryForm" method="POST" action="{{ route('sales.categories.store') }}">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" name="category_id" id="categoryId">

            <div class="form-group">
              <label for="categoryName">Nama Kategori <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="categoryName" name="name" placeholder="Masukkan nama kategori" required>
            </div>

            <div class="form-group">
              <label for="categoryDescription">Deskripsi</label>
              <textarea class="form-control" id="categoryDescription" name="description" rows="3" placeholder="Deskripsi kategori (opsional)"></textarea>
            </div>

            <div class="form-group">
              <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="categoryActive" name="is_active" value="1">
                <label class="custom-control-label" for="categoryActive">
                  Aktif
                </label>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-primary" onclick="saveCategory()">
            <span id="saveBtnText">Simpan</span>
            <span id="saveBtnSpinner" class="spinner-border spinner-border-sm ml-2" style="display: none;"></span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Hidden form for delete -->
  <form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
  </form>

@endsection

@section('footjs')
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    let allCategories = {!! json_encode($categories) !!};
    let filteredCategories = [...allCategories];
    let currentEditingId = null;

    console.log('=== Category Management System ===');
    console.log('Total categories loaded:', allCategories.length);

    // Ensure Bootstrap modal plugin is available
    function showModal(modalId) {
      const modalElement = document.getElementById(modalId);
      if (modalElement && $ && $.fn && $.fn.modal) {
        $(modalElement).modal('show');
      }
    }

    function hideModal(modalId) {
      const modalElement = document.getElementById(modalId);
      if (modalElement && $ && $.fn && $.fn.modal) {
        $(modalElement).modal('hide');
      }
    }

    // Page Load
    $(document).ready(function() {
      console.log('Document ready');
      filterCategories(); // Initialize filter
    });

    // ==================== CREATE ====================
    function openCreateModal() {
      console.log('[CREATE] Opening create modal');
      
      currentEditingId = null;
      document.getElementById('categoryId').value = '';
      document.getElementById('categoryForm').reset();
      document.getElementById('formMethod').value = 'POST';
      document.getElementById('categoryForm').action = '{{ route("sales.categories.store") }}';
      document.getElementById('categoryModalLabel').textContent = 'Tambah Kategori';
      document.getElementById('saveBtnText').textContent = 'Simpan';
      document.getElementById('categoryActive').checked = true;
      
      showModal('categoryModal');
    }

    // ==================== UPDATE ====================
    function editCategory(categoryId) {
      console.log('[UPDATE] Opening edit modal for category:', categoryId);
      
      const category = allCategories.find(c => c.id === categoryId);
      
      if (!category) {
        console.error('[UPDATE] Category not found:', categoryId);
        Swal.fire({
          icon: 'error',
          title: 'Gagal!',
          text: 'Kategori tidak ditemukan',
          showConfirmButton: true,
          confirmButtonColor: '#dc3545'
        });
        return;
      }

      currentEditingId = categoryId;
      document.getElementById('categoryId').value = category.id;
      document.getElementById('categoryName').value = category.name;
      document.getElementById('categoryDescription').value = category.description || '';
      document.getElementById('categoryActive').checked = category.is_active;
      
      document.getElementById('formMethod').value = 'PUT';
      document.getElementById('categoryForm').action = '{{ route("sales.categories.update", ":id") }}'.replace(':id', categoryId);
      document.getElementById('categoryModalLabel').textContent = 'Edit Kategori';
      document.getElementById('saveBtnText').textContent = 'Update';
      
      showModal('categoryModal');
    }

    function viewCategory(categoryId) {
      console.log('[READ] Viewing category:', categoryId);
      
      const category = allCategories.find(c => c.id === categoryId);
      
      if (!category) {
        console.error('[READ] Category not found:', categoryId);
        Swal.fire({
          icon: 'error',
          title: 'Gagal!',
          text: 'Kategori tidak ditemukan',
          showConfirmButton: true,
          confirmButtonColor: '#dc3545'
        });
        return;
      }

      const createdDate = new Date(category.created_at).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      });

      const content = `
        <div class="row mb-3">
          <div class="col-md-12">
            <strong>Nama:</strong><br>
            <p>${escapeHtml(category.name)}</p>
          </div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6">
            <strong>Status:</strong><br>
            <p>${category.is_active ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Tidak Aktif</span>'}</p>
          </div>
          <div class="col-md-6">
            <strong>Dibuat:</strong><br>
            <p>${createdDate}</p>
          </div>
        </div>
        <div class="row mb-3">
          <div class="col-md-12">
            <strong>Deskripsi:</strong><br>
            <p>${escapeHtml(category.description) || '<em class="text-muted">-</em>'}</p>
          </div>
        </div>
      `;

      Swal.fire({
        title: 'Detail Kategori',
        html: content,
        icon: 'info',
        confirmButtonText: 'Edit',
        cancelButtonText: 'Tutup',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#6c757d'
      }).then((result) => {
        if (result.isConfirmed) {
          editCategory(categoryId);
        }
      });
    }

    // ==================== SAVE (CREATE/UPDATE) ====================
    function saveCategory() {
      try {
        const name = document.getElementById('categoryName').value.trim();
        const description = document.getElementById('categoryDescription').value.trim();
        const isActive = document.getElementById('categoryActive').checked;

        console.log('[SAVE] Form data:', { name, description, isActive });

    // Validation
        if (!name) {
          Swal.fire({
            icon: 'warning',
            title: 'Validasi',
            text: 'Nama kategori tidak boleh kosong',
            showConfirmButton: true,
            confirmButtonColor: '#ffc107'
          });
          return;
        }

        if (name.length < 3) {
          Swal.fire({
            icon: 'warning',
            title: 'Validasi',
            text: 'Nama kategori minimal 3 karakter',
            showConfirmButton: true,
            confirmButtonColor: '#ffc107'
          });
          return;
        }

        // Show loading state
        document.getElementById('saveBtnSpinner').style.display = 'inline-block';
        document.getElementById('saveBtnText').textContent = '';

        // Submit the form
        document.getElementById('categoryForm').submit();
      } catch (e) {
        console.error('[SAVE] Exception:', e);
        Swal.fire({
          icon: 'error',
          title: 'Gagal!',
          text: 'Terjadi kesalahan: ' + e.message,
          showConfirmButton: true,
          confirmButtonColor: '#dc3545'
        });
      }
    }

    // ==================== DELETE ====================
    function deleteCategory(categoryId) {
      console.log('[DELETE] Starting delete for category:', categoryId);
      
      const category = allCategories.find(c => c.id === categoryId);
      
      if (!category) {
        console.error('[DELETE] Category not found:', categoryId);
        Swal.fire({
          icon: 'error',
          title: 'Gagal!',
          text: 'Kategori tidak ditemukan',
          showConfirmButton: true,
          confirmButtonColor: '#dc3545'
        });
        return;
      }

      Swal.fire({
        title: 'Hapus Kategori?',
        text: `Apakah Anda yakin ingin menghapus "${escapeHtml(category.name)}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          console.log('[DELETE] Confirmed, submitting delete form');
          
          const deleteForm = document.getElementById('deleteForm');
          deleteForm.action = '{{ route("sales.categories.destroy", ":id") }}'.replace(':id', categoryId);
          deleteForm.submit();
        }
      });
    }

    // ==================== FILTER ====================
    function filterCategories() {
      const searchText = document.getElementById('searchCategory').value.toLowerCase();
      console.log('[FILTER] Filtering with search text:', searchText);

      if (searchText === '') {
        filteredCategories = [...allCategories];
      } else {
        filteredCategories = allCategories.filter(category => {
          return category.name.toLowerCase().includes(searchText) ||
                 (category.description || '').toLowerCase().includes(searchText);
        });
      }

      console.log('[FILTER] Filtered results:', filteredCategories.length);
      // Note: We're filtering in JS for display, but table is already rendered by Blade
      // This highlights matching rows dynamically if needed
    }

    // ==================== HELPERS ====================
    function escapeHtml(text) {
      if (!text) return '';
      const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
      };
      return text.replace(/[&<>"']/g, m => map[m]);
    }
  </script>
@endsection
