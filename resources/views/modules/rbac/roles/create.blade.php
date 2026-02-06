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
.select-all-module {
    cursor: pointer;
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
            <i class="fas fa-user-tag mr-2"></i>Tambah Role
        </h1>
        <a href="{{ route('rbac.roles.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
        </a>
    </div>

    <form action="{{ route('rbac.roles.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">Informasi Role</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Nama Role <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" placeholder="Contoh: Content Editor" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Guard <span class="text-danger">*</span></label>
                            <select name="guard_name" class="form-control @error('guard_name') is-invalid @enderror" required>
                                <option value="web" {{ old('guard_name', 'web') == 'web' ? 'selected' : '' }}>web</option>
                                <option value="api" {{ old('guard_name') == 'api' ? 'selected' : '' }}>api</option>
                            </select>
                            @error('guard_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-save mr-1"></i>Simpan Role
                        </button>
                    </div>
                </div>

                <div class="card shadow mb-4 border-left-info">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-info mb-3">
                            <i class="fas fa-info-circle mr-1"></i>Statistik
                        </h6>
                        <p class="mb-1">
                            <span class="font-weight-bold" id="selected-count">0</span> 
                            <span class="text-muted">permission dipilih</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-success">Pilih Permissions</h6>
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
                                    <label class="mb-0 select-all-module" onclick="event.stopPropagation();">
                                        <input type="checkbox" class="module-select-all mr-1" data-module="{{ $module->id }}">
                                        <small>Pilih Semua</small>
                                    </label>
                                    <i class="fas fa-chevron-down ml-2"></i>
                                </div>
                            </div>
                            <div class="collapse show" id="module-{{ $module->id }}">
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
                            <p class="text-muted">Belum ada permission. Buat permission terlebih dahulu.</p>
                            <a href="{{ route('rbac.permissions.create') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-plus mr-1"></i>Tambah Permission
                            </a>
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
function updateSelectedCount() {
    const count = document.querySelectorAll('.permission-checkbox:checked').length;
    document.getElementById('selected-count').textContent = count;
}

function updatePermissionItemStyle(checkbox) {
    const item = checkbox.closest('.permission-item');
    if (checkbox.checked) {
        item.classList.add('selected');
    } else {
        item.classList.remove('selected');
    }
}

// Select all permissions
document.getElementById('select-all').addEventListener('click', function() {
    document.querySelectorAll('.permission-checkbox').forEach(cb => {
        cb.checked = true;
        updatePermissionItemStyle(cb);
    });
    document.querySelectorAll('.module-select-all').forEach(cb => cb.checked = true);
    document.querySelectorAll('.submodule-select-all').forEach(cb => cb.checked = true);
    updateSelectedCount();
});

// Deselect all permissions
document.getElementById('deselect-all').addEventListener('click', function() {
    document.querySelectorAll('.permission-checkbox').forEach(cb => {
        cb.checked = false;
        updatePermissionItemStyle(cb);
    });
    document.querySelectorAll('.module-select-all').forEach(cb => cb.checked = false);
    document.querySelectorAll('.submodule-select-all').forEach(cb => cb.checked = false);
    updateSelectedCount();
});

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
        updateSelectedCount();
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
        updateSelectedCount();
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
        updateSelectedCount();
    });
});

// Initial count
updateSelectedCount();
</script>
@endsection
