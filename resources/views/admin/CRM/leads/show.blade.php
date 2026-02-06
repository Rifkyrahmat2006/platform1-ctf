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
      <li class="breadcrumb-item"><a href="{{ route('crm.leads.index') }}">Leads</a></li>
      <li class="breadcrumb-item active" aria-current="page">{{ $lead->name }}</li>
    </ol>
  </div>

  <div class="row">
    <!-- Main Info -->
    <div class="col-lg-8">
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">Detail Lead</h6>
          <div>
            <a href="{{ $lead->whatsapp_url }}" target="_blank" class="btn btn-success btn-sm">
              <i class="mdi mdi-whatsapp"></i> WhatsApp
            </a>
            @can('crm.leads.edit')
            <a href="{{ route('crm.leads.edit', $lead->id) }}" class="btn btn-warning btn-sm">
              <i class="mdi mdi-pencil"></i> Edit
            </a>
            @endcan
            @can('crm.leads.convert')
              @if(!$lead->is_converted)
              <a href="{{ route('crm.leads.convert', $lead->id) }}" class="btn btn-primary btn-sm">
                <i class="mdi mdi-account-convert"></i> Convert to Client
              </a>
              @endif
            @endcan
          </div>
        </div>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-md-6">
              <h5 class="font-weight-bold">{{ $lead->name }}</h5>
              @if($lead->company)
              <p class="text-muted mb-1"><i class="mdi mdi-domain"></i> {{ $lead->company }}</p>
              @endif
            </div>
            <div class="col-md-6 text-right">
              <span class="badge badge-{{ $lead->is_hot ? 'danger' : 'info' }} badge-lg">
                <i class="mdi mdi-{{ $lead->is_hot ? 'fire' : 'snowflake' }}"></i> {{ $lead->category_label }}
              </span>
              <span class="badge badge-{{ $lead->status_color }} badge-lg ml-2">
                {{ $lead->status_label }}
              </span>
            </div>
          </div>

          <hr>

          <div class="row">
            <div class="col-md-6 mb-3">
              <h6 class="font-weight-bold text-primary">Informasi Kontak</h6>
              <table class="table table-sm table-borderless">
                <tr>
                  <td width="40%" class="text-muted">WhatsApp:</td>
                  <td>
                    <a href="{{ $lead->whatsapp_url }}" target="_blank" class="text-success">
                      <i class="mdi mdi-whatsapp"></i> {{ $lead->whatsapp_number }}
                    </a>
                  </td>
                </tr>
                @if($lead->email)
                <tr>
                  <td class="text-muted">Email:</td>
                  <td>
                    <a href="mailto:{{ $lead->email }}">
                      <i class="mdi mdi-email"></i> {{ $lead->email }}
                    </a>
                  </td>
                </tr>
                @endif
                @if($lead->address)
                <tr>
                  <td class="text-muted">Alamat:</td>
                  <td>{{ $lead->address }}</td>
                </tr>
                @endif
              </table>
            </div>

            <div class="col-md-6 mb-3">
              <h6 class="font-weight-bold text-primary">Informasi Lead</h6>
              <table class="table table-sm table-borderless">
                @if($lead->source)
                <tr>
                  <td width="40%" class="text-muted">Sumber:</td>
                  <td><span class="badge badge-secondary">{{ $lead->source }}</span></td>
                </tr>
                @endif
                @if($lead->assignedTo)
                <tr>
                  <td class="text-muted">Assigned to:</td>
                  <td>
                    <i class="mdi mdi-account"></i> {{ $lead->assignedTo->name }}
                  </td>
                </tr>
                @endif
                <tr>
                  <td class="text-muted">Dibuat:</td>
                  <td>{{ $lead->created_at->format('d M Y H:i') }}</td>
                </tr>
                @if($lead->updated_at != $lead->created_at)
                <tr>
                  <td class="text-muted">Update Terakhir:</td>
                  <td>{{ $lead->updated_at->format('d M Y H:i') }}</td>
                </tr>
                @endif
              </table>
            </div>
          </div>

          @if($lead->notes)
          <hr>
          <h6 class="font-weight-bold text-primary">Catatan</h6>
          <div class="bg-light p-3 rounded">
            {{ $lead->notes }}
          </div>
          @endif

          @if($lead->is_converted && $lead->convertedToClient)
          <hr>
          <div class="alert alert-success">
            <h6 class="alert-heading">
              <i class="mdi mdi-check-circle"></i> Lead Sudah Dikonversi
            </h6>
            <p class="mb-0">
              Lead ini telah dikonversi menjadi client pada <strong>{{ $lead->converted_at->format('d M Y H:i') }}</strong>
            </p>
            <hr>
            <a href="{{ route('crm.clients.show', $lead->convertedToClient->id) }}" class="btn btn-sm btn-success">
              <i class="mdi mdi-eye"></i> Lihat Client
            </a>
          </div>
          @endif
        </div>
      </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
      <!-- WhatsApp Quick Action -->
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-success"><i class="mdi mdi-whatsapp"></i> WhatsApp Quick Action</h6>
        </div>
        <div class="card-body">
          @if($whatsappTemplates->count() > 0)
          <div class="form-group">
            <label for="template_select">Pilih Template</label>
            <select id="template_select" class="form-control">
              <option value="">-- Pilih Template --</option>
              @foreach($whatsappTemplates as $template)
              <option value="{{ $template->id }}" data-message="{{ $template->message }}">
                {{ $template->name }} ({{ $template->category_label }})
              </option>
              @endforeach
            </select>
          </div>
          <div id="message_preview" class="alert alert-light d-none">
            <small class="text-muted">Preview:</small>
            <div id="preview_text" class="mt-2" style="white-space: pre-wrap; background-color: #dcf8c6; border-radius: 8px; padding: 12px;"></div>
          </div>
          <button id="btn_send_wa" class="btn btn-success btn-block" disabled>
            <i class="mdi mdi-whatsapp"></i> Kirim WhatsApp
          </button>
          @else
          <p class="text-muted text-center mb-2">Belum ada template WhatsApp</p>
          <a href="{{ $lead->whatsapp_url }}" target="_blank" class="btn btn-success btn-block">
            <i class="mdi mdi-whatsapp"></i> Buka WhatsApp
          </a>
          @endif
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
        </div>
        <div class="card-body">
          <div class="btn-group-vertical w-100">
            @can('crm.leads.edit')
            <a href="{{ route('crm.leads.edit', $lead->id) }}" class="btn btn-warning mb-2">
              <i class="mdi mdi-pencil"></i> Edit Lead
            </a>
            @endcan
            @can('crm.leads.convert')
              @if(!$lead->is_converted)
              <a href="{{ route('crm.leads.convert', $lead->id) }}" class="btn btn-primary mb-2">
                <i class="mdi mdi-account-convert"></i> Convert to Client
              </a>
              @endif
            @endcan
            @can('crm.leads.delete')
              @if(!$lead->is_converted)
              <button type="button" class="btn btn-danger btn-delete" 
                      data-id="{{ $lead->id }}"
                      data-name="{{ $lead->name }}"
                      data-url="{{ route('crm.leads.destroy', $lead->id) }}">
                <i class="mdi mdi-delete"></i> Hapus Lead
              </button>
              @endif
            @endcan
          </div>
        </div>
      </div>

      <!-- Timeline/Activity -->
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Timeline</h6>
        </div>
        <div class="card-body">
          <ul class="timeline">
            @if($lead->is_converted)
            <li class="mb-3">
              <span class="badge badge-success"><i class="mdi mdi-check-circle"></i></span>
              <strong>Converted to Client</strong>
              <br><small class="text-muted">{{ $lead->converted_at->format('d M Y H:i') }}</small>
            </li>
            @endif
            
            @if($lead->updated_at != $lead->created_at)
            <li class="mb-3">
              <span class="badge badge-info"><i class="mdi mdi-pencil"></i></span>
              <strong>Lead Updated</strong>
              @if($lead->updatedBy)
              <br><small class="text-muted">oleh {{ $lead->updatedBy->name }}</small>
              @endif
              <br><small class="text-muted">{{ $lead->updated_at->format('d M Y H:i') }}</small>
            </li>
            @endif
            
            <li class="mb-3">
              <span class="badge badge-secondary"><i class="mdi mdi-plus"></i></span>
              <strong>Lead Created</strong>
              @if($lead->createdBy)
              <br><small class="text-muted">oleh {{ $lead->createdBy->name }}</small>
              @endif
              <br><small class="text-muted">{{ $lead->created_at->format('d M Y H:i') }}</small>
            </li>
          </ul>
        </div>
      </div>
    </div>
@endsection

@section('footjs')
  @include('template.footjs.global.tooltip')
  
  <script>
    $(document).ready(function() {
      // WhatsApp Template Handler
      $('#template_select').on('change', function() {
        var templateId = $(this).val();
        var btnSend = $('#btn_send_wa');
        var previewDiv = $('#message_preview');
        var previewText = $('#preview_text');
        
        if (templateId) {
          // Show loading
          previewText.html('<div class="text-center"><i class="mdi mdi-loading mdi-spin"></i> Memuat preview...</div>');
          previewDiv.removeClass('d-none');
          btnSend.prop('disabled', true);
          
          // Fetch preview from server
          $.ajax({
            url: '{{ route("crm.whatsapp-templates.preview") }}',
            method: 'POST',
            data: {
              _token: '{{ csrf_token() }}',
              template_id: templateId,
              lead_id: {{ $lead->id }}
            },
            success: function(data) {
              previewText.text(data.message);
              previewDiv.removeClass('d-none');
              btnSend.prop('disabled', false);
              btnSend.off('click').on('click', function() {
                window.open(data.whatsapp_url, '_blank');
              });
            },
            error: function(xhr) {
              previewText.html('<div class="alert alert-danger">Gagal memuat preview</div>');
              btnSend.prop('disabled', true);
              console.error('Error loading preview:', xhr);
            }
          });
        } else {
          previewDiv.addClass('d-none');
          btnSend.prop('disabled', true);
        }
      });

      // Delete lead
      $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        
        var btn = $(this);
        var id = btn.data('id');
        var name = btn.data('name');
        var url = btn.data('url');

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
                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil!',
                  text: 'Lead berhasil dihapus',
                  timer: 2000,
                  showConfirmButton: false
                }).then(function() {
                  window.location.href = '{{ route('crm.leads.index') }}';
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
@endsection

@section('headmeta')
<style>
  .timeline {
    list-style: none;
    padding: 0;
    position: relative;
  }
  .timeline li {
    position: relative;
    padding-left: 35px;
  }
  .timeline li .badge {
    position: absolute;
    left: 0;
    top: 0;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .timeline li:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 11px;
    top: 24px;
    bottom: -12px;
    width: 2px;
    background: #e3e6f0;
  }
</style>
@endsection