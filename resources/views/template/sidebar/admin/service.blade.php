@extends('template.admin.sidebar')

@section('sidebar-menu')
  @if ($service)
    @foreach ($service as $s)
      <hr class="sidebar-divider">
      <div class="sidebar-heading">
        {{ $s->name }}
      </div>

      <li class="nav-item {{ request()->routeIs('admin.services.carousel.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.services.carousel.index', ['id' => $s->id]) }}">
          <i class="mdi mdi-view-carousel"></i>
          <span>Korsel</span>
        </a>
      </li>

      <li class="nav-item {{ request()->routeIs('admin.services.our-mission.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.services.our-mission.index', ['id' => $s->id]) }}">
          <i class="mdi mdi-target"></i>
          <span>Our Mission</span>
        </a>
      </li>

      <li
        class="nav-item {{ request()->routeIs('admin.services.about.*') || request()->routeIs('admin.services.about-detail.*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->routeIs('admin.services.about.*') || request()->routeIs('admin.services.about-detail.*') ? '' : 'collapsed' }}"
          data-toggle="collapse" data-target="#collapseAboutService" href="#"
          aria-expanded="{{ request()->routeIs('admin.services.services-about.*') || request()->routeIs('admin.services.about-detail.*') ? 'true' : 'false' }}"
          aria-controls="collapseAboutService">
          <i class="mdi mdi-star"></i>
          <span>Tentang Service</span>
        </a>
        <div
          class="collapse {{ request()->routeIs('admin.services.about.*') || request()->routeIs('admin.services.about-detail.*') ? 'show' : '' }}"
          id="collapseAboutService" data-parent="#accordionSidebar" aria-labelledby="headingProject" style="">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Testimoni</h6>
            <a class="collapse-item {{ request()->routeIs('admin.services.about-detail.*') ? 'active' : '' }}"
              href="{{ route('admin.services.about-detail.index', ['id' => $s->id]) }}">
              <i class="mdi mdi-account-star"></i>
              <span>Detail Tentang Service</span>
            </a>
            <hr class="sidebar-divider">
            <a class="collapse-item {{ request()->routeIs('admin.services.about.*') ? 'active' : '' }}"
              href="{{ route('admin.services.about.index', ['id' => $s->id]) }}">
              <i class="mdi mdi-cog"></i>
              <span>Tentang Service</span>
            </a>
          </div>
        </div>
      </li>

      <li class="nav-item {{ request()->routeIs('admin.services.previous-works.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.services.previous-works.index', ['id' => $s->id]) }}">
          <i class="mdi mdi-target"></i>
          <span>Previous Works</span>
        </a>
      </li>
    @endforeach
  @endif




  {{-- kembali --}}
  <hr class="sidebar-divider">

  {{-- dinamic daftar services --}}
  @php
    use App\Models\Services\Service;

    $services = Service::active()->get();
  @endphp

  <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.services.*.*') ? '' : 'collapsed' }}" data-toggle="collapse"
      data-target="#collapseServices" href="#"
      aria-expanded="{{ request()->routeIs('admin.services.*') ? 'true' : 'false' }}" aria-controls="collapseServices">
      <i class="mdi mdi-newspaper"></i>
      <span>Services Lainnya</span>
    </a>
    <div class="collapse" id="collapseServices" data-parent="#accordionSidebar" aria-labelledby="headingServices"
      style="">
      <div class="bg-white py-2 collapse-inner rounded">
        <hr class="sidebar-divider">

        @foreach ($services as $s)
          <a class="collapse-item {{ request()->routeIs('admin.services.' . $s->slug . '.*') ? 'active' : '' }}"
            href="{{ route('admin.services.' . $s->slug . '.index', ['slug' => $s->slug]) }}">
            <i class="mdi mdi-chevron-right"></i>
            <span>{{ $s->name }}</span>
          </a>
        @endforeach

      </div>
    </div>
  </li>

  <li class="nav-item {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('dashboard.index') }}">
      <i class="mdi mdi-arrow-left"></i>
      <span>Kembali</span></a>
  </li>

  {{-- <li class="nav-item {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
    <a class="nav-link {{ request()->routeIs('admin.services.*.*') ? '' : 'collapsed' }}" data-toggle="collapse"
      data-target="#collapseServices" href="#"
      aria-expanded="{{ request()->routeIs('admin.services.*') ? 'true' : 'false' }}" aria-controls="collapseServices">
      <i class="mdi mdi-newspaper"></i>
      <span>Daftar Services</span>
    </a>
    <div class="collapse" id="collapseServices" data-parent="#accordionSidebar" aria-labelledby="headingServices"
      style="">
      <div class="bg-white py-2 collapse-inner rounded">
        <hr class="sidebar-divider">
        <a class="collapse-item {{ request()->routeIs('admin.services.ui-ux.*') ? 'active' : '' }}"
          href="{{ route('admin.services.ui-ux.index') }}">
          <i class="mdi mdi-chevron-right"></i>
          <span>Ui-Ux</span>
        </a>
        <a class="collapse-item {{ request()->routeIs('admin.services.website.*') ? 'active' : '' }}"
          href="{{ route('admin.services.website.index') }}">
          <i class="mdi mdi-chevron-right"></i>
          <span>website</span>
        </a>
      </div>
    </div>
  </li> --}}
@endsection
