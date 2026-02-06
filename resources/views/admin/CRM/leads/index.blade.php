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
  <meta name="csrf-token" content="{{ Session::token() }}" />
  <style>
    .whatsapp-preview {
      background-color: #dcf8c6;
      border-radius: 8px;
      padding: 12px;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
      white-space: pre-wrap;
      word-wrap: break-word;
    }
    .bulk-checkbox {
      width: 18px;
      height: 18px;
    }
    .selected-leads-list {
      max-height: 200px;
      overflow-y: auto;
    }
    .selected-leads-list .lead-item {
      padding: 8px 12px;
      border-bottom: 1px solid #e3e6f0;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .selected-leads-list .lead-item:last-child {
      border-bottom: none;
    }
    .selected-leads-list .lead-item .remove-lead {
      cursor: pointer;
      color: #e74a3b;
    }
  </style>
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">{{ $active }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('crm.index') }}">CRM</a></li>
      <li class="breadcrumb-item active" aria-current="page">Leads</li>
    </ol>
  </div>

  <!-- Stats Cards -->
  <div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-danger shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Hot Leads</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['hot'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-fire mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-info shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Cold Leads</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['cold'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-snowflake mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Active</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-account-multiple mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Converted</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['converted'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-check-circle mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Card -->
  <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
      <h6 class="m-0 font-weight-bold text-primary">Daftar Leads</h6>
      <div class="d-flex align-items-center">
        <!-- Bulk Actions -->
        <div id="bulkActions" class="mr-3" style="display: none;">
          <button type="button" class="btn btn-success btn-sm" id="btnBulkWhatsapp">
            <i class="mdi mdi-whatsapp"></i> Kirim WhatsApp (<span id="selectedCount">0</span>)
          </button>
        </div>
        @can('crm.leads.create')
        <a href="{{ route('crm.leads.create') }}" class="btn btn-primary btn-sm">
          <i class="mdi mdi-plus"></i> Tambah Lead
        </a>
        @endcan
      </div>
    </div>
    <div class="card-body">
      <!-- Filter & Search -->
      <form method="GET" action="{{ route('crm.leads.index') }}" class="mb-4">
        <div class="row">
          <div class="col-md-3 mb-2">
            <input type="text" name="search" class="form-control" placeholder="Cari nama, perusahaan, email..." value="{{ request('search') }}">
          </div>
          <div class="col-md-2 mb-2">
            <select name="category" class="form-control">
              <option value="">Semua Kategori</option>
              <option value="hot" {{ request('category') == 'hot' ? 'selected' : '' }}>Hot Lead</option>
              <option value="cold" {{ request('category') == 'cold' ? 'selected' : '' }}>Cold Lead</option>
            </select>
          </div>
          <div class="col-md-2 mb-2">
            <select name="status" class="form-control">
              <option value="">Semua Status</option>
              @foreach(\App\Models\CRM\Lead::STATUSES as $value => $label)
                @if($value != 'converted')
                <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                @endif
              @endforeach
            </select>
          </div>
          <div class="col-md-2 mb-2">
            <select name="assigned_to" class="form-control">
              <option value="">Semua Sales</option>
              @foreach($users as $user)
              <option value="{{ $user->id }}" {{ request('assigned_to') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-2 mb-2">
            <select name="sort_by" class="form-control">
              <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Tanggal</option>
              <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Nama</option>
              <option value="company" {{ request('sort_by') == 'company' ? 'selected' : '' }}>Perusahaan</option>
            </select>
          </div>
          <div class="col-md-1 mb-2">
            <button type="submit" class="btn btn-primary btn-block">
              <i class="mdi mdi-magnify"></i>
            </button>
          </div>
        </div>
      </form>

      <!-- Table -->
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="thead-light">
            <tr>
              <th width="3%">
                <input type="checkbox" id="checkAll" class="bulk-checkbox" title="Pilih Semua">
              </th>
              <th width="4%">#</th>
              <th>Lead Info</th>
              <th width="10%">Kategori</th>
              <th width="15%">Status</th>
              <th width="10%">Sales</th>
              <th width="10%">Tanggal</th>
              <th width="20%">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($leads as $index => $lead)
            <tr data-lead-id="{{ $lead->id }}">
              <td>
                <input type="checkbox" 
                       class="item-checkbox bulk-checkbox" 
                       value="{{ $lead->id }}"
                       data-name="{{ $lead->name }}"
                       data-company="{{ $lead->company }}"
                       data-whatsapp="{{ $lead->whatsapp_number }}"
                       data-whatsapp-url="{{ $lead->whatsapp_url }}"
                       data-email="{{ $lead->email }}">
              </td>
              <td>{{ $leads->firstItem() + $index }}</td>
              <td>
                <a href="{{ route('crm.leads.show', $lead->id) }}" class="font-weight-bold text-primary">
                  {{ $lead->name }}
                </a>
                @if($lead->company)
                <br><small class="text-muted"><i class="mdi mdi-domain"></i> {{ $lead->company }}</small>
                @endif
                <br><small class="text-success"><i class="mdi mdi-whatsapp"></i> {{ $lead->whatsapp_number }}</small>
                @if($lead->email)
                <br><small class="text-muted"><i class="mdi mdi-email"></i> {{ $lead->email }}</small>
                @endif
              </td>
              <td>
                <div class="btn-group">
                  <button type="button" class="btn btn-sm btn-{{ $lead->is_hot ? 'danger' : 'info' }} dropdown-toggle" 
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="mdi mdi-{{ $lead->is_hot ? 'fire' : 'snowflake' }}"></i> {{ $lead->category_label }}
                  </button>
                  <div class="dropdown-menu">
                    <a class="dropdown-item quick-update" href="#" 
                       data-id="{{ $lead->id }}" 
                       data-field="category" 
                       data-value="hot">
                      <i class="mdi mdi-fire text-danger"></i> Hot Lead
                    </a>
                    <a class="dropdown-item quick-update" href="#" 
                       data-id="{{ $lead->id }}" 
                       data-field="category" 
                       data-value="cold">
                      <i class="mdi mdi-snowflake text-info"></i> Cold Lead
                    </a>
                  </div>
                </div>
              </td>
              <td>
                <div class="btn-group">
                  <button type="button" class="btn btn-sm btn-{{ $lead->status_color }} dropdown-toggle" 
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    {{ $lead->status_label }}
                  </button>
                  <div class="dropdown-menu">
                    @foreach(\App\Models\CRM\Lead::STATUSES as $value => $label)
                      @if($value != 'converted' && $value != $lead->status)
                      <a class="dropdown-item quick-update" href="#" 
                         data-id="{{ $lead->id }}" 
                         data-field="status" 
                         data-value="{{ $value }}">
                        {{ $label }}
                      </a>
                      @endif
                    @endforeach
                  </div>
                </div>
              </td>
              <td>
                @if($lead->assignedTo)
                <small>{{ $lead->assignedTo->name }}</small>
                @else
                <span class="text-muted">-</span>
                @endif
              </td>
              <td>
                <small>{{ $lead->created_at->format('d M Y') }}</small>
              </td>
              <td>
                <button type="button" 
                        class="btn btn-sm btn-success btn-open-whatsapp-modal"
                        data-lead-id="{{ $lead->id }}"
                        data-lead-name="{{ $lead->name }}"
                        data-lead-whatsapp="{{ $lead->whatsapp_number }}"
                        data-whatsapp-url="{{ $lead->whatsapp_url }}"
                        title="WhatsApp">
                  <i class="mdi mdi-whatsapp"></i>
                </button>
                <a href="{{ route('crm.leads.show', $lead->id) }}" class="btn btn-sm btn-info" title="Detail">
                  <i class="mdi mdi-eye"></i>
                </a>
                @can('crm.leads.edit')
                <a href="{{ route('crm.leads.edit', $lead->id) }}" class="btn btn-sm btn-warning" title="Edit">
                  <i class="mdi mdi-pencil"></i>
                </a>
                @endcan
                @can('crm.leads.convert')
                @if(!$lead->is_converted)
                <a href="{{ route('crm.leads.convert', $lead->id) }}" class="btn btn-sm btn-primary" title="Convert to Client">
                  <i class="mdi mdi-account-convert"></i>
                </a>
                @endif
                @endcan
                @can('crm.leads.delete')
                <button type="button" class="btn btn-sm btn-danger btn-delete" 
                        data-id="{{ $lead->id }}"
                        data-name="{{ $lead->name }}"
                        data-url="{{ route('crm.leads.destroy', $lead->id) }}"
                        title="Hapus">
                  <i class="mdi mdi-delete"></i>
                </button>
                @endcan
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="8" class="text-center text-muted">Belum ada data lead</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="d-flex justify-content-end">
        {{ $leads->links() }}
      </div>
    </div>
  </div>

  <!-- WhatsApp Preview Modal (Single Lead) -->
  <div class="modal fade" id="whatsappPreviewModal" tabindex="-1" role="dialog" aria-labelledby="whatsappPreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="whatsappPreviewModalLabel">
            <i class="mdi mdi-whatsapp mr-2"></i> Kirim Pesan WhatsApp
          </h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row mb-3">
            <div class="col-md-12">
              <h6 class="font-weight-bold">Lead: <span id="previewLeadName"></span></h6>
              <p class="mb-0"><i class="mdi mdi-whatsapp text-success"></i> <span id="leadWhatsappInfo"></span></p>
            </div>
          </div>
          
          <div class="form-group">
            <label class="font-weight-bold">Pilih Template:</label>
            <select id="previewTemplateSelect" class="form-control">
              <option value="">-- Tanpa Template (Pesan Kosong) --</option>
              @foreach($templates ?? [] as $template)
              <option value="{{ $template->id }}">{{ $template->name }}</option>
              @endforeach
            </select>
            <small class="form-text text-muted">
              Pilih template untuk mengisi pesan otomatis, atau biarkan kosong untuk menulis pesan manual di WhatsApp
            </small>
          </div>

          <div class="form-group" id="previewSection" style="display: none;">
            <label class="font-weight-bold">Preview Pesan:</label>
            <div class="whatsapp-preview" id="messagePreview">
              <div class="text-center text-muted">Pilih template untuk melihat preview pesan</div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <a href="#" id="btnSendWhatsapp" class="btn btn-success" target="_blank">
            <i class="mdi mdi-send mr-1"></i> Kirim via WhatsApp
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Bulk WhatsApp Modal -->
  <div class="modal fade" id="bulkWhatsappModal" tabindex="-1" role="dialog" aria-labelledby="bulkWhatsappModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="bulkWhatsappModalLabel">
            <i class="mdi mdi-whatsapp mr-2"></i> Kirim WhatsApp ke Beberapa Lead
          </h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <!-- Selected Leads List -->
          <div class="form-group">
            <label class="font-weight-bold">Lead yang Dipilih (<span id="bulkLeadCount">0</span>):</label>
            <div class="selected-leads-list border rounded" id="selectedLeadsList">
              <!-- Will be populated by JS -->
            </div>
          </div>
          
          <div class="form-group">
            <label class="font-weight-bold">Pilih Template:</label>
            <select id="bulkTemplateSelect" class="form-control">
              <option value="">-- Tanpa Template (Pesan Kosong) --</option>
              @foreach($templates ?? [] as $template)
              <option value="{{ $template->id }}">{{ $template->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="form-group" id="bulkPreviewSection" style="display: none;">
            <label class="font-weight-bold">Preview Pesan (Contoh untuk lead pertama):</label>
            <div class="whatsapp-preview" id="bulkMessagePreview">
              <div class="text-center text-muted">Pilih template untuk melihat preview</div>
            </div>
          </div>

          <div class="alert alert-warning">
            <i class="mdi mdi-information-outline mr-1"></i>
            <strong>Cara Penggunaan:</strong> Klik "Mulai Kirim", lalu klik tombol "Buka WhatsApp Berikutnya" untuk setiap lead. Browser membutuhkan klik manual untuk membuka setiap tab.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="button" id="btnSendBulkWhatsapp" class="btn btn-success">
            <i class="mdi mdi-send mr-1"></i> Mulai Kirim (<span id="bulkSendCount">0</span>)
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Sequential WhatsApp Send Modal -->
  <div class="modal fade" id="sequentialWhatsappModal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">
            <i class="mdi mdi-whatsapp mr-2"></i> Kirim WhatsApp
          </h5>
        </div>
        <div class="modal-body text-center">
          <div class="mb-3">
            <h4>
              Lead <span id="seqCurrentIndex">1</span> dari <span id="seqTotalCount">0</span>
            </h4>
            <div class="progress mb-3" style="height: 8px;">
              <div id="seqProgressBar" class="progress-bar bg-success" role="progressbar" style="width: 0%"></div>
            </div>
          </div>
          
          <div class="card mb-3">
            <div class="card-body py-3">
              <h5 class="mb-1" id="seqLeadName">-</h5>
              <p class="mb-1 text-muted" id="seqLeadCompany"></p>
              <p class="mb-0"><i class="mdi mdi-whatsapp text-success"></i> <span id="seqLeadWhatsapp">-</span></p>
            </div>
          </div>

          <button type="button" id="btnOpenNextWhatsapp" class="btn btn-success btn-lg btn-block">
            <i class="mdi mdi-whatsapp mdi-24px mr-2"></i> Buka WhatsApp
          </button>
          
          <button type="button" id="btnSkipLead" class="btn btn-outline-secondary btn-sm mt-2">
            <i class="mdi mdi-skip-next"></i> Lewati Lead Ini
          </button>
        </div>
        <div class="modal-footer justify-content-between">
          <small class="text-muted">
            <span id="seqSentCount">0</span> terkirim, <span id="seqSkippedCount">0</span> dilewati
          </small>
          <button type="button" id="btnFinishBulkSend" class="btn btn-secondary">
            <i class="mdi mdi-close"></i> Selesai
          </button>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('footjs')
  <!-- Select2 -->
  <script src="{{ asset('vendor/select2/dist/js/select2.min.js') }}"></script>
  
  @include('template.footjs.global.tooltip')
  
  <script>
    $(document).ready(function() {
      var currentLeadId = null;
      var currentWhatsappUrl = null;
      var selectedLeads = [];
      
      // Sequential send variables
      var bulkUrls = [];
      var bulkLeads = [];
      var currentBulkIndex = 0;
      var sentCount = 0;
      var skippedCount = 0;

      // ==================== CHECKBOX HANDLING ====================
      
      // Check all
      $('#checkAll').on('change', function() {
        $('.item-checkbox').prop('checked', $(this).is(':checked'));
        updateSelectedLeads();
      });

      // Individual checkbox
      $('.item-checkbox').on('change', function() {
        updateSelectedLeads();
        
        // Update check all state
        var total = $('.item-checkbox').length;
        var checked = $('.item-checkbox:checked').length;
        $('#checkAll').prop('checked', total === checked);
        $('#checkAll').prop('indeterminate', checked > 0 && checked < total);
      });

      function updateSelectedLeads() {
        selectedLeads = [];
        $('.item-checkbox:checked').each(function() {
          var $cb = $(this);
          selectedLeads.push({
            id: $cb.val(),
            name: $cb.data('name'),
            company: $cb.data('company'),
            whatsapp: $cb.data('whatsapp'),
            whatsappUrl: $cb.data('whatsapp-url'),
            email: $cb.data('email')
          });
        });

        // Update UI
        var count = selectedLeads.length;
        $('#selectedCount').text(count);
        
        if (count > 0) {
          $('#bulkActions').show();
        } else {
          $('#bulkActions').hide();
        }
      }

      // ==================== BULK WHATSAPP MODAL ====================

      $('#btnBulkWhatsapp').on('click', function() {
        if (selectedLeads.length === 0) {
          Swal.fire({
            icon: 'warning',
            title: 'Pilih Lead',
            text: 'Silakan pilih minimal satu lead terlebih dahulu'
          });
          return;
        }

        // Populate selected leads list
        var $list = $('#selectedLeadsList');
        $list.empty();
        
        selectedLeads.forEach(function(lead, index) {
          var companyText = lead.company ? '<small class="text-muted"> - ' + lead.company + '</small>' : '';
          $list.append(
            '<div class="lead-item" data-index="' + index + '">' +
              '<span>' +
                '<strong>' + lead.name + '</strong>' + companyText +
                '<br><small class="text-success"><i class="mdi mdi-whatsapp"></i> ' + lead.whatsapp + '</small>' +
              '</span>' +
              '<span class="remove-lead" data-index="' + index + '" title="Hapus dari daftar">' +
                '<i class="mdi mdi-close-circle mdi-24px"></i>' +
              '</span>' +
            '</div>'
          );
        });

        $('#bulkLeadCount').text(selectedLeads.length);
        $('#bulkSendCount').text(selectedLeads.length);
        $('#bulkTemplateSelect').val('');
        $('#bulkPreviewSection').hide();
        
        $('#bulkWhatsappModal').modal('show');
      });

      // Remove lead from bulk list
      $(document).on('click', '.remove-lead', function() {
        var index = $(this).data('index');
        var leadId = selectedLeads[index].id;
        
        // Uncheck the checkbox
        $('.item-checkbox[value="' + leadId + '"]').prop('checked', false);
        
        // Remove from array
        selectedLeads.splice(index, 1);
        
        // Update list
        $(this).closest('.lead-item').fadeOut(200, function() {
          $(this).remove();
          
          // Re-index remaining items
          $('#selectedLeadsList .lead-item').each(function(i) {
            $(this).attr('data-index', i);
            $(this).find('.remove-lead').attr('data-index', i);
          });
        });

        // Update counts
        $('#bulkLeadCount').text(selectedLeads.length);
        $('#bulkSendCount').text(selectedLeads.length);
        $('#selectedCount').text(selectedLeads.length);

        // Close modal if no leads left
        if (selectedLeads.length === 0) {
          $('#bulkWhatsappModal').modal('hide');
          $('#bulkActions').hide();
        }

        // Update check all state
        var total = $('.item-checkbox').length;
        var checked = $('.item-checkbox:checked').length;
        $('#checkAll').prop('checked', total === checked);
        $('#checkAll').prop('indeterminate', checked > 0 && checked < total);
      });

      // Bulk template change
      $('#bulkTemplateSelect').on('change', function() {
        var templateId = $(this).val();
        
        if (templateId && selectedLeads.length > 0) {
          $('#bulkPreviewSection').show();
          loadBulkPreview(templateId);
        } else {
          $('#bulkPreviewSection').hide();
        }
      });

      function loadBulkPreview(templateId) {
        var firstLead = selectedLeads[0];
        
        $('#bulkMessagePreview').html('<div class="text-center"><i class="mdi mdi-loading mdi-spin"></i> Memuat preview...</div>');

        $.ajax({
          url: '{{ route("crm.whatsapp-templates.preview") }}',
          method: 'POST',
          data: {
            _token: '{{ csrf_token() }}',
            template_id: templateId,
            lead_id: firstLead.id
          },
          success: function(response) {
            $('#bulkMessagePreview').html(response.message);
            $('#bulkPreviewSection').fadeIn();
          },
          error: function(xhr) {
            $('#bulkMessagePreview').html('<div class="alert alert-danger">Gagal memuat preview</div>');
            console.error('Error loading preview:', xhr);
          }
        });
      }

      // Start bulk WhatsApp send
      $('#btnSendBulkWhatsapp').on('click', function() {
        if (selectedLeads.length === 0) {
          Swal.fire({
            icon: 'warning',
            title: 'Tidak Ada Lead',
            text: 'Tidak ada lead yang dipilih'
          });
          return;
        }

        var templateId = $('#bulkTemplateSelect').val();

        // Reset counters
        bulkUrls = [];
        bulkLeads = [];
        currentBulkIndex = 0;
        sentCount = 0;
        skippedCount = 0;

        // Show loading
        Swal.fire({
          title: 'Menyiapkan...',
          text: 'Mohon tunggu',
          allowOutsideClick: false,
          allowEscapeKey: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });

        if (templateId) {
          // With template - collect all URLs first via AJAX
          var ajaxPromises = selectedLeads.map(function(lead) {
            return $.ajax({
              url: '{{ route("crm.whatsapp-templates.preview") }}',
              method: 'POST',
              data: {
                _token: '{{ csrf_token() }}',
                template_id: templateId,
                lead_id: lead.id
              }
            }).then(function(response) {
              return { 
                success: true, 
                url: response.whatsapp_url, 
                lead: lead
              };
            }).catch(function(error) {
              console.error('Error generating URL for lead ' + lead.id + ':', error);
              return { success: false, lead: lead };
            });
          });

          $.when.apply($, ajaxPromises).then(function() {
            // Handle single or multiple results
            var results = arguments.length === 1 ? [arguments[0]] : Array.prototype.slice.call(arguments);
            
            results.forEach(function(result) {
              if (result.success) {
                bulkUrls.push(result.url);
                bulkLeads.push(result.lead);
              }
            });

            Swal.close();
            
            if (bulkUrls.length === 0) {
              Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Tidak ada URL yang berhasil dibuat. Silakan coba lagi.'
              });
              return;
            }
            
            startSequentialSend();
          });
        } else {
          // Without template - generate URLs manually
          selectedLeads.forEach(function(lead) {
            var phone = lead.whatsapp.replace(/[^0-9]/g, '');
            
            // Add country code if not present (using indexOf for better browser compatibility)
            if (phone.indexOf('62') !== 0) {
              if (phone.indexOf('0') === 0) {
                phone = '62' + phone.substring(1);
              } else {
                phone = '62' + phone;
              }
            }
            
            bulkUrls.push('https://wa.me/' + phone);
            bulkLeads.push(lead);
          });
          
          Swal.close();
          startSequentialSend();
        }
      });

      // Start sequential send modal
      function startSequentialSend() {
        if (bulkUrls.length === 0) {
          Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Tidak ada URL yang bisa dibuka'
          });
          return;
        }

        $('#bulkWhatsappModal').modal('hide');
        
        // Reset UI
        currentBulkIndex = 0;
        sentCount = 0;
        skippedCount = 0;
        
        $('#seqTotalCount').text(bulkUrls.length);
        $('#seqSentCount').text(0);
        $('#seqSkippedCount').text(0);
        
        updateSequentialUI();
        
        $('#sequentialWhatsappModal').modal('show');
      }

      // Update sequential UI
      function updateSequentialUI() {
        if (currentBulkIndex >= bulkLeads.length) {
          // All done
          $('#sequentialWhatsappModal').modal('hide');
          
          // Reset all checkboxes
          $('.item-checkbox').prop('checked', false);
          $('#checkAll').prop('checked', false);
          $('#checkAll').prop('indeterminate', false);
          selectedLeads = [];
          $('#selectedCount').text(0);
          $('#bulkActions').hide();
          
          Swal.fire({
            icon: 'success',
            title: 'Selesai!',
            html: '<strong>' + sentCount + '</strong> pesan terkirim<br>' +
                  (skippedCount > 0 ? '<span class="text-muted">' + skippedCount + ' dilewati</span>' : ''),
            confirmButtonText: 'OK'
          });
          return;
        }

        var lead = bulkLeads[currentBulkIndex];
        var progress = ((currentBulkIndex) / bulkLeads.length) * 100;

        $('#seqCurrentIndex').text(currentBulkIndex + 1);
        $('#seqProgressBar').css('width', progress + '%');
        $('#seqLeadName').text(lead.name);
        
        if (lead.company) {
          $('#seqLeadCompany').text(lead.company).show();
        } else {
          $('#seqLeadCompany').hide();
        }
        
        $('#seqLeadWhatsapp').text(lead.whatsapp);

        // Update counters
        $('#seqSentCount').text(sentCount);
        $('#seqSkippedCount').text(skippedCount);
      }

      // Open next WhatsApp
      $('#btnOpenNextWhatsapp').on('click', function() {
        if (currentBulkIndex >= bulkUrls.length) return;

        var url = bulkUrls[currentBulkIndex];
        window.open(url, '_blank');
        
        sentCount++;
        currentBulkIndex++;
        
        updateSequentialUI();
      });

      // Skip lead
      $('#btnSkipLead').on('click', function() {
        if (currentBulkIndex >= bulkUrls.length) return;

        skippedCount++;
        currentBulkIndex++;
        
        updateSequentialUI();
      });

      // Finish bulk send
      $('#btnFinishBulkSend').on('click', function() {
        if (currentBulkIndex < bulkLeads.length) {
          Swal.fire({
            title: 'Selesai Mengirim?',
            html: 'Masih ada <strong>' + (bulkLeads.length - currentBulkIndex) + '</strong> lead yang belum dikirim.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#1cc88a',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Ya, Selesai',
            cancelButtonText: 'Lanjutkan'
          }).then((result) => {
            if (result.isConfirmed) {
              $('#sequentialWhatsappModal').modal('hide');
              
              // Reset all checkboxes
              $('.item-checkbox').prop('checked', false);
              $('#checkAll').prop('checked', false);
              $('#checkAll').prop('indeterminate', false);
              selectedLeads = [];
              $('#selectedCount').text(0);
              $('#bulkActions').hide();
              
              if (sentCount > 0 || skippedCount > 0) {
                Swal.fire({
                  icon: 'info',
                  title: 'Pengiriman Dihentikan',
                  html: '<strong>' + sentCount + '</strong> terkirim, <strong>' + skippedCount + '</strong> dilewati',
                  confirmButtonText: 'OK'
                });
              }
            }
          });
        } else {
          $('#sequentialWhatsappModal').modal('hide');
          
          // Reset all checkboxes
          $('.item-checkbox').prop('checked', false);
          $('#checkAll').prop('checked', false);
          $('#checkAll').prop('indeterminate', false);
          selectedLeads = [];
          $('#selectedCount').text(0);
          $('#bulkActions').hide();
        }
      });

      // ==================== SINGLE LEAD WHATSAPP MODAL ====================

      // Handle click on WhatsApp button
      $('.btn-open-whatsapp-modal').on('click', function(e) {
        e.preventDefault();
        
        currentLeadId = $(this).data('lead-id');
        currentWhatsappUrl = $(this).data('whatsapp-url');
        
        var leadName = $(this).data('lead-name');
        var leadWhatsapp = $(this).data('lead-whatsapp');

        // Update modal info
        $('#previewLeadName').text(leadName);
        $('#leadWhatsappInfo').text(leadWhatsapp);
        
        // Reset form
        $('#previewTemplateSelect').val('');
        $('#previewSection').hide();
        $('#btnSendWhatsapp').attr('href', currentWhatsappUrl);

        // Show modal
        $('#whatsappPreviewModal').modal('show');
      });

      // Handle template change
      $('#previewTemplateSelect').on('change', function() {
        var templateId = $(this).val();
        
        if (templateId) {
          $('#previewSection').show();
          loadPreview();
        } else {
          $('#previewSection').hide();
          $('#btnSendWhatsapp').attr('href', currentWhatsappUrl);
        }
      });

      // Load preview function
      function loadPreview() {
        var templateId = $('#previewTemplateSelect').val();
        
        if (!templateId) {
          $('#previewSection').hide();
          return;
        }

        $('#messagePreview').html('<div class="text-center"><i class="mdi mdi-loading mdi-spin"></i> Memuat preview...</div>');
        $('#btnSendWhatsapp').addClass('disabled').attr('href', '#');

        $.ajax({
          url: '{{ route("crm.whatsapp-templates.preview") }}',
          method: 'POST',
          data: {
            _token: '{{ csrf_token() }}',
            template_id: templateId,
            lead_id: currentLeadId
          },
          success: function(response) {
            $('#messagePreview').html(response.message);
            $('#btnSendWhatsapp').removeClass('disabled').attr('href', response.whatsapp_url);
            $('#previewSection').fadeIn();
          },
          error: function(xhr) {
            $('#messagePreview').html('<div class="alert alert-danger">Gagal memuat preview</div>');
            console.error('Error loading preview:', xhr);
          }
        });
      }

      // ==================== QUICK UPDATE HANDLING ====================

      // Quick update (category/status)
      $('.quick-update').on('click', function(e) {
        e.preventDefault();
        
        var $this = $(this);
        var leadId = $this.data('id');
        var field = $this.data('field');
        var value = $this.data('value');
        
        $.ajax({
          url: '{{ route("crm.leads.quick-update", ":id") }}'.replace(':id', leadId),
          method: 'POST',
          data: {
            _token: '{{ csrf_token() }}',
            field: field,
            value: value
          },
          success: function(response) {
            Swal.fire({
              icon: 'success',
              title: 'Berhasil!',
              text: response.message,
              timer: 1500,
              showConfirmButton: false
            }).then(function() {
              location.reload();
            });
          },
          error: function(xhr) {
            Swal.fire({
              icon: 'error',
              title: 'Gagal!',
              text: xhr.responseJSON?.message || 'Terjadi kesalahan'
            });
          }
        });
      });

      // ==================== DELETE HANDLING ====================

      // Handle delete button click
      $(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();
        
        var btn = $(this);
        var id = btn.data('id');
        var name = btn.data('name');
        var url = btn.data('url');
        var row = btn.closest('tr');

        Swal.fire({
          title: 'Hapus Lead?',
          html: 'Yakin ingin menghapus lead <strong>"' + name + '"</strong>?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#e74a3b',
          cancelButtonColor: '#858796',
          confirmButtonText: '<i class="mdi mdi-delete"></i> Ya, Hapus!',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            // Show loading
            Swal.fire({
              title: 'Menghapus...',
              text: 'Mohon tunggu',
              allowOutsideClick: false,
              allowEscapeKey: false,
              didOpen: () => {
                Swal.showLoading();
              }
            });

            // Send AJAX request
            $.ajax({
              url: url,
              method: 'POST',
              data: {
                _token: '{{ csrf_token() }}',
                _method: 'DELETE'
              },
              success: function(response) {
                row.fadeOut(300, function() {
                  $(this).remove();
                  
                  if ($('tbody tr').length === 0) {
                    $('tbody').html('<tr><td colspan="8" class="text-center text-muted">Belum ada data lead</td></tr>');
                  }
                });

                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil!',
                  text: 'Lead "' + name + '" berhasil dihapus',
                  timer: 2000,
                  showConfirmButton: false
                });
              },
              error: function(xhr) {
                var errorMsg = xhr.responseJSON?.message || 'Terjadi kesalahan saat menghapus data';
                
                Swal.fire({
                  icon: 'error',
                  title: 'Gagal!',
                  text: errorMsg
                });
              }
            });
          }
        });
      });
    });
  </script>
  
  @if(session('success'))
  <script>
    $(document).ready(function() {
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        timer: 3000,
        showConfirmButton: false
      });
    });
  </script>
  @endif

  @if(session('error'))
  <script>
    $(document).ready(function() {
      Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '{{ session('error') }}',
        timer: 3000,
        showConfirmButton: false
      });
    });
  </script>
  @endif
@endsection