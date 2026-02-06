@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.crm')
@endsection

@section('title')
  {{ $active }}
@endsection

@section('headmeta')
  <!-- Select2 -->
  <link href="{{ asset('vendor/select2/dist/css/select2.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/select2/dist/css/select2-bootstrap4.min.css') }}" rel="stylesheet">
  <style>
    .file-upload-preview {
      background: #f8f9fc;
      border: 1px dashed #d1d3e2;
      border-radius: 0.35rem;
      padding: 1rem;
    }
    .file-item {
      display: flex;
      align-items: center;
      padding: 0.5rem;
      background: white;
      border: 1px solid #e3e6f0;
      border-radius: 0.25rem;
      margin-bottom: 0.5rem;
    }
    .file-item .file-icon {
      font-size: 1.5rem;
      margin-right: 0.75rem;
    }
    .file-item .file-info {
      flex: 1;
    }
    .file-item .file-name {
      font-weight: 500;
      margin-bottom: 0;
    }
    .file-item .file-size {
      font-size: 0.75rem;
      color: #858796;
    }
    .file-item .btn-remove {
      padding: 0.25rem 0.5rem;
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
      <li class="breadcrumb-item active" aria-current="page">Tambah</li>
    </ol>
  </div>

  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Form Tambah Project</h6>
    </div>
    <div class="card-body">
      <form action="{{ route('crm.projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        @if($selectedClientId)
        <input type="hidden" name="redirect_to_client" value="1">
        @endif

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="client_id">Client <span class="text-danger">*</span></label>
              <select class="form-control select2-client @error('client_id') is-invalid @enderror" id="client_id" name="client_id" required>
                <option value="">-- Pilih Client --</option>
                @foreach($clients as $client)
                <option value="{{ $client->id }}" 
                        data-company="{{ $client->company }}"
                        data-email="{{ $client->email }}"
                        {{ old('client_id', $selectedClientId) == $client->id ? 'selected' : '' }}>
                  {{ $client->name }} {{ $client->company ? '(' . $client->company . ')' : '' }}
                </option>
                @endforeach
              </select>
              @error('client_id')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="name">Nama Project <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
              @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="service_id">Kategori Service <span class="text-danger">*</span></label>
              <select class="form-control select2-service @error('service_id') is-invalid @enderror" id="service_id" name="service_id" required>
                <option value="">-- Pilih Service --</option>
                @foreach($services as $service)
                <option value="{{ $service->id }}" 
                        data-service-number="{{ $service->service_number }}"
                        {{ old('service_id') == $service->id ? 'selected' : '' }}>
                  {{ $service->name }} ({{ $service->service_number }})
                </option>
                @endforeach
              </select>
              <small class="form-text text-muted">Service number: <span id="selected-service-number">-</span></small>
              @error('service_id')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="budget">Budget (Rp)</label>
              <input type="number" class="form-control @error('budget') is-invalid @enderror" id="budget" name="budget" value="{{ old('budget') }}" min="0" step="1000">
              @error('budget')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <label for="start_date">Tanggal Mulai <span class="text-danger">*</span></label>
              <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required>
              @error('start_date')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label for="end_date">Tanggal Selesai</label>
              <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date') }}">
              @error('end_date')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label for="status">Status <span class="text-danger">*</span></label>
              <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                <option value="pipeline" {{ old('status') == 'pipeline' ? 'selected' : '' }}>Pipeline</option>
                <option value="running" {{ old('status') == 'running' ? 'selected' : '' }}>Running</option>
                <option value="done" {{ old('status') == 'done' ? 'selected' : '' }}>Done</option>
                <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
              </select>
              @error('status')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>

        <!-- Document Upload Section -->
        <div class="form-group">
          <label><i class="mdi mdi-file-document-multiple"></i> Dokumen Kontrak</label>
          <div class="file-upload-preview">
            <div id="file-list">
              <!-- Files will be listed here -->
            </div>
            <div class="text-center py-3" id="upload-placeholder">
              <i class="mdi mdi-cloud-upload mdi-48px text-gray-400"></i>
              <p class="mb-2 text-muted">Drag & drop file atau klik tombol di bawah</p>
              <label for="documents" class="btn btn-outline-primary btn-sm mb-0">
                <i class="mdi mdi-plus"></i> Pilih File
              </label>
              <input type="file" id="documents" name="documents[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" class="d-none">
              <p class="small text-muted mt-2 mb-0">
                Format: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG (Maks. 10MB per file)
              </p>
            </div>
          </div>
          @error('documents')
          <small class="text-danger">{{ $message }}</small>
          @enderror
          @error('documents.*')
          <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        <!-- Project Output Section (show only when status is done) -->
        <div class="form-group" id="output-section" style="display: none;">
          <div class="card bg-light">
            <div class="card-header py-2">
              <h6 class="m-0 font-weight-bold text-success">
                <i class="mdi mdi-check-circle"></i> Project Output
              </h6>
            </div>
            <div class="card-body">
              <div class="form-group">
                <label for="output_url">URL Output (Website, App Link, dll)</label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text"><i class="mdi mdi-link"></i></span>
                  </div>
                  <input type="url" class="form-control @error('output_url') is-invalid @enderror" id="output_url" name="output_url" value="{{ old('output_url') }}" placeholder="https://example.com">
                </div>
                @error('output_url')
                <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>
              <div class="form-group mb-0">
                <label for="project_output">Deskripsi Output</label>
                <textarea class="form-control @error('project_output') is-invalid @enderror" id="project_output" name="project_output" rows="3" placeholder="Jelaskan hasil project yang telah diselesaikan...">{{ old('project_output') }}</textarea>
                @error('project_output')
                <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>
            </div>
          </div>
        </div>

        <!-- PICs Section -->
        <div class="card bg-light mb-3">
          <div class="card-header py-2">
            <h6 class="m-0 font-weight-bold text-primary">
              <i class="mdi mdi-account-supervisor"></i> Person In Charge (PIC)
            </h6>
          </div>
          <div class="card-body">
            <div id="pics-container">
              <!-- PICs will be added here dynamically -->
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" id="add-pic-btn">
              <i class="mdi mdi-plus"></i> Tambah PIC
            </button>
            <small class="form-text text-muted mt-2">
              <i class="mdi mdi-information"></i> PIC akan otomatis dibuatkan SPK saat status project menjadi "Running"
            </small>
          </div>
        </div>

        <div class="form-group">
          <label for="description">Deskripsi</label>
          <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
          @error('description')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label for="notes">Catatan</label>
          <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
          @error('notes')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="d-flex justify-content-between">
          <a href="{{ $selectedClientId ? route('crm.clients.show', $selectedClientId) : route('crm.projects.index') }}" class="btn btn-secondary">
            <i class="mdi mdi-arrow-left"></i> Kembali
          </a>
          <button type="submit" class="btn btn-primary">
            <i class="mdi mdi-content-save"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@section('footjs')
  <!-- Select2 -->
  <script src="{{ asset('vendor/select2/dist/js/select2.min.js') }}"></script>
  
  @include('template.footjs.global.tooltip')

  <script>
    $(document).ready(function() {
      // Initialize Select2 for client dropdown
      $('.select2-client').select2({
        theme: 'bootstrap4',
        placeholder: '-- Cari dan pilih client --',
        allowClear: true,
        width: '100%',
        language: {
          noResults: function() {
            return 'Client tidak ditemukan';
          },
          searching: function() {
            return 'Mencari...';
          }
        }
      });

      // Initialize Select2 for service dropdown
      $('.select2-service').select2({
        theme: 'bootstrap4',
        placeholder: '-- Pilih Service --',
        allowClear: true,
        width: '100%',
        language: {
          noResults: function() {
            return 'Service tidak ditemukan';
          }
        }
      });

      // Show service number when service is selected
      $('#service_id').on('change', function() {
        const selected = $(this).find(':selected');
        const serviceNumber = selected.data('service-number');
        $('#selected-service-number').text(serviceNumber || '-');
      });

      // Trigger change on page load if there's a selected value
      if ($('#service_id').val()) {
        $('#service_id').trigger('change');
      }

      // File upload handling
      var selectedFiles = new DataTransfer();

      function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
      }

      function getFileIcon(extension) {
        const icons = {
          'pdf': 'mdi-file-pdf-box text-danger',
          'doc': 'mdi-file-word-box text-primary',
          'docx': 'mdi-file-word-box text-primary',
          'xls': 'mdi-file-excel-box text-success',
          'xlsx': 'mdi-file-excel-box text-success',
          'jpg': 'mdi-file-image text-info',
          'jpeg': 'mdi-file-image text-info',
          'png': 'mdi-file-image text-info'
        };
        return icons[extension.toLowerCase()] || 'mdi-file-document text-secondary';
      }

      function updateFileList() {
        var fileList = $('#file-list');
        fileList.empty();

        if (selectedFiles.files.length === 0) {
          $('#upload-placeholder').show();
          return;
        }

        $('#upload-placeholder').hide();

        Array.from(selectedFiles.files).forEach(function(file, index) {
          var extension = file.name.split('.').pop();
          var iconClass = getFileIcon(extension);
          
          var fileItem = `
            <div class="file-item" data-index="${index}">
              <i class="mdi ${iconClass} file-icon"></i>
              <div class="file-info">
                <p class="file-name">${file.name}</p>
                <span class="file-size">${formatFileSize(file.size)}</span>
              </div>
              <button type="button" class="btn btn-sm btn-outline-danger btn-remove" data-index="${index}">
                <i class="mdi mdi-close"></i>
              </button>
            </div>
          `;
          fileList.append(fileItem);
        });

        // Add "Tambah File Lagi" button
        fileList.append(`
          <div class="text-center mt-2">
            <label for="documents" class="btn btn-outline-secondary btn-sm mb-0">
              <i class="mdi mdi-plus"></i> Tambah File Lagi
            </label>
          </div>
        `);
      }

      // Handle file selection
      $('#documents').on('change', function(e) {
        var files = e.target.files;
        
        for (var i = 0; i < files.length; i++) {
          var file = files[i];
          
          // Check file size (max 10MB)
          if (file.size > 10 * 1024 * 1024) {
            Swal.fire({
              icon: 'error',
              title: 'File Terlalu Besar',
              text: 'File "' + file.name + '" melebihi batas maksimal 10MB'
            });
            continue;
          }

          // Check if file already exists
          var exists = false;
          for (var j = 0; j < selectedFiles.files.length; j++) {
            if (selectedFiles.files[j].name === file.name) {
              exists = true;
              break;
            }
          }

          if (!exists) {
            selectedFiles.items.add(file);
          }
        }

        // Update the input files
        this.files = selectedFiles.files;
        updateFileList();
      });

      // Handle file removal
      $(document).on('click', '.btn-remove', function() {
        var index = $(this).data('index');
        var newDataTransfer = new DataTransfer();
        
        Array.from(selectedFiles.files).forEach(function(file, i) {
          if (i !== index) {
            newDataTransfer.items.add(file);
          }
        });

        selectedFiles = newDataTransfer;
        $('#documents')[0].files = selectedFiles.files;
        updateFileList();
      });

      // Drag and drop support
      var dropZone = $('.file-upload-preview');

      dropZone.on('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).addClass('border-primary');
      });

      dropZone.on('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).removeClass('border-primary');
      });

      dropZone.on('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).removeClass('border-primary');

        var files = e.originalEvent.dataTransfer.files;
        $('#documents')[0].files = files;
        $('#documents').trigger('change');
      });

      // Show or hide output section based on status
      $('#status').on('change', function() {
        if ($(this).val() === 'done') {
          $('#output-section').slideDown();
        } else {
          $('#output-section').slideUp();
        }
      });

      // Trigger change on page load to set output section visibility
      $('#status').trigger('change');
    });

    // PIC Management
    let picCounter = 0;
    const positions = @json($positions);

    function addPicRow() {
      picCounter++;
      const html = `
        <div class="pic-item card mb-2" data-index="${picCounter}">
          <div class="card-body py-2">
            <div class="row align-items-center">
              <div class="col-md-5">
                <div class="form-group mb-0">
                  <label class="small mb-1">Posisi <span class="text-danger">*</span></label>
                  <select class="form-control form-control-sm pic-position" name="pics[${picCounter}][position_id]" required>
                    <option value="">-- Pilih Posisi --</option>
                    ${positions.map(pos => `<option value="${pos.id}">${pos.name} (${pos.code})</option>`).join('')}
                  </select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group mb-0">
                  <label class="small mb-1">Nama PIC <span class="text-danger">*</span></label>
                  <input type="text" class="form-control form-control-sm" name="pics[${picCounter}][name]" placeholder="Masukkan nama lengkap" required>
                </div>
              </div>
              <div class="col-md-1 text-center">
                <label class="small mb-1 d-block">&nbsp;</label>
                <button type="button" class="btn btn-sm btn-danger remove-pic-btn" title="Hapus">
                  <i class="mdi mdi-delete"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      `;
      $('#pics-container').append(html);
    }

    // Add PIC button click
    $('#add-pic-btn').on('click', function() {
      addPicRow();
    });

    // Remove PIC button click
    $(document).on('click', '.remove-pic-btn', function() {
      $(this).closest('.pic-item').remove();
    });

    // Add first PIC row on page load
    addPicRow();
  </script>
@endsection