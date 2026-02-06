@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.crm')
@endsection

@section('title')
  {{ $active }}
@endsection

@section('headmeta')
  <meta name="csrf-token" content="{{ Session::token() }}" />
  <style>
    .progress-lg {
      height: 25px;
      border-radius: 5px;
    }
    .hampers-card {
      transition: all 0.3s ease;
    }
    .hampers-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    .status-badge {
      font-size: 0.85rem;
      padding: 0.4rem 0.8rem;
    }
    .bulk-checkbox {
      width: 18px;
      height: 18px;
    }
    .status-dropdown .dropdown-menu {
      min-width: 180px;
    }
    .status-dropdown .dropdown-item {
      padding: 0.5rem 1rem;
    }
    .status-dropdown .dropdown-item.active {
      background-color: #f8f9fc;
      color: #5a5c69;
    }
    .status-dropdown .dropdown-item:hover:not(.disabled) {
      background-color: #eaecf4;
    }
    .status-dropdown .dropdown-item.disabled {
      cursor: not-allowed;
      opacity: 0.7;
    }
  </style>
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">{{ $active }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('crm.index') }}">CRM</a></li>
      <li class="breadcrumb-item active" aria-current="page">Hampers</li>
    </ol>
  </div>

  <!-- Year Selector & Actions -->
  <div class="card shadow mb-4">
    <div class="card-body">
      <div class="row align-items-center">
        <div class="col-md-4">
          <label class="font-weight-bold mb-1">Tahun Lebaran:</label>
          <select id="yearSelector" class="form-control form-control-lg">
            @foreach($availableYears as $year)
            <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>
              {{ $year }}
            </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-8 text-right mt-3 mt-md-0">
          @if($clientsWithoutHampers > 0)
          <button type="button" class="btn btn-success" id="btnInitialize"
                  data-count="{{ $clientsWithoutHampers }}" 
                  data-year="{{ $selectedYear }}">
            <i class="mdi mdi-plus-circle mr-1"></i> Tambah {{ $clientsWithoutHampers }} Client Baru
          </button>
          @endif
          <a href="{{ route('crm.hampers.export', ['year' => $selectedYear]) }}" class="btn btn-info">
            <i class="mdi mdi-file-export mr-1"></i> Export CSV
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Stats Cards -->
  <div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-primary shadow h-100 py-2 hampers-card">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Client</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800" id="stat-total">{{ $stats['total'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-gift mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-warning shadow h-100 py-2 hampers-card">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Belum Dikirim</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800" id="stat-pending">{{ $stats['pending'] + $stats['preparing'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-clock-outline mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-info shadow h-100 py-2 hampers-card">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Sudah Dikirim</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800" id="stat-sent">{{ $stats['sent'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-truck-delivery mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-success shadow h-100 py-2 hampers-card">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Sudah Diterima</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800" id="stat-received">{{ $stats['received'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-check-circle mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Progress Bar -->
  <div class="card shadow mb-4">
    <div class="card-body">
      <div class="d-flex justify-content-between mb-2">
        <span class="font-weight-bold">Progress Pengiriman {{ $selectedYear }}</span>
        <span class="font-weight-bold text-primary" id="progress-percentage">{{ $stats['progress_percentage'] }}%</span>
      </div>
      <div class="progress progress-lg">
        <div class="progress-bar bg-success" role="progressbar" id="progress-received"
             style="width: {{ $stats['total'] > 0 ? ($stats['received'] / $stats['total'] * 100) : 0 }}%"
             title="Diterima: {{ $stats['received'] }}">
        </div>
        <div class="progress-bar bg-info" role="progressbar" id="progress-sent"
             style="width: {{ $stats['total'] > 0 ? ($stats['sent'] / $stats['total'] * 100) : 0 }}%"
             title="Dikirim: {{ $stats['sent'] }}">
        </div>
        <div class="progress-bar bg-warning" role="progressbar" id="progress-preparing"
             style="width: {{ $stats['total'] > 0 ? ($stats['preparing'] / $stats['total'] * 100) : 0 }}%"
             title="Dipersiapkan: {{ $stats['preparing'] }}">
        </div>
      </div>
      <div class="mt-2 small">
        <span class="badge badge-success mr-2">Diterima</span>
        <span class="badge badge-info mr-2">Dikirim</span>
        <span class="badge badge-warning mr-2">Dipersiapkan</span>
        <span class="badge badge-secondary">Pending</span>
        @if($stats['returned'] > 0)
        <span class="badge badge-danger ml-2">Dikembalikan: {{ $stats['returned'] }}</span>
        @endif
      </div>
    </div>
  </div>

  <!-- Hampers List -->
  <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
      <h6 class="m-0 font-weight-bold text-primary">Daftar Hampers {{ $selectedYear }}</h6>
      <div id="bulkActions" style="display: none;">
        <select id="bulkStatus" class="form-control form-control-sm d-inline-block" style="width: auto;">
          <option value="">-- Ubah Status --</option>
          <option value="pending">Belum Dikirim</option>
          <option value="preparing">Sedang Dipersiapkan</option>
          <option value="sent">Sudah Dikirim</option>
          <option value="received">Sudah Diterima</option>
        </select>
        <button type="button" id="btnBulkUpdate" class="btn btn-primary btn-sm ml-2">
          <i class="mdi mdi-check"></i> Terapkan
        </button>
        <span id="selectedCount" class="ml-2 text-muted">0 dipilih</span>
      </div>
    </div>
    <div class="card-body">
      <!-- Filter -->
      <form method="GET" action="{{ route('crm.hampers.index') }}" class="mb-4">
        <input type="hidden" name="year" value="{{ $selectedYear }}">
        <div class="row">
          <div class="col-md-4 mb-2">
            <input type="text" name="search" class="form-control" placeholder="Cari nama client atau perusahaan..." value="{{ request('search') }}">
          </div>
          <div class="col-md-3 mb-2">
            <select name="status" class="form-control">
              <option value="">Semua Status</option>
              @foreach(\App\Models\CRM\Hampers::STATUSES as $key => $label)
              <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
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
                <input type="checkbox" id="checkAll" class="bulk-checkbox">
              </th>
              <th width="5%">#</th>
              <th>Client</th>
              <th>Alamat Pengiriman</th>
              <th width="18%">Status</th>
              <th>Resi</th>
              <th width="10%">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($hampersList as $index => $hampers)
            <tr data-id="{{ $hampers->id }}">
              <td>
                <input type="checkbox" class="bulk-checkbox item-checkbox" value="{{ $hampers->id }}">
              </td>
              <td>{{ $hampersList->firstItem() + $index }}</td>
              <td>
                <a href="{{ route('crm.clients.show', $hampers->client_id) }}" class="font-weight-bold text-primary">
                  {{ $hampers->client->name }}
                </a>
                @if($hampers->client->company)
                <br><small class="text-muted">{{ $hampers->client->company }}</small>
                @endif
                <br>
                <a href="{{ $hampers->client->whatsapp_url }}" target="_blank" class="text-success small">
                  <i class="mdi mdi-whatsapp"></i> {{ $hampers->client->whatsapp_number }}
                </a>
              </td>
              <td>
                <small>{{ $hampers->delivery_address ?? $hampers->client->address ?? '-' }}</small>
              </td>
              <td>
                @can('crm.hampers.edit')
                <div class="dropdown status-dropdown">
                  @php
                    $badgeClass = match($hampers->status) {
                      'pending' => 'btn-secondary',
                      'preparing' => 'btn-warning',
                      'sent' => 'btn-info',
                      'received' => 'btn-success',
                      'returned' => 'btn-danger',
                      default => 'btn-secondary'
                    };
                    $statusIcon = match($hampers->status) {
                      'pending' => 'mdi-clock-outline',
                      'preparing' => 'mdi-package-variant',
                      'sent' => 'mdi-truck-delivery',
                      'received' => 'mdi-check-circle',
                      'returned' => 'mdi-keyboard-return',
                      default => 'mdi-help-circle'
                    };
                  @endphp
                  <button class="btn btn-sm {{ $badgeClass }} dropdown-toggle status-btn" type="button" 
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                          data-hampers-id="{{ $hampers->id }}"
                          data-current-status="{{ $hampers->status }}"
                          data-client-name="{{ $hampers->client->name }}">
                    <i class="mdi {{ $statusIcon }}"></i> {{ \App\Models\CRM\Hampers::STATUSES[$hampers->status] }}
                  </button>
                  <div class="dropdown-menu dropdown-menu-right shadow">
                    <h6 class="dropdown-header">
                      <i class="mdi mdi-swap-horizontal"></i> Ubah Status
                    </h6>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item status-option {{ $hampers->status == 'pending' ? 'active disabled' : '' }}" 
                       href="#" data-status="pending">
                      <i class="mdi mdi-clock-outline text-secondary"></i> Belum Dikirim
                      @if($hampers->status == 'pending')
                      <i class="mdi mdi-check float-right text-success"></i>
                      @endif
                    </a>
                    <a class="dropdown-item status-option {{ $hampers->status == 'preparing' ? 'active disabled' : '' }}" 
                       href="#" data-status="preparing">
                      <i class="mdi mdi-package-variant text-warning"></i> Sedang Dipersiapkan
                      @if($hampers->status == 'preparing')
                      <i class="mdi mdi-check float-right text-success"></i>
                      @endif
                    </a>
                    <a class="dropdown-item status-option {{ $hampers->status == 'sent' ? 'active disabled' : '' }}" 
                       href="#" data-status="sent">
                      <i class="mdi mdi-truck-delivery text-info"></i> Sudah Dikirim
                      @if($hampers->status == 'sent')
                      <i class="mdi mdi-check float-right text-success"></i>
                      @endif
                    </a>
                    <a class="dropdown-item status-option {{ $hampers->status == 'received' ? 'active disabled' : '' }}" 
                       href="#" data-status="received">
                      <i class="mdi mdi-check-circle text-success"></i> Sudah Diterima
                      @if($hampers->status == 'received')
                      <i class="mdi mdi-check float-right text-success"></i>
                      @endif
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item status-option {{ $hampers->status == 'returned' ? 'active disabled' : '' }}" 
                       href="#" data-status="returned">
                      <i class="mdi mdi-keyboard-return text-danger"></i> Dikembalikan
                      @if($hampers->status == 'returned')
                      <i class="mdi mdi-check float-right text-success"></i>
                      @endif
                    </a>
                  </div>
                </div>
                @else
                @php
                  $badgeClass = match($hampers->status) {
                    'pending' => 'badge-secondary',
                    'preparing' => 'badge-warning',
                    'sent' => 'badge-info',
                    'received' => 'badge-success',
                    'returned' => 'badge-danger',
                    default => 'badge-secondary'
                  };
                @endphp
                <span class="badge {{ $badgeClass }}">{{ \App\Models\CRM\Hampers::STATUSES[$hampers->status] }}</span>
                @endcan
                <div class="status-dates mt-1">
                  @if($hampers->sent_at)
                  <small class="text-muted d-block">
                    <i class="mdi mdi-truck-delivery"></i> {{ $hampers->sent_at->format('d M Y') }}
                  </small>
                  @endif
                  @if($hampers->received_at)
                  <small class="text-success d-block">
                    <i class="mdi mdi-check-circle"></i> {{ $hampers->received_at->format('d M Y') }}
                  </small>
                  @endif
                </div>
              </td>
              <td>
                @if($hampers->tracking_number)
                <code>{{ $hampers->tracking_number }}</code>
                @if($hampers->courier)
                <br><small class="text-muted">{{ $hampers->courier }}</small>
                @endif
                @else
                <span class="text-muted">-</span>
                @endif
              </td>
              <td>
                @can('crm.hampers.edit')
                <a href="{{ route('crm.hampers.edit', $hampers->id) }}" class="btn btn-sm btn-warning" title="Edit">
                  <i class="mdi mdi-pencil"></i>
                </a>
                @endcan
                @can('crm.hampers.delete')
                <button type="button" class="btn btn-sm btn-danger btn-delete" 
                        data-id="{{ $hampers->id }}"
                        data-name="{{ $hampers->client->name }}"
                        data-url="{{ route('crm.hampers.destroy', $hampers->id) }}"
                        title="Hapus">
                  <i class="mdi mdi-delete"></i>
                </button>
                @endcan
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="text-center text-muted py-4">
                <i class="mdi mdi-gift-outline mdi-48px d-block mb-2"></i>
                Belum ada data hampers untuk tahun {{ $selectedYear }}
                <br>
                <small>Klik tombol "Tambah Client Baru" untuk menginisialisasi</small>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="d-flex justify-content-end">
        {{ $hampersList->links() }}
      </div>
    </div>
  </div>

  <!-- Hidden Form for Initialize -->
  <form id="formInitialize" action="{{ route('crm.hampers.initialize') }}" method="POST" style="display: none;">
    @csrf
    <input type="hidden" name="year" value="{{ $selectedYear }}">
  </form>
@endsection

@section('footjs')
  @include('template.footjs.global.tooltip')
  
  <script>
    $(document).ready(function() {
      // Status configuration
      var statusConfig = {
        'pending': { label: 'Belum Dikirim', btnClass: 'btn-secondary', icon: 'mdi-clock-outline', badgeClass: 'secondary' },
        'preparing': { label: 'Sedang Dipersiapkan', btnClass: 'btn-warning', icon: 'mdi-package-variant', badgeClass: 'warning' },
        'sent': { label: 'Sudah Dikirim', btnClass: 'btn-info', icon: 'mdi-truck-delivery', badgeClass: 'info' },
        'received': { label: 'Sudah Diterima', btnClass: 'btn-success', icon: 'mdi-check-circle', badgeClass: 'success' },
        'returned': { label: 'Dikembalikan', btnClass: 'btn-danger', icon: 'mdi-keyboard-return', badgeClass: 'danger' }
      };

      // Year selector change
      $('#yearSelector').on('change', function() {
        window.location.href = '{{ route("crm.hampers.index") }}?year=' + $(this).val();
      });

      // Initialize button with confirmation
      $('#btnInitialize').on('click', function() {
        var count = $(this).data('count');
        var year = $(this).data('year');

        Swal.fire({
          title: 'Tambah Client ke Daftar Hampers?',
          html: 'Akan menambahkan <strong>' + count + ' client</strong> ke daftar hampers tahun <strong>' + year + '</strong>',
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#1cc88a',
          cancelButtonColor: '#858796',
          confirmButtonText: '<i class="mdi mdi-plus-circle"></i> Ya, Tambahkan!',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            // Show loading
            Swal.fire({
              title: 'Memproses...',
              text: 'Menambahkan client ke daftar hampers',
              allowOutsideClick: false,
              allowEscapeKey: false,
              didOpen: () => {
                Swal.showLoading();
              }
            });
            
            $('#formInitialize').submit();
          }
        });
      });

      // Handle status change via dropdown
      $(document).on('click', '.status-option', function(e) {
        e.preventDefault();
        
        var $this = $(this);
        
        // Skip if already active/disabled
        if ($this.hasClass('disabled')) {
          return;
        }
        
        var $dropdown = $this.closest('.status-dropdown');
        var $btn = $dropdown.find('.status-btn');
        var hampersId = $btn.data('hampers-id');
        var currentStatus = $btn.data('current-status');
        var newStatus = $this.data('status');
        var clientName = $btn.data('client-name');

        // Confirmation for returned status
        if (newStatus === 'returned') {
          Swal.fire({
            title: 'Tandai Dikembalikan?',
            html: 'Yakin ingin mengubah status hampers untuk <strong>"' + clientName + '"</strong> menjadi <span class="text-danger">Dikembalikan</span>?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Ya, Tandai!',
            cancelButtonText: 'Batal'
          }).then((result) => {
            if (result.isConfirmed) {
              updateStatus(hampersId, newStatus, $btn, $dropdown, clientName);
            }
          });
        } else {
          updateStatus(hampersId, newStatus, $btn, $dropdown, clientName);
        }
      });

      // Function to update status via AJAX
      function updateStatus(hampersId, newStatus, $btn, $dropdown, clientName) {
        // Show loading on button
        var originalHtml = $btn.html();
        $btn.html('<i class="mdi mdi-loading mdi-spin"></i>').prop('disabled', true);

        $.ajax({
          url: '{{ route("crm.hampers.quick-update") }}',
          method: 'POST',
          data: {
            _token: '{{ csrf_token() }}',
            id: hampersId,
            status: newStatus
          },
          success: function(response) {
            if (response.success) {
              // Update button appearance
              var config = statusConfig[newStatus];
              $btn.removeClass('btn-secondary btn-warning btn-info btn-success btn-danger')
                  .addClass(config.btnClass)
                  .html('<i class="mdi ' + config.icon + '"></i> ' + config.label)
                  .data('current-status', newStatus)
                  .prop('disabled', false);

              // Update dropdown menu items
              $dropdown.find('.status-option').each(function() {
                var $item = $(this);
                var itemStatus = $item.data('status');
                
                // Remove all active states and check marks
                $item.removeClass('active disabled');
                $item.find('.mdi-check').remove();
                
                // Add active state and check mark to new status
                if (itemStatus === newStatus) {
                  $item.addClass('active disabled');
                  $item.append(' <i class="mdi mdi-check float-right text-success"></i>');
                }
              });

              // Update dates display
              var $row = $btn.closest('tr');
              var $statusDates = $row.find('.status-dates');
              
              // Clear and rebuild dates
              $statusDates.empty();
              
              if (response.hampers.sent_at) {
                $statusDates.append('<small class="text-muted d-block"><i class="mdi mdi-truck-delivery"></i> ' + response.hampers.sent_at + '</small>');
              }
              
              if (response.hampers.received_at) {
                $statusDates.append('<small class="text-success d-block"><i class="mdi mdi-check-circle"></i> ' + response.hampers.received_at + '</small>');
              }

              // Update stats
              if (response.stats) {
                updateStats(response.stats);
              }

              // Show success toast
              Swal.fire({
                icon: 'success',
                title: 'Status Diperbarui!',
                html: 'Hampers untuk <strong>"' + clientName + '"</strong> diubah menjadi <span class="badge badge-' + config.badgeClass + '">' + config.label + '</span>',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
              });
            } else {
              // Restore original button
              $btn.html(originalHtml).prop('disabled', false);
              
              Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: response.message || 'Terjadi kesalahan saat mengubah status',
              });
            }
          },
          error: function(xhr) {
            // Restore original button
            $btn.html(originalHtml).prop('disabled', false);
            
            var errorMsg = 'Terjadi kesalahan saat mengubah status';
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

      // Function to update stats display
      function updateStats(stats) {
        if (stats) {
          $('#stat-total').text(stats.total || 0);
          $('#stat-pending').text((stats.pending || 0) + (stats.preparing || 0));
          $('#stat-sent').text(stats.sent || 0);
          $('#stat-received').text(stats.received || 0);
          $('#progress-percentage').text((stats.progress_percentage || 0) + '%');
          
          // Update progress bars
          var total = stats.total || 1;
          $('#progress-received').css('width', ((stats.received || 0) / total * 100) + '%');
          $('#progress-sent').css('width', ((stats.sent || 0) / total * 100) + '%');
          $('#progress-preparing').css('width', ((stats.preparing || 0) / total * 100) + '%');
        }
      }

      // Check all
      $('#checkAll').on('change', function() {
        $('.item-checkbox').prop('checked', $(this).is(':checked'));
        updateBulkActions();
      });

      // Individual checkbox
      $('.item-checkbox').on('change', function() {
        updateBulkActions();
      });

      function updateBulkActions() {
        var checked = $('.item-checkbox:checked').length;
        if (checked > 0) {
          $('#bulkActions').show();
          $('#selectedCount').text(checked + ' dipilih');
        } else {
          $('#bulkActions').hide();
        }
      }

      // Bulk update with confirmation
      $('#btnBulkUpdate').on('click', function() {
        var ids = $('.item-checkbox:checked').map(function() {
          return $(this).val();
        }).get();
        
        var status = $('#bulkStatus').val();
        
        if (!status) {
          Swal.fire({
            icon: 'warning',
            title: 'Pilih Status',
            text: 'Silakan pilih status terlebih dahulu'
          });
          return;
        }

        var config = statusConfig[status];

        Swal.fire({
          title: 'Ubah Status?',
          html: 'Ubah status <strong>' + ids.length + ' hampers</strong> menjadi <span class="badge badge-' + config.badgeClass + '">' + config.label + '</span>?',
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#4e73df',
          cancelButtonColor: '#858796',
          confirmButtonText: '<i class="mdi mdi-check"></i> Ya, Ubah!',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            // Show loading
            Swal.fire({
              title: 'Memproses...',
              text: 'Mengubah status hampers',
              allowOutsideClick: false,
              allowEscapeKey: false,
              didOpen: () => {
                Swal.showLoading();
              }
            });

            $.ajax({
              url: '{{ route("crm.hampers.bulk-update") }}',
              method: 'POST',
              data: {
                _token: '{{ csrf_token() }}',
                ids: ids,
                status: status
              },
              success: function(response) {
                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil!',
                  text: response.message,
                  timer: 2000,
                  showConfirmButton: false
                }).then(function() {
                  location.reload();
                });
              },
              error: function(xhr) {
                var errorMsg = 'Terjadi kesalahan saat memperbarui data';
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

      // Delete with confirmation modal
      $(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();
        
        var btn = $(this);
        var id = btn.data('id');
        var name = btn.data('name');
        var url = btn.data('url');
        var row = btn.closest('tr');

        Swal.fire({
          title: 'Hapus Hampers?',
          html: 'Yakin ingin menghapus data hampers untuk <strong>"' + name + '"</strong>?',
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
                  
                  // Check if table is empty
                  if ($('tbody tr').length === 0) {
                    $('tbody').html('<tr><td colspan="7" class="text-center text-muted py-4"><i class="mdi mdi-gift-outline mdi-48px d-block mb-2"></i>Belum ada data hampers untuk tahun {{ $selectedYear }}<br><small>Klik tombol "Tambah Client Baru" untuk menginisialisasi</small></td></tr>');
                  }
                });

                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil!',
                  text: response.message || 'Hampers berhasil dihapus',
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