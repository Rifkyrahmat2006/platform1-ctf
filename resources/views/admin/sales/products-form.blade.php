@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.sales')
@endsection

@section('title')
  {{ isset($product) ? 'Edit Produk' : 'Tambah Produk' }}
@endsection

@section('headmeta')
  <!-- Select2 -->
  <link href="{{ asset('vendor/select2/dist/css/select2.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/select2/dist/css/select2-bootstrap4.min.css') }}" rel="stylesheet">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <style>
    .select2-container .select2-results__option[aria-disabled=true] {
      background-color: #dddfeb !important;
    }
    .form-section {
      margin-bottom: 2rem;
      padding: 1.5rem;
      background: #f8f9fa;
      border-radius: 0.35rem;
      border-left: 4px solid #004085;
    }
    .form-section-title {
      font-weight: 600;
      color: #004085;
      margin-bottom: 1rem;
      font-size: 1.1rem;
    }
    .required::after {
      content: ' *';
      color: #dc3545;
    }
  </style>
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">{{ isset($product) ? 'Edit Produk' : 'Tambah Produk' }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('sales.products.index') }}">Daftar Produk</a></li>
      <li class="breadcrumb-item active" aria-current="page">
        {{ isset($product) ? 'Edit' : 'Tambah' }}
      </li>
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <div class="card shadow">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">
            {{ isset($product) ? 'Edit Data Produk' : 'Form Tambah Produk' }}
          </h6>
        </div>
        <div class="card-body">
          @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <h4 class="alert-heading">Validation Error!</h4>
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif

          {{-- Form --}}
          <form id="productForm" method="POST" action="{{ isset($product) ? route('sales.products.update', $product->id) : route('sales.products.store') }}" enctype="multipart/form-data">
            @csrf
            @if(isset($product))
              @method('PUT')
            @endif

            <!-- Basic Information Section -->
            <div class="form-section">
              <h5 class="form-section-title"><i class="fas fa-info-circle mr-2"></i>Informasi Dasar</h5>

              <div class="form-group">
                <label for="productName" class="required">Nama Produk</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="productName" name="name" value="{{ old('name', $product->name ?? '') }}" required
                  placeholder="Masukkan nama produk">
                @error('name')
                  <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
                <small class="form-text text-muted">Nama produk yang akan ditampilkan</small>
              </div>

              <div class="row">
                {{-- <div class="col-md-6">
                  <div class="form-group">
                    <label for="productCode">Kode Produk</label>
                    <input type="text" class="form-control" id="productCode" name="product_code" readonly
                      placeholder="Akan dihasilkan otomatis">
                    <small class="form-text text-muted">Generated automatically</small>
                  </div>
                </div> --}}
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="productCategory" class="required">Kategori</label>
                    <select class="form-control @error('category_id') is-invalid @enderror" id="productCategory" name="category_id" required>
                      <option value="">Pilih Kategori</option>
                      @foreach ( $category as $item )
                        <option value="{{ $item->id }}" @selected(old('category_id', $product->category_id ?? null) == $item->id)>{{ $item->name }}</option>
                      @endforeach
                    </select>
                    @error('category_id')
                      <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="productBrand" class="required">Brand</label>
                    <select class="form-control @error('brand_id') is-invalid @enderror" id="productBrand" name="brand_id" required>
                      <option value="">Pilih Brand</option>
                      @foreach ( $brand as $item )
                        <option value="{{ $item->id }}" @selected(old('brand_id', $product->brand_id ?? null) == $item->id)>{{ $item->name }}</option>
                      @endforeach
                    </select>
                    @error('brand_id')
                      <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label for="productDescription">Deskripsi</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="productDescription" name="description" rows="4"
                  placeholder="Deskripsi detail tentang produk">{{ old('description', $product->description ?? '') }}</textarea>
                @error('description')
                  <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
                <small class="form-text text-muted">Deskripsi produk yang detail untuk customer</small>
              </div>

              <div class="form-group">
                <label for="productImage">Gambar Produk</label>
                @if(isset($product) && $product->image)
                  <div class="mb-2">
                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                    <p class="small text-muted mt-1">Gambar saat ini</p>
                  </div>
                @endif
                <div class="custom-file">
                  <input type="file" class="custom-file-input" id="productImage" name="image" accept="image/jpeg,image/png,image/jpg,image/webp">
                  <label class="custom-file-label" for="productImage">Pilih gambar...</label>
                </div>
                <small class="form-text text-muted">Format: JPEG, PNG, JPG, WEBP. Maksimal 2MB.</small>
                @error('image')
                  <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
              </div>
            </div>

            <!-- Technical Information Section -->
            <div class="form-section">
              <h5 class="form-section-title"><i class="fas fa-cogs mr-2"></i>Informasi Teknis</h5>

              <div class="form-group">
                <label for="productTechStack">Technology Stack</label>
                <input type="text" class="form-control @error('technology_stack') is-invalid @enderror" id="productTechStack" name="technology_stack" value="{{ old('technology_stack', is_array($product->technology_stack ?? null) ? implode(', ', $product->technology_stack) : ($product->technology_stack ?? '')) }}"
                  placeholder="e.g., PHP, Laravel, MySQL (pisahkan dengan koma)">
                @error('technology_stack')
                  <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
                <small class="form-text text-muted">Teknologi yang digunakan, pisahkan dengan koma</small>
              </div>

              <div class="form-group">
                <label for="productDependencies">Dependensi/Persyaratan</label>
                <input type="text" class="form-control @error('dependencies') is-invalid @enderror" id="productDependencies" name="dependencies" value="{{ old('dependencies', is_array($product->dependencies ?? null) ? implode(', ', $product->dependencies) : ($product->dependencies ?? '')) }}"
                  placeholder="e.g., Database, Server, API (pisahkan dengan koma)">
                @error('dependencies')
                  <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
                <small class="form-text text-muted">Persyaratan atau dependensi, pisahkan dengan koma</small>
              </div>
            </div>

            <!-- Status Section -->
            <div class="form-section">
              <h5 class="form-section-title"><i class="fas fa-toggle-on mr-2"></i>Status</h5>

              <div class="form-check form-switch">
                <input type="hidden" name="is_active" value="0">
                <input class="form-check-input" type="checkbox" id="productActive" name="is_active" value="1"
                  {{ isset($product) && $product->is_active ? 'checked' : (!isset($product) ? 'checked' : '') }}>
                <label class="form-check-label" for="productActive">
                  <strong>Produk Aktif</strong>
                  <small class="d-block text-muted">Produk ini akan ditampilkan di sistem</small>
                </label>
              </div>
            </div>

            <!-- Form Actions -->
            <div class="form-group mt-4">
              <button type="submit" class="btn btn-primary btn-md mr-2">
                <i class="fas fa-save mr-2"></i>{{ isset($product) ? 'Perbarui Produk' : 'Simpan Produk' }}
              </button>
              <a href="{{ route('sales.products.index') }}" class="btn btn-secondary btn-md">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Info Sidebar -->
    <div class="col-lg-4">
      <div class="card shadow mb-4">
        <div class="card-header py-3 bg-info">
          <h6 class="m-0 font-weight-bold text-white">
            <i class="fas fa-lightbulb mr-2"></i>Panduan
          </h6>
        </div>
        <div class="card-body">
          <h6 class="font-weight-bold mb-3">Tips Mengisi Form:</h6>
          <ul class="small">
            <li><strong>Nama Produk:</strong> Gunakan nama yang deskriptif dan mudah diingat</li>
            <li><strong>Kategori:</strong> Pilih kategori yang sesuai dengan jenis produk</li>
            <li><strong>Harga Dasar:</strong> Masukkan harga dalam format angka</li>
            <li><strong>Technology Stack:</strong> Berikan informasi teknis untuk developer</li>
            <li><strong>Status:</strong> Centang untuk membuat produk aktif</li>
          </ul>
        </div>
      </div>

      <div class="card shadow">
        <div class="card-header py-3 bg-success">
          <h6 class="m-0 font-weight-bold text-white">
            <i class="fas fa-check-circle mr-2"></i>Informasi Produk
          </h6>
        </div>
        <div class="card-body" id="productInfoBox" style="display: none;">
          <div class="mb-3">
            <small class="text-muted">Kode Produk</small>
            <p class="mb-2"><code id="infoProductCode">-</code></p>
          </div>
          <div class="mb-3">
            <small class="text-muted">Status</small>
            <p class="mb-2" id="infoProductStatus">-</p>
          </div>
          <div class="mb-3">
            <small class="text-muted">Dibuat</small>
            <p class="mb-0" id="infoProductCreated">-</p>
          </div>
          <div class="mb-3">
            <small class="text-muted">Diperbarui</small>
            <p class="mb-0" id="infoProductUpdated">-</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Success Modal - Removed, using SweetAlert2 instead -->
@endsection

@section('footjs')
  <!-- jQuery -->
  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <!-- Select2 -->
  <script src="{{ asset('vendor/select2/dist/js/select2.full.min.js') }}"></script>
  <!-- Bootstrap -->
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    const productData = {!! isset($product) ? json_encode($product) : 'null' !!};
    const successMessage = '{{ Session::get('success') }}';
    const errorMessage = '{{ Session::get('error') }}';

    $(document).ready(function() {
      // Show success/error alerts
      if (successMessage) {
        Swal.fire({
          icon: 'success',
          title: 'Sukses!',
          text: successMessage,
          showConfirmButton: true,
          confirmButtonColor: '#28a745'
        });
      }
      
      if (errorMessage) {
        Swal.fire({
          icon: 'error',
          title: 'Gagal!',
          text: errorMessage,
          showConfirmButton: true,
          confirmButtonColor: '#dc3545'
        });
      }
      
      initializeSelect2();
      
      if (productData) {
        loadProductData(productData);
      }

      // Generate slug on name change
      $('#productName').on('keyup', function() {
        const slug = generateSlug($(this).val());
        $('#productSlug').val(slug);
      });

      // Format currency input
      $('#productPrice').on('blur', function() {
        if ($(this).val()) {
          $(this).val(parseFloat($(this).val()).toFixed(2));
        }
      });

      // Handle form submission
      $('#productForm').on('submit', function(e) {
        e.preventDefault();
        submitProductForm();
      });
    });

    function initializeSelect2() {
      $('#productCategory').select2({
        theme: 'bootstrap4',
        placeholder: 'Pilih Kategori',
        width: '100%'
      });

      $('#productBrand').select2({
        theme: 'bootstrap4',
        placeholder: 'Pilih Brand',
        width: '100%'
      });

      // Custom file input label update
      $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
      });
    }

    function submitProductForm() {
      const form = document.getElementById('productForm');
      
      if (!form.checkValidity()) {
        form.reportValidity();
        return false;
      }

      // Ensure checkbox value is set
      const isActive = document.getElementById('productActive').checked;
      document.querySelector('input[name="is_active"]').value = isActive ? '1' : '0';

      // Submit the form
      form.submit();
    }

    function generateSlug(text) {
      return text
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '')
        .replace(/[\s_]+/g, '-')
        .replace(/^-+|-+$/g, '');
    }
  </script>
@endsection
