@extends('template.admin.sidebar')

@section('sidebar-menu')

  <!-- CRM Section -->
  <hr class="sidebar-divider">
  <div class="sidebar-heading">
    CRM Module
  </div>

  @can('crm.overview.view')
  <li class="nav-item {{ request()->routeIs('crm.index') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('crm.index') }}">
      <i class="mdi mdi-chart-box"></i>
      <span>Overview</span>
    </a>
  </li>
  @endcan

  @can('crm.leads.view')
  <li class="nav-item {{ request()->routeIs('crm.leads.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('crm.leads.index') }}">
      <i class="mdi mdi-account-multiple-plus"></i>
      <span>Leads</span>
    </a>
  </li>
  @endcan

  @can('crm.clients.view')
  <li class="nav-item {{ request()->routeIs('crm.clients.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('crm.clients.index') }}">
      <i class="mdi mdi-account-group"></i>
      <span>Clients</span>
    </a>
  </li>
  @endcan

  @can('crm.projects.view')
  <li class="nav-item {{ request()->routeIs('crm.projects.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('crm.projects.index') }}">
      <i class="mdi mdi-briefcase"></i>
      <span>Projects</span>
    </a>
  </li>
  @endcan

  @can('crm.positions.view')
  <li class="nav-item {{ request()->routeIs('crm.positions.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('crm.positions.index') }}">
      <i class="mdi mdi-account-tie"></i>
      <span>Posisi PIC</span>
    </a>
  </li>
  @endcan

  <!-- Settings Section -->
  <hr class="sidebar-divider">
  <div class="sidebar-heading">
    Settings
  </div>

  @can('crm.services.view')
  <li class="nav-item {{ request()->routeIs('crm.services.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('crm.services.index') }}">
      <i class="mdi mdi-tag-multiple"></i>
      <span>Kategori Service</span>
    </a>
  </li>
  @endcan

  @can('crm.whatsapp-templates.view')
  <li class="nav-item {{ request()->routeIs('crm.whatsapp-templates.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('crm.whatsapp-templates.index') }}">
      <i class="mdi mdi-whatsapp"></i>
      <span>WhatsApp Templates</span>
    </a>
  </li>
  @endcan

  @can('crm.hampers.view')
  <li class="nav-item {{ request()->routeIs('crm.hampers.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('crm.hampers.index') }}">
      <i class="mdi mdi-gift"></i>
      <span>Hampers Tracking</span>
    </a>
  </li>
  @endcan
@endsection