@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.rbac')
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-cubes mr-2"></i>Edit Modul
        </h1>
        <a href="{{ route('rbac.modules.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Form Edit Modul</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('rbac.modules.update', $module) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Nama Modul <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $module->name) }}" placeholder="Contoh: Internship Management" required>
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Slug <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" 
                                       value="{{ old('slug', $module->slug) }}" placeholder="Contoh: internship" required>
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
                                            <i class="{{ $module->icon ?: 'fas fa-cube' }}"></i>
                                        </span>
                                    </div>
                                    <input type="text" name="icon" class="form-control @error('icon') is-invalid @enderror" 
                                           value="{{ old('icon', $module->icon) }}" placeholder="Contoh: fas fa-graduation-cap" id="icon-input">
                                </div>
                                @error('icon')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Deskripsi</label>
                            <div class="col-md-9">
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                          rows="3" placeholder="Deskripsi singkat modul...">{{ old('description', $module->description) }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Urutan</label>
                            <div class="col-md-9">
                                <input type="number" name="order" class="form-control @error('order') is-invalid @enderror" 
                                       value="{{ old('order', $module->order) }}" min="0">
                                @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Status</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" 
                                           {{ old('is_active', $module->is_active) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_active">Modul Aktif</label>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="form-group row mb-0">
                            <div class="col-md-9 offset-md-3">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save mr-1"></i>Update Modul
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
            <div class="card shadow mb-4 border-left-info">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-info-circle mr-1"></i>Informasi Modul
                    </h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted">ID</td>
                            <td><strong>{{ $module->id }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Permissions</td>
                            <td><span class="badge badge-info">{{ $module->permissions()->count() }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Dibuat</td>
                            <td>{{ $module->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Diupdate</td>
                            <td>{{ $module->updated_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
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
</script>
@endsection
