@php
    use App\Models\Rbac\Module;
    $user = Auth::user();
@endphp
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

          <!-- Sidebar Toggle (Topbar) -->
          <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
          </button>

          <!-- Topbar Navbar -->
          <ul class="navbar-nav ml-auto">

            <!-- Nav Item - Module Switcher -->
            <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle" href="#" id="moduleSwitcher" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-th text-success"></i>
              </a>
              <!-- Dropdown - Module Switcher -->
              <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in py-0 rounded overflow-hidden" aria-labelledby="moduleSwitcher" style="min-width: 200px;">
                <h6 class="dropdown-header bg-success text-white py-3" style="font-size: 0.72rem;">
                  <i class="fas fa-exchange-alt mr-2"></i>Pindah Sistem
                </h6>
                @if(Module::userHasAccessToModule($user, 'admin-website'))
                <a class="dropdown-item py-2 {{ request()->routeIs('dashboard.*') || request()->routeIs('admin.*') || request()->routeIs('profile.*') ? 'bg-light font-weight-bold' : '' }}" href="{{ route('dashboard.index') }}" style="color: #3a3b45 !important;">
                  <i class="mdi mdi-view-dashboard mr-2 text-primary"></i>
                  <span>Admin Website</span>
                </a>
                @endif
                @if(Module::userHasAccessToModule($user, 'digital-marketing'))
                <a class="dropdown-item py-2 {{ request()->routeIs('digital-marketing.*') ? 'bg-light font-weight-bold' : '' }}" href="{{ route('digital-marketing.content-plan.index') }}" style="color: #3a3b45 !important;">
                  <i class="mdi mdi-bullhorn mr-2 text-success"></i>
                  <span>Digital Marketing</span>
                </a>
                @endif
                @if(Module::userHasAccessToModule($user, 'crm'))
                <a class="dropdown-item py-2 {{ request()->routeIs('crm.*') ? 'bg-light font-weight-bold' : '' }}" href="{{ route('crm.index') }}" style="color: #3a3b45 !important;">
                  <i class="fas fa-users mr-2 text-warning"></i>
                  <span>CRM</span>
                </a>
                @endif
                @if(Module::userHasAccessToModule($user, 'internship'))
                <a class="dropdown-item py-2 {{ request()->routeIs('internship.admin.*') ? 'bg-light font-weight-bold' : '' }}" href="{{ route('internship.admin.dashboard') }}" style="color: #3a3b45 !important;">
                  <i class="mdi mdi-school mr-2 text-info"></i>
                  <span>Internship</span>
                </a>
                @endif
                @if(Module::userHasAccessToModule($user, 'sales'))
                <a class="dropdown-item py-2 {{ request()->routeIs('sales.*') ? 'bg-light font-weight-bold' : '' }}" href="{{ route('sales.index') }}" style="color: #3a3b45 !important;">
                  <i class="fas fa-shopping-cart mr-2 text-success"></i>
                  <span>Penjualan</span>
                </a>
                @endif
                @hasrole('Super Admin')
                <a class="dropdown-item py-2 {{ request()->routeIs('rbac.*') ? 'bg-light font-weight-bold' : '' }}" href="{{ route('rbac.modules.index') }}" style="color: #3a3b45 !important;">
                  <i class="mdi mdi-shield-account mr-2 text-danger"></i>
                  <span>RBAC</span>
                </a>
                @endhasrole
              </div>
            </li>

            <div class="topbar-divider d-none d-sm-block"></div>

            <!-- Nav Item - User Information -->
            <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name }}</span>
                <img class="img-profile rounded-circle" src="{{ asset(Auth::user()->showPhoto) }}">
              </a>
              <!-- Dropdown - User Information -->
              <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="{{ route('profile.index') }}">
                  <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                  Profil Saya
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                  <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                  Keluar
                </a>
              </div>
            </li>

          </ul>

        </nav>
