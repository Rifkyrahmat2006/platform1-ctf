@extends('template.admin.sidebar')

@section('sidebar-menu')
  <!-- Internship Management Section -->
  <hr class="sidebar-divider">
  <div class="sidebar-heading">
    Internship Management
  </div>

  {{-- Dashboard Internship --}}
  @can('internship.dashboard.admin')
  <li class="nav-item {{ request()->routeIs('internship.admin.dashboard') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.admin.dashboard') }}">
      <i class="mdi mdi-view-dashboard-variant"></i>
      <span>Dashboard Magang</span></a>
  </li>
  @endcan

  {{-- Internship Reasons --}}
  @can('internship.reasons.view')
  <li class="nav-item {{ request()->routeIs('internship.admin.reasons.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.admin.reasons.index') }}">
      <i class="mdi mdi-star"></i>
      <span>Alasan Magang</span></a>
  </li>
  @endcan

  {{-- Positions --}}
  @can('internship.positions.view')
  <li class="nav-item {{ request()->routeIs('internship.admin.positions.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.admin.positions.index') }}">
      <i class="mdi mdi-briefcase"></i>
      <span>Posisi Magang</span></a>
  </li>
  @endcan

  {{-- Applications --}}
  @can('internship.applications.view')
  <li class="nav-item {{ request()->routeIs('internship.admin.applications.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.admin.applications.index') }}">
      <i class="mdi mdi-file-document-multiple"></i>
      <span>Lamaran</span></a>
  </li>
  @endcan

  {{-- Placements --}}
  @can('internship.placements.view')
  <li class="nav-item {{ request()->routeIs('internship.admin.placements.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.admin.placements.index') }}">
      <i class="mdi mdi-account-multiple-check"></i>
      <span>Penempatan</span></a>
  </li>
  @endcan

  <hr class="sidebar-divider">

  {{-- Attendance --}}
  @can('internship.attendances.view')
  <li class="nav-item {{ request()->routeIs('internship.admin.attendances.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.admin.attendances.index') }}">
      <i class="mdi mdi-calendar-check"></i>
      <span>Kehadiran</span></a>
  </li>
  @endcan

  {{-- Tasks --}}
  @can('internship.tasks.view')
  <li class="nav-item {{ request()->routeIs('internship.admin.tasks.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.admin.tasks.index') }}">
      <i class="mdi mdi-clipboard-list"></i>
      <span>Tugas</span></a>
  </li>
  @endcan

  {{-- Logbooks --}}
  @can('internship.logbooks.view')
  <li class="nav-item {{ request()->routeIs('internship.admin.logbooks.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.admin.logbooks.index') }}">
      <i class="mdi mdi-book-open-page-variant"></i>
      <span>Logbook</span></a>
  </li>
  @endcan

  <hr class="sidebar-divider">

  {{-- Evaluations --}}
  @can('internship.evaluations.view')
  <li class="nav-item {{ request()->routeIs('internship.admin.evaluations.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.admin.evaluations.index') }}">
      <i class="mdi mdi-chart-line"></i>
      <span>Evaluasi</span></a>
  </li>
  @endcan

  {{-- Certificates --}}
  @can('internship.certificates.view')
  <li class="nav-item {{ request()->routeIs('internship.admin.certificates.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('internship.admin.certificates.index') }}">
      <i class="mdi mdi-certificate"></i>
      <span>Sertifikat</span></a>
  </li>
  @endcan

  {{-- Reports --}}
  @canany(['internship.reports.attendance', 'internship.reports.performance', 'internship.reports.summary'])
  @php $collapse = 'InternshipReports' @endphp
  <li class="nav-item {{ request()->routeIs('internship.admin.reports.*') ? 'active' : '' }}">
    <a class="nav-link {{ request()->routeIs('internship.admin.reports.*') ? '' : 'collapsed' }}" data-toggle="collapse"
      data-target="#collapse{{ $collapse }}" href="#"
      aria-expanded="{{ request()->routeIs('internship.admin.reports.*') ? 'true' : 'false' }}"
      aria-controls="collapse{{ $collapse }}">
      <i class="mdi mdi-file-chart"></i>
      <span>Laporan</span>
    </a>
    <div class="collapse {{ request()->routeIs('internship.admin.reports.*') ? 'show' : '' }}" id="collapse{{ $collapse }}"
      data-parent="#accordionSidebar" aria-labelledby="heading{{ $collapse }}" style="">
      <div class="bg-white py-2 collapse-inner rounded">
        <h6 class="collapse-header">Laporan</h6>
        @can('internship.reports.attendance')
        <a class="collapse-item {{ request()->routeIs('internship.admin.reports.attendance') ? 'active' : '' }}"
          href="{{ route('internship.admin.reports.attendance') }}">
          <i class="mdi mdi-calendar-check"></i>
          <span>Kehadiran</span>
        </a>
        @endcan
        @can('internship.reports.performance')
        <a class="collapse-item {{ request()->routeIs('internship.admin.reports.performance') ? 'active' : '' }}"
          href="{{ route('internship.admin.reports.performance') }}">
          <i class="mdi mdi-chart-bar"></i>
          <span>Performa</span>
        </a>
        @endcan
        @can('internship.reports.summary')
        <a class="collapse-item {{ request()->routeIs('internship.admin.reports.summary') ? 'active' : '' }}"
          href="{{ route('internship.admin.reports.summary') }}">
          <i class="mdi mdi-file-document"></i>
          <span>Ringkasan</span>
        </a>
        @endcan
      </div>
    </div>
  </li>
  @endcanany
@endsection
