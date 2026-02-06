@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.sales')
@endsection

@section('title')
  Daftar Pesanan Produk
@endsection

@section('headmeta')
  <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <style>
    .orders-card {
      border: none;
      border-radius: 18px;
      box-shadow: 0 18px 45px rgba(16, 86, 82, 0.08);
    }
    .orders-card .card-header {
      border-bottom: none;
      padding: 1.25rem 1.5rem;
    }
    .upcoming-card {
      border-left: 4px solid;
      transition: transform 0.2s;
    }
    .upcoming-card:hover {
      transform: translateX(5px);
      cursor: pointer;
    }
    .filter-select {
      border-radius: 12px;
      min-width: 180px;
    }
    .badge-status {
      border-radius: 999px;
      font-weight: 600;
      padding: 0.35rem 0.75rem;
      font-size: 0.85rem;
    }
    #ordersTable th {
      white-space: nowrap;
    }
    #ordersTable td {
      vertical-align: middle;
    }
    .btn-outline-primary,
    .btn-outline-success,
    .btn-outline-warning,
    .btn-outline-danger {
      border-radius: 50%;
      width: 36px;
      height: 36px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .modal-detail-label {
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #6c757d;
    }
    .highlight-row {
      animation: highlightFade 2s ease-in-out;
    }
    @keyframes highlightFade {
      0% { background-color: #68ff81; }
      100% { background-color: transparent; }
    }
  </style>
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-3">
    <div>
      <h1 class="h3 mb-1 text-gray-800">Daftar Pesanan Produk</h1>
      <p class="mb-0 text-muted">Pantau seluruh permintaan lisensi yang masuk dan tindak lanjuti dengan cepat.</p>
    </div>
    <ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="/">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
      <li class="breadcrumb-item active" aria-current="page">Pesanan Produk</li>
    </ol>
  </div>

  {{-- Overdue Licenses Section --}}
  @if(count($overdueLicenses) > 0)
  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-danger"><i class="mdi mdi-alert-circle mr-2"></i>Lisensi Kadaluarsa</h6>
        </div>
        <div class="card-body">
          <div class="row">
            @foreach($overdueLicenses as $item)
            <div class="col-md-4 col-lg-3 mb-3">
              <div class="card upcoming-card h-100" style="border-left-color: #e74a3b !important; border-left-width: 4px;" data-order-number="{{ $item->order->order_number }}" onclick="scrollToOrder(this)">
                <div class="card-body py-2 px-3">
                  <small class="text-muted">Kadaluarsa: {{ $item->expiresAt->format('d M Y') }}</small>
                  <h6 class="mb-1 font-weight-bold text-dark">{{ Str::limit($item->license->product->name ?? 'Produk', 30) }}</h6>
                  <div class="d-flex align-items-center justify-content-between">
                    <span class="badge badge-danger">Overdue {{ $item->overdueDuration }}</span>
                    <small class="text-muted">{{ Str::limit($item->customer_name, 15) }}</small>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
  @endif
  
  {{-- Upcoming License Expirations Section --}}
  @if(count($upcomingLicenses) > 0)
  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-warning"><i class="mdi mdi-clock-outline mr-2"></i>Lisensi Akan Kadaluarsa</h6>
        </div>
        <div class="card-body">
          <div class="row">
            @foreach($upcomingLicenses as $order)
            @php
              $statusColor = match($order->status) {
                'pending' => '#f6c23e',
                'processing' => '#4e73df',
                'completed' => '#1cc88a',
                'cancelled' => '#e74a3b',
                default => '#6c757d'
              };
            @endphp
            <div class="col-md-4 col-lg-3 mb-3">
              <div class="card upcoming-card h-100" style="border-left-color: {{ $statusColor }} !important; border-left-width: 4px;" data-order-number="{{ $order->order_number }}" onclick="scrollToOrder(this)">
                <div class="card-body py-2 px-3">
                  <small class="text-muted">Kadaluarsa: {{ $order->expiresAt->format('d M Y') }}</small>
                  <h6 class="mb-1 font-weight-bold text-dark">{{ Str::limit($order->license->product->name ?? 'Produk', 30) }}</h6>
                  <div class="d-flex align-items-center justify-content-between">
                    <span class="badge badge-warning">{{ $order->expiresAt->diffForHumans() }}</span>
                    <small class="text-muted">{{ Str::limit($order->customer_name, 15) }}</small>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
  @endif

  <div class="card orders-card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
      <h6 class="mb-0 font-weight-bold text-primary">Data Pesanan Produk</h6>
      <select class="form-control form-control-sm filter-select" id="filterStatus">
        <option value="">Semua Status</option>
        <option value="pending">Tertunda</option>
        <option value="running">Berjalan</option>
        <option value="completed">Selesai</option>
        <option value="cancelled">Dibatalkan</option>
        <option value="overdue">Jatuh Tempo</option>
      </select>
    </div>

    <div class="card-body">
      @if (session('success'))
        <script>
          document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
              icon: 'success',
              title: 'Berhasil',
              text: {{ json_encode(session('success')) }},
              confirmButtonColor: '#16b69c'
            });
          });
        </script>
      @endif

      @if (session('error'))
        <script>
          document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
              icon: 'error',
              title: 'Gagal',
              text: {{ json_encode(session('error')) }},
              confirmButtonColor: '#df1529'
            });
          });
        </script>
      @endif

      <div class="table-responsive">
        <table class="table table-striped table-hover" id="ordersTable" style="width: 100%;">
          <thead class="thead-light">
            <tr>
              <th>#</th>
              <th>No. Pesanan</th>
              <th>Pelanggan</th>
              <th>Produk & Lisensi</th>
              <th>Total</th>
              <th>Status Lisensi</th>
              <th>Kadaluarsa</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($data as $item)
              <tr data-order='@json($item["payload"], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)'>
                <td>{{ $loop->iteration }}</td>
                <td class="align-middle">
                  <span class="d-block font-weight-bold text-dark">{{ $item['order']->order_number }}</span>
                  <small class="text-muted">{{ $item['payload']['created_at_label'] }}</small>
                </td>
                <td class="align-middle">
                  <span class="d-block font-weight-bold">{{ $item['order']->customer_name }}</span>
                  <small class="text-muted">{{ $item['order']->customer_email }}</small>
                </td>
                <td class="align-middle">
                  <span class="d-block font-weight-bold">{{ $item['product']?->name ?? '-' }}</span>
                  <small class="text-muted">{{ $item['license']?->licenseType?->name ?? '-' }} &middot; {{ $item['billingLabel'] }}</small>
                </td>
                <td class="align-middle">
                  @if ($item['order']->total_amount == 0)
                    <span class="badge badge-success">Free</span>
                  @else
                    <span class="d-block font-weight-bold text-dark">Rp {{ number_format($item['order']->total_amount, 0, ',', '.') }}</span>
                  @endif
                  @if($item['order']->discount_amount > 0)
                    <small class="text-success">Diskon -{{ number_format($item['license']?->discount ?? 0, 0, ',', '.') }}%</small>
                  @endif
                </td>
                <td class="align-middle">
                  <span class="badge badge-status bg-{{ $item['statusBadgeColor'] }} {{ $item['statusTextClass'] }}">{{ $item['order']->getStatusLabel() }}</span>
                </td>
                <td class="align-middle" data-order="{{ $item['expirationOrder'] }}">{{ $item['expirationLabel'] }}</td>
                <td class="align-middle">
                  <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-success" title="Chat pelanggan" onclick="messageCustomer(this)">
                      <i class="mdi mdi-whatsapp"></i>
                    </button>
                    <button type="button" class="btn btn-outline-primary" title="Detail pesanan" onclick="viewOrderDetail(this)">
                      <i class="fas fa-eye"></i>
                    </button>
                    <button type="button" class="btn btn-outline-warning" title="Ubah status" onclick="showStatusModal(this)">
                      <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger" title="Hapus pesanan" onclick="deleteOrder(this)">
                      <i class="fas fa-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center text-muted py-5">
                  <i class="fas fa-inbox fa-2x mb-3"></i>
                  <p class="mb-0">Belum ada pesanan yang tercatat.</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Order Detail Modal -->
  <div class="modal fade" id="orderDetailModal" tabindex="-1" role="dialog" aria-labelledby="orderDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="orderDetailModalLabel">Detail Pesanan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body" id="orderDetailContent"></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Status Update Modal -->
  <div class="modal fade" id="statusUpdateModal" tabindex="-1" role="dialog" aria-labelledby="statusUpdateModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="statusUpdateModalLabel">Ubah Status Pesanan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="statusUpdateForm" method="POST">
          @csrf
          @method('PUT')
          <div class="modal-body">
            <div class="form-group">
              <label for="orderNumber">No. Pesanan</label>
              <input type="text" class="form-control" id="orderNumber" disabled>
            </div>
            <div class="form-group">
              <label for="currentStatus">Status saat ini</label>
              <input type="text" class="form-control" id="currentStatus" disabled>
            </div>
            <div class="form-group">
              <label for="newStatus">Status baru</label>
              <select class="form-control" id="newStatus" name="status" required></select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <form id="deleteOrderForm" method="POST" class="d-none">
    @csrf
    @method('DELETE')
  </form>
@endsection

@section('footjs')
  <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
  <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
  <script>
    function parseOrder(button) {
      const row = button.closest('tr');
      if (!row) {
        return null;
      }
      try {
        return JSON.parse(row.getAttribute('data-order') || '{}');
      } catch (error) {
        return null;
      }
    }

    function formatCurrency(value) {
      return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
      }).format(Number(value || 0)).replace('IDR', 'Rp');
    }

    function buildDetailRow(label, value) {
      return `
        <div class="col-md-6 mb-3">
          <div class="modal-detail-label">${label}</div>
          <div class="font-weight-bold">${value || '-'}</div>
        </div>
      `;
    }

    document.addEventListener('DOMContentLoaded', function () {
      $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        if (settings.nTable.id !== 'ordersTable') {
          return true;
        }
        const statusFilter = document.getElementById('filterStatus').value;
        if (!statusFilter) {
          return true;
        }
        const table = window.ordersTable;
        if (!table) {
          return true;
        }
        const row = table.row(dataIndex).node();
        if (!row) {
          return true;
        }
        try {
          const orderData = JSON.parse(row.getAttribute('data-order') || '{}');
          return orderData.status?.value === statusFilter;
        } catch (error) {
          return true;
        }
      });

      window.ordersTable = $('#ordersTable').DataTable({
        language: {
          "sProcessing": "Sedang memproses...",
          "sLengthMenu": "Tampilkan _MENU_ entri",
          "sZeroRecords": "Tidak ditemukan data yang sesuai",
          "sInfo": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
          "sInfoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
          "sInfoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
          "sInfoPostFix": "",
          "sSearch": "Cari:",
          "sUrl": "",
          "oPaginate": {
            "sFirst": "Pertama",
            "sPrevious": "Sebelumnya",
            "sNext": "Selanjutnya",
            "sLast": "Terakhir"
          }
        },
        order: [[1, 'desc']],
        pageLength: 10,
        columnDefs: [
          { targets: 0, orderable: false },
          { targets: 7, orderable: false, searchable: false }
        ]
      });

      $('#filterStatus').on('change', function () {
        if (window.ordersTable) {
          window.ordersTable.draw();
        }
      });

      document.getElementById('statusUpdateForm').addEventListener('submit', function () {
        const submitButton = this.querySelector('button[type="submit"]');
        if (submitButton) {
          submitButton.disabled = true;
        }
      });
    });

    function viewOrderDetail(button) {
      const order = parseOrder(button);
      if (!order) {
        return;
      }

      const badgeTextClass = order.status.badge === 'warning' ? 'text-dark' : 'text-white';
      var discount = order.amounts.discount;
      const financialRows = `
        <div class="d-flex justify-content-between mb-2">
          <span>Subtotal</span>
          <strong>${formatCurrency(order.amounts.subtotal)}</strong>
        </div>
        ${order.amounts.discount > 0 ? `<div class="d-flex justify-content-between mb-2"><span>Diskon</span><strong class="text-success">- ${formatCurrency(discount)}</strong></div>` : ''}
        ${order.amounts.tax > 0 ? `<div class="d-flex justify-content-between mb-2"><span>Pajak</span><strong>${formatCurrency(order.amounts.tax)}</strong></div>` : ''}
        <div class="d-flex justify-content-between border-top pt-2 mt-2">
          <span class="font-weight-bold">Total</span>
          <strong class="h5 text-primary mb-0">${formatCurrency(order.amounts.total)}</strong>
        </div>
      `;

      const licenseInfo = [];
      if (order.license?.seat_limit) {
        licenseInfo.push(`<li>Seat limit: ${order.license.seat_limit}</li>`);
      }
      if (order.license?.usage_limit) {
        licenseInfo.push(`<li>Usage limit: ${order.license.usage_limit}</li>`);
      }

      const detailHtml = `
        <div class="row">
          ${buildDetailRow('Nomor pesanan', `<code>${order.order_number}</code>`)}
          ${buildDetailRow('Status', `<span class="badge badge-status bg-${order.status.badge} ${badgeTextClass}">${order.status.label}</span>`)}
          ${buildDetailRow('Tanggal dibuat', order.created_at_label)}
          ${buildDetailRow('Kadaluarsa', order.expiration_label || '-')} 
        </div>
        <hr>
        <div class="row">
          ${buildDetailRow('Pelanggan', `<strong>${order.customer.name}</strong><br><span class=\"text-muted\">${order.customer.email || '-'}</span>`)}
          ${buildDetailRow('Kontak', `${order.customer.phone || '-'}${order.customer.company ? '<br>' + order.customer.company : ''}`)}
        </div>
        <hr>
        <div class="mb-3">
          <div class="modal-detail-label">Produk dan lisensi</div>
          <p class="mb-1 font-weight-bold">${order.license?.product_name || '-'}</p>
          <p class="mb-0 text-muted">
            ${order.license?.name || '-'} &middot; ${order.license?.billing || '-'}
            ${order.license?.category ? `&middot; ${order.license.category}` : ''}
          </p>
          ${licenseInfo.length ? `<ul class="mt-2 mb-0 small text-muted pl-3">${licenseInfo.join('')}</ul>` : ''}
        </div>
        <div class="p-3 bg-light rounded">
          ${financialRows}
        </div>
        ${order.notes ? `<hr><div><div class="modal-detail-label">Catatan pelanggan</div><p class="mb-0">${order.notes}</p></div>` : ''}
      `;

      $('#orderDetailContent').html(detailHtml);
      $('#orderDetailModal').modal('show');
    }

    function showStatusModal(button) {
      const order = parseOrder(button);
      if (!order) {
        return;
      }

      const form = document.getElementById('statusUpdateForm');
      form.setAttribute('action', order.update_url);
      document.getElementById('orderNumber').value = order.order_number;
      document.getElementById('currentStatus').value = order.status.label;
      
      // Check if license is lifetime, trial, or freemium
      const licenseTypeName = (order.license?.name || '').toLowerCase();
      const isLifetimeOrFreemium = 
        licenseTypeName.includes('lifetime') || 
        licenseTypeName.includes('trial') || 
        licenseTypeName.includes('freemium');
      
      // Update select options based on license type
      const selectElement = document.getElementById('newStatus');
      if (isLifetimeOrFreemium) {
        selectElement.innerHTML = `
          <option value="pending">Tertunda</option>
          <option value="completed">Selesai</option>
          <option value="cancelled">Dibatalkan</option>
        `;
      } else {
        selectElement.innerHTML = `
          <option value="pending">Tertunda</option>
          <option value="running">Berjalan</option>
          <option value="completed">Selesai</option>
          <option value="cancelled">Dibatalkan</option>
        `;
      }
      
      document.getElementById('newStatus').value = order.status.value;
      $('#statusUpdateModal').modal('show');
    }

    function messageCustomer(button) {
      const order = parseOrder(button);
      if (!order || !order.whatsapp) {
        Swal.fire({
          icon: 'info',
          title: 'Nomor tidak tersedia',
          text: 'Pesanan ini belum memiliki nomor telepon.',
          confirmButtonColor: '#16b69c'
        });
        return;
      }

      const phone = order.whatsapp.replace(/[^0-9]/g, '');
      if (!phone) {
        Swal.fire({
          icon: 'info',
          title: 'Nomor tidak valid',
          text: 'Nomor telepon pelanggan tidak dapat digunakan.',
          confirmButtonColor: '#16b69c'
        });
        return;
      }

      const message = `Halo ${order.customer.name}, kami dari Digiyok. Kami ingin mengonfirmasi pesanan ${order.product_name} dengan lisensi ${order.license.name} seharga ${formatCurrency(order.amounts.total)}.`;
      window.open(`https://wa.me/${phone}?text=${encodeURIComponent(message)}`, '_blank');
    }

    function deleteOrder(button) {
      const order = parseOrder(button);
      if (!order) {
        return;
      }

      Swal.fire({
        title: 'Hapus pesanan?',
        text: `Pesanan ${order.order_number} akan dihapus permanen.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#df1529',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          const form = document.getElementById('deleteOrderForm');
          form.setAttribute('action', order.delete_url);
          form.submit();
        }
      });
    }

    function scrollToOrder(card) {
      const orderNumber = card.getAttribute('data-order-number');
      if (!orderNumber || !window.ordersTable) {
        return;
      }

      // Clear any existing filters
      $('#filterStatus').val('');
      
      // Search for the order number to bring it into view
      window.ordersTable.search(orderNumber).draw();

      // Wait for DataTable to redraw and find the row
      setTimeout(() => {
        const table = document.getElementById('ordersTable');
        if (!table) return;
        
        const rows = table.querySelectorAll('tbody tr');
        
        for (let row of rows) {
          try {
            const orderData = JSON.parse(row.getAttribute('data-order') || '{}');
            if (orderData.order_number === orderNumber) {
              // Scroll to the row
              row.scrollIntoView({ behavior: 'smooth', block: 'center' });
              
              // Add highlight animation
              row.classList.add('highlight-row');
              setTimeout(() => {
                row.classList.remove('highlight-row');
                // Clear search after highlighting to show all orders again
                // window.ordersTable.search('').draw();
              }, 2000);
              
              break;
            }
          } catch (e) {
            continue;
          }
        }
      }, 300);
    }
  </script>
@endsection

