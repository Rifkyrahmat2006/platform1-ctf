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
      <li class="breadcrumb-item"><a href="{{ route('crm.hampers.index') }}">Hampers</a></li>
      <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Edit Data Hampers</h6>
        </div>
        <div class="card-body">
          <form action="{{ route('crm.hampers.update', $hampers->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label class="font-weight-bold">Status <span class="text-danger">*</span></label>
                  <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                    @foreach(\App\Models\CRM\Hampers::STATUSES as $key => $label)
                    <option value="{{ $key }}" {{ old('status', $hampers->status) == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                  </select>
                  @error('status')
                  <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="font-weight-bold">Jenis Hampers</label>
                  <input type="text" name="hampers_type" class="form-control @error('hampers_type') is-invalid @enderror" 
                         value="{{ old('hampers_type', $hampers->hampers_type) }}" placeholder="Contoh: Paket A, Premium, dll">
                  @error('hampers_type')
                  <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label class="font-weight-bold">Nomor Resi</label>
                  <input type="text" name="tracking_number" class="form-control @error('tracking_number') is-invalid @enderror" 
                         value="{{ old('tracking_number', $hampers->tracking_number) }}" placeholder="Nomor resi pengiriman">
                  @error('tracking_number')
                  <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="font-weight-bold">Kurir</label>
                  <select name="courier" class="form-control @error('courier') is-invalid @enderror">
                    <option value="">-- Pilih Kurir --</option>
                    @foreach(['JNE', 'J&T', 'SiCepat', 'AnterAja', 'POS', 'Gojek', 'Grab', 'Lainnya'] as $courier)
                    <option value="{{ $courier }}" {{ old('courier', $hampers->courier) == $courier ? 'selected' : '' }}>{{ $courier }}</option>
                    @endforeach
                  </select>
                  @error('courier')
                  <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label class="font-weight-bold">Tanggal Kirim</label>
                  <input type="date" name="sent_at" class="form-control @error('sent_at') is-invalid @enderror" 
                         value="{{ old('sent_at', $hampers->sent_at ? $hampers->sent_at->format('Y-m-d') : '') }}">
                  @error('sent_at')
                  <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="font-weight-bold">Tanggal Diterima</label>
                  <input type="date" name="received_at" class="form-control @error('received_at') is-invalid @enderror" 
                         value="{{ old('received_at', $hampers->received_at ? $hampers->received_at->format('Y-m-d') : '') }}">
                  @error('received_at')
                  <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="form-group">
              <label class="font-weight-bold">Alamat Pengiriman</label>
              <textarea name="delivery_address" class="form-control @error('delivery_address') is-invalid @enderror" 
                        rows="3" placeholder="Alamat lengkap pengiriman">{{ old('delivery_address', $hampers->delivery_address) }}</textarea>
              @error('delivery_address')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <small class="form-text text-muted">Kosongkan jika sama dengan alamat client</small>
            </div>

            <div class="form-group">
              <label class="font-weight-bold">Catatan</label>
              <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                        rows="3" placeholder="Catatan tambahan...">{{ old('notes', $hampers->notes) }}</textarea>
              @error('notes')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <hr>
            <div class="d-flex justify-content-between">
              <a href="{{ route('crm.hampers.index', ['year' => $hampers->year]) }}" class="btn btn-secondary">
                <i class="mdi mdi-arrow-left mr-1"></i> Kembali
              </a>
              <button type="submit" class="btn btn-primary">
                <i class="mdi mdi-content-save mr-1"></i> Simpan Perubahan
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Info Client</h6>
        </div>
        <div class="card-body">
          <table class="table table-sm table-borderless">
            <tr>
              <td class="font-weight-bold" width="35%">Nama</td>
              <td>{{ $hampers->client->name }}</td>
            </tr>
            @if($hampers->client->company)
            <tr>
              <td class="font-weight-bold">Perusahaan</td>
              <td>{{ $hampers->client->company }}</td>
            </tr>
            @endif
            <tr>
              <td class="font-weight-bold">WhatsApp</td>
              <td>
                <a href="{{ $hampers->client->whatsapp_url }}" target="_blank" class="text-success">
                  <i class="mdi mdi-whatsapp"></i> {{ $hampers->client->whatsapp_number }}
                </a>
              </td>
            </tr>
            @if($hampers->client->address)
            <tr>
              <td class="font-weight-bold">Alamat</td>
              <td><small>{{ $hampers->client->address }}</small></td>
            </tr>
            @endif
            <tr>
              <td class="font-weight-bold">Tahun</td>
              <td><span class="badge badge-primary">{{ $hampers->year }}</span></td>
            </tr>
          </table>
          <hr>
          <a href="{{ route('crm.clients.show', $hampers->client_id) }}" class="btn btn-info btn-sm btn-block">
            <i class="mdi mdi-account-details mr-1"></i> Lihat Detail Client
          </a>
        </div>
      </div>
    </div>
  </div>
@endsection