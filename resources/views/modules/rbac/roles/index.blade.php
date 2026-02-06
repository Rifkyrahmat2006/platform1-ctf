@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.rbac')
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-tag mr-2"></i>Manajemen Role
        </h1>
        <a href="{{ route('rbac.roles.create') }}" class="btn btn-success btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm mr-1"></i> Tambah Role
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

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('rbac.roles.index') }}" class="row">
                <div class="col-md-6">
                    <div class="form-group mb-0">
                        <input type="text" name="search" class="form-control form-control-sm" 
                               placeholder="Cari role..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success btn-sm btn-block">
                        <i class="fas fa-search mr-1"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Roles Grid -->
    <div class="row">
        @forelse($roles as $role)
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow h-100 border-left-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="font-weight-bold text-success mb-1">{{ $role->name }}</h5>
                            <span class="badge badge-secondary">{{ $role->guard_name }}</span>
                        </div>
                        @if($role->name === 'Super Admin')
                        <span class="badge badge-danger">
                            <i class="fas fa-crown mr-1"></i>Super
                        </span>
                        @endif
                    </div>

                    <div class="row text-center mb-3">
                        <div class="col-6">
                            <div class="border rounded py-2">
                                <h4 class="mb-0 font-weight-bold text-info">{{ $role->permissions_count }}</h4>
                                <small class="text-muted">Permissions</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded py-2">
                                <h4 class="mb-0 font-weight-bold text-success">{{ $role->users_count }}</h4>
                                <small class="text-muted">Users</small>
                            </div>
                        </div>
                    </div>

                    <div class="btn-group w-100" role="group">
                        <a href="{{ route('rbac.roles.show', $role) }}" class="btn btn-info btn-sm" title="Lihat">
                            <i class="fas fa-eye mr-1"></i>Lihat
                        </a>
                        <a href="{{ route('rbac.roles.edit', $role) }}" class="btn btn-warning btn-sm" title="Edit">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                        @if($role->name !== 'Super Admin')
                        <a href="{{ route('rbac.roles.clone', $role) }}" class="btn btn-secondary btn-sm" title="Clone">
                            <i class="fas fa-copy"></i>
                        </a>
                        @if($role->users_count == 0)
                        <form action="{{ route('rbac.roles.destroy', $role) }}" method="POST" class="d-inline" 
                              onsubmit="return confirm('Yakin ingin menghapus role ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <i class="fas fa-user-tag fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada role</p>
                    <a href="{{ route('rbac.roles.create') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-plus mr-1"></i>Tambah Role Pertama
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $roles->withQueryString()->links() }}
    </div>
</div>
@endsection
