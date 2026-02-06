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
.permission-item.from-role {
    background-color: #e3f2fd;
    border-color: #36b9cc;
}
.permission-item.direct {
    background-color: #e8f5e9;
    border-color: #1cc88a;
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
            <i class="fas fa-user-cog mr-2"></i>Kelola: {{ $user->name }}
        </h1>
        <a href="{{ route('rbac.users.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <div class="row">
        <!-- User Info -->
        <div class="col-lg-4">
            <div class="card shadow mb-4 border-left-success">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Informasi User</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px; font-size: 32px;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    </div>
                    
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted">Nama</td>
                            <td><strong>{{ $user->name }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Email</td>
                            <td>{{ $user->email }}</td>
                        </tr>
                        @if($user->username)
                        <tr>
                            <td class="text-muted">Username</td>
                            <td>{{ $user->username }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="text-muted">Status</td>
                            <td>
                                @if($user->is_active)
                                <span class="badge badge-success">Aktif</span>
                                @else
                                <span class="badge badge-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- User Roles -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-user-tag mr-1"></i>Roles User
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('rbac.users.update-roles', $user) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            @foreach($roles as $role)
                            <div class="col-12 mb-2">
                                <div class="role-card border rounded p-2 {{ $user->hasRole($role) ? 'selected' : '' }}">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input role-checkbox" 
                                               id="role-{{ $role->id }}" 
                                               name="roles[]" 
                                               value="{{ $role->id }}"
                                               {{ $user->hasRole($role) ? 'checked' : '' }}>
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

                        <button type="submit" class="btn btn-success btn-block mt-3">
                            <i class="fas fa-save mr-1"></i>Simpan Roles
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Permissions -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-key mr-1"></i>Direct Permissions (Khusus User Ini)
                    </h6>
                    <div>
                        <span class="badge badge-info mr-2">
                            {{ count($userDirectPermissions) }} direct
                        </span>
                        <span class="badge badge-secondary">
                            {{ count($userAllPermissions) }} total
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="alert alert-info small mb-4">
                        <i class="fas fa-info-circle mr-1"></i>
                        <strong>Direct Permissions</strong> adalah permission yang diberikan langsung ke user ini, 
                        terpisah dari permission yang didapat dari roles.
                        <br>
                        <span class="badge badge-info">Biru</span> = dari Role &nbsp;
                        <span class="badge badge-success">Hijau</span> = Direct Permission
                    </div>

                    <form action="{{ route('rbac.users.update-permissions', $user) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <button type="button" class="btn btn-success btn-sm" id="select-all-direct">
                                <i class="fas fa-check-double mr-1"></i>Pilih Semua
                            </button>
                            <button type="button" class="btn btn-secondary btn-sm" id="deselect-all-direct">
                                <i class="fas fa-times mr-1"></i>Hapus Semua
                            </button>
                        </div>

                        @forelse($modules as $module)
                        @php
                            $modulePermIds = $module->permissions->pluck('id')->toArray();
                            $hasPermInModule = count(array_intersect($modulePermIds, $userAllPermissions)) > 0;
                            $directInModule = array_intersect($modulePermIds, $userDirectPermissions);
                            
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
                                    <span class="badge badge-light ml-2">{{ count($directInModule) }}/{{ $module->permissions->count() }}</span>
                                </div>
                                <div>
                                    <label class="mb-0" onclick="event.stopPropagation();">
                                        <input type="checkbox" class="module-select-all mr-1" data-module="{{ $module->id }}">
                                        <small>Pilih Semua</small>
                                    </label>
                                    <i class="fas fa-chevron-down ml-2"></i>
                                </div>
                            </div>
                            <div class="collapse {{ $hasPermInModule ? 'show' : '' }}" id="module-{{ $module->id }}">
                                <div class="module-body">
                                    @foreach($groupedPermissions as $submoduleName => $permissions)
                                    @php
                                        $submodulePermIds = $permissions->pluck('id')->toArray();
                                        $directInSubmodule = array_intersect($submodulePermIds, $userDirectPermissions);
                                        $allSubSelected = count($directInSubmodule) === count($submodulePermIds);
                                    @endphp
                                    <div class="submodule-card">
                                        <div class="submodule-header d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="fas fa-folder-open text-success mr-1"></i>
                                                <strong class="text-dark">{{ $submoduleName }}</strong>
                                                <span class="badge badge-secondary ml-1">{{ count($directInSubmodule) }}/{{ $permissions->count() }}</span>
                                            </div>
                                            <label class="mb-0 small" style="cursor:pointer;">
                                                <input type="checkbox" class="submodule-select-all mr-1" 
                                                       data-submodule="{{ Str::slug($submoduleName) }}" 
                                                       data-module="{{ $module->id }}" 
                                                       {{ $allSubSelected ? 'checked' : '' }}>
                                                Pilih Semua
                                            </label>
                                        </div>
                                        <div class="submodule-body">
                                            <div class="row">
                                                @foreach($permissions as $permission)
                                                @php 
                                                    $isDirect = in_array($permission->id, $userDirectPermissions);
                                                    $isFromRole = in_array($permission->id, $userAllPermissions) && !$isDirect;
                                                @endphp
                                                <div class="col-md-6 col-lg-4">
                                                    <div class="permission-item {{ $isDirect ? 'direct' : ($isFromRole ? 'from-role' : '') }}">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input permission-checkbox" 
                                                                   id="perm-{{ $permission->id }}" 
                                                                   name="permissions[]" 
                                                                   value="{{ $permission->id }}"
                                                                   data-module="{{ $module->id }}"
                                                                   data-submodule="{{ Str::slug($submoduleName) }}"
                                                                   {{ $isDirect ? 'checked' : '' }}>
                                                            <label class="custom-control-label" for="perm-{{ $permission->id }}">
                                                                <span class="badge badge-light">{{ Arr::last(explode('.', $permission->name)) }}</span>
                                                                @if($isFromRole)
                                                                <i class="fas fa-user-tag text-info" title="Dari Role"></i>
                                                                @endif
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

                        <div class="mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save mr-1"></i>Simpan Direct Permissions
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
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

// Select all direct permissions
document.getElementById('select-all-direct').addEventListener('click', function() {
    document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = true);
    document.querySelectorAll('.module-select-all').forEach(cb => cb.checked = true);
});

// Deselect all direct permissions
document.getElementById('deselect-all-direct').addEventListener('click', function() {
    document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = false);
    document.querySelectorAll('.module-select-all').forEach(cb => cb.checked = false);
});

// Module select all
document.querySelectorAll('.module-select-all').forEach(function(moduleCheckbox) {
    moduleCheckbox.addEventListener('change', function() {
        const moduleId = this.dataset.module;
        document.querySelectorAll(`.permission-checkbox[data-module="${moduleId}"]`).forEach(cb => {
            cb.checked = this.checked;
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
    });
});
</script>
@endsection
