@extends('template.admin.master')

@section('headmeta')
<style>
.module-card {
    border: 1px solid #e3e6f0;
    border-radius: 8px;
    margin-bottom: 1rem;
}
.module-header {
    background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    color: white;
    padding: 10px 15px;
    border-radius: 7px 7px 0 0;
    cursor: pointer;
}
.module-header:hover {
    background: linear-gradient(135deg, #224abe 0%, #4e73df 100%);
}
.module-body {
    padding: 15px;
    background: #f8f9fc;
}
.submodule-card {
    background: white;
    border: 1px solid #e3e6f0;
    border-radius: 6px;
    margin-bottom: 10px;
}
.submodule-header {
    background: #eaecf4;
    padding: 8px 12px;
    border-radius: 5px 5px 0 0;
    border-bottom: 1px solid #e3e6f0;
}
.submodule-body {
    padding: 10px;
}
.permission-item {
    background: #f8f9fc;
    border: 1px solid #e3e6f0;
    border-radius: 5px;
    padding: 8px 12px;
    margin-bottom: 6px;
}
.permission-item:hover {
    border-color: #4e73df;
    background: #fff;
}
.permission-item.selected {
    border-color: #1cc88a;
    background-color: #f0fff4;
}
.role-card {
    transition: all 0.2s;
    cursor: pointer;
}
.role-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
.role-card.selected {
    border-color: #1cc88a;
    background-color: #f0fff4;
}
</style>
@endsection

@section('sidebar')
@include('template.sidebar.admin.rbac')
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-plus mr-2"></i>Tambah User Baru
        </h1>
        <a href="{{ route('rbac.users.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
        </a>
    </div>

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle mr-2"></i>
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <form action="{{ route('rbac.users.store') }}" method="POST">
        @csrf

        <div class="row">
            <!-- User Info -->
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">
                            <i class="fas fa-user mr-1"></i>Informasi User
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email') }}" placeholder="email@example.com" required>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" 
                                   value="{{ old('username') }}" placeholder="Username (opsional)">
                            @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="Minimal 8 karakter" required>
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Password <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control" 
                                   placeholder="Ulangi password" required>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" checked>
                                <label class="custom-control-label" for="is_active">User Aktif</label>
                            </div>
                        </div>

                        <hr>

                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-save mr-1"></i>Simpan User
                        </button>
                    </div>
                </div>

                <!-- Roles -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">
                            <i class="fas fa-user-tag mr-1"></i>Pilih Roles
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($roles as $role)
                            <div class="col-12 mb-2">
                                <div class="role-card border rounded p-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input role-checkbox" 
                                               id="role-{{ $role->id }}" 
                                               name="roles[]" 
                                               value="{{ $role->id }}"
                                               {{ in_array($role->id, old('roles', [])) ? 'checked' : '' }}>
                                        <label class="custom-control-label d-block" for="role-{{ $role->id }}">
                                            <strong>{{ $role->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $role->permissions()->count() }} permissions</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Permissions -->
            <div class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-success">
                            <i class="fas fa-key mr-1"></i>Direct Permissions (Opsional)
                        </h6>
                        <div>
                            <button type="button" class="btn btn-success btn-sm" id="select-all">
                                <i class="fas fa-check-double mr-1"></i>Pilih Semua
                            </button>
                            <button type="button" class="btn btn-secondary btn-sm" id="deselect-all">
                                <i class="fas fa-times mr-1"></i>Hapus Semua
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info small mb-4">
                            <i class="fas fa-info-circle mr-1"></i>
                            <strong>Direct Permissions</strong> adalah permission yang diberikan langsung ke user, 
                            terpisah dari permission yang didapat dari roles. Kosongkan jika tidak perlu.
                        </div>

                        @forelse($modules as $module)
                        @php
                            // Group permissions by submodule
                            $groupedPermissions = $module->permissions->groupBy(function($perm) {
                                $parts = explode('.', $perm->name);
                                array_pop($parts); // Remove action
                                return implode('.', $parts);
                            });
                        @endphp
                        <div class="module-card">
                            <div class="module-header d-flex justify-content-between align-items-center" 
                                 data-toggle="collapse" data-target="#module-{{ $module->id }}">
                                <div>
                                    <i class="{{ $module->icon ?: 'fas fa-cube' }} mr-2"></i>
                                    <strong>{{ $module->name }}</strong>
                                    <span class="badge badge-light ml-2">{{ $module->permissions->count() }}</span>
                                </div>
                                <div>
                                    <label class="mb-0" onclick="event.stopPropagation();">
                                        <input type="checkbox" class="module-select-all mr-1" data-module="{{ $module->id }}">
                                        <small>Pilih Semua</small>
                                    </label>
                                    <i class="fas fa-chevron-down ml-2"></i>
                                </div>
                            </div>
                            <div class="collapse" id="module-{{ $module->id }}">
                                <div class="module-body">
                                    @foreach($groupedPermissions as $submoduleName => $permissions)
                                    <div class="submodule-card">
                                        <div class="submodule-header d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="fas fa-folder-open text-success mr-1"></i>
                                                <strong class="text-dark">{{ $submoduleName }}</strong>
                                                <span class="badge badge-secondary ml-1">{{ $permissions->count() }}</span>
                                            </div>
                                            <label class="mb-0 small" style="cursor:pointer;">
                                                <input type="checkbox" class="submodule-select-all mr-1" 
                                                       data-submodule="{{ Str::slug($submoduleName) }}" 
                                                       data-module="{{ $module->id }}">
                                                Pilih Semua
                                            </label>
                                        </div>
                                        <div class="submodule-body">
                                            <div class="row">
                                                @foreach($permissions as $permission)
                                                <div class="col-md-6 col-lg-4">
                                                    <div class="permission-item">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input permission-checkbox" 
                                                                   id="perm-{{ $permission->id }}" 
                                                                   name="permissions[]" 
                                                                   value="{{ $permission->id }}"
                                                                   data-module="{{ $module->id }}"
                                                                   data-submodule="{{ Str::slug($submoduleName) }}"
                                                                   {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}>
                                                            <label class="custom-control-label" for="perm-{{ $permission->id }}">
                                                                <span class="badge badge-light">{{ Arr::last(explode('.', $permission->name)) }}</span>
                                                            </label>
                                                        </div>
                                                        @if($permission->description)
                                                        <small class="text-muted d-block">{{ $permission->description }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-4">
                            <i class="fas fa-key fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada permission.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('footjs')
<script>
// Role card styling
document.querySelectorAll('.role-checkbox').forEach(function(checkbox) {
    checkbox.addEventListener('change', function() {
        const card = this.closest('.role-card');
        if (this.checked) {
            card.classList.add('selected');
        } else {
            card.classList.remove('selected');
        }
    });
});

// Select all permissions
document.getElementById('select-all').addEventListener('click', function() {
    document.querySelectorAll('.permission-checkbox').forEach(cb => {
        cb.checked = true;
        updatePermissionItemStyle(cb);
    });
    document.querySelectorAll('.module-select-all').forEach(cb => cb.checked = true);
    document.querySelectorAll('.submodule-select-all').forEach(cb => cb.checked = true);
});

// Deselect all permissions
document.getElementById('deselect-all').addEventListener('click', function() {
    document.querySelectorAll('.permission-checkbox').forEach(cb => {
        cb.checked = false;
        updatePermissionItemStyle(cb);
    });
    document.querySelectorAll('.module-select-all').forEach(cb => cb.checked = false);
    document.querySelectorAll('.submodule-select-all').forEach(cb => cb.checked = false);
});

function updatePermissionItemStyle(checkbox) {
    const item = checkbox.closest('.permission-item');
    if (checkbox.checked) {
        item.classList.add('selected');
    } else {
        item.classList.remove('selected');
    }
}

// Module select all
document.querySelectorAll('.module-select-all').forEach(function(moduleCheckbox) {
    moduleCheckbox.addEventListener('change', function() {
        const moduleId = this.dataset.module;
        document.querySelectorAll(`.permission-checkbox[data-module="${moduleId}"]`).forEach(cb => {
            cb.checked = this.checked;
            updatePermissionItemStyle(cb);
        });
        document.querySelectorAll(`.submodule-select-all[data-module="${moduleId}"]`).forEach(cb => {
            cb.checked = this.checked;
        });
    });
});

// Submodule select all
document.querySelectorAll('.submodule-select-all').forEach(function(submoduleCheckbox) {
    submoduleCheckbox.addEventListener('change', function() {
        const submoduleId = this.dataset.submodule;
        const moduleId = this.dataset.module;
        document.querySelectorAll(`.permission-checkbox[data-submodule="${submoduleId}"]`).forEach(cb => {
            cb.checked = this.checked;
            updatePermissionItemStyle(cb);
        });
        // Update module checkbox
        const moduleCheckboxes = document.querySelectorAll(`.permission-checkbox[data-module="${moduleId}"]`);
        const moduleSelectAll = document.querySelector(`.module-select-all[data-module="${moduleId}"]`);
        const allChecked = Array.from(moduleCheckboxes).every(cb => cb.checked);
        moduleSelectAll.checked = allChecked;
    });
});

// Individual permission checkbox
document.querySelectorAll('.permission-checkbox').forEach(function(checkbox) {
    checkbox.addEventListener('change', function() {
        const moduleId = this.dataset.module;
        const submoduleId = this.dataset.submodule;
        
        // Update submodule checkbox
        const submoduleCheckboxes = document.querySelectorAll(`.permission-checkbox[data-submodule="${submoduleId}"]`);
        const submoduleSelectAll = document.querySelector(`.submodule-select-all[data-submodule="${submoduleId}"]`);
        if (submoduleSelectAll) {
            const allSubChecked = Array.from(submoduleCheckboxes).every(cb => cb.checked);
            submoduleSelectAll.checked = allSubChecked;
        }
        
        // Update module checkbox
        const moduleCheckboxes = document.querySelectorAll(`.permission-checkbox[data-module="${moduleId}"]`);
        const moduleSelectAll = document.querySelector(`.module-select-all[data-module="${moduleId}"]`);
        const allChecked = Array.from(moduleCheckboxes).every(cb => cb.checked);
        moduleSelectAll.checked = allChecked;
        
        updatePermissionItemStyle(this);
    });
});
</script>
@endsection
