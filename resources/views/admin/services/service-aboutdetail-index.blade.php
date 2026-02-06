@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.service')
@endsection

@section('title')
  {{ $active }}
@endsection

@section('headmeta')
  <!-- Bootstrap Toggle -->
  <link href="{{ asset('vendor/bootstrap4-toggle/css/bootstrap4-toggle.min.css') }}" rel="stylesheet">
  <!-- GLightbox -->
  <link href="{{ asset('vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <meta name="csrf-token" content="{{ Session::token() }}" />
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    @foreach ($service as $s)
      <h1 class="h3 mb-0 text-gray-800">{{ $active }} ({{ $s->name }})</h1>
    @endforeach
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Landing Page</a></li>
      <li class="breadcrumb-item active" aria-current="page">{{ $active }}</li>
    </ol>
  </div>

  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">Tambah</h6>
        </div>
        <div class="card-body px-4 py-3">
          <form id="addItemForm" action="{{ route($route . '.store') }}" method="post" enctype="multipart/form-data"
            accept-charset="utf-8">
            {{ csrf_field() }}

            <div class="row">
              <div class="col-lg-10 col-md-12">
                <div class="form-group">
                  <div class="row mb-3">
                    <div class="col-lg-3 col-md-4 col-12">
                      <label class="form-control-label" for="selectService">Nama Service</label>
                    </div>
                    <div class="col-lg-3 col-md-4 col-12">
                      <select class="form-control form-control-sm @error('service') is-invalid @enderror"
                        id="selectservice" name="service" required="required">
                        @foreach ($service as $s)
                          <option value="{{ $s->id }}" {{ old('service') == $s->id ? 'selected' : '' }}>
                            {{ $s->name }}</option>
                        @endforeach
                      </select>
                      @error('service')
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-10 col-md-12">
                <div class="form-group">
                  <div class="row mb-3">
                    <div class="col-lg-3 col-md-4 col-12">
                      <label class="form-control-label" for="normal-input">Judul</label>
                    </div>
                    <div class="col-lg-9 col-md-8 col-12">
                      <input class="form-control form-control-sm @error('title') is-invalid @enderror" id="title"
                        name="title" type="text" value="{{ old('title') }}" placeholder="Tuliskan judul di sini"
                        maxlength="255">
                      @error('title')
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-10 col-md-12">
                <div class="form-group">
                  <div class="row">
                    <div class="col-lg-3 col-md-4 col-12">
                      <label class="form-control-label" for="normal-input">Deskripsi</label>
                    </div>
                    <div class="col-lg-9 col-md-8 col-12">
                      <textarea class="form-control @error('desc') is-invalid @enderror" id="inputDesc" name="desc" rows="2"
                        required="required">{{ old('desc') }}</textarea>
                      @error('desc')
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-10 col-md-12">
                <div class="form-group">
                  <div class="row mb-3">
                    <div class="col-lg-3 col-md-4 col-12">
                      <label class="form-control-label" for="normal-input">Ikon</label>
                    </div>
                    <div class="col-lg-6 col-md-5 col-12">
                      <div class="input-group input-group-sm">
                        <input class="form-control icon-input @error('icon') is-invalid @enderror" id="inputIcon"
                          name="icon" type="text" value="{{ old('icon') }}" placeholder="mis. fas fa-question"
                          maxlength="100" required="required">
                        <div class="input-group-append">
                          <span class="input-group-text" id="inputIconPreview"><i class="fas fa-question"></i></span>
                        </div>
                      </div>
                      <small class="form-text text-muted">Gunakan kelas ikon dari <a href="https://icons.getbootstrap.com"
                          target="_blank">Bootstrap Icons</a>, <a href="https://fontawesome.com/v5/search"
                          target="_blank">Font Awesome</a>, atau <a href="https://materialdesignicons.com"
                          target="_blank">Material Design Icons</a></small>
                      @error('icon')
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-10 col-md-12">
                <div class="form-group">
                  <div class="row mb-3">
                    <div class="col-lg-3 col-md-4 col-12">
                      <label class="form-control-label" for="normal-input">Gambar</label>
                    </div>
                    <div class="col-lg-7 col-md-8 col-12">
                      @php
                        $inputImageName = 'image';
                      @endphp
                      <img class="img-thumbnail photo-preview" id="preview{{ ucwords($inputImageName) }}"
                        src="{{ asset('img/bio_icon/default.png') }}">
                      <input class="file image-input d-none" name="{{ $inputImageName }}" type="file"
                        accept="image/jpg,image/jpeg,image/png,image/webp">
                      <div class="input-group mt-3">
                        <input class="form-control form-control-sm @error($inputImageName) is-invalid @enderror"
                          id="file{{ ucwords($inputImageName) }}" type="text" disabled
                          placeholder="Unggah gambar...">
                        <div class="input-group-append">
                          <button class="browse btn btn-sm btn-primary" type="button">Pilih</button>
                        </div>
                      </div>
                      <small class="form-text text-muted">Rasio 16:9. Ekstensi .jpg, .jpeg, .png, .webp. Maks 256
                        KB.</small>
                      @error($inputImageName)
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-10 col-md-12">
                <div class="form-group">
                  <div class="row">
                    <div class="col-lg-3 col-md-4 col-12">
                      <label class="form-control-label" for="normal-input">Tampil</label>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12">
                      <input class="active-toggle" name="active" data-toggle="toggle" data-on="Ya"
                        data-off="Tidak" data-onstyle="success" data-offstyle="danger" data-size="small"
                        type="checkbox" {{ old('active') ? 'checked' : null }}>
                      @error('active')
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row mt-1">
              <div class="col-lg-10 col-md-12">
                <div class="row">
                  <div class="col-lg-9 offset-lg-3 col-md-8 offset-md-4 col-12 text-left">
                    <input class="btn btn-sm btn-primary" type="submit" value="Tambah">
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">{{ $active }}</h6>
        </div>
        @if ($data && count($data) > 0)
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
            @if ($errors->has('editImage'))
              <div class="alert alert-danger">
                <ul class="mb-0">
                  @if ($errors->has('editImage'))
                    <li>{{ $errors->first('editImage') }}</li>
                  @endif
                </ul>
              </div>
            @endif
            <div class="table-responsive">
              <table class="table table-bordered dataTable" id="dataTable" role="grid"
                aria-describedby="dataTable_info" style="width: 100%;" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th style="width: 50px">#</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Ikon</th>
                    <th>Gambar</th>
                    <th>Tampil</th>
                    <th style="width: 120px">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @php $no = 1; @endphp
                  @foreach ($data as $d)
                    <tr>
                      <td>{{ $no++ }}</td>
                      <td>{{ $d->title }}</td>
                      <td>{{ $d->desc }}</td>
                      <td>
                        @if ($d->icon)
                          <i class="{{ $d->icon }} mr-2"></i>
                        @endif{{ $d->icon }}
                      </td>
                      <td>{!! $d->avatar !!}</td>
                      <td>
                        @if ($d->is_active == 1)
                          <i class="fa fa-lg fa-check-circle text-success" data-toggle="tooltip"
                            data-original-title="Ya"></i>
                        @else
                          <i class="fa fa-lg fa-times-circle text-danger" data-toggle="tooltip"
                            data-original-title="Tidak"></i>
                        @endif
                      </td>
                      <td>
                        <a class="btn btn-sm btn-warning" data-toggle="modal" data-target="#edit-form"
                          data-toggle="modal" href="#"
                          onclick="editModal('{{ route($route . '.edit') }}','{{ $d->id }}')"><i
                            class="fas fa-pen"></i></a>
                        <a class="btn btn-sm btn-danger" data-toggle="modal" data-target="#delete-confirm"
                          href="#"
                          onclick="deleteModal('{{ $active }}', '{!! addslashes(htmlspecialchars($d->name)) !!}', '{{ route($route . '.destroy', ['id' => $d->id]) }}')"><i
                            class="fas fa-trash"></i></a>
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
  <!--Row-->

  <div class="modal fade" id="edit-form" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true"
    tabindex="-1" style="display: none;">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header bg-primary border-0">
          <h5 class="modal-title text-white">Ubah</h5>
          <button class="close" data-dismiss="modal" type="button" aria-label="Close">
            <span aria-hidden="true">x</span>
          </button>
        </div>

        <div class="modal-load p-4">
          <div class="row">
            <div class="col-12">
              <div class="text-center my-5">
                <i class="fa fa-spin fa-circle-notch fa-lg text-brand-green"></i>
                <h5 class="font-weight-light mb-3">Memuat...</h5>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-body p-4" style="display: none;">
        </div>
      </div>
    </div>
  </div>

  @include('template.modal.delete-confirm')

@endsection

@section('footjs')
  <!-- Plugins and scripts required by this view-->

  <!-- Page level plugins -->

  <!-- Bootstrap Toggle -->
  <script src="{{ asset('vendor/bootstrap4-toggle/js/bootstrap4-toggle.min.js') }}"></script>

  <!-- GLightbox -->
  <script src="{{ asset('vendor/glightbox/js/glightbox.min.js') }}"></script>

  <!-- Image Preview -->
  <script src="{{ asset('js/image-preview.js') }}"></script>

  <!-- Page level custom scripts -->
  @include('template.footjs.global.tooltip')
  @include('template.footjs.modal.post_edit')
  @include('template.footjs.modal.get_delete')
  @if ($data && count($data) > 0)
    <script>
      var lightbox = GLightbox({
        selector: '.glightbox'
      });
    </script>
  @endif
  <script>
    $(function() {
      $(document).on("keyup", "input.icon-input", function(e) {
        $('#' + $(this).attr('id') + 'Preview').html('<i class="' + $(this).val() + '"></i>');
      });
    });
  </script>
@endsection
