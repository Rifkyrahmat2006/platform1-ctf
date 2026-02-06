@extends('template.admin.master')

@section('headmeta')
<style>
.module-card {
    border: 1px solid #e3e6f0;
    border-radius: 8px;
    margin-bottom: 1rem;
}
.module-header {
    background: linear-gradient(135deg, #1cc88a 0%, #17a673 100%);
    color: white;
    padding: 10px 15px;
    border-radius: 7px 7px 0 0;
    cursor: pointer;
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
.permission-badge {
    background: white;
    border: 1px solid #1cc88a;
    border-radius: 20px;
    padding: 5px 12px;
    margin: 3px;
    display: inline-block;
    font-size: 12px;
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
            <i class="fas fa-user-tag mr-2"></i>Detail Role: {{ $role->name }}
        </h1>
        <div>
            <a href="{{ route('rbac.roles.edit', $role) }}" class="btn btn-warning btn-sm shadow-sm">
                <i class="fas fa-edit fa-sm mr-1"></i> Edit
            </a>
            <a href="{{ route('rbac.roles.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card shadow mb-4 border-left-success">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Informasi Role</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-user-tag fa-2x"></i>
                        </div>
                    </div>
                    
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted">Nama</td>
                            <td><strong>{{ $role->name }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Guard</td>
                            <td><span class="badge badge-secondary">{{ $role->guard_name }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Total Permissions</td>
                            <td><span class="badge badge-info">{{ count($rolePermissions) }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Total Users</td>
                            <td><span class="badge badge-success">{{ $role->users()->count() }}</span></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Users with this role -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-users mr-1"></i>Users dengan Role ini
                    </h6>
                </div>
                <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                    @php $roleUsers = $role->users()->take(10)->get(); @endphp
                    @forelse($roleUsers as $user)
                    <div class="d-flex align-items-center mb-2 pb-2 border-bottom">
                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center mr-2" 
                             style="width: 35px; height: 35px; font-size: 14px;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <strong class="d-block">{{ $user->name }}</strong>
                            <small class="text-muted">{{ $user->email }}</small>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-center mb-0">Belum ada user dengan role ini</p>
                    @endforelse
                    @if($role->users()->count() > 10)
                    <div class="text-center mt-2">
                        <a href="{{ route('rbac.users.index') }}?role={{ $role->id }}" class="btn btn-sm btn-outline-success">
                            Lihat Semua ({{ $role->users()->count() }})
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Permissions yang Dimiliki</h6>
                </div>
                <div class="card-body">
                    @forelse($modules as $module)
                    @php
                        $modulePermIds = $module->permissions->pluck('id')->toArray();
                        $selectedInModule = array_intersect($modulePermIds, $rolePermissions);
                        
                        // Group permissions by submodule
                        $groupedPermissions = $module->permissions->groupBy(function($perm) {
                            $parts = explode('.', $perm->name);
                            array_pop($parts); // Remove action
                            return implode('.', $parts);
                        });
                    @endphp
                    @if(count($selectedInModule) > 0)
                    <div class="module-card">
                        <div class="module-header d-flex justify-content-between align-items-center">
                            <div>
                                <i class="{{ $module->icon ?: 'fas fa-cube' }} mr-2"></i>
                                <strong>{{ $module->name }}</strong>
                            </div>
                            <span class="badge badge-light">
                                {{ count($selectedInModule) }}/{{ $module->permissions->count() }}
                            </span>
                        </div>
                        <div class="module-body">
                            @foreach($groupedPermissions as $submoduleName => $permissions)
                            @php
                                $submoduleSelectedCount = $permissions->filter(function($p) use ($rolePermissions) {
                                    return in_array($p->id, $rolePermissions);
                                })->count();
                            @endphp
                            @if($submoduleSelectedCount > 0)
                            <div class="submodule-card">
                                <div class="submodule-header d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-folder-open text-success mr-1"></i>
                                        <strong class="text-dark">{{ $submoduleName }}</strong>
                                    </div>
                                    <span class="badge badge-secondary">{{ $submoduleSelectedCount }}/{{ $permissions->count() }}</span>
                                </div>
                                <div class="submodule-body">
                                    @foreach($permissions as $permission)
                                        @if(in_array($permission->id, $rolePermissions))
                                        <span class="permission-badge">
                                            <i class="fas fa-check text-success mr-1"></i>
                                            {{ Arr::last(explode('.', $permission->name)) }}
                                        </span>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            @endif
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @empty
                    <div class="text-center py-4">
                        <i class="fas fa-key fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada permission yang diberikan ke role ini</p>
                    </div>
                    @endforelse

                    @if(count($rolePermissions) == 0)
                    <div class="text-center py-4">
                        <i class="fas fa-key fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada permission yang diberikan ke role ini</p>
                        <a href="{{ route('rbac.roles.edit', $role) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus mr-1"></i>Tambah Permissions
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
