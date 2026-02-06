@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.sales')
@endsection

@section('title')
  {{ isset($documentation) ? 'Edit Dokumentasi' : 'Tambah Dokumentasi' }}
@endsection

@section('headmeta')
  <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

  <style>
    .form-section-title {
      font-weight: 600;
      color: #2e59d9;
      margin-bottom: 8px;
      font-size: 0.95rem;
    }
    .form-section-title.required::after {
      content: ' *';
      color: #dc3545;
    }
    .file-input-box {
      background: #f8f9fc;
      border: 2px dashed #4e73df;
      padding: 25px;
      border-radius: 8px;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .file-input-box:hover {
      background: #e7f0ff;
      border-color: #2e59d9;
    }
    .file-name-display {
      background: #e7f0ff;
      border-left: 4px solid #4e73df;
      padding: 12px;
      border-radius: 4px;
      margin-top: 10px;
      font-size: 0.9rem;
    }
    .file-size-info {
      font-size: 0.85rem;
      color: #6c757d;
    }
  </style>
@endsection

@section('content')

  <!-- TITLE + BREADCRUMB -->
  <div class="d-sm-flex align-items-center justify-content-between mb-3">
    <h1 class="h3 text-gray-800">
      {{ isset($documentation) ? 'Edit Dokumentasi' : 'Tambah Dokumentasi' }}
    </h1>

    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="{{ route('sales.documentation.index') }}">Dokumentasi</a></li>
      <li class="breadcrumb-item active" aria-current="page">
        {{ isset($documentation) ? 'Edit' : 'Tambah' }}
      </li>
    </ol>
  </div>

  <!-- CARD FORM -->
  <div class="row">
    <div class="col-lg-12">
      <div class="card shadow mb-4">

        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">
            {{ isset($documentation) ? 'Form Edit Dokumentasi' : 'Form Tambah Dokumentasi' }}
          </h6>
        </div>

        <div class="card-body">

          <!-- ERROR ALERT -->
          @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <strong><i class="fas fa-exclamation-triangle mr-2"></i>Validasi Gagal!</strong>
              <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif

          <!-- SUCCESS ALERT -->
          @if ($message = Session::get('success'))
            <script>
              document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil!',
                  text: '{{ $message }}',
                  confirmButtonColor: '#28a745'
                });
              });
            </script>
          @endif

          <!-- GENERAL ERROR ALERT -->
          @if ($message = Session::get('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <i class="fas fa-exclamation-circle mr-2"></i>
              <strong>Terjadi kesalahan.</strong> {{ $message }}
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif

          <!-- FORM -->
          <form 
            action="{{ isset($documentation) ? route($route . '.update', $documentation->id) : route($route . '.store') }}"
            method="POST" 
            enctype="multipart/form-data"
            id="documentationForm">

            @csrf
            @if(isset($documentation))
              @method('PUT')
            @endif

            <div class="row">

              <!-- PRODUCT -->
              <div class="col-md-6 mb-3">
                <label class="form-section-title required">Produk</label>
                <select name="product_id" class="form-control @error('product_id') is-invalid @enderror" required>
                  <option value="">-- Pilih Produk --</option>
                  @foreach($products as $product)
                    <option value="{{ $product->id }}"
                      {{ isset($documentation) && $documentation->product_id == $product->id ? 'selected' : (old('product_id') == $product->id ? 'selected' : '') }}>
                      {{ $product->name }}
                    </option>
                  @endforeach
                </select>
                @error('product_id')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <!-- TITLE -->
              <div class="col-md-6 mb-3">
                <label class="form-section-title required">Judul Dokumen</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                  value="{{ $documentation->title ?? old('title') }}" 
                  placeholder="Masukkan judul dokumen..." required>
                @error('title')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <!-- DESCRIPTION -->
              <div class="col-md-12 mb-3">
                <label class="form-section-title">Deskripsi</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                  rows="3" placeholder="Tuliskan deskripsi dokumen...">{{ $documentation->description ?? old('description') }}</textarea>
                @error('description')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <!-- DOCUMENT TYPE -->
              <div class="col-md-6 mb-3">
                <label class="form-section-title required">Tipe Dokumen</label>
                <select name="document_type" class="form-control @error('document_type') is-invalid @enderror" required>
                  <option value="">-- Pilih Tipe Dokumen --</option>
                  <option value="pdf" {{ (isset($documentation) ? $documentation->document_type : old('document_type')) == 'pdf' ? 'selected' : '' }}>
                    <i class="fas fa-file-pdf mr-1"></i>PDF
                  </option>
                  <option value="word" {{ (isset($documentation) ? $documentation->document_type : old('document_type')) == 'word' ? 'selected' : '' }}>
                    <i class="fas fa-file-word mr-1"></i>Word (DOC/DOCX)
                  </option>
                  <option value="video" {{ (isset($documentation) ? $documentation->document_type : old('document_type')) == 'video' ? 'selected' : '' }}>
                    <i class="fas fa-video mr-1"></i>Video
                  </option>
                  <option value="image" {{ (isset($documentation) ? $documentation->document_type : old('document_type')) == 'image' ? 'selected' : '' }}>
                    <i class="fas fa-image mr-1"></i>Image
                  </option>
                  <option value="other" {{ (isset($documentation) ? $documentation->document_type : old('document_type')) == 'other' ? 'selected' : '' }}>
                    <i class="fas fa-file mr-1"></i>Lainnya
                  </option>
                </select>
                @error('document_type')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <!-- STATUS -->
              <div class="col-md-6 mb-3">
                <label class="form-section-title">Status Publikasi</label>
                @php
                  $isPublishedValue = old('is_published', isset($documentation) ? ($documentation->is_published ? '1' : '0') : '1');
                @endphp
                <input type="hidden" name="is_published" value="0">
                <div class="custom-control custom-switch">
                  <input type="checkbox" class="custom-control-input" name="is_published" id="isPublished" value="1"
                    {{ $isPublishedValue === '1' ? 'checked' : '' }}>
                  <label class="custom-control-label" for="isPublished">
                    Publikasikan Dokumentasi
                  </label>
                </div>
              </div>

              <!-- FILE UPLOAD -->
              <div class="col-md-12 mb-4">
                <label class="form-section-title {{ !isset($documentation) ? 'required' : '' }}">Upload File</label>
                <div class="file-input-box" id="fileInputBox">
                  <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-3"></i>
                  <p class="mb-2">
                    <strong>Klik untuk memilih file atau drag & drop</strong>
                  </p>
                  <small class="text-muted">Ukuran maksimal: 100MB</small>
                </div>
                <input type="file" name="file" id="fileInput" class="@error('file') is-invalid @enderror" 
                  style="display: none;" {{ !isset($documentation) ? 'required' : '' }}>

                <!-- File preview -->
                <div id="filePreview"></div>

                @if(isset($documentation) && $documentation->file_name)
                  <div class="file-name-display" id="currentFileDisplay">
                    <i class="fas fa-check-circle text-success mr-2"></i>
                    <strong>File saat ini:</strong> {{ $documentation->file_name }}
                    <br>
                    <small class="file-size-info">
                      Ukuran: {{ number_format($documentation->file_size / 1024, 2) }} KB
                    </small>
                  </div>
                @endif

                @error('file')
                  <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                @enderror
              </div>

            </div>

            <!-- BUTTON AREA -->
            <div class="d-flex justify-content-between mt-4 pt-3 border-top">
              <a href="{{ route($route . '.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
              </a>

              <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-2"></i>{{ isset($documentation) ? 'Perbarui' : 'Simpan' }}
              </button>
            </div>

          </form>

        </div>
      </div>
    </div>
  </div>

@endsection

@section('footjs')
  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    $(document).ready(function() {
      const fileInputBox = $('#fileInputBox');
      const fileInput = $('#fileInput');
      const filePreview = $('#filePreview');
      const MAX_FILE_SIZE = 100 * 1024 * 1024; // 100MB in bytes

      // Click to select file
      fileInputBox.on('click', function(e) {
        fileInput.click();
      });

      // Prevent default drag behavior on document
      $(document).on('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        return false;
      });

      $(document).on('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        return false;
      });

      // Drag and drop file
      fileInputBox.on('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).css('background-color', '#e7f0ff');
        return false;
      });

      fileInputBox.on('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).css('background-color', '#f8f9fc');
        return false;
      });

      fileInputBox.on('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).css('background-color', '#f8f9fc');

        const files = e.originalEvent.dataTransfer.files;
        if (files.length > 0) {
          fileInput[0].files = files;
          displayFilePreview();
        }
        return false;
      });

      // File input change
      fileInput.on('change', function() {
        displayFilePreview();
      });

      function displayFilePreview() {
        filePreview.empty();
        
        if (fileInput[0].files.length > 0) {
          const file = fileInput[0].files[0];
          const fileSizeMB = (file.size / 1024 / 1024).toFixed(2);
          
          // Validate file size
          if (file.size > MAX_FILE_SIZE) {
            filePreview.html(`
              <div class="alert alert-danger mt-3">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <strong>File terlalu besar!</strong> Ukuran file ${fileSizeMB} MB melebihi batas maksimal 100MB.
              </div>
            `);
            fileInput[0].value = ''; // Clear the input
            return;
          }
          
          filePreview.html(`
            <div class="file-name-display mt-3">
              <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                  <i class="fas fa-file text-primary mr-2"></i>
                  <strong>File baru:</strong> ${file.name}
                  <br>
                  <small class="file-size-info">Ukuran: ${fileSizeMB} MB</small>
                </div>
                <button type="button" class="btn btn-sm btn-danger ml-2" id="deleteFileBtn" title="Hapus file">
                  <i class="fas fa-trash-alt"></i>
                </button>
              </div>
            </div>
          `);

          // Delete file button handler
          $('#deleteFileBtn').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            fileInput[0].value = ''; // Clear file input
            filePreview.empty(); // Clear preview
            
            // Make file input required again if in create mode
            if ('{{ isset($documentation) ? 'false' : 'true' }}' === 'true') {
              fileInput.prop('required', true);
            }
          });
        }
      }
    });
  </script>
@endsection
