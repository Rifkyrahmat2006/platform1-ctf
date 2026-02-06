@extends('template.admin.sidebar')

@section('sidebar-menu')
  <!-- Digital Marketing Section -->
  <hr class="sidebar-divider">
  <div class="sidebar-heading">
    Digital Marketing
  </div>

  {{-- Content Plan --}}
  @can('content-plan.view')
  <li class="nav-item {{ request()->routeIs('digital-marketing.content-plan.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('digital-marketing.content-plan.index') }}">
      <i class="mdi mdi-calendar-text"></i>
      <span>Content Plan</span>
    </a>
  </li>

  {{-- Kalender --}}
  <li class="nav-item {{ request()->routeIs('digital-marketing.content-plan.calendar') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('digital-marketing.content-plan.calendar') }}">
      <i class="mdi mdi-calendar-month"></i>
      <span>Kalender</span>
    </a>
  </li>
  @endcan

  <!-- Reference Data Section -->
  <hr class="sidebar-divider">
  <div class="sidebar-heading">
    Master Data
  </div>

  @php $collapse = 'RefData' @endphp
  @canany(['brand.view', 'channel.view', 'content-type.view', 'content-pillar.view', 'content-status.view'])
  <li class="nav-item {{ request()->routeIs('digital-marketing.channel.*') || request()->routeIs('digital-marketing.content-type.*') || request()->routeIs('digital-marketing.content-pillar.*') || request()->routeIs('digital-marketing.content-status.*') || request()->routeIs('digital-marketing.brand.*') ? 'active' : '' }}">
    <a class="nav-link {{ request()->routeIs('digital-marketing.channel.*') || request()->routeIs('digital-marketing.content-type.*') || request()->routeIs('digital-marketing.content-pillar.*') || request()->routeIs('digital-marketing.content-status.*') || request()->routeIs('digital-marketing.brand.*') ? '' : 'collapsed' }}" 
       data-toggle="collapse"
       data-target="#collapse{{ $collapse }}" 
       href="#"
       aria-expanded="{{ request()->routeIs('digital-marketing.channel.*') || request()->routeIs('digital-marketing.content-type.*') || request()->routeIs('digital-marketing.content-pillar.*') || request()->routeIs('digital-marketing.content-status.*') || request()->routeIs('digital-marketing.brand.*') ? 'true' : 'false' }}"
       aria-controls="collapse{{ $collapse }}">
      <i class="mdi mdi-cog"></i>
      <span>Pengaturan</span>
    </a>
    <div class="collapse {{ request()->routeIs('digital-marketing.channel.*') || request()->routeIs('digital-marketing.content-type.*') || request()->routeIs('digital-marketing.content-pillar.*') || request()->routeIs('digital-marketing.content-status.*') || request()->routeIs('digital-marketing.brand.*') ? 'show' : '' }}" 
         id="collapse{{ $collapse }}"
         data-parent="#accordionSidebar" 
         aria-labelledby="heading{{ $collapse }}" 
         style="">
      <div class="bg-white py-2 collapse-inner rounded">
        <h6 class="collapse-header">Master Data</h6>
        @can('brand.view')
        <a class="collapse-item {{ request()->routeIs('digital-marketing.brand.*') ? 'active' : '' }}"
           href="{{ route('digital-marketing.brand.index') }}">
          <i class="mdi mdi-tag"></i>
          <span>Brand</span>
        </a>
        @endcan
        @can('channel.view')
        <a class="collapse-item {{ request()->routeIs('digital-marketing.channel.*') ? 'active' : '' }}"
           href="{{ route('digital-marketing.channel.index') }}">
          <i class="mdi mdi-share-variant"></i>
          <span>Channel</span>
        </a>
        @endcan
        @can('content-type.view')
        <a class="collapse-item {{ request()->routeIs('digital-marketing.content-type.*') ? 'active' : '' }}"
           href="{{ route('digital-marketing.content-type.index') }}">
          <i class="mdi mdi-file-multiple"></i>
          <span>Tipe Content</span>
        </a>
        @endcan
        @can('content-pillar.view')
        <a class="collapse-item {{ request()->routeIs('digital-marketing.content-pillar.*') ? 'active' : '' }}"
           href="{{ route('digital-marketing.content-pillar.index') }}">
          <i class="mdi mdi-pillar"></i>
          <span>Content Pillar</span>
        </a>
        @endcan
        @can('content-status.view')
        <a class="collapse-item {{ request()->routeIs('digital-marketing.content-status.*') ? 'active' : '' }}"
           href="{{ route('digital-marketing.content-status.index') }}">
          <i class="mdi mdi-flag"></i>
          <span>Status Content</span>
        </a>
        @endcan
      </div>
    </div>
  </li>
  @endcanany
@endsection
