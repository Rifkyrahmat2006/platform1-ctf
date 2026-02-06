@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.crm')
@endsection

@section('title')
  {{ $active }}
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">{{ $active }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('crm.index') }}">CRM</a></li>
      <li class="breadcrumb-item"><a href="{{ route('crm.whatsapp-templates.index') }}">WhatsApp Templates</a></li>
      <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
  </div>

  <div class="row">
    <!-- Form Card -->
    <div class="col-lg-8">
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Form Edit Template</h6>
        </div>
        <div class="card-body">
          <form action="{{ route('crm.whatsapp-templates.update', $template->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
              <div class="col-md-8">
                <div class="form-group">
                  <label for="name">Nama Template <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $template->name) }}" required>
                  @error('name')
                  <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label for="category">Kategori</label>
                  <select class="form-control @error('category') is-invalid @enderror" id="category" name="category">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $key => $label)
                    <option value="{{ $key }}" {{ old('category', $template->category) == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                  </select>
                  @error('category')
                  <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="form-group">
              <label for="description">Deskripsi</label>
              <input type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description" value="{{ old('description', $template->description) }}" placeholder="Deskripsi singkat tentang template ini">
              @error('description')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-group">
              <label for="message">Pesan Template <span class="text-danger">*</span></label>
              <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="8" required>{{ old('message', $template->message) }}</textarea>
              @error('message')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <small class="form-text text-muted">
                Gunakan placeholder seperti <code>{client_name}</code>, <code>{client_company}</code>, <code>{hijri_year}</code> untuk personalisasi.
              </small>
            </div>

            <div class="form-group">
              <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $template->is_active) ? 'checked' : '' }}>
                <label class="custom-control-label" for="is_active">Template Aktif</label>
              </div>
              <small class="form-text text-muted">Template yang tidak aktif tidak akan muncul di pilihan saat menghubungi client.</small>
            </div>

            <hr>

            <div class="d-flex justify-content-between">
              <a href="{{ route('crm.whatsapp-templates.index') }}" class="btn btn-secondary">
                <i class="mdi mdi-arrow-left"></i> Kembali
              </a>
              <div>
                <button type="submit" class="btn btn-primary">
                  <i class="mdi mdi-content-save"></i> Update
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Helper Card -->
    <div class="col-lg-4">
      <!-- Preview Card -->
      <div class="card shadow mb-4">
        <div class="card-header py-3 bg-success text-white">
          <h6 class="m-0 font-weight-bold">
            <i class="mdi mdi-whatsapp"></i> Preview Pesan
          </h6>
        </div>
        <div class="card-body">
          <div class="bg-light p-3 rounded" style="white-space: pre-wrap; min-height: 150px;" id="livePreview">
            <span class="text-muted">Preview pesan akan muncul di sini...</span>
          </div>
        </div>
      </div>

      <!-- Placeholder Section -->
      <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
          <h6 class="m-0 font-weight-bold text-white">
            <i class="mdi mdi-code-braces"></i> Placeholder
          </h6>
        </div>
        <div class="card-body p-0">
          <small class="d-block text-muted px-3 py-2 bg-light border-bottom">
            <i class="mdi mdi-information"></i> Klik placeholder untuk menambahkan ke pesan
          </small>
          
          <div id="placeholderAccordion">

            <!-- Data Lead -->
            <div class="card mb-0 border-0 border-bottom">
              <div class="card-header p-0 border-0 bg-white" id="headingLead">
                <button class="btn btn-link btn-block text-left py-2 px-3 d-flex justify-content-between align-items-center collapsed" type="button" data-toggle="collapse" data-target="#collapseLead" aria-expanded="false" aria-controls="collapseLead">
                  <span>
                    <i class="mdi mdi-account-multiple-plus text-danger"></i> Data Lead
                  </span>
                  <i class="mdi mdi-chevron-down"></i>
                </button>
              </div>
              <div id="collapseLead" class="collapse" aria-labelledby="headingLead" data-parent="#placeholderAccordion">
                <div class="list-group list-group-flush">
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{lead_name}">
                    <code>{lead_name}</code>
                    <small class="d-block text-muted">Nama lead</small>
                  </a>
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{lead_company}">
                    <code>{lead_company}</code>
                    <small class="d-block text-muted">Nama perusahaan lead</small>
                  </a>
                </div>
              </div>
            </div>

            <!-- Data Client -->
            <div class="card mb-0 border-0 border-bottom">
              <div class="card-header p-0 border-0 bg-white" id="headingClient">
                <button class="btn btn-link btn-block text-left py-2 px-3 d-flex justify-content-between align-items-center" type="button" data-toggle="collapse" data-target="#collapseClient" aria-expanded="true" aria-controls="collapseClient">
                  <span>
                    <i class="mdi mdi-domain text-primary"></i> Data Client
                  </span>
                  <i class="mdi mdi-chevron-down"></i>
                </button>
              </div>
              <div id="collapseClient" class="collapse show" aria-labelledby="headingClient" data-parent="#placeholderAccordion">
                <div class="list-group list-group-flush">
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{client_name}">
                    <code>{client_name}</code>
                    <small class="d-block text-muted">Nama client</small>
                  </a>
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{client_company}">
                    <code>{client_company}</code>
                    <small class="d-block text-muted">Nama perusahaan</small>
                  </a>
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{client_email}">
                    <code>{client_email}</code>
                    <small class="d-block text-muted">Email client</small>
                  </a>
                </div>
              </div>
            </div>

            <!-- Data PIC -->
            <div class="card mb-0 border-0 border-bottom">
              <div class="card-header p-0 border-0 bg-white" id="headingPic">
                <button class="btn btn-link btn-block text-left py-2 px-3 d-flex justify-content-between align-items-center collapsed" type="button" data-toggle="collapse" data-target="#collapsePic" aria-expanded="false" aria-controls="collapsePic">
                  <span>
                    <i class="mdi mdi-account-tie text-info"></i> Data PIC
                  </span>
                  <i class="mdi mdi-chevron-down"></i>
                </button>
              </div>
              <div id="collapsePic" class="collapse" aria-labelledby="headingPic" data-parent="#placeholderAccordion">
                <div class="list-group list-group-flush">
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{pic_name}">
                    <code>{pic_name}</code>
                    <small class="d-block text-muted">Nama PIC</small>
                  </a>
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{pic_position}">
                    <code>{pic_position}</code>
                    <small class="d-block text-muted">Jabatan PIC</small>
                  </a>
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{pic_phone}">
                    <code>{pic_phone}</code>
                    <small class="d-block text-muted">No. telepon PIC</small>
                  </a>
                </div>
              </div>
            </div>

            <!-- Data Project -->
            <div class="card mb-0 border-0 border-bottom">
              <div class="card-header p-0 border-0 bg-white" id="headingProject">
                <button class="btn btn-link btn-block text-left py-2 px-3 d-flex justify-content-between align-items-center collapsed" type="button" data-toggle="collapse" data-target="#collapseProject" aria-expanded="false" aria-controls="collapseProject">
                  <span>
                    <i class="mdi mdi-briefcase text-warning"></i> Data Project
                  </span>
                  <i class="mdi mdi-chevron-down"></i>
                </button>
              </div>
              <div id="collapseProject" class="collapse" aria-labelledby="headingProject" data-parent="#placeholderAccordion">
                <div class="list-group list-group-flush">
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{project_name}">
                    <code>{project_name}</code>
                    <small class="d-block text-muted">Nama project</small>
                  </a>
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{project_status}">
                    <code>{project_status}</code>
                    <small class="d-block text-muted">Status project</small>
                  </a>
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{project_budget}">
                    <code>{project_budget}</code>
                    <small class="d-block text-muted">Budget project</small>
                  </a>
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{project_start_date}">
                    <code>{project_start_date}</code>
                    <small class="d-block text-muted">Tanggal mulai</small>
                  </a>
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{project_end_date}">
                    <code>{project_end_date}</code>
                    <small class="d-block text-muted">Tanggal selesai</small>
                  </a>
                </div>
              </div>
            </div>

            <!-- Kalender Hijriah -->
            <div class="card mb-0 border-0 border-bottom">
              <div class="card-header p-0 border-0 bg-white" id="headingHijri">
                <button class="btn btn-link btn-block text-left py-2 px-3 d-flex justify-content-between align-items-center collapsed" type="button" data-toggle="collapse" data-target="#collapseHijri" aria-expanded="false" aria-controls="collapseHijri">
                  <span>
                    <i class="mdi mdi-calendar-star text-success"></i> Tanggal & Kalender
                  </span>
                  <i class="mdi mdi-chevron-down"></i>
                </button>
              </div>
              <div id="collapseHijri" class="collapse" aria-labelledby="headingHijri" data-parent="#placeholderAccordion">
                <div class="list-group list-group-flush">
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{current_date}">
                    <code>{current_date}</code>
                    <small class="d-block text-muted">Tanggal hari ini</small>
                  </a>
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{hijri_date}">
                    <code>{hijri_date}</code>
                    <small class="d-block text-muted">Tanggal Hijriah lengkap</small>
                  </a>
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{hijri_year}">
                    <code>{hijri_year}</code>
                    <small class="d-block text-muted">Tahun Hijriah</small>
                  </a>
                  <a href="#" class="list-group-item list-group-item-action placeholder-btn py-2" data-placeholder="{hijri_month}">
                    <code>{hijri_month}</code>
                    <small class="d-block text-muted">Bulan Hijriah</small>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Tips Card -->
      <div class="card shadow mb-4 border-left-info">
        <div class="card-body">
          <h6 class="font-weight-bold text-info">
            <i class="mdi mdi-lightbulb-on"></i> Tips
          </h6>
          <ul class="small mb-0">
            <li>Gunakan <code>{recipient_name}</code> agar nama penerima otomatis menyesuaikan ketika mengirim ke Client atau PIC.</li>
            <li>Placeholder yang tidak terisi akan otomatis dihapus dari pesan.</li>
            <li>Placeholder project hanya terisi jika Anda memilih project saat mengirim pesan.</li>
          </ul>
        </div>
      </div>

      <!-- Template Info -->
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-secondary">
            <i class="mdi mdi-information"></i> Info Template
          </h6>
        </div>
        <div class="card-body">
          <table class="table table-sm table-borderless mb-0">
            <tr>
              <td class="text-muted" width="40%">Dibuat:</td>
              <td>{{ $template->created_at->format('d M Y H:i') }}</td>
            </tr>
            <tr>
              <td class="text-muted">Terakhir Update:</td>
              <td>{{ $template->updated_at->format('d M Y H:i') }}</td>
            </tr>
            @if($template->createdBy)
            <tr>
              <td class="text-muted">Dibuat oleh:</td>
              <td>{{ $template->createdBy->name }}</td>
            </tr>
            @endif
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('footjs')
  @include('template.footjs.global.tooltip')
  
  <script>
    $(document).ready(function() {
      const messageTextarea = document.getElementById('message');
      const livePreview = document.getElementById('livePreview');
      
      // Sample data for preview
      const sampleData = {
        
        // Lead
        '{lead_name}': 'Budi Santoso',
        '{lead_company}': 'PT Contoh Lead',

        // Client
        '{client_name}': 'John Doe',
        '{company}': 'PT Example Indonesia',
        '{client_company}': 'PT Example Indonesia',
        '{email}': 'john@example.com',
        '{client_email}': 'john@example.com',
        
        // PIC
        '{pic_name}': 'Jane Smith',
        '{pic_position}': 'Marketing Manager',
        '{pic_phone}': '+6281234567890',
        '{recipient_name}': 'John Doe',
        '{nama_penerima}': 'John Doe',
        
        // Project
        '{project_name}': 'Website Company Profile',
        '{project_status}': 'Running',
        '{project_budget}': 'Rp 15.000.000',
        '{project_category}': 'Website',
        '{project_start_date}': '01 Desember 2025',
        '{project_end_date}': '31 Desember 2025',
        
        // Hijriah
        '{hijri_year}': '1446',
        '{hijri_month}': 'Jumadil Akhir',
        '{hijri_day}': '3',
        '{hijri_date}': '3 Jumadil Akhir 1446 H',
        '{tahun_hijriah}': '1446',
        '{bulan_hijriah}': 'Jumadil Akhir',
        '{tanggal_hijriah}': '3 Jumadil Akhir 1446 H',
        
        // General
        '{current_date}': '04 Desember 2025',
        '{date}': '04 Desember 2025',
        '{year}': '2025',
        '{company_name}': '{{ config('app.name', 'Digiyok') }}'
      };

      // Live preview function
      function updatePreview() {
        let message = messageTextarea.value;
        
        if (!message.trim()) {
          livePreview.innerHTML = '<span class="text-muted">Preview pesan akan muncul di sini...</span>';
          return;
        }

        // Replace placeholders with sample data
        for (const [placeholder, value] of Object.entries(sampleData)) {
          message = message.replace(new RegExp(placeholder.replace(/[{}]/g, '\\$&'), 'g'), '<strong class="text-primary">' + value + '</strong>');
        }

        livePreview.innerHTML = message;
      }

      // Listen to textarea changes
      messageTextarea.addEventListener('input', updatePreview);
      
      // Initial preview
      updatePreview();

      // Placeholder button click handler
      $('.placeholder-btn').on('click', function(e) {
        e.preventDefault();
        const placeholder = $(this).data('placeholder');
        
        // Get cursor position
        const start = messageTextarea.selectionStart;
        const end = messageTextarea.selectionEnd;
        const text = messageTextarea.value;
        
        // Insert placeholder at cursor position
        messageTextarea.value = text.substring(0, start) + placeholder + text.substring(end);
        
        // Move cursor after placeholder
        messageTextarea.selectionStart = messageTextarea.selectionEnd = start + placeholder.length;
        messageTextarea.focus();
        
        // Update preview
        updatePreview();
      });
    });
  </script>
@endsection