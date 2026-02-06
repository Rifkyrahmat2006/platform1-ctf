@extends('template.login.master')

@section('title')
Pilih Sistem
@endsection

@php
    use App\Models\Rbac\Module;
    $user = Auth::user();
@endphp

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-10">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h3 class="mb-2 font-weight-bold text-primary">Selamat Datang, {{ $user->name }}!</h3>
                        <p class="text-muted">Pilih salah satu sistem yang ingin Anda akses</p>
                    </div>
                    <div class="row">
                        <!-- Admin Website -->
                        @if(Module::userHasAccessToModule($user, 'admin-website'))
                        <div class="col-lg-4 col-md-6 mb-4">
                            <a href="{{ route('dashboard.index') }}" class="text-decoration-none">
                                <div class="card border-left-primary shadow h-100 py-2 hover-card">
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <i class="fas fa-tachometer-alt fa-3x text-primary"></i>
                                        </div>
                                        <h5 class="font-weight-bold text-gray-800">Admin Website</h5>
                                        <p class="small text-muted mb-0">Dashboard & Manajemen Konten</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endif

                        <!-- Digital Marketing -->
                        @if(Module::userHasAccessToModule($user, 'digital-marketing'))
                        <div class="col-lg-4 col-md-6 mb-4">
                            <a href="{{ route('digital-marketing.index') }}" class="text-decoration-none">
                                <div class="card border-left-success shadow h-100 py-2 hover-card">
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <i class="fas fa-bullhorn fa-3x text-success"></i>
                                        </div>
                                        <h5 class="font-weight-bold text-gray-800">Digital Marketing</h5>
                                        <p class="small text-muted mb-0">Content Plan & Kampanye Digital</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endif

                        <!-- CRM -->
                        @if(Module::userHasAccessToModule($user, 'crm'))
                        <div class="col-lg-4 col-md-6 mb-4">
                            <a href="{{ route('crm.index') }}" class="text-decoration-none">
                                <div class="card border-left-warning shadow h-100 py-2 hover-card">
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <i class="fas fa-users fa-3x text-warning"></i>
                                        </div>
                                        <h5 class="font-weight-bold text-gray-800">CRM</h5>
                                        <p class="small text-muted mb-0">Customer Relationship Management</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endif

                        <!-- Internship -->
                        @if(Module::userHasAccessToModule($user, 'internship'))
                        <div class="col-lg-4 col-md-6 mb-4">
                            <a href="{{ route('internship.admin.dashboard') }}" class="text-decoration-none">
                                <div class="card border-left-info shadow h-100 py-2 hover-card">
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <i class="fas fa-graduation-cap fa-3x text-info"></i>
                                        </div>
                                        <h5 class="font-weight-bold text-gray-800">Internship</h5>
                                        <p class="small text-muted mb-0">Manajemen Program Magang</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endif

                        <!-- Sales / Penjualan -->
                        @if(Module::userHasAccessToModule($user, 'sales'))
                        <div class="col-lg-4 col-md-6 mb-4">
                            <a href="{{ route('sales.index') }}" class="text-decoration-none">
                                <div class="card border-left-success shadow h-100 py-2 hover-card">
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <i class="fas fa-shopping-cart fa-3x text-success"></i>
                                        </div>
                                        <h5 class="font-weight-bold text-gray-800">Penjualan</h5>
                                        <p class="small text-muted mb-0">Manajemen Penjualan & Order</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endif

                        <!-- RBAC Access Control - Only Super Admin -->
                        @role('Super Admin')
                        <div class="col-lg-4 col-md-6 mb-4">
                            <a href="{{ route('rbac.modules.index') }}" class="text-decoration-none">
                                <div class="card border-left-danger shadow h-100 py-2 hover-card">
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <i class="fas fa-shield-alt fa-3x text-danger"></i>
                                        </div>
                                        <h5 class="font-weight-bold text-gray-800">Access Control</h5>
                                        <p class="small text-muted mb-0">Role & Permission Management</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endrole
                    </div>

                    <div class="row mt-4">
                        <div class="col-12 text-center">
                            <a href="{{ route('logout') }}" class="btn btn-secondary btn-sm" 
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-1"></i> Keluar
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-card {
    transition: all 0.3s ease;
    cursor: pointer;
}

.hover-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
}

.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}

.border-left-danger {
    border-left: 0.25rem solid #e74a3b !important;
}
</style>
@endsection
