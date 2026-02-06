@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.home')
@endsection

@section('title')
  {{ $active }}
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">{{ $active }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Beranda</a></li>
      <li class="breadcrumb-item active" aria-current="page">{{ $active }}</li>
    </ol>
  </div>

  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">{{ $active }}</h6>
        </div>
        <div class="card-body px-4 py-3">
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
          @if (Session::has('danger'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <strong>Gagal!</strong> {{ Session::get('danger') }}
              <button class="close" data-dismiss="alert" type="button" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif

          <form id="edit-data-form" action="{{ route($route . '.update') }}" method="post" enctype="multipart/form-data"
            accept-charset="utf-8">
            {{ csrf_field() }}
            {{ method_field('PUT') }}
            <div class="row">
              <div class="col-lg-10 col-md-12">
                <div class="form-group">
                  <div class="row mb-3">
                    <div class="col-lg-3 col-md-4 col-12">
                      <label class="form-control-label" for="normal-input">Logo</label>
                    </div>
                    <div class="col-lg-7 col-md-8 col-12">
                      @php
                        $inputImageName = 'bioLogo';
                      @endphp
                      <div class="mb-3">
                        <div class="custom-control custom-radio">
                          <input class="custom-control-input" id="defaultOpt1" name="defaultLogoOpt" type="radio"
                            value="default"
                            {{ (!$data[$inputImageName] && !$errors->has('edit' . ucwords($inputImageName))) || old('defaultLogoOpt', $data['defaultLogoOpt']) == 'default' ? 'checked' : '' }}
                            required="required">
                          <label class="custom-control-label" for="defaultOpt1">Logo Bawaan</label>
                        </div>
                        <img class="img-thumbnail photo-preview mt-2 ml-4"
                          src="{{ $data['defaultLogo'] ? asset($data['defaultLogo']) : asset('img/bio_link/bio-link-default.png') }}">
                      </div>
                      <div class="custom-control custom-radio">
                        <input class="custom-control-input" id="defaultOpt2" name="defaultLogoOpt" type="radio"
                          value="custom"
                          {{ old('defaultLogoOpt', $data['defaultLogoOpt']) == 'custom' || $errors->has('edit' . ucwords($inputImageName)) ? 'checked' : '' }}
                          required="required">
                        <label class="custom-control-label" for="defaultOpt2">Gambar Lain</label>
                      </div>
                      <div class="ml-4 mt-2" id="customLogoRow"
                        style="{{ old('defaultLogoOpt', $data['defaultLogoOpt']) == 'custom' || $errors->has('edit' . ucwords($inputImageName)) ? '' : 'display: none;' }}">
                        <img class="img-thumbnail photo-preview" id="previewEdit{{ ucwords($inputImageName) }}"
                          src="{{ $data[$inputImageName] ? asset($data[$inputImageName]) : asset('img/bio_link/bio-link-default.png') }}">
                        <input class="file custom-logo-input image-input d-none"
                          name="edit{{ ucwords($inputImageName) }}" type="file"
                          accept="image/jpg,image/jpeg,image/png,image/svg+xml,image/webp">
                        <div class="input-group mt-3">
                          <input
                            class="form-control form-control-sm @error('edit' . ucwords($inputImageName)) is-invalid @enderror"
                            id="fileEdit{{ ucwords($inputImageName) }}" type="text" disabled {!! $data[$inputImageName] ? 'value="' . $setting['logo_bio_link']->value . '"' : '' !!}
                            placeholder="Unggah gambar...">
                          <div class="input-group-append">
                            <button class="browse btn btn-sm btn-primary"
                              type="button">{{ $data[$inputImageName] ? 'Ganti' : 'Pilih' }}</button>
                          </div>
                        </div>
                        <small class="form-text text-muted">Rasio 1:1. Ekstensi .jpg, .jpeg, .png, .svg, .webp. Maks 256
                          KB.</small>
                        @error('edit' . ucwords($inputImageName))
                          <span class="text-danger">{{ $message }}</span>
                        @enderror
                      </div>
                      @error('defaultLogoOpt')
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
                      <label class="form-control-label" for="normal-input">Nama</label>
                    </div>
                    <div class="col-lg-9 col-md-8 col-12">
                      <input class="form-control form-control-sm @error('editName') is-invalid @enderror" id="editName"
                        name="editName" type="text" value="{{ old('editName', $data['companyName']) }}"
                        maxlength="35" required="required">
                      @error('editName')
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
                    <input class="btn btn-sm btn-brand-green-dark" type="submit" value="Simpan">
                  </div>
                </div>
              </div>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
@endsection

@section('footjs')
  <!-- Plugins and scripts required by this view-->

  <!-- Page level plugins -->

  <!-- Image Preview -->
  <script src="{{ asset('js/image-preview.js') }}"></script>

  <!-- Page level custom scripts -->
  @include('template.footjs.admin.default-logo-option')
@endsection
