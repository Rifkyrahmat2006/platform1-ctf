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
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">{{ $active }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('crm.index') }}">CRM</a></li>
      <li class="breadcrumb-item"><a href="{{ route('crm.leads.index') }}">Leads</a></li>
      <li class="breadcrumb-item active" aria-current="page">Tambah</li>
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Form Tambah Lead</h6>
        </div>
        <div class="card-body">
          <form action="{{ route('crm.leads.store') }}" method="POST">
            @csrf

            <div class="form-group">
              <label for="name">Nama Lead <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" 
                     id="name" name="name" value="{{ old('name') }}" required>
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-group">
              <label for="company">Nama Perusahaan</label>
              <input type="text" class="form-control @error('company') is-invalid @enderror" 
                     id="company" name="company" value="{{ old('company') }}">
              @error('company')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="whatsapp_number">Nomor WhatsApp <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('whatsapp_number') is-invalid @enderror" 
                         id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number') }}" 
                         placeholder="08xx atau +62xxx" required>
                  @error('whatsapp_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="email">Email</label>
                  <input type="email" class="form-control @error('email') is-invalid @enderror" 
                         id="email" name="email" value="{{ old('email') }}">
                  @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="category">Kategori <span class="text-danger">*</span></label>
                  <select class="form-control @error('category') is-invalid @enderror" 
                          id="category" name="category" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="hot" {{ old('category') == 'hot' ? 'selected' : '' }}>Hot Lead</option>
                    <option value="cold" {{ old('category') == 'cold' ? 'selected' : '' }}>Cold Lead</option>
                  </select>
                  @error('category')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="status">Status</label>
                  <select class="form-control @error('status') is-invalid @enderror" 
                          id="status" name="status">
                    <option value="new" {{ old('status', 'new') == 'new' ? 'selected' : '' }}>Baru</option>
                    <option value="contacted" {{ old('status') == 'contacted' ? 'selected' : '' }}>Sudah Dihubungi</option>
                    <option value="qualified" {{ old('status') == 'qualified' ? 'selected' : '' }}>Qualified</option>
                    <option value="proposal" {{ old('status') == 'proposal' ? 'selected' : '' }}>Proposal Sent</option>
                    <option value="negotiation" {{ old('status') == 'negotiation' ? 'selected' : '' }}>Negosiasi</option>
                    <option value="lost" {{ old('status') == 'lost' ? 'selected' : '' }}>Lost</option>
                  </select>
                  @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="source">Sumber Lead</label>
                  <input type="text" class="form-control @error('source') is-invalid @enderror" 
                         id="source" name="source" value="{{ old('source') }}" 
                         placeholder="Misal: Referral, Instagram, Website, Event">
                  @error('source')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="assigned_to">Assign ke Sales</label>
                  <select class="form-control select2 @error('assigned_to') is-invalid @enderror" 
                          id="assigned_to" name="assigned_to">
                    <option value="">-- Pilih Sales --</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                      {{ $user->name }}
                    </option>
                    @endforeach
                  </select>
                  @error('assigned_to')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="form-group">
              <label for="address">Alamat</label>
              <textarea class="form-control @error('address') is-invalid @enderror" 
                        id="address" name="address" rows="2">{{ old('address') }}</textarea>
              @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-group">
              <label for="notes">Catatan</label>
              <textarea class="form-control @error('notes') is-invalid @enderror" 
                        id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
              @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="d-flex justify-content-between">
              <a href="{{ route('crm.leads.index') }}" class="btn btn-secondary">
                <i class="mdi mdi-arrow-left"></i> Kembali
              </a>
              <button type="submit" class="btn btn-primary">
                <i class="mdi mdi-content-save"></i> Simpan Lead
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Informasi</h6>
        </div>
        <div class="card-body">
          <h6 class="font-weight-bold">Kategori Lead:</h6>
          <ul class="small">
            <li><strong class="text-danger">Hot Lead:</strong> Prospek yang sangat berpotensi, sudah menunjukkan minat tinggi</li>
            <li><strong class="text-info">Cold Lead:</strong> Prospek awal yang perlu pendekatan lebih lanjut</li>
          </ul>

          <h6 class="font-weight-bold mt-3">Status Lead:</h6>
          <ul class="small">
            <li><strong>Baru:</strong> Lead baru masuk</li>
            <li><strong>Sudah Dihubungi:</strong> Sudah melakukan kontak pertama</li>
            <li><strong>Qualified:</strong> Prospek yang layak untuk ditindaklanjuti</li>
            <li><strong>Proposal Sent:</strong> Proposal sudah dikirim</li>
            <li><strong>Negosiasi:</strong> Dalam tahap negosiasi</li>
            <li><strong>Lost:</strong> Tidak jadi/batal</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('footjs')
  <!-- Select2 -->
  <script src="{{ asset('vendor/select2/dist/js/select2.min.js') }}"></script>
  
  <script>
    $(document).ready(function() {
      $('.select2').select2({
        theme: 'bootstrap4',
        placeholder: '-- Pilih Sales --',
        allowClear: true
      });
    });
  </script>
@endsection