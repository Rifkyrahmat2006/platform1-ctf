@extends('template.admin.sidebar')

@section('sidebar-menu')
  <!-- RBAC Management Section -->
  <hr class="sidebar-divider">
  <div class="sidebar-heading">
    Access Control
  </div>

  {{-- Dashboard / Overview --}}
  <li class="nav-item {{ request()->routeIs('rbac.modules.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('rbac.modules.index') }}">
      <i class="fas fa-cubes"></i>
      <span>Modul</span></a>
  </li>

  {{-- Permissions --}}
  <li class="nav-item {{ request()->routeIs('rbac.permissions.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('rbac.permissions.index') }}">
      <i class="fas fa-key"></i>
      <span>Permissions</span></a>
  </li>

  {{-- Roles --}}
  <li class="nav-item {{ request()->routeIs('rbac.roles.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('rbac.roles.index') }}">
      <i class="fas fa-user-tag"></i>
      <span>Roles</span></a>
  </li>

  {{-- User Roles --}}
  <li class="nav-item {{ request()->routeIs('rbac.users.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('rbac.users.index') }}">
      <i class="fas fa-users-cog"></i>
      <span>User & Role</span></a>
  </li>

  <hr class="sidebar-divider">
  
  {{-- Back to Main Dashboard --}}
  <li class="nav-item">
    <a class="nav-link" href="{{ route('dashboard.index') }}">
      <i class="fas fa-arrow-left"></i>
      <span>Kembali ke Dashboard</span></a>
  </li>
@endsection
