@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.marketing')
@endsection

@section('title')
  Edit {{ $active }}
@endsection

@section('headmeta')
  <!-- Select2 -->
  <link href="{{ asset('vendor/select2/dist/css/select2.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/select2/dist/css/select2-bootstrap4.min.css') }}" rel="stylesheet">
  <meta name="csrf-token" content="{{ Session::token() }}" />
  <style>
    .file-list {
      max-height: 300px;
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
    .file-item.to-delete {
      opacity: 0.5;
      text-decoration: line-through;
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
    <h1 class="h3 mb-0 text-gray-800">Edit {{ $active }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('digital-marketing.index') }}">{{ $module }}</a></li>
      <li class="breadcrumb-item"><a href="{{ route($route . '.index') }}">{{ $active }}</a></li>
      <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
  </div>

  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-success"><i class="mdi mdi-pencil mr-2"></i>Form Edit {{ $active }}</h6>
        </div>
        <div class="card-body">
          @if (Session::has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong>Sukses!</strong> {{ Session::get('success') }}
              <button class="close" data-dismiss="alert" type="button" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif
          @if (Session::has('danger'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <strong>Gagal!</strong> {{ Session::get('danger') }}
              <button class="close" data-dismiss="alert" type="button" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif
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

          <form action="{{ route($route . '.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{ $data->id }}">

            <div class="row">
              {{-- Left Column --}}
              <div class="col-md-8">
                <div class="form-group">
                  <label for="editTitle">Judul Content <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('editTitle') is-invalid @enderror" id="editTitle" name="editTitle" value="{{ old('editTitle', $data->title) }}" placeholder="Masukkan judul content" required>
                  @error('editTitle')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="editCaption">Caption</label>
                  <textarea class="form-control" id="editCaption" name="editCaption" rows="5" placeholder="Masukkan caption content">{{ old('editCaption', $data->caption) }}</textarea>
                </div>

                <div class="form-group">
                  <label for="editNotes">Notes</label>
                  <textarea class="form-control" id="editNotes" name="editNotes" rows="3" placeholder="Catatan tambahan">{{ old('editNotes', $data->notes) }}</textarea>
                </div>

                {{-- Existing Files Section --}}
                @if($data->files->count() > 0)
                <div class="card mb-3">
                  <div class="card-header py-2">
                    <strong>Files Tersimpan</strong>
                  </div>
                  <div class="card-body">
                    <div class="file-list" id="existing-files">
                      @foreach($data->files as $file)
                        <div class="file-item" id="existing-file-{{ $file->id }}">
                          <div class="d-flex align-items-center">
                            <i class="{{ $file->icon }} mr-2"></i>
                            @if($file->is_file)
                              <a href="{{ $file->fileUrl }}" target="_blank">{{ $file->displayName }}</a>
                            @else
                              <a href="{{ $file->link }}" target="_blank">{{ $file->displayName }}</a>
                              <small class="text-muted ml-2">(Link)</small>
                            @endif
                          </div>
                          <button type="button" class="btn btn-sm btn-outline-danger toggle-delete-file" data-id="{{ $file->id }}" title="Hapus file">
                            <i class="fas fa-trash"></i>
                          </button>
                        </div>
                      @endforeach
                    </div>
                    <div id="deleted-files-container"></div>
                  </div>
                </div>
                @endif

                {{-- New Files Section --}}
                <div class="card mb-3">
                  <div class="card-header py-2 d-flex justify-content-between align-items-center">
                    <strong>Upload Files Baru</strong>
                    <button type="button" class="btn btn-sm btn-success" id="add-files-btn"><i class="fas fa-plus"></i> Tambah File</button>
                  </div>
                  <div class="card-body">
                    <input type="file" class="d-none" id="files-input" multiple>
                    <small class="form-text text-muted mb-2">Format: JPG, PNG, PDF, DOC, MP4, dll. Max 10MB per file.</small>
                    <div id="file-preview" class="file-list"></div>
                    <div id="files-container" style="display: none;"></div>
                  </div>
                </div>

                {{-- New Links Section --}}
                <div class="card mb-3">
                  <div class="card-header py-2 d-flex justify-content-between align-items-center">
                    <strong>Tambah Links Baru</strong>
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
                  <label for="editChannelId">Channel/Platform <span class="text-danger">*</span></label>
                  <select class="form-control select2 @error('editChannelId') is-invalid @enderror" id="editChannelId" name="editChannelId" required>
                    <option value="">Pilih Channel</option>
                    @foreach($channels as $channel)
                      <option value="{{ $channel->id }}" {{ old('editChannelId', $data->channel_id) == $channel->id ? 'selected' : '' }}>{{ $channel->name }}</option>
                    @endforeach
                  </select>
                  @error('editChannelId')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="editTypeId">Tipe Content <span class="text-danger">*</span></label>
                  <select class="form-control select2 @error('editTypeId') is-invalid @enderror" id="editTypeId" name="editTypeId" required>
                    <option value="">Pilih Tipe</option>
                    @foreach($types as $type)
                      <option value="{{ $type->id }}" {{ old('editTypeId', $data->type_id) == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                    @endforeach
                  </select>
                  @error('editTypeId')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="editPillarId">Content Pillar</label>
                  <select class="form-control select2" id="editPillarId" name="editPillarId">
                    <option value="">Pilih Pillar</option>
                    @foreach($pillars as $pillar)
                      <option value="{{ $pillar->id }}" {{ old('editPillarId', $data->pillar_id) == $pillar->id ? 'selected' : '' }}>{{ $pillar->name }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="form-group">
                  <label for="editBrandId">Brand</label>
                  <select class="form-control select2" id="editBrandId" name="editBrandId">
                    <option value="">Pilih Brand</option>
                    @foreach($brands as $brand)
                      <option value="{{ $brand->id }}" {{ old('editBrandId', $data->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="form-group">
                  <label for="editStatusId">Status <span class="text-danger">*</span></label>
                  <select class="form-control select2 @error('editStatusId') is-invalid @enderror" id="editStatusId" name="editStatusId" required>
                    <option value="">Pilih Status</option>
                    @foreach($statuses as $status)
                      <option value="{{ $status->id }}" {{ old('editStatusId', $data->status_id) == $status->id ? 'selected' : '' }}>{{ $status->name }}</option>
                    @endforeach
                  </select>
                  @error('editStatusId')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="editPlannedPostDate">Rencana Tanggal Post <span class="text-danger">*</span></label>
                  <input type="date" class="form-control @error('editPlannedPostDate') is-invalid @enderror" id="editPlannedPostDate" name="editPlannedPostDate" value="{{ old('editPlannedPostDate', $data->planned_post_date ? $data->planned_post_date->format('Y-m-d') : '') }}" required>
                  @error('editPlannedPostDate')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="editPlannedPostTime">Rencana Waktu Post</label>
                  <input type="time" class="form-control" id="editPlannedPostTime" name="editPlannedPostTime" value="{{ old('editPlannedPostTime', $data->planned_post_time ? \Carbon\Carbon::parse($data->planned_post_time)->format('H:i') : '') }}">
                </div>

                <div class="form-group">
                  <label for="editPicId">PIC (Person In Charge)</label>
                  <select class="form-control select2" id="editPicId" name="editPicId">
                    <option value="">Pilih PIC</option>
                    @foreach($pics as $pic)
                      <option value="{{ $pic->id }}" {{ old('editPicId', $data->pic_id) == $pic->id ? 'selected' : '' }}>{{ $pic->name }}</option>
                    @endforeach
                  </select>
                </div>

                {{-- Publish Proof Section (Only visible when status is Published) --}}
                <div class="card mb-3 publish-proof-section" id="publishProofSection" style="{{ $data->status && $data->status->name === 'Published' ? '' : 'display: none;' }}">
                  <div class="card-header py-2 bg-success text-white">
                    <strong><i class="fas fa-check-circle mr-1"></i> Bukti Publish</strong>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="editPublishDate">Tanggal Publish <span class="text-danger">*</span></label>
                          <input type="date" class="form-control" id="editPublishDate" name="editPublishDate" value="{{ old('editPublishDate', $data->publish_date ? $data->publish_date->format('Y-m-d') : '') }}">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="editPublishTime">Waktu Publish</label>
                          <input type="time" class="form-control" id="editPublishTime" name="editPublishTime" value="{{ old('editPublishTime', $data->publish_time ? \Carbon\Carbon::parse($data->publish_time)->format('H:i') : '') }}">
                        </div>
                      </div>
                    </div>
                    @if($data->publish_proof_file)
                    <div class="form-group">
                      <label>Bukti Saat Ini</label>
                      <div>
                        <img src="{{ asset('storage/content-plans/publish-proofs/' . $data->publish_proof_file) }}" alt="Publish Proof" style="max-height: 100px; border: 1px solid #e3e6f0; border-radius: 4px; padding: 5px;">
                      </div>
                    </div>
                    @endif
                    <div class="form-group">
                      <label for="editPublishProofFile">{{ $data->publish_proof_file ? 'Ganti Bukti' : 'Upload Bukti' }} (Screenshot/Gambar)</label>
                      <input type="file" class="form-control-file" id="editPublishProofFile" name="editPublishProofFile" accept="image/*">
                      <small class="form-text text-muted">Format: JPG, PNG, JPEG, GIF, WebP. Max 5MB</small>
                      <img id="editPublishProofPreview" src="#" alt="Preview" style="max-height: 100px; margin-top: 10px; display: none;">
                    </div>
                    <div class="form-group mb-0">
                      <label for="editPublishProofLink">Link Post</label>
                      <input type="url" class="form-control" id="editPublishProofLink" name="editPublishProofLink" placeholder="https://..." value="{{ old('editPublishProofLink', $data->publish_proof_link) }}">
                      <small class="form-text text-muted">Link ke postingan yang sudah dipublish</small>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <hr>
            <div class="d-flex justify-content-between">
              <a href="{{ route($route . '.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
              <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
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
      $('#editStatusId option').each(function() {
        if ($(this).text().trim() === overdueStatusName) {
          overdueStatusId = $(this).val();
        }
        if ($(this).text().trim() === scheduledStatusName) {
          scheduledStatusId = $(this).val();
        }
      });

      // Function to check if date/time is overdue
      function isOverdue() {
        const dateVal = $('#editPlannedPostDate').val();
        const timeVal = $('#editPlannedPostTime').val() || '23:59';
        
        if (!dateVal) return false;
        
        const plannedDateTime = new Date(dateVal + 'T' + timeVal);
        const now = new Date();
        
        return plannedDateTime < now;
      }

      // Function to auto-update status based on date/time
      function autoUpdateStatus() {
        const currentStatusText = $('#editStatusId option:selected').text().trim();
        
        // Don't auto-change if status is Published
        if (currentStatusText === publishedStatusName) return;
        
        if (isOverdue()) {
          // If overdue, set to Overdue status
          if (overdueStatusId && $('#editStatusId').val() !== overdueStatusId) {
            $('#editStatusId').val(overdueStatusId).trigger('change.select2');
          }
        } else {
          // If not overdue and current status is Overdue, change to Scheduled
          if (currentStatusText === overdueStatusName && scheduledStatusId) {
            $('#editStatusId').val(scheduledStatusId).trigger('change.select2');
          }
        }
      }

      // Function to toggle publish proof section
      function togglePublishProofSection() {
        const selectedOption = $('#editStatusId option:selected');
        const selectedText = selectedOption.text().trim();
        
        if (selectedText === publishedStatusName) {
          $('#publishProofSection').slideDown();
        } else {
          $('#publishProofSection').slideUp();
        }
      }

      // On status change
      $('#editStatusId').on('change', function() {
        togglePublishProofSection();
        
        // If manually selecting Overdue but date is not overdue, switch to Scheduled
        const selectedText = $(this).find('option:selected').text().trim();
        if (selectedText === overdueStatusName && !isOverdue() && scheduledStatusId) {
          $('#editStatusId').val(scheduledStatusId).trigger('change.select2');
        }
      });

      // On date/time change
      $('#editPlannedPostDate, #editPlannedPostTime').on('change', function() {
        autoUpdateStatus();
      });

      // Publish proof file preview
      $('#editPublishProofFile').on('change', function() {
        const file = this.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = function(e) {
            $('#editPublishProofPreview').attr('src', e.target.result).show();
          }
          reader.readAsDataURL(file);
        } else {
          $('#editPublishProofPreview').hide();
        }
      });

      // File upload accumulation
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
            <div class="file-item d-flex justify-content-between align-items-center" id="preview-${fileId}">
              <div>
                <span><i class="mdi mdi-file mr-2"></i>${file.name}</span>
                <small class="text-muted ml-2">${(file.size / 1024).toFixed(2)} KB</small>
              </div>
              <button type="button" class="btn btn-sm btn-danger remove-new-file" data-file-id="${fileId}">
                <i class="mdi mdi-close"></i>
              </button>
            </div>
          `);
        }
        
        // Reset input so same file can be selected again
        this.value = '';
      });

      // Remove new file
      $(document).on('click', '.remove-new-file', function() {
        const fileId = $(this).data('file-id');
        $('#preview-' + fileId).remove();
        $('#' + fileId).remove();
      });

      // Delete existing file (toggle)
      $('.toggle-delete-file').on('click', function() {
        const fileId = $(this).data('id');
        const fileItem = $(`#existing-file-${fileId}`);
        const button = $(this);
        
        if (fileItem.hasClass('to-delete')) {
          // Undo delete
          fileItem.removeClass('to-delete');
          button.removeClass('btn-outline-success').addClass('btn-outline-danger');
          button.attr('title', 'Hapus file');
          button.html('<i class="fas fa-trash"></i>');
          $(`#deleted-file-input-${fileId}`).remove();
        } else {
          // Mark for delete
          fileItem.addClass('to-delete');
          button.removeClass('btn-outline-danger').addClass('btn-outline-success');
          button.attr('title', 'Batal hapus');
          button.html('<i class="fas fa-undo"></i>');
          $('#deleted-files-container').append(`<input type="hidden" name="deleted_files[]" value="${fileId}" id="deleted-file-input-${fileId}">`);
        }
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
