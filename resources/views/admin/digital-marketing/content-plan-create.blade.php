@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.marketing')
@endsection

@section('title')
  Tambah {{ $active }}
@endsection

@section('headmeta')
  <!-- Select2 -->
  <link href="{{ asset('vendor/select2/dist/css/select2.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/select2/dist/css/select2-bootstrap4.min.css') }}" rel="stylesheet">
  <meta name="csrf-token" content="{{ Session::token() }}" />
  <style>
    .file-list {
      max-height: 200px;
      overflow-y: auto;
    }
    .file-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.5rem;
      border: 1px solid #e3e6f0;
      border-radius: 0.25rem;
      margin-bottom: 0.5rem;
    }
    .link-item {
      display: flex;
      gap: 0.5rem;
      margin-bottom: 0.5rem;
    }
  </style>
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">Tambah {{ $active }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('digital-marketing.index') }}">{{ $module }}</a></li>
      <li class="breadcrumb-item"><a href="{{ route($route . '.index') }}">{{ $active }}</a></li>
      <li class="breadcrumb-item active" aria-current="page">Tambah</li>
    </ol>
  </div>

  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-success"><i class="mdi mdi-plus-circle mr-2"></i>Form Tambah {{ $active }}</h6>
        </div>
        <div class="card-body">
          @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <strong>Perhatian!</strong>
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
              <button class="close" data-dismiss="alert" type="button" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif

          <form action="{{ route($route . '.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
              {{-- Left Column --}}
              <div class="col-md-8">
                <div class="form-group">
                  <label for="title">Judul Content <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" placeholder="Masukkan judul content" required>
                  @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="caption">Caption</label>
                  <textarea class="form-control" id="caption" name="caption" rows="5" placeholder="Masukkan caption content">{{ old('caption') }}</textarea>
                </div>

                <div class="form-group">
                  <label for="notes">Notes</label>
                  <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Catatan tambahan">{{ old('notes') }}</textarea>
                </div>

                {{-- Files Section --}}
                <div class="card mb-3">
                  <div class="card-header py-2 d-flex justify-content-between align-items-center">
                    <strong>Files</strong>
                    <button type="button" class="btn btn-sm btn-success" id="add-files-btn"><i class="fas fa-plus"></i> Tambah File</button>
                  </div>
                  <div class="card-body">
                    <input type="file" class="d-none" id="files-input" multiple>
                    <small class="form-text text-muted mb-2">Format: JPG, PNG, PDF, DOC, MP4, dll. Max 10MB per file.</small>
                    <div id="file-preview" class="file-list"></div>
                    <div id="files-container" style="display: none;"></div>
                  </div>
                </div>

                {{-- Links Section --}}
                <div class="card mb-3">
                  <div class="card-header py-2 d-flex justify-content-between align-items-center">
                    <strong>Links</strong>
                    <button type="button" class="btn btn-sm btn-success" id="add-link"><i class="fas fa-plus"></i> Tambah Link</button>
                  </div>
                  <div class="card-body">
                    <div id="links-container">
                      {{-- Links will be added here --}}
                    </div>
                  </div>
                </div>
              </div>

              {{-- Right Column --}}
              <div class="col-md-4">
                <div class="form-group">
                  <label for="channel_id">Channel/Platform <span class="text-danger">*</span></label>
                  <select class="form-control select2 @error('channel_id') is-invalid @enderror" id="channel_id" name="channel_id" required>
                    <option value="">Pilih Channel</option>
                    @foreach($channels as $channel)
                      <option value="{{ $channel->id }}" {{ old('channel_id') == $channel->id ? 'selected' : '' }}>{{ $channel->name }}</option>
                    @endforeach
                  </select>
                  @error('channel_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="type_id">Tipe Content <span class="text-danger">*</span></label>
                  <select class="form-control select2 @error('type_id') is-invalid @enderror" id="type_id" name="type_id" required>
                    <option value="">Pilih Tipe</option>
                    @foreach($types as $type)
                      <option value="{{ $type->id }}" {{ old('type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                    @endforeach
                  </select>
                  @error('type_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="pillar_id">Content Pillar</label>
                  <select class="form-control select2" id="pillar_id" name="pillar_id">
                    <option value="">Pilih Pillar</option>
                    @foreach($pillars as $pillar)
                      <option value="{{ $pillar->id }}" {{ old('pillar_id') == $pillar->id ? 'selected' : '' }}>{{ $pillar->name }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="form-group">
                  <label for="brand_id">Brand</label>
                  <select class="form-control select2" id="brand_id" name="brand_id">
                    <option value="">Pilih Brand</option>
                    @foreach($brands as $brand)
                      <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="form-group">
                  <label for="status_id">Status <span class="text-danger">*</span></label>
                  <select class="form-control select2 @error('status_id') is-invalid @enderror" id="status_id" name="status_id" required>
                    <option value="">Pilih Status</option>
                    @foreach($statuses as $status)
                      <option value="{{ $status->id }}" {{ old('status_id') == $status->id ? 'selected' : '' }}>{{ $status->name }}</option>
                    @endforeach
                  </select>
                  @error('status_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="planned_post_date">Rencana Tanggal Post <span class="text-danger">*</span></label>
                  <input type="date" class="form-control @error('planned_post_date') is-invalid @enderror" id="planned_post_date" name="planned_post_date" value="{{ old('planned_post_date') }}" required>
                  @error('planned_post_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="planned_post_time">Rencana Waktu Post</label>
                  <input type="time" class="form-control" id="planned_post_time" name="planned_post_time" value="{{ old('planned_post_time') }}">
                </div>

                <div class="form-group">
                  <label for="pic_id">PIC (Person In Charge)</label>
                  <select class="form-control select2" id="pic_id" name="pic_id">
                    <option value="">Pilih PIC</option>
                    @foreach($pics as $pic)
                      <option value="{{ $pic->id }}" {{ old('pic_id') == $pic->id ? 'selected' : '' }}>{{ $pic->name }}</option>
                    @endforeach
                  </select>
                </div>

                {{-- Publish Proof Section (Only visible when status is Published) --}}
                <div class="card mb-3 publish-proof-section" id="publishProofSection" style="display: none;">
                  <div class="card-header py-2 bg-success text-white">
                    <strong><i class="fas fa-check-circle mr-1"></i> Bukti Publish</strong>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="publish_date">Tanggal Publish <span class="text-danger">*</span></label>
                          <input type="date" class="form-control" id="publish_date" name="publish_date" value="{{ old('publish_date') }}">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="publish_time">Waktu Publish</label>
                          <input type="time" class="form-control" id="publish_time" name="publish_time" value="{{ old('publish_time') }}">
                        </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="publish_proof_file">Upload Bukti (Screenshot/Gambar)</label>
                      <input type="file" class="form-control-file" id="publish_proof_file" name="publish_proof_file" accept="image/*">
                      <small class="form-text text-muted">Format: JPG, PNG, JPEG, GIF, WebP. Max 5MB</small>
                      <img id="publishProofPreview" src="#" alt="Preview" style="max-height: 100px; margin-top: 10px; display: none;">
                    </div>
                    <div class="form-group mb-0">
                      <label for="publish_proof_link">Link Post</label>
                      <input type="url" class="form-control" id="publish_proof_link" name="publish_proof_link" placeholder="https://..." value="{{ old('publish_proof_link') }}">
                      <small class="form-text text-muted">Link ke postingan yang sudah dipublish</small>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <hr>
            <div class="d-flex justify-content-between">
              <a href="{{ route($route . '.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
              <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i> Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('footjs')
  <!-- Select2 -->
  <script src="{{ asset('vendor/select2/dist/js/select2.min.js') }}"></script>

  @include('template.footjs.global.select2-default')

  <script>
    $(document).ready(function() {
      // Define status names
      const publishedStatusName = 'Published';
      const overdueStatusName = 'Overdue';
      const scheduledStatusName = 'Scheduled';

      // Get status IDs from data attributes
      let overdueStatusId = null;
      let scheduledStatusId = null;
      $('#status_id option').each(function() {
        if ($(this).text().trim() === overdueStatusName) {
          overdueStatusId = $(this).val();
        }
        if ($(this).text().trim() === scheduledStatusName) {
          scheduledStatusId = $(this).val();
        }
      });

      // Function to check if date/time is overdue
      function isOverdue() {
        const dateVal = $('#planned_post_date').val();
        const timeVal = $('#planned_post_time').val() || '23:59';
        
        if (!dateVal) return false;
        
        const plannedDateTime = new Date(dateVal + 'T' + timeVal);
        const now = new Date();
        
        return plannedDateTime < now;
      }

      // Function to auto-update status based on date/time
      function autoUpdateStatus() {
        const currentStatusText = $('#status_id option:selected').text().trim();
        
        // Don't auto-change if status is Published
        if (currentStatusText === publishedStatusName) return;
        
        if (isOverdue()) {
          // If overdue, set to Overdue status
          if (overdueStatusId && $('#status_id').val() !== overdueStatusId) {
            $('#status_id').val(overdueStatusId).trigger('change.select2');
          }
        } else {
          // If not overdue and current status is Overdue, change to Scheduled
          if (currentStatusText === overdueStatusName && scheduledStatusId) {
            $('#status_id').val(scheduledStatusId).trigger('change.select2');
          }
        }
      }

      // Function to toggle publish proof section
      function togglePublishProofSection() {
        const selectedOption = $('#status_id option:selected');
        const selectedText = selectedOption.text().trim();
        
        if (selectedText === publishedStatusName) {
          $('#publishProofSection').slideDown();
        } else {
          $('#publishProofSection').slideUp();
        }
      }

      // Initial check on page load
      togglePublishProofSection();

      // On status change
      $('#status_id').on('change', function() {
        togglePublishProofSection();
        
        // If manually selecting Overdue but date is not overdue, switch to Scheduled
        const selectedText = $(this).find('option:selected').text().trim();
        if (selectedText === overdueStatusName && !isOverdue() && scheduledStatusId) {
          $('#status_id').val(scheduledStatusId).trigger('change.select2');
        }
      });

      // On date/time change
      $('#planned_post_date, #planned_post_time').on('change', function() {
        autoUpdateStatus();
      });

      // Publish proof file preview
      $('#publish_proof_file').on('change', function() {
        const file = this.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = function(e) {
            $('#publishProofPreview').attr('src', e.target.result).show();
          }
          reader.readAsDataURL(file);
        } else {
          $('#publishProofPreview').hide();
        }
      });

      // File upload with accumulation
      let fileCounter = 0;
      
      $('#add-files-btn').on('click', function() {
        $('#files-input').click();
      });

      $('#files-input').on('change', function() {
        const files = this.files;
        const preview = $('#file-preview');
        const container = $('#files-container');
        
        for (let i = 0; i < files.length; i++) {
          const file = files[i];
          const fileId = 'file-' + Date.now() + '-' + fileCounter++;
          
          // Create a DataTransfer object for this specific file
          const dt = new DataTransfer();
          dt.items.add(file);
          
          // Create a hidden file input for this file
          const hiddenInput = document.createElement('input');
          hiddenInput.type = 'file';
          hiddenInput.name = 'files[]';
          hiddenInput.id = fileId;
          hiddenInput.style.display = 'none';
          hiddenInput.files = dt.files;
          container.append(hiddenInput);
          
          // Create preview item
          preview.append(`
            <div class="file-item" id="preview-${fileId}">
              <span><i class="mdi mdi-file mr-2"></i>${file.name}</span>
              <div>
                <small class="text-muted mr-2">${(file.size / 1024).toFixed(2)} KB</small>
                <button type="button" class="btn btn-sm btn-outline-danger remove-file" data-id="${fileId}"><i class="fas fa-times"></i></button>
              </div>
            </div>
          `);
        }
        
        // Reset input so same file can be selected again
        this.value = '';
      });

      // Remove file
      $(document).on('click', '.remove-file', function() {
        const id = $(this).data('id');
        $('#preview-' + id).remove();
        $('#' + id).remove();
      });

      // Add link
      let linkCount = 0;
      $('#add-link').on('click', function() {
        linkCount++;
        $('#links-container').append(`
          <div class="link-item" id="link-item-${linkCount}">
            <input type="text" class="form-control" name="link_labels[]" placeholder="Label (opsional)" style="flex: 1;">
            <input type="url" class="form-control" name="links[]" placeholder="URL" style="flex: 2;">
            <button type="button" class="btn btn-sm btn-danger remove-link" data-id="${linkCount}"><i class="fas fa-times"></i></button>
          </div>
        `);
      });

      // Remove link
      $(document).on('click', '.remove-link', function() {
        const id = $(this).data('id');
        $(`#link-item-${id}`).remove();
      });
    });
  </script>
@endsection
