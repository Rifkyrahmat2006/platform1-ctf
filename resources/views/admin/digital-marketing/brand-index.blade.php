@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.marketing')
@endsection

@section('title')
  {{ $active }}
@endsection

@section('headmeta')
  <!-- DataTables -->
  <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
  <meta name="csrf-token" content="{{ Session::token() }}" />
  <style>
    .brand-logo {
      max-height: 40px;
      max-width: 80px;
      object-fit: contain;
    }
    .logo-preview {
      max-height: 100px;
      max-width: 200px;
      object-fit: contain;
      margin-top: 10px;
      border: 1px solid #e3e6f0;
      border-radius: 4px;
      padding: 5px;
    }
  </style>
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">{{ $active }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('digital-marketing.index') }}">{{ $module }}</a></li>
      <li class="breadcrumb-item active" aria-current="page">{{ $active }}</li>
    </ol>
  </div>

  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-success">{{ $active }}</h6>
          <button class="m-0 float-right btn btn-success btn-sm" data-toggle="modal" data-target="#addModal">Tambah<i class="fas fa-plus-circle ml-2"></i></button>
        </div>
        @if (count($data) > 0)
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
            <div class="table-responsive">
              <table class="table table-bordered dataTable" id="dataTable" role="grid" style="width: 100%;" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th style="width: 50px">#</th>
                    <th>Nama</th>
                    <th>Logo</th>
                    <th>Warna</th>
                    <th style="width: 120px">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @php $no = 1; @endphp
                  @foreach ($data as $d)
                    <tr>
                      <td>{{ $no++ }}</td>
                      <td>
                        <span class="badge badge-pill" style="font-size: 0.9rem; background-color: {{ $d->color ?? '#6c757d' }}; color: #fff;">{{ $d->name }}</span>
                      </td>
                      <td>
                        @if($d->logo)
                          <img src="{{ $d->logoUrl }}" alt="{{ $d->name }}" class="brand-logo">
                        @else
                          -
                        @endif
                      </td>
                      <td>
                        @if($d->color)
                          <span class="badge badge-pill" style="background-color: {{ $d->color }}; color: #fff;">{{ strtoupper($d->color) }}</span>
                        @else
                          -
                        @endif
                      </td>
                      <td>
                        <button class="btn btn-sm btn-warning edit-btn" data-id="{{ $d->id }}"><i class="fas fa-pen"></i></button>
                        <a class="btn btn-sm btn-danger" data-toggle="modal" data-target="#delete-confirm" href="#"
                          onclick="deleteModal('{{ $active }}', '{!! addslashes(htmlspecialchars($d->name)) !!}', '{{ route($route . '.destroy', ['id' => $d->id]) }}')"><i class="fas fa-trash"></i></a>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        @else
          @if (Session::has('success'))
            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
              <strong>Sukses!</strong> {{ Session::get('success') }}
              <button class="close" data-dismiss="alert" type="button" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif
          @if (Session::has('danger'))
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
              <strong>Gagal!</strong> {{ Session::get('danger') }}
              <button class="close" data-dismiss="alert" type="button" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif
          <div class="text-center mx-3 my-5">
            <h3 class="text-center">Mohon Maaf,</h3>
            <h6 class="font-weight-light mb-3">Tidak ada data {{ strtolower($active) }} yang ditemukan</h6>
          </div>
        @endif
      </div>
    </div>
  </div>

  {{-- Add Modal --}}
  <div class="modal fade" id="addModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <form action="{{ route($route . '.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">Tambah {{ $active }}</h5>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label for="name">Nama <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="form-group">
              <label for="logo">Logo</label>
              <input type="file" class="form-control-file" id="logo" name="logo" accept="image/*">
              <small class="form-text text-muted">Format: jpeg, png, jpg, gif, svg, webp. Maks: 2MB</small>
              <img id="logoPreview" src="#" alt="Preview" class="logo-preview" style="display: none;">
            </div>
            <div class="form-group">
              <label for="color">Warna</label>
              <div class="input-group">
                <input type="color" class="form-control form-control-color" id="colorPicker" value="#4e73df" style="width: 50px; padding: 0.25rem;">
                <input type="text" class="form-control" id="color" name="color" placeholder="#4E73DF" maxlength="20">
              </div>
              <small class="form-text text-muted">Pilih warna atau masukkan kode warna (hex)</small>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Edit Modal --}}
  <div class="modal fade" id="editModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <form action="{{ route($route . '.update') }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <input type="hidden" name="id" id="editId">
          <div class="modal-header">
            <h5 class="modal-title">Edit {{ $active }}</h5>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label for="editName">Nama <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="editName" name="editName" required>
            </div>
            <div class="form-group">
              <label for="editLogo">Logo</label>
              <div id="currentLogoContainer" class="mb-2" style="display: none;">
                <img id="currentLogo" src="#" alt="Current Logo" class="logo-preview">
                <small class="form-text text-muted">Logo saat ini</small>
              </div>
              <input type="file" class="form-control-file" id="editLogo" name="editLogo" accept="image/*">
              <small class="form-text text-muted">Format: jpeg, png, jpg, gif, svg, webp. Maks: 2MB. Kosongkan jika tidak ingin mengubah logo.</small>
              <img id="editLogoPreview" src="#" alt="Preview" class="logo-preview" style="display: none;">
            </div>
            <div class="form-group">
              <label for="editColor">Warna</label>
              <div class="input-group">
                <input type="color" class="form-control form-control-color" id="editColorPicker" value="#4e73df" style="width: 50px; padding: 0.25rem;">
                <input type="text" class="form-control" id="editColor" name="editColor" placeholder="#4E73DF" maxlength="20">
              </div>
              <small class="form-text text-muted">Pilih warna atau masukkan kode warna (hex)</small>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  @include('template.modal.delete-confirm')
@endsection

@section('footjs')
  <!-- DataTables -->
  <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
  <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

  @include('template.footjs.global.datatables')
  @include('template.footjs.global.tooltip')
  @include('template.footjs.modal.get_delete')

  <script>
    $(document).ready(function() {
      // Logo preview for Add modal
      $('#logo').on('change', function() {
        const file = this.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = function(e) {
            $('#logoPreview').attr('src', e.target.result).show();
          }
          reader.readAsDataURL(file);
        } else {
          $('#logoPreview').hide();
        }
      });

      // Logo preview for Edit modal
      $('#editLogo').on('change', function() {
        const file = this.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = function(e) {
            $('#editLogoPreview').attr('src', e.target.result).show();
          }
          reader.readAsDataURL(file);
        } else {
          $('#editLogoPreview').hide();
        }
      });

      // Color picker sync for Add modal
      $('#colorPicker').on('input', function() {
        $('#color').val($(this).val().toUpperCase());
      });
      $('#color').on('input', function() {
        var val = $(this).val().toUpperCase();
        $(this).val(val);
        if (/^#[0-9A-F]{6}$/.test(val)) {
          $('#colorPicker').val(val);
        }
      });

      // Color picker sync for Edit modal
      $('#editColorPicker').on('input', function() {
        $('#editColor').val($(this).val().toUpperCase());
      });
      $('#editColor').on('input', function() {
        var val = $(this).val().toUpperCase();
        $(this).val(val);
        if (/^#[0-9A-F]{6}$/.test(val)) {
          $('#editColorPicker').val(val);
        }
      });

      // Edit button click
      $('.edit-btn').on('click', function() {
        const id = $(this).data('id');
        
        $.ajax({
          url: '{{ route($route . ".edit") }}',
          type: 'POST',
          data: {
            id: id,
            _token: '{{ csrf_token() }}'
          },
          success: function(response) {
            if (response.success) {
              $('#editId').val(response.data.id);
              $('#editName').val(response.data.name);
              
              // Show current logo if exists
              if (response.data.logo_url) {
                $('#currentLogo').attr('src', response.data.logo_url);
                $('#currentLogoContainer').show();
              } else {
                $('#currentLogoContainer').hide();
              }
              
              var color = response.data.color ? response.data.color.toUpperCase() : '';
              $('#editColor').val(color);
              if (color && /^#[0-9A-F]{6}$/.test(color)) {
                $('#editColorPicker').val(color);
              } else {
                $('#editColorPicker').val('#4E73DF');
              }
              
              // Reset file input and preview
              $('#editLogo').val('');
              $('#editLogoPreview').hide();
              
              $('#editModal').modal('show');
            }
          }
        });
      });

      // Reset modals on close
      $('#addModal').on('hidden.bs.modal', function() {
        $(this).find('form')[0].reset();
        $('#logoPreview').hide();
        $('#colorPicker').val('#4E73DF');
      });

      $('#editModal').on('hidden.bs.modal', function() {
        $('#editLogoPreview').hide();
        $('#currentLogoContainer').hide();
      });
    });
  </script>
@endsection
