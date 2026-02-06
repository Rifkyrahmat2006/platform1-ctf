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
      <li class="breadcrumb-item"><a href="{{ route('crm.services.index') }}">Services</a></li>
      <li class="breadcrumb-item active" aria-current="page">Tambah</li>
    </ol>
  </div>

  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Form Tambah Service</h6>
    </div>
    <div class="card-body">
      <form action="{{ route('crm.services.store') }}" method="POST">
        @csrf

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="name">Nama Service <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required placeholder="contoh: Website, Mobile App">
              @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="service_number">Nomor Service <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('service_number') is-invalid @enderror" id="service_number" name="service_number" value="{{ old('service_number') }}" required placeholder="contoh: 110, 220, 330">
              <small class="form-text text-muted">Nomor unik untuk keperluan legalitas surat.</small>
              @error('service_number')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>

        <div class="form-group">
          <label for="description">Deskripsi</label>
          <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="Deskripsi singkat tentang service ini...">{{ old('description') }}</textarea>
          @error('description')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <div class="custom-control custom-switch">
            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
            <label class="custom-control-label" for="is_active">Aktif</label>
          </div>
          <small class="form-text text-muted">Service yang tidak aktif tidak akan muncul di dropdown.</small>
        </div>

        <div class="d-flex justify-content-between">
          <a href="{{ route('crm.services.index') }}" class="btn btn-secondary">
            <i class="mdi mdi-arrow-left"></i> Kembali
          </a>
          <button type="submit" class="btn btn-primary">
            <i class="mdi mdi-content-save"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@section('footjs')
  @include('template.footjs.global.tooltip')
@endsection