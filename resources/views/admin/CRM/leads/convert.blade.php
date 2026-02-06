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
      <li class="breadcrumb-item"><a href="{{ route('crm.leads.show', $lead->id) }}">{{ $lead->name }}</a></li>
      <li class="breadcrumb-item active" aria-current="page">Convert</li>
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
          <h6 class="m-0 font-weight-bold">
            <i class="mdi mdi-account-convert"></i> Convert Lead to Client
          </h6>
        </div>
        <div class="card-body">
          <div class="alert alert-info">
            <i class="mdi mdi-information"></i>
            <strong>Informasi:</strong> Lead akan dikonversi menjadi Client. Data lead akan tetap tersimpan sebagai history.
          </div>

          <h6 class="font-weight-bold mb-3">Data Lead yang akan dikonversi:</h6>
          
          <table class="table table-bordered">
            <tr>
              <th width="30%">Nama</th>
              <td>{{ $lead->name }}</td>
            </tr>
            @if($lead->company)
            <tr>
              <th>Perusahaan</th>
              <td>{{ $lead->company }}</td>
            </tr>
            @endif
            <tr>
              <th>WhatsApp</th>
              <td>{{ $lead->whatsapp_number }}</td>
            </tr>
            @if($lead->email)
            <tr>
              <th>Email</th>
              <td>{{ $lead->email }}</td>
            </tr>
            @endif
            @if($lead->address)
            <tr>
              <th>Alamat</th>
              <td>{{ $lead->address }}</td>
            </tr>
            @endif
          </table>

          <hr>

          <form action="{{ route('crm.leads.store-conversion', $lead->id) }}" method="POST">
            @csrf

            <h6 class="font-weight-bold mb-3">Informasi Tambahan untuk Client:</h6>

            <div class="form-group">
              <label for="relationship_started_at">Tanggal Mulai Kerjasama</label>
              <input type="date" class="form-control @error('relationship_started_at') is-invalid @enderror" 
                     id="relationship_started_at" name="relationship_started_at" 
                     value="{{ old('relationship_started_at', date('Y-m-d')) }}">
              @error('relationship_started_at')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <small class="form-text text-muted">Kosongkan jika menggunakan tanggal hari ini</small>
            </div>

            <div class="form-group">
              <label for="notes">Catatan Tambahan</label>
              <textarea class="form-control @error('notes') is-invalid @enderror" 
                        id="notes" name="notes" rows="3" 
                        placeholder="Catatan tambahan untuk client...">{{ old('notes', $lead->notes) }}</textarea>
              @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="alert alert-warning">
              <i class="mdi mdi-alert"></i>
              <strong>Perhatian:</strong> Setelah dikonversi, lead akan berstatus "Converted" dan tidak dapat diubah kembali.
            </div>

            <div class="d-flex justify-content-between">
              <a href="{{ route('crm.leads.show', $lead->id) }}" class="btn btn-secondary">
                <i class="mdi mdi-arrow-left"></i> Batal
              </a>
              <button type="submit" class="btn btn-primary">
                <i class="mdi mdi-account-convert"></i> Convert to Client
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Yang Akan Terjadi</h6>
        </div>
        <div class="card-body">
          <ul class="list-unstyled">
            <li class="mb-2">
              <i class="mdi mdi-check-circle text-success"></i>
              Client baru akan dibuat dengan data dari lead
            </li>
            <li class="mb-2">
              <i class="mdi mdi-check-circle text-success"></i>
              Status lead berubah menjadi "Converted"
            </li>
            <li class="mb-2">
              <i class="mdi mdi-check-circle text-success"></i>
              Lead history tetap tersimpan
            </li>
            <li class="mb-2">
              <i class="mdi mdi-check-circle text-success"></i>
              Anda dapat menambahkan project untuk client baru
            </li>
          </ul>
        </div>
      </div>

      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Kategori Lead</h6>
        </div>
        <div class="card-body text-center">
          <span class="badge badge-{{ $lead->is_hot ? 'danger' : 'info' }} badge-lg p-3">
            <i class="mdi mdi-{{ $lead->is_hot ? 'fire' : 'snowflake' }} mdi-24px"></i>
            <br>{{ $lead->category_label }}
          </span>
        </div>
      </div>
    </div>
  </div>
@endsection