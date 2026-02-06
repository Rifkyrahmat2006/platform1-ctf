@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.rbac')
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-cubes mr-2"></i>Tambah Modul
        </h1>
        <a href="{{ route('rbac.modules.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Form Tambah Modul</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('rbac.modules.store') }}" method="POST">
                        @csrf

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Nama Modul <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name') }}" placeholder="Contoh: Internship Management" required>
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Slug <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" 
                                       value="{{ old('slug') }}" placeholder="Contoh: internship" required>
                                @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Slug unik untuk identifikasi modul (huruf kecil, tanpa spasi)</small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Icon</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="icon-preview">
                                            <i class="fas fa-cube"></i>
                                        </span>
                                    </div>
                                    <input type="text" name="icon" class="form-control @error('icon') is-invalid @enderror" 
                                           value="{{ old('icon') }}" placeholder="Contoh: fas fa-graduation-cap" id="icon-input">
                                </div>
                                @error('icon')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    Gunakan class icon dari <a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a> 
                                    atau <a href="https://materialdesignicons.com/" target="_blank">Material Design Icons</a>
                                </small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Deskripsi</label>
                            <div class="col-md-9">
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                          rows="3" placeholder="Deskripsi singkat modul...">{{ old('description') }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Urutan</label>
                            <div class="col-md-9">
                                <input type="number" name="order" class="form-control @error('order') is-invalid @enderror" 
                                       value="{{ old('order', 0) }}" min="0">
                                @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Urutan tampilan modul (angka kecil = lebih awal)</small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Status</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" 
                                           {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_active">Modul Aktif</label>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="form-group row mb-0">
                            <div class="col-md-9 offset-md-3">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save mr-1"></i>Simpan Modul
                                </button>
                                <a href="{{ route('rbac.modules.index') }}" class="btn btn-secondary">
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
                        <i class="fas fa-info-circle mr-1"></i>Informasi
                    </h6>
                </div>
                <div class="card-body">
                    <p class="small text-muted">
                        Modul digunakan untuk mengelompokkan permissions berdasarkan fitur atau bagian sistem.
                    </p>
                    <hr>
                    <h6 class="font-weight-bold">Contoh Icon:</h6>
                    <ul class="list-unstyled small">
                        <li><code>fas fa-users</code> - <i class="fas fa-users"></i> Users</li>
                        <li><code>fas fa-graduation-cap</code> - <i class="fas fa-graduation-cap"></i> Internship</li>
                        <li><code>fas fa-cogs</code> - <i class="fas fa-cogs"></i> Settings</li>
                        <li><code>fas fa-chart-bar</code> - <i class="fas fa-chart-bar"></i> Reports</li>
                        <li><code>fas fa-file-alt</code> - <i class="fas fa-file-alt"></i> Documents</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('footjs')
<script>
document.getElementById('icon-input').addEventListener('input', function() {
    const iconClass = this.value || 'fas fa-cube';
    document.querySelector('#icon-preview i').className = iconClass;
});

// Auto-generate slug from name
document.querySelector('input[name="name"]').addEventListener('input', function() {
    const slug = this.value
        .toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-');
    document.querySelector('input[name="slug"]').value = slug;
});
</script>
@endsection
