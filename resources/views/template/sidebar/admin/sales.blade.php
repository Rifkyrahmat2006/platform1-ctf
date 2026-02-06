@extends('template.admin.sidebar')

@section('sidebar-menu')
  <!-- Analytics & Reports -->
  @can('sales.reports.view')
  <li class="nav-item {{ request()->routeIs('sales.reports.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('sales.reports.index') }}" title="Sales Dashboard">
      <i class="mdi mdi-file-document-multiple"></i>
      <span>Sales Dashboard</span>
    </a>
  </li>
  @endcan

  {{-- Product Module Section --}}
  <hr class="sidebar-divider">
  <div class="sidebar-heading">
    Produk
  </div>

  <!-- Product Categories -->
  @can('sales.categories.view')
  <li class="nav-item {{ request()->routeIs('sales.categories.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('sales.categories.index') }}" title="Manage product categories">
      <i class="mdi mdi-folder-multiple"></i>
      <span>Kategori Produk</span>
    </a>
  </li>
  @endcan

  @can('sales.brand.view')
  <li class="nav-item {{ request()->routeIs('sales.brand.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('sales.brand.index') }}" title="Manage product brands">
      <i class="mdi mdi-book"></i>
      <span>Brand Produk</span>
    </a>
  </li>
  @endcan

  <!-- Products -->
  @can('sales.products.view')
  <li class="nav-item {{ request()->routeIs('sales.products.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('sales.products.index') }}" title="Manage all products">
      <i class="mdi mdi-package"></i>
      <span>Daftar Produk</span>
    </a>
  </li>
  @endcan

  <!-- Pricing & Licensing Section -->
  <hr class="sidebar-divider">
  <div class="sidebar-heading">
    Lisensi & Harga
  </div>

  <!-- License Types -->
  @can('sales.license-types.view')
  <li class="nav-item {{ request()->routeIs('sales.licenses-type.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('sales.licenses-type.index') }}" title="Manage license types">
      <i class="mdi mdi-tag-multiple"></i>
      <span>Tipe Lisensi</span>
    </a>
  </li>
  @endcan

  <!-- Product Licenses (Pricing) -->
  @can('sales.licenses.view')
  <li class="nav-item {{ request()->routeIs('sales.licenses.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('sales.licenses.index') }}" title="Configure product pricing and licenses">
      <i class="mdi mdi mdi-cash-multiple"></i>
      <span>Harga & Lisensi</span>
    </a>
  </li>
  @endcan

  <!-- Sales & Orders Section -->
  <hr class="sidebar-divider">
  <div class="sidebar-heading">
    Penjualan
  </div>

  <!-- Sales Orders -->
  @can('sales.orders.view')
  <li class="nav-item {{ request()->routeIs('sales.orders.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('sales.orders.index') }}" title="Manage sales orders">
      <i class="mdi mdi-cart"></i>
      <span>Pesanan Penjualan</span>
    </a>
  </li>
  @endcan

  <!-- Documentation Section -->
  <hr class="sidebar-divider">
  <div class="sidebar-heading">
    Dokumentasi
  </div>

  <!-- Product Documentation -->
  @can('sales.documentation.view')
  <li class="nav-item {{ request()->routeIs('sales.documentation.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('sales.documentation.index') }}" title="Manage product documentation">
      <i class="mdi mdi-file-document-multiple"></i>
      <span>Dokumentasi Produk</span>
    </a>
  </li>
  @endcan
@endsection
