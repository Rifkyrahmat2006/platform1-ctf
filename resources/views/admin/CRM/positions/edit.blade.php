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
      <li class="breadcrumb-item"><a href="{{ route('crm.positions.index') }}">Positions</a></li>
      <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
  </div>

  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Form Edit Posisi PIC</h6>
    </div>
    <div class="card-body">
      <form action="{{ route('crm.positions.update', $position->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="name">Nama Posisi <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" 
                     id="name" name="name" value="{{ old('name', $position->name) }}" 
                     placeholder="Contoh: Project Manager" required>
              @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <small class="form-text text-muted">Nama lengkap posisi</small>
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="form-group">
              <label for="code">Kode Posisi <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('code') is-invalid @enderror" 
                     id="code" name="code" value="{{ old('code', $position->code) }}" 
                     placeholder="Contoh: PM" maxlength="10" required 
                     style="text-transform: uppercase;">
              @error('code')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <small class="form-text text-muted">Kode singkat posisi (max 10 karakter)</small>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label for="description">Deskripsi</label>
          <textarea class="form-control @error('description') is-invalid @enderror" 
                    id="description" name="description" rows="3" 
                    placeholder="Deskripsi singkat tentang posisi ini...">{{ old('description', $position->description) }}</textarea>
          @error('description')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <div class="custom-control custom-checkbox">
            <input type="checkbox" class="custom-control-input" id="is_active" 
                   name="is_active" value="1" {{ old('is_active', $position->is_active) ? 'checked' : '' }}>
            <label class="custom-control-label" for="is_active">Aktif</label>
          </div>
          <small class="form-text text-muted">Centang jika posisi ini aktif dan bisa digunakan</small>
        </div>

        <hr>

        <div class="d-flex justify-content-between">
          <a href="{{ route('crm.positions.index') }}" class="btn btn-secondary">
            <i class="mdi mdi-arrow-left"></i> Kembali
          </a>
          <button type="submit" class="btn btn-primary">
            <i class="mdi mdi-content-save"></i> Update
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@section('footjs')
  <script>
    $(document).ready(function() {
      // Auto uppercase for code input
      $('#code').on('input', function() {
        this.value = this.value.toUpperCase();
      });
    });
  </script>
@endsection