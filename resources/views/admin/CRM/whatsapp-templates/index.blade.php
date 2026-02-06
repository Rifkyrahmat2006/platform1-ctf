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
      <li class="breadcrumb-item active" aria-current="page">WhatsApp Templates</li>
    </ol>
  </div>

  <!-- Info Card -->
  <div class="card bg-gradient-success text-white shadow mb-4">
    <div class="card-body">
      <div class="row align-items-center">
        <div class="col-auto">
          <i class="mdi mdi-whatsapp mdi-48px"></i>
        </div>
        <div class="col">
          <h5 class="mb-1">Template WhatsApp</h5>
          <p class="mb-0 small">Buat template pesan WhatsApp yang dapat digunakan untuk menghubungi client dengan cepat. Gunakan placeholder seperti <code class="text-white">{client_name}</code>, <code class="text-white">{client_company}</code>, <code class="text-white">{project_name}</code> untuk personalisasi.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Card -->
  <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
      <h6 class="m-0 font-weight-bold text-primary">Daftar Template</h6>
      @can('crm.whatsapp-templates.create')
      <a href="{{ route('crm.whatsapp-templates.create') }}" class="btn btn-primary btn-sm">
        <i class="mdi mdi-plus"></i> Tambah Template
      </a>
      @endcan
    </div>
    <div class="card-body">
      <!-- Filter & Search -->
      <form method="GET" action="{{ route('crm.whatsapp-templates.index') }}" class="mb-4">
        <div class="row">
          <div class="col-md-4 mb-2">
            <input type="text" name="search" class="form-control" placeholder="Cari nama template..." value="{{ request('search') }}">
          </div>
          <div class="col-md-3 mb-2">
            <select name="category" class="form-control">
              <option value="">Semua Kategori</option>
              @foreach($categories as $key => $label)
              <option value="{{ $key }}" {{ request('category') == $key ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3 mb-2">
            <select name="is_active" class="form-control">
              <option value="">Semua Status</option>
              <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Aktif</option>
              <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Nonaktif</option>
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
              <th width="5%">#</th>
              <th width="20%">Nama</th>
              <th width="12%">Kategori</th>
              <th>Pesan</th>
              <th width="10%">Status</th>
              <th width="15%">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($templates as $index => $template)
            <tr>
              <td>{{ $templates->firstItem() + $index }}</td>
              <td>
                <strong class="text-primary">{{ $template->name }}</strong>
                @if($template->description)
                <br><small class="text-muted">{{ Str::limit($template->description, 50) }}</small>
                @endif
              </td>
              <td>
                @if($template->category)
                @php
                  $categoryClass = match($template->category) {
                    'greeting' => 'badge-info',
                    'follow_up' => 'badge-warning',
                    'project_update' => 'badge-primary',
                    'payment' => 'badge-success',
                    'promotion' => 'badge-danger',
                    default => 'badge-secondary'
                  };
                @endphp
                <span class="badge {{ $categoryClass }}">{{ $template->category_label }}</span>
                @else
                <span class="text-muted">-</span>
                @endif
              </td>
              <td>
                <small>{{ Str::limit($template->message, 100) }}</small>
              </td>
              <td>
                @if($template->is_active)
                <span class="badge badge-success">Aktif</span>
                @else
                <span class="badge badge-secondary">Nonaktif</span>
                @endif
              </td>
              <td>
                <button type="button" class="btn btn-sm btn-info btn-preview" data-id="{{ $template->id }}" data-name="{{ $template->name }}" data-message="{{ $template->message }}" title="Preview">
                  <i class="mdi mdi-eye"></i>
                </button>
                @can('crm.whatsapp-templates.edit')
                <a href="{{ route('crm.whatsapp-templates.edit', $template->id) }}" class="btn btn-sm btn-warning" title="Edit">
                  <i class="mdi mdi-pencil"></i>
                </a>
                @endcan
                @can('crm.whatsapp-templates.delete')
                <button type="button" class="btn btn-sm btn-danger btn-delete" 
                        data-id="{{ $template->id }}"
                        data-name="{{ $template->name }}"
                        data-url="{{ route('crm.whatsapp-templates.destroy', $template->id) }}"
                        title="Hapus">
                  <i class="mdi mdi-delete"></i>
                </button>
                @endcan
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="text-center text-muted">Belum ada template WhatsApp</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="d-flex justify-content-end">
        {{ $templates->links() }}
      </div>
    </div>
  </div>

  <!-- Placeholder Reference Card -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">
        <i class="mdi mdi-information"></i> Panduan Placeholder
      </h6>
    </div>
    <div class="card-body">
      <p class="mb-3">Gunakan placeholder berikut dalam template pesan Anda:</p>
      <div class="row">
        <div class="col-md-4">
          <h6 class="font-weight-bold"><i class="mdi mdi-domain text-primary"></i> Data Client</h6>
          <table class="table table-sm table-bordered">
            <tr>
              <td><code>{client_name}</code></td>
              <td>Nama client</td>
            </tr>
            <tr>
              <td><code>{client_company}</code></td>
              <td>Nama perusahaan</td>
            </tr>
            <tr>
              <td><code>{client_email}</code></td>
              <td>Email client</td>
            </tr>
          </table>
        </div>
        <div class="col-md-4">
          <h6 class="font-weight-bold"><i class="mdi mdi-account-tie text-info"></i> Data PIC</h6>
          <table class="table table-sm table-bordered">
            <tr>
              <td><code>{pic_name}</code></td>
              <td>Nama PIC</td>
            </tr>
            <tr>
              <td><code>{pic_position}</code></td>
              <td>Jabatan PIC</td>
            </tr>
          </table>
        </div>
        <div class="col-md-4">
          <h6 class="font-weight-bold"><i class="mdi mdi-briefcase text-warning"></i> Data Project</h6>
          <table class="table table-sm table-bordered">
            <tr>
              <td><code>{project_name}</code></td>
              <td>Nama project</td>
            </tr>
            <tr>
              <td><code>{project_status}</code></td>
              <td>Status project</td>
            </tr>
            <tr>
              <td><code>{project_budget}</code></td>
              <td>Budget project</td>
            </tr>
            <tr>
              <td><code>{project_start_date}</code></td>
              <td>Tanggal mulai</td>
            </tr>
            <tr>
              <td><code>{project_end_date}</code></td>
              <td>Tanggal selesai</td>
            </tr>
          </table>
        </div>
      </div>

      <div class="row">
        <div class="col-md-4">
          <h6 class="font-weight-bold"><i class="mdi mdi-calendar text-success"></i> Tanggal & Kalender</h6>
          <table class="table table-sm table-bordered">
            <tr>
              <td><code>{current_date}</code></td>
              <td>Tanggal hari ini</td>
            </tr>
            <tr>
              <td><code>{hijri_date}</code></td>
              <td>Tanggal Hijriah lengkap</td>
            </tr>
            <tr>
              <td><code>{hijri_year}</code></td>
              <td>Tahun Hijriah</td>
            </tr>
            <tr>
              <td><code>{hijri_month}</code></td>
              <td>Bulan Hijriah</td>
            </tr>
          </table>
        </div>

        <div class="col-md-4">
          <h6 class="font-weight-bold"><i class="mdi mdi-account-multiple-plus text-danger"></i> Data Lead</h6>
          <table class="table table-sm table-bordered">
            <tr>
              <td><code>{lead_name}</code></td>
              <td>Nama lead</td>
            </tr>
            <tr>
              <td><code>{lead_company}</code></td>
              <td>Perusahaan lead</td>
            </tr>
            <tr>
              <td><code>{lead_email}</code></td>
              <td>Email lead</td>
            </tr>
          </table>
        </div>
      </div>

      <!-- Tips Card -->
      <div class="alert alert-info mt-3 mb-0">
        <i class="mdi mdi-lightbulb-on"></i> <strong>Tips:</strong>
        <ul class="mb-0 mt-2">
          <li>Gunakan <code>{recipient_name}</code> agar nama penerima otomatis menyesuaikan ketika mengirim ke Client atau PIC.</li>
          <li>Placeholder yang tidak terisi akan otomatis dihapus dari pesan.</li>
          <li>Placeholder project hanya terisi jika Anda memilih project saat mengirim pesan.</li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Preview Modal -->
  <div class="modal fade" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="previewModalLabel">
            <i class="mdi mdi-whatsapp"></i> Preview Template
          </h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <h6 class="font-weight-bold" id="previewName"></h6>
          <hr>
          <div class="bg-light p-3 rounded" style="white-space: pre-wrap;" id="previewMessage"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('footjs')
  @include('template.footjs.global.tooltip')
  
  <script>
    $(document).ready(function() {
      // Preview Modal Handler
      $('.btn-preview').on('click', function() {
        const name = $(this).data('name');
        const message = $(this).data('message');
        
        $('#previewName').text(name);
        $('#previewMessage').text(message);
        
        $('#previewModal').modal('show');
      });

      // Handle delete button click
      $(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();
        
        var btn = $(this);
        var id = btn.data('id');
        var name = btn.data('name');
        var url = btn.data('url');
        var row = btn.closest('tr');

        Swal.fire({
          title: 'Hapus Template?',
          html: 'Yakin ingin menghapus template <strong>"' + name + '"</strong>?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#e74a3b',
          cancelButtonColor: '#858796',
          confirmButtonText: 'Ya, Hapus!',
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
                // Hapus row dari tabel
                row.fadeOut(300, function() {
                  $(this).remove();
                  
                  // Cek jika tidak ada data lagi
                  if ($('tbody tr').length === 0) {
                    $('tbody').html('<tr><td colspan="6" class="text-center text-muted">Belum ada template WhatsApp</td></tr>');
                  }
                });

                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil!',
                  text: 'Template "' + name + '" berhasil dihapus',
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