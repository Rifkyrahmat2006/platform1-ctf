@extends('template.admin.sidebar')

@section('sidebar-menu')
  {{-- Dashboard --}}
  @can('internship.dashboard.intern')
  <li class="nav-item {{ request()->routeIs('internship.intern.dashboard') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.intern.dashboard') }}">
      <i class="mdi mdi-view-dashboard"></i>
      <span>Dashboard</span></a>
  </li>
  @endcan

  <!-- My Internship Section -->
  <hr class="sidebar-divider">
  <div class="sidebar-heading">
    Magang Saya
  </div>

  {{-- Available Positions --}}
  @can('internship.positions.view')
  <li class="nav-item {{ request()->routeIs('internship.intern.applications.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.intern.applications.positions') }}">
      <i class="mdi mdi-briefcase-search"></i>
      <span>Posisi Tersedia</span></a>
  </li>
  @endcan

  {{-- My Application --}}
  @can('internship.applications.view-own')
  <li class="nav-item {{ request()->routeIs('internship.intern.applications.index') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.intern.applications.index') }}">
      <i class="mdi mdi-file-document"></i>
      <span>Lamaran Saya</span></a>
  </li>
  @endcan

  <hr class="sidebar-divider">
  <div class="sidebar-heading">
    Aktivitas
  </div>

  {{-- Attendance --}}
  @can('internship.attendances.view-own')
  <li class="nav-item {{ request()->routeIs('internship.intern.attendances.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.intern.attendances.index') }}">
      <i class="mdi mdi-calendar-check"></i>
      <span>Kehadiran</span></a>
  </li>
  @endcan

  {{-- Tasks --}}
  @can('internship.tasks.view-own')
  <li class="nav-item {{ request()->routeIs('internship.intern.tasks.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.intern.tasks.index') }}">
      <i class="mdi mdi-clipboard-list"></i>
      <span>Tugas</span></a>
  </li>
  @endcan

  {{-- Logbooks --}}
  @can('internship.logbooks.view-own')
  <li class="nav-item {{ request()->routeIs('internship.intern.logbooks.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.intern.logbooks.index') }}">
      <i class="mdi mdi-book-open-page-variant"></i>
      <span>Logbook</span></a>
  </li>
  @endcan

  <hr class="sidebar-divider">
  <div class="sidebar-heading">
    Hasil
  </div>

  {{-- Evaluations --}}
  @can('internship.evaluations.view-own')
  <li class="nav-item {{ request()->routeIs('internship.intern.evaluations.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.intern.evaluations.index') }}">
      <i class="mdi mdi-chart-line"></i>
      <span>Evaluasi</span></a>
  </li>
  @endcan

  {{-- Certificates --}}
  @can('internship.certificates.view-own')
  <li class="nav-item {{ request()->routeIs('internship.intern.certificates.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.intern.certificates.index') }}">
      <i class="mdi mdi-certificate"></i>
      <span>Sertifikat</span></a>
  </li>
  @endcan
@endsection
