@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.rbac')
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-key mr-2"></i>Tambah Permission
        </h1>
        <a href="{{ route('rbac.permissions.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Form Tambah Permission</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('rbac.permissions.store') }}" method="POST">
                        @csrf

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Nama Permission <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name') }}" placeholder="Contoh: users.create" required>
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Format: <code>modul.aksi</code> (contoh: users.create, roles.edit)</small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Modul</label>
                            <div class="col-md-9">
                                <select name="module_id" class="form-control @error('module_id') is-invalid @enderror">
                                    <option value="">-- Tidak ada modul --</option>
                                    @foreach($modules as $module)
                                    <option value="{{ $module->id }}" 
                                            {{ old('module_id', request('module_id')) == $module->id ? 'selected' : '' }}>
                                        {{ $module->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('module_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Deskripsi</label>
                            <div class="col-md-9">
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                          rows="2" placeholder="Deskripsi singkat permission...">{{ old('description') }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Guard <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <select name="guard_name" class="form-control @error('guard_name') is-invalid @enderror" required>
                                    <option value="web" {{ old('guard_name', 'web') == 'web' ? 'selected' : '' }}>web</option>
                                    <option value="api" {{ old('guard_name') == 'api' ? 'selected' : '' }}>api</option>
                                </select>
                                @error('guard_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr>

                        <div class="form-group row mb-0">
                            <div class="col-md-9 offset-md-3">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save mr-1"></i>Simpan Permission
                                </button>
                                <a href="{{ route('rbac.permissions.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times mr-1"></i>Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-info-circle mr-1"></i>Panduan Penamaan
                    </h6>
                </div>
                <div class="card-body small">
                    <p>Gunakan format konsisten untuk nama permission:</p>
                    <ul class="mb-3">
                        <li><code>modul.view</code> - Lihat data</li>
                        <li><code>modul.create</code> - Buat data baru</li>
                        <li><code>modul.edit</code> - Edit data</li>
                        <li><code>modul.delete</code> - Hapus data</li>
                        <li><code>modul.export</code> - Export data</li>
                        <li><code>modul.approve</code> - Approve/Reject</li>
                    </ul>
                    <hr>
                    <p class="mb-0"><strong>Contoh:</strong></p>
                    <ul class="mb-0">
                        <li><code>users.view</code></li>
                        <li><code>users.create</code></li>
                        <li><code>internship.applications.approve</code></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
