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
      <li class="breadcrumb-item"><a href="{{ route('crm.clients.index') }}">Clients</a></li>
      <li class="breadcrumb-item active" aria-current="page">Tambah</li>
    </ol>
  </div>

  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Form Tambah Client</h6>
    </div>
    <div class="card-body">
      <form action="{{ route('crm.clients.store') }}" method="POST">
        @csrf
        
        <!-- Data Client -->
        <h6 class="font-weight-bold text-primary mb-3">
          <i class="mdi mdi-domain"></i> Data Client/Perusahaan
        </h6>
        
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="name">Nama Client/Perusahaan <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="PT. Contoh Indonesia" required>
              @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="company">Nama Perusahaan (Alias)</label>
              <input type="text" class="form-control @error('company') is-invalid @enderror" id="company" name="company" value="{{ old('company') }}" placeholder="Contoh Indonesia">
              @error('company')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="info@contoh.com">
              @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="whatsapp_number">Nomor WhatsApp Client <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('whatsapp_number') is-invalid @enderror" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number') }}" placeholder="08123456789" required>
              @error('whatsapp_number')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <small class="form-text text-muted">Nomor utama perusahaan/client</small>
            </div>
          </div>
        </div>

        <hr class="my-4">

        <!-- Data PIC -->
        <h6 class="font-weight-bold text-info mb-3">
          <i class="mdi mdi-account-tie"></i> Data PIC (Person In Charge)
        </h6>
        <p class="text-muted small mb-3">Opsional - Isi jika ada kontak person yang bertanggung jawab</p>
        
        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <label for="pic_name">Nama PIC</label>
              <input type="text" class="form-control @error('pic_name') is-invalid @enderror" id="pic_name" name="pic_name" value="{{ old('pic_name') }}" placeholder="John Doe">
              @error('pic_name')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label for="pic_position">Jabatan PIC</label>
              <input type="text" class="form-control @error('pic_position') is-invalid @enderror" id="pic_position" name="pic_position" value="{{ old('pic_position') }}" placeholder="Marketing Manager">
              @error('pic_position')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label for="pic_whatsapp_number">Nomor WhatsApp PIC</label>
              <input type="text" class="form-control @error('pic_whatsapp_number') is-invalid @enderror" id="pic_whatsapp_number" name="pic_whatsapp_number" value="{{ old('pic_whatsapp_number') }}" placeholder="08198765432">
              @error('pic_whatsapp_number')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>

        <hr class="my-4">

        <!-- Data Tambahan -->
        <h6 class="font-weight-bold text-secondary mb-3">
          <i class="mdi mdi-information"></i> Informasi Tambahan
        </h6>

        <div class="form-group">
          <label for="address">Alamat</label>
          <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2" placeholder="Jl. Contoh No. 123, Jakarta">{{ old('address') }}</textarea>
          @error('address')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label for="notes">Catatan</label>
          <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="Catatan tambahan tentang client...">{{ old('notes') }}</textarea>
          @error('notes')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <hr>

        <div class="d-flex justify-content-between">
          <a href="{{ route('crm.clients.index') }}" class="btn btn-secondary">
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