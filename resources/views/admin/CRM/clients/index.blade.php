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
    .selected-clients-list {
      max-height: 200px;
      overflow-y: auto;
    }
    .selected-clients-list .client-item {
      padding: 8px 12px;
      border-bottom: 1px solid #e3e6f0;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .selected-clients-list .client-item:last-child {
      border-bottom: none;
    }
    .selected-clients-list .client-item .remove-client {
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
      <li class="breadcrumb-item active" aria-current="page">Clients</li>
    </ol>
  </div>

  <!-- Stats Cards -->
  <div class="row mb-4">
    <div class="col-xl-4 col-md-4 mb-4">
      <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Clients</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalClients }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-account-group mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-4 col-md-4 mb-4">
      <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activeClients }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-account-check mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-4 col-md-4 mb-4">
      <div class="card border-left-warning shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Dormant</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $dormantClients }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-account-clock mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Card -->
  <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
      <h6 class="m-0 font-weight-bold text-primary">Daftar Clients</h6>
      <div class="d-flex align-items-center">
        <!-- Bulk Actions -->
        <div id="bulkActions" class="mr-3" style="display: none;">
          <button type="button" class="btn btn-success btn-sm" id="btnBulkWhatsapp">
            <i class="mdi mdi-whatsapp"></i> Kirim WhatsApp (<span id="selectedCount">0</span>)
          </button>
        </div>
        @can('crm.clients.create')
        <a href="{{ route($route . '.create') }}" class="btn btn-primary btn-sm">
          <i class="mdi mdi-plus"></i> Tambah Client
        </a>
        @endcan
      </div>
    </div>
    <div class="card-body">
      <!-- Filter & Search -->
      <form method="GET" action="{{ route($route . '.index') }}" class="mb-4">
        <div class="row">
          <div class="col-md-4 mb-2">
            <input type="text" name="search" class="form-control" placeholder="Cari nama, perusahaan, PIC, atau email..." value="{{ request('search') }}">
          </div>
          <div class="col-md-3 mb-2">
            <select name="status" class="form-control">
              <option value="">Semua Status</option>
              <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
              <option value="dormant" {{ request('status') == 'dormant' ? 'selected' : '' }}>Dormant</option>
            </select>
          </div>
          <div class="col-md-3 mb-2">
            <select name="sort_by" class="form-control">
              <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Tanggal Dibuat</option>
              <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Nama</option>
              <option value="company" {{ request('sort_by') == 'company' ? 'selected' : '' }}>Perusahaan</option>
              <option value="projects_count" {{ request('sort_by') == 'projects_count' ? 'selected' : '' }}>Jumlah Project</option>
            </select>
          </div>
          <div class="col-md-2 mb-2">
            <button type="submit" class="btn btn-primary btn-block">
              <i class="mdi mdi-magnify"></i> Filter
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
              <th>Client</th>
              <th>PIC</th>
              <th>Projects</th>
              <th>Status</th>
              <th width="15%">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($clients as $index => $client)
            <tr data-client-id="{{ $client->id }}">
              <td>
                <input type="checkbox" class="bulk-checkbox item-checkbox" 
                       value="{{ $client->id }}"
                       data-name="{{ $client->name }}"
                       data-company="{{ $client->company ?? '' }}"
                       data-whatsapp="{{ $client->whatsapp_number }}"
                       data-whatsapp-url="{{ $client->whatsapp_url }}"
                       data-has-pic="{{ $client->has_pic ? 'true' : 'false' }}"
                       data-pic-name="{{ $client->pic_name ?? '' }}"
                       data-pic-whatsapp="{{ $client->pic_whatsapp_number ?? '' }}"
                       data-pic-whatsapp-url="{{ $client->pic_whatsapp_url ?? '' }}">
              </td>
              <td>{{ $clients->firstItem() + $index }}</td>
              <td>
                <a href="{{ route($route . '.show', $client->id) }}" class="font-weight-bold text-primary">
                  {{ $client->name }}
                </a>
                @if($client->company)
                <br><small class="text-muted">{{ $client->company }}</small>
                @endif
                @if($client->email)
                <br><small class="text-muted"><i class="mdi mdi-email"></i> {{ $client->email }}</small>
                @endif
                <br><small class="text-success"><i class="mdi mdi-whatsapp"></i> {{ $client->whatsapp_number }}</small>
              </td>
              <td>
                @if($client->has_pic)
                <strong>{{ $client->pic_name }}</strong>
                @if($client->pic_position)
                <br><small class="text-muted">{{ $client->pic_position }}</small>
                @endif
                <br><small class="text-success"><i class="mdi mdi-whatsapp"></i> {{ $client->pic_whatsapp_number }}</small>
                @else
                <span class="text-muted">-</span>
                @endif
              </td>
              <td>
                <span class="badge badge-primary">{{ $client->projects_count }} projects</span>
              </td>
              <td>
                @if($client->is_active)
                <span class="badge badge-success">Active</span>
                @else
                <span class="badge badge-warning">Dormant</span>
                @endif
              </td>
              <td>
                <!-- WhatsApp Button - Opens Modal -->
                <button type="button" class="btn btn-sm btn-success btn-open-whatsapp-modal" 
                        data-client-id="{{ $client->id }}"
                        data-client-name="{{ $client->name }}"
                        data-client-whatsapp="{{ $client->whatsapp_number }}"
                        data-whatsapp-url="{{ $client->whatsapp_url }}"
                        data-has-pic="{{ $client->has_pic ? 'true' : 'false' }}"
                        data-pic-name="{{ $client->pic_name ?? '' }}"
                        data-pic-whatsapp="{{ $client->pic_whatsapp_number ?? '' }}"
                        data-pic-whatsapp-url="{{ $client->pic_whatsapp_url ?? '' }}"
                        title="Send WhatsApp">
                  <i class="mdi mdi-whatsapp"></i>
                </button>

                <a href="{{ route($route . '.show', $client->id) }}" class="btn btn-sm btn-info" title="Detail">
                  <i class="mdi mdi-eye"></i>
                </a>
                @can('crm.clients.edit')
                <a href="{{ route($route . '.edit', $client->id) }}" class="btn btn-sm btn-warning" title="Edit">
                  <i class="mdi mdi-pencil"></i>
                </a>
                @endcan
                @can('crm.clients.delete')
                <button type="button" class="btn btn-sm btn-danger btn-delete" 
                        data-id="{{ $client->id }}"
                        data-name="{{ $client->name }}"
                        data-url="{{ route($route . '.destroy', $client->id) }}"
                        title="Hapus">
                  <i class="mdi mdi-delete"></i>
                </button>
                @endcan
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="text-center text-muted">Belum ada data client</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="d-flex justify-content-end">
        {{ $clients->links() }}
      </div>
    </div>
  </div>

  <!-- WhatsApp Preview Modal (Single Client) -->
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
              <label class="font-weight-bold">Client:</label>
              <p id="previewClientName" class="mb-0 h5">-</p>
            </div>
          </div>

          <!-- Pilih Penerima -->
          <div class="form-group" id="recipientGroup">
            <label class="font-weight-bold">Kirim Ke:</label>
            <div class="row">
              <div class="col-md-6">
                <div class="custom-control custom-radio">
                  <input type="radio" id="sendToClient" name="sendTo" class="custom-control-input" value="client" checked>
                  <label class="custom-control-label" for="sendToClient">
                    <i class="mdi mdi-domain text-primary"></i> Client
                    <br><small id="clientWhatsappInfo" class="text-muted"></small>
                  </label>
                </div>
              </div>
              <div class="col-md-6" id="picOption" style="display: none;">
                <div class="custom-control custom-radio">
                  <input type="radio" id="sendToPic" name="sendTo" class="custom-control-input" value="pic">
                  <label class="custom-control-label" for="sendToPic">
                    <i class="mdi mdi-account-tie text-info"></i> PIC
                    <br><small id="picWhatsappInfo" class="text-muted"></small>
                  </label>
                </div>
              </div>
            </div>
          </div>
          
          <div class="form-group">
            <label class="font-weight-bold">Pilih Template:</label>
            <select id="previewTemplateSelect" class="form-control">
              <option value="">-- Tanpa Template (Kirim Langsung) --</option>
              @foreach($whatsappTemplates as $template)
              <option value="{{ $template->id }}">{{ $template->name }}</option>
              @endforeach
            </select>
            <small class="form-text text-muted">
              <a href="{{ route('crm.whatsapp-templates.index') }}">
                <i class="mdi mdi-cog"></i> Kelola Template
              </a>
            </small>
          </div>

          <div class="form-group" id="projectSelectGroup" style="display: none;">
            <label class="font-weight-bold">Pilih Project (Opsional):</label>
            <select id="previewProjectSelect" class="form-control">
              <option value="">-- Tanpa Project --</option>
            </select>
          </div>

          <div class="form-group" id="previewSection" style="display: none;">
            <label class="font-weight-bold">Preview Pesan:</label>
            <div class="whatsapp-preview" id="messagePreview">
              <div class="text-center text-muted">
                Pilih template untuk melihat preview pesan
              </div>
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
            <i class="mdi mdi-whatsapp mr-2"></i> Kirim WhatsApp ke Beberapa Client
          </h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <!-- Selected Clients List -->
          <div class="form-group">
            <label class="font-weight-bold">Client yang Dipilih (<span id="bulkClientCount">0</span>):</label>
            <div class="selected-clients-list border rounded" id="selectedClientsList">
              <!-- Will be populated by JavaScript -->
            </div>
          </div>

          <!-- Send To Option -->
          <div class="form-group">
            <label class="font-weight-bold">Kirim Ke:</label>
            <select id="bulkSendTo" class="form-control">
              <option value="client">Client (Nomor Utama)</option>
              <option value="pic">PIC (Jika Ada)</option>
            </select>
            <small class="form-text text-muted">Jika memilih PIC, client tanpa PIC akan menggunakan nomor utama</small>
          </div>
          
          <div class="form-group">
            <label class="font-weight-bold">Pilih Template:</label>
            <select id="bulkTemplateSelect" class="form-control">
              <option value="">-- Tanpa Template (Kirim Langsung) --</option>
              @foreach($whatsappTemplates as $template)
              <option value="{{ $template->id }}">{{ $template->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="form-group" id="bulkPreviewSection" style="display: none;">
            <label class="font-weight-bold">Preview Pesan (Contoh untuk client pertama):</label>
            <div class="whatsapp-preview" id="bulkMessagePreview">
              <div class="text-center text-muted">
                Pilih template untuk melihat preview pesan
              </div>
            </div>
          </div>

          <div class="alert alert-warning">
            <i class="mdi mdi-information-outline mr-1"></i>
            <strong>Cara Penggunaan:</strong> Klik "Mulai Kirim", lalu klik tombol "Buka WhatsApp Berikutnya" untuk setiap client. Browser membutuhkan klik manual untuk membuka setiap tab.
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
              <span id="seqCurrentIndex">1</span> / <span id="seqTotalCount">0</span>
            </h4>
            <div class="progress mb-3" style="height: 8px;">
              <div class="progress-bar bg-success" id="seqProgressBar" role="progressbar" style="width: 0%"></div>
            </div>
          </div>
          
          <div class="card mb-3">
            <div class="card-body py-3">
              <h5 id="seqClientName" class="mb-1">-</h5>
              <p id="seqClientCompany" class="text-muted mb-1" style="display: none;"></p>
              <p class="mb-0">
                <span class="text-success"><i class="mdi mdi-whatsapp"></i> <span id="seqClientWhatsapp">-</span></span>
              </p>
            </div>
          </div>

          <button type="button" id="btnOpenNextWhatsapp" class="btn btn-success btn-lg btn-block">
            <i class="mdi mdi-whatsapp mdi-24px mr-2"></i> Buka WhatsApp
          </button>
          
          <button type="button" id="btnSkipClient" class="btn btn-outline-secondary btn-sm mt-2">
            <i class="mdi mdi-skip-next"></i> Lewati Client Ini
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
      var currentClientId = null;
      var currentWhatsappUrl = null;
      var currentPicWhatsappUrl = null;
      var selectedClients = [];
      
      // Sequential send variables
      var bulkUrls = [];
      var bulkClients = [];
      var currentBulkIndex = 0;
      var sentCount = 0;
      var skippedCount = 0;

      // ==================== CHECKBOX HANDLING ====================
      
      // Check all
      $('#checkAll').on('change', function() {
        $('.item-checkbox').prop('checked', $(this).is(':checked'));
        updateSelectedClients();
      });

      // Individual checkbox
      $('.item-checkbox').on('change', function() {
        updateSelectedClients();
        
        // Update check all state
        var total = $('.item-checkbox').length;
        var checked = $('.item-checkbox:checked').length;
        $('#checkAll').prop('checked', total === checked);
        $('#checkAll').prop('indeterminate', checked > 0 && checked < total);
      });

      function updateSelectedClients() {
        selectedClients = [];
        $('.item-checkbox:checked').each(function() {
          var $cb = $(this);
          selectedClients.push({
            id: $cb.val(),
            name: $cb.data('name'),
            company: $cb.data('company'),
            whatsapp: $cb.data('whatsapp'),
            whatsappUrl: $cb.data('whatsapp-url'),
            hasPic: $cb.data('has-pic') === true || $cb.data('has-pic') === 'true',
            picName: $cb.data('pic-name'),
            picWhatsapp: $cb.data('pic-whatsapp'),
            picWhatsappUrl: $cb.data('pic-whatsapp-url')
          });
        });

        // Update UI
        var count = selectedClients.length;
        $('#selectedCount').text(count);
        
        if (count > 0) {
          $('#bulkActions').show();
        } else {
          $('#bulkActions').hide();
        }
      }

      // ==================== BULK WHATSAPP MODAL ====================

      $('#btnBulkWhatsapp').on('click', function() {
        if (selectedClients.length === 0) {
          Swal.fire({
            icon: 'warning',
            title: 'Pilih Client',
            text: 'Silakan pilih minimal satu client terlebih dahulu'
          });
          return;
        }

        // Populate selected clients list
        var $list = $('#selectedClientsList');
        $list.empty();
        
        selectedClients.forEach(function(client, index) {
          var picBadge = client.hasPic ? '<span class="badge badge-info ml-2">PIC</span>' : '';
          $list.append(
            '<div class="client-item" data-index="' + index + '">' +
              '<div>' +
                '<strong>' + client.name + '</strong>' + picBadge +
                (client.company ? '<br><small class="text-muted">' + client.company + '</small>' : '') +
                '<br><small class="text-success"><i class="mdi mdi-whatsapp"></i> ' + client.whatsapp + '</small>' +
              '</div>' +
              '<span class="remove-client" data-index="' + index + '" title="Hapus dari daftar">' +
                '<i class="mdi mdi-close-circle mdi-18px"></i>' +
              '</span>' +
            '</div>'
          );
        });

        $('#bulkClientCount').text(selectedClients.length);
        $('#bulkSendCount').text(selectedClients.length);
        $('#bulkTemplateSelect').val('');
        $('#bulkPreviewSection').hide();
        
        $('#bulkWhatsappModal').modal('show');
      });

      // Remove client from bulk list
      $(document).on('click', '.remove-client', function() {
        var index = $(this).data('index');
        var clientId = selectedClients[index].id;
        
        // Uncheck the checkbox
        $('.item-checkbox[value="' + clientId + '"]').prop('checked', false);
        
        // Remove from array
        selectedClients.splice(index, 1);
        
        // Update list
        $(this).closest('.client-item').fadeOut(200, function() {
          $(this).remove();
          
          // Re-index remaining items
          $('#selectedClientsList .client-item').each(function(i) {
            $(this).attr('data-index', i);
            $(this).find('.remove-client').attr('data-index', i);
          });
        });

        // Update counts
        $('#bulkClientCount').text(selectedClients.length);
        $('#bulkSendCount').text(selectedClients.length);
        $('#selectedCount').text(selectedClients.length);

        // Close modal if no clients left
        if (selectedClients.length === 0) {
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
        
        if (templateId && selectedClients.length > 0) {
          $('#bulkPreviewSection').show();
          loadBulkPreview(templateId);
        } else {
          $('#bulkPreviewSection').hide();
        }
      });

      function loadBulkPreview(templateId) {
        var firstClient = selectedClients[0];
        var sendTo = $('#bulkSendTo').val();
        
        $('#bulkMessagePreview').html('<div class="text-center"><i class="mdi mdi-loading mdi-spin"></i> Memuat preview...</div>');

        $.ajax({
          url: '{{ route("crm.whatsapp-templates.preview") }}',
          method: 'POST',
          data: {
            _token: '{{ csrf_token() }}',
            template_id: templateId,
            client_id: firstClient.id,
            send_to: sendTo
          },
          success: function(response) {
            $('#bulkMessagePreview').text(response.message);
          },
          error: function(xhr) {
            $('#bulkMessagePreview').html('<div class="text-danger">Gagal memuat preview</div>');
          }
        });
      }

      $('#bulkSendTo').on('change', function() {
        var templateId = $('#bulkTemplateSelect').val();
        if (templateId) {
          loadBulkPreview(templateId);
        }
      });

      // Start bulk WhatsApp send
      $('#btnSendBulkWhatsapp').on('click', function() {
        if (selectedClients.length === 0) {
          Swal.fire({
            icon: 'warning',
            title: 'Tidak Ada Client',
            text: 'Tidak ada client yang dipilih'
          });
          return;
        }

        var templateId = $('#bulkTemplateSelect').val();
        var sendTo = $('#bulkSendTo').val();

        // Reset counters
        bulkUrls = [];
        bulkClients = [];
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
          var ajaxPromises = selectedClients.map(function(client) {
            return $.ajax({
              url: '{{ route("crm.whatsapp-templates.preview") }}',
              method: 'POST',
              data: {
                _token: '{{ csrf_token() }}',
                template_id: templateId,
                client_id: client.id,
                send_to: sendTo
              }
            }).then(function(response) {
              return { 
                success: true, 
                url: response.whatsapp_url, 
                client: client
              };
            }).catch(function() {
              return { success: false, client: client };
            });
          });

          $.when.apply($, ajaxPromises).then(function() {
            var results = arguments.length === 1 ? [arguments[0]] : Array.prototype.slice.call(arguments);
            
            results.forEach(function(result) {
              if (result.success) {
                bulkUrls.push(result.url);
                bulkClients.push(result.client);
              }
            });

            Swal.close();
            startSequentialSend();
          });
        } else {
          // Without template - use direct URLs
          selectedClients.forEach(function(client) {
            var url = client.whatsappUrl;
            if (sendTo === 'pic' && client.hasPic && client.picWhatsappUrl) {
              url = client.picWhatsappUrl;
            }
            bulkUrls.push(url);
            bulkClients.push(client);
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
      // Update sequential UI
      function updateSequentialUI() {
        if (currentBulkIndex >= bulkClients.length) {
          // All done
          $('#sequentialWhatsappModal').modal('hide');
          
          // Reset all checkboxes
          $('.item-checkbox').prop('checked', false);
          $('#checkAll').prop('checked', false);
          $('#checkAll').prop('indeterminate', false);
          selectedClients = [];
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

        var client = bulkClients[currentBulkIndex];
        var progress = ((currentBulkIndex) / bulkClients.length) * 100;

        $('#seqCurrentIndex').text(currentBulkIndex + 1);
        $('#seqProgressBar').css('width', progress + '%');
        $('#seqClientName').text(client.name);
        
        if (client.company) {
          $('#seqClientCompany').text(client.company).show();
        } else {
          $('#seqClientCompany').hide();
        }
        
        var sendTo = $('#bulkSendTo').val();
        var whatsapp = client.whatsapp;
        if (sendTo === 'pic' && client.hasPic && client.picWhatsapp) {
          whatsapp = client.picName + ' - ' + client.picWhatsapp;
        }
        $('#seqClientWhatsapp').text(whatsapp);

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

      // Skip client
      $('#btnSkipClient').on('click', function() {
        if (currentBulkIndex >= bulkUrls.length) return;

        skippedCount++;
        currentBulkIndex++;
        
        updateSequentialUI();
      });

      // Finish bulk send
      // Finish bulk send
      $('#btnFinishBulkSend').on('click', function() {
        if (currentBulkIndex < bulkClients.length) {
          Swal.fire({
            title: 'Selesai Mengirim?',
            html: 'Masih ada <strong>' + (bulkClients.length - currentBulkIndex) + '</strong> client yang belum dikirim.',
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
              selectedClients = [];
              $('#selectedCount').text(0);
              $('#bulkActions').hide();
              
              Swal.fire({
                icon: 'info',
                title: 'Selesai',
                html: '<strong>' + sentCount + '</strong> pesan terkirim<br>' +
                      '<span class="text-muted">' + skippedCount + ' dilewati, ' + 
                      (bulkClients.length - currentBulkIndex) + ' belum dikirim</span>',
                confirmButtonText: 'OK'
              });
            }
          });
        } else {
          $('#sequentialWhatsappModal').modal('hide');
          
          // Reset all checkboxes
          $('.item-checkbox').prop('checked', false);
          $('#checkAll').prop('checked', false);
          $('#checkAll').prop('indeterminate', false);
          selectedClients = [];
          $('#selectedCount').text(0);
          $('#bulkActions').hide();
        }
      });

      // ==================== SINGLE CLIENT WHATSAPP MODAL ====================

      // Handle click on WhatsApp button
      $('.btn-open-whatsapp-modal').on('click', function(e) {
        e.preventDefault();
        
        currentClientId = $(this).data('client-id');
        currentWhatsappUrl = $(this).data('whatsapp-url');
        currentPicWhatsappUrl = $(this).data('pic-whatsapp-url');
        
        var clientName = $(this).data('client-name');
        var clientWhatsapp = $(this).data('client-whatsapp');
        var hasPic = $(this).data('has-pic');
        var picName = $(this).data('pic-name');
        var picWhatsapp = $(this).data('pic-whatsapp');

        // Update modal info
        $('#previewClientName').text(clientName);
        $('#clientWhatsappInfo').text(clientWhatsapp);
        
        // Show/hide PIC option
        var hasPicBool = (hasPic === true || hasPic === 1 || hasPic === '1' || hasPic === 'true' || hasPic === true);
        
        if (hasPicBool && picName && picWhatsapp && currentPicWhatsappUrl) {
          $('#picOption').show();
          $('#picWhatsappInfo').text(picName + ' - ' + picWhatsapp);
        } else {
          $('#picOption').hide();
          $('#sendToClient').prop('checked', true);
        }
        
        // Reset form
        $('#sendToClient').prop('checked', true);
        $('#previewTemplateSelect').val('');
        $('#previewProjectSelect').val('');
        $('#projectSelectGroup').hide();
        $('#previewSection').hide();
        $('#btnSendWhatsapp').attr('href', currentWhatsappUrl);

        // Load client projects via AJAX
        loadClientProjects();

        // Show modal
        $('#whatsappPreviewModal').modal('show');
      });

      // Handle recipient change
      $('input[name="sendTo"]').on('change', function() {
        updateWhatsappUrl();
        if ($('#previewTemplateSelect').val()) {
          loadPreview();
        }
      });

      // Handle template change
      $('#previewTemplateSelect').on('change', function() {
        var templateId = $(this).val();
        
        if (templateId) {
          $('#projectSelectGroup').show();
          $('#previewSection').show();
          loadPreview();
        } else {
          $('#projectSelectGroup').hide();
          $('#previewSection').hide();
          updateWhatsappUrl();
        }
      });

      // Handle project change
      $('#previewProjectSelect').on('change', function() {
        if ($('#previewTemplateSelect').val()) {
          loadPreview();
        }
      });

      // Update WhatsApp URL based on recipient
      function updateWhatsappUrl() {
        var sendTo = $('input[name="sendTo"]:checked').val();
        if (sendTo === 'pic' && currentPicWhatsappUrl) {
          $('#btnSendWhatsapp').attr('href', currentPicWhatsappUrl);
        } else {
          $('#btnSendWhatsapp').attr('href', currentWhatsappUrl);
        }
      }

      // Load client projects via AJAX
      function loadClientProjects() {
        var projectSelect = $('#previewProjectSelect');
        projectSelect.empty().append('<option value="">-- Memuat projects... --</option>');
        projectSelect.prop('disabled', true);

        $.ajax({
          url: '{{ route($route . ".projects.ajax") }}',
          method: 'POST',
          data: {
            _token: '{{ csrf_token() }}',
            client_id: currentClientId
          },
          success: function(response) {
            projectSelect.empty().append('<option value="">-- Tanpa Project --</option>');
            
            if (response.projects && response.projects.length > 0) {
              response.projects.forEach(function(project) {
                var statusLabel = '';
                switch(project.status) {
                  case 'pipeline': statusLabel = '[Pipeline]'; break;
                  case 'running': statusLabel = '[Running]'; break;
                  case 'done': statusLabel = '[Done]'; break;
                  case 'cancelled': statusLabel = '[Cancelled]'; break;
                  default: statusLabel = '';
                }
                projectSelect.append('<option value="' + project.id + '">' + statusLabel + ' ' + project.name + '</option>');
              });
            }
            
            projectSelect.prop('disabled', false);
          },
          error: function(xhr) {
            projectSelect.empty().append('<option value="">-- Gagal memuat projects --</option>');
            projectSelect.prop('disabled', false);
          }
        });
      }

      // Load preview function
      function loadPreview() {
        var templateId = $('#previewTemplateSelect').val();
        var projectId = $('#previewProjectSelect').val();
        var sendTo = $('input[name="sendTo"]:checked').val();
        
        if (!templateId) {
          $('#messagePreview').html('<div class="text-center text-muted">Pilih template untuk melihat preview pesan</div>');
          updateWhatsappUrl();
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
            client_id: currentClientId,
            project_id: projectId,
            send_to: sendTo
          },
          success: function(response) {
            $('#messagePreview').text(response.message);
            $('#btnSendWhatsapp').removeClass('disabled').attr('href', response.whatsapp_url);
          },
          error: function(xhr) {
            $('#messagePreview').html('<div class="text-danger">Gagal memuat preview. Silakan coba lagi.</div>');
            updateWhatsappUrl();
          }
        });
      }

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
          title: 'Hapus Client?',
          html: 'Yakin ingin menghapus client <strong>"' + name + '"</strong>?<br><small class="text-danger">Data project terkait juga akan terhapus!</small>',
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
                    $('tbody').html('<tr><td colspan="7" class="text-center text-muted">Belum ada data client</td></tr>');
                  }
                });

                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil!',
                  text: 'Client "' + name + '" berhasil dihapus',
                  timer: 2000,
                  showConfirmButton: false
                });
              },
              error: function(xhr) {
                var errorMsg = 'Terjadi kesalahan saat menghapus data';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                  errorMsg = xhr.responseJSON.message;
                }
                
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