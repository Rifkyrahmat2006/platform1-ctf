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
      <li class="breadcrumb-item"><a href="{{ route('crm.leads.show', $lead->id) }}">{{ $lead->name }}</a></li>
      <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Form Edit Lead</h6>
        </div>
        <div class="card-body">
          <form action="{{ route('crm.leads.update', $lead->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
              <label for="name">Nama Lead <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" 
                     id="name" name="name" value="{{ old('name', $lead->name) }}" required>
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-group">
              <label for="company">Nama Perusahaan</label>
              <input type="text" class="form-control @error('company') is-invalid @enderror" 
                     id="company" name="company" value="{{ old('company', $lead->company) }}">
              @error('company')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="whatsapp_number">Nomor WhatsApp <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('whatsapp_number') is-invalid @enderror" 
                         id="whatsapp_number" name="whatsapp_number" 
                         value="{{ old('whatsapp_number', $lead->whatsapp_number) }}" 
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
                         id="email" name="email" value="{{ old('email', $lead->email) }}">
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
                    <option value="hot" {{ old('category', $lead->category) == 'hot' ? 'selected' : '' }}>Hot Lead</option>
                    <option value="cold" {{ old('category', $lead->category) == 'cold' ? 'selected' : '' }}>Cold Lead</option>
                  </select>
                  @error('category')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="status">Status <span class="text-danger">*</span></label>
                  <select class="form-control @error('status') is-invalid @enderror" 
                          id="status" name="status" required>
                    @foreach(\App\Models\CRM\Lead::STATUSES as $value => $label)
                    <option value="{{ $value }}" {{ old('status', $lead->status) == $value ? 'selected' : '' }}>
                      {{ $label }}
                    </option>
                    @endforeach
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
                         id="source" name="source" value="{{ old('source', $lead->source) }}" 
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
                    <option value="{{ $user->id }}" {{ old('assigned_to', $lead->assigned_to) == $user->id ? 'selected' : '' }}>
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
                        id="address" name="address" rows="2">{{ old('address', $lead->address) }}</textarea>
              @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-group">
              <label for="notes">Catatan</label>
              <textarea class="form-control @error('notes') is-invalid @enderror" 
                        id="notes" name="notes" rows="3">{{ old('notes', $lead->notes) }}</textarea>
              @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="d-flex justify-content-between">
              <a href="{{ route('crm.leads.show', $lead->id) }}" class="btn btn-secondary">
                <i class="mdi mdi-arrow-left"></i> Kembali
              </a>
              <button type="submit" class="btn btn-primary">
                <i class="mdi mdi-content-save"></i> Update Lead
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Info Lead</h6>
        </div>
        <div class="card-body">
          <p class="mb-2"><strong>Dibuat:</strong><br>
            <small>{{ $lead->created_at->format('d M Y H:i') }}</small>
            @if($lead->createdBy)
            <br><small class="text-muted">oleh {{ $lead->createdBy->name }}</small>
            @endif
          </p>
          @if($lead->updated_at != $lead->created_at)
          <p class="mb-2"><strong>Terakhir Update:</strong><br>
            <small>{{ $lead->updated_at->format('d M Y H:i') }}</small>
            @if($lead->updatedBy)
            <br><small class="text-muted">oleh {{ $lead->updatedBy->name }}</small>
            @endif
          </p>
          @endif
          
          @if($lead->is_converted)
          <div class="alert alert-success">
            <i class="mdi mdi-check-circle"></i> Lead sudah dikonversi menjadi client
          </div>
          @endif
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