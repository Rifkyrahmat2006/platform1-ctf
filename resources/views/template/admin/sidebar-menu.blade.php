<!-- Nav Item - Dashboard -->
<li class="nav-item {{ request()->is('home*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('dashboard.index') }}">
    <i class="fas fa-fw fa-tachometer-alt"></i>
    <span>Dashboard</span>
  </a>
</li>

<!-- Divider -->
<hr class="sidebar-divider">

<!-- Heading -->
<div class="sidebar-heading">
  Content Management
</div>

<!-- Nav Item - Carousel -->
<li class="nav-item {{ request()->is('admin/carousel*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('admin.carousel.index') }}">
    <i class="fas fa-fw fa-images"></i>
    <span>Carousel</span>
  </a>
</li>

<!-- Nav Item - Articles -->
<li class="nav-item {{ request()->is('admin/article*') || request()->is('admin/author*') || request()->is('admin/article-category*') ? 'active' : '' }}">
  <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseArticles"
    aria-expanded="true" aria-controls="collapseArticles">
    <i class="fas fa-fw fa-newspaper"></i>
    <span>Articles</span>
  </a>
  <div id="collapseArticles" class="collapse {{ request()->is('admin/article*') || request()->is('admin/author*') || request()->is('admin/article-category*') ? 'show' : '' }}"
    aria-labelledby="headingArticles" data-parent="#accordionSidebar">
    <div class="bg-white py-2 collapse-inner rounded">
      <a class="collapse-item {{ request()->is('admin/article') ? 'active' : '' }}" href="{{ route('admin.article.index') }}">
        <i class="fas fa-list fa-sm me-1"></i> All Articles
      </a>
      <a class="collapse-item {{ request()->is('admin/author*') ? 'active' : '' }}" href="{{ route('admin.author.index') }}">
        <i class="fas fa-user-edit fa-sm me-1"></i> Authors
      </a>
      <a class="collapse-item {{ request()->is('admin/article-category*') ? 'active' : '' }}" href="{{ route('admin.article-category.index') }}">
        <i class="fas fa-tags fa-sm me-1"></i> Categories
      </a>
    </div>
  </div>
</li>

<!-- Nav Item - Services -->
<li class="nav-item {{ request()->is('admin/services*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('admin.services.index') }}">
    <i class="fas fa-fw fa-briefcase"></i>
    <span>Services</span>
  </a>
</li>

<!-- Nav Item - Partners -->
<li class="nav-item {{ request()->is('admin/partners*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('admin.partners.index') }}">
    <i class="fas fa-fw fa-handshake"></i>
    <span>Partners</span>
  </a>
</li>

<!-- Divider -->
<hr class="sidebar-divider">

<!-- Heading -->
<div class="sidebar-heading">
  Internship Module
</div>

@can('view-internship-dashboard')
<!-- Nav Item - Internship Dashboard -->
<li class="nav-item {{ request()->is('admin/internship/dashboard*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('internship.admin.dashboard') }}">
    <i class="fas fa-fw fa-user-graduate"></i>
    <span>Internship Dashboard</span>
  </a>
</li>
@endcan

@can('manage-positions')
<!-- Nav Item - Positions -->
<li class="nav-item {{ request()->is('admin/internship/positions*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('internship.admin.positions.index') }}">
    <i class="fas fa-fw fa-briefcase"></i>
    <span>Positions</span>
  </a>
</li>
@endcan

@can('manage-applications')
<!-- Nav Item - Applications -->
<li class="nav-item {{ request()->is('admin/internship/applications*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('internship.admin.applications.index') }}">
    <i class="fas fa-fw fa-file-alt"></i>
    <span>Applications</span>
    @if(isset($pendingApplicationsCount) && $pendingApplicationsCount > 0)
    <span class="badge badge-danger badge-counter">{{ $pendingApplicationsCount }}</span>
    @endif
  </a>
</li>
@endcan

@can('manage-placements')
<!-- Nav Item - Placements -->
<li class="nav-item {{ request()->is('admin/internship/placements*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('internship.admin.placements.index') }}">
    <i class="fas fa-fw fa-users"></i>
    <span>Placements</span>
  </a>
</li>
@endcan

@can('manage-attendances')
<!-- Nav Item - Attendance -->
<li class="nav-item {{ request()->is('admin/internship/attendances*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('internship.admin.attendances.index') }}">
    <i class="fas fa-fw fa-calendar-check"></i>
    <span>Attendance</span>
  </a>
</li>
@endcan

@can('manage-tasks')
<!-- Nav Item - Tasks -->
<li class="nav-item {{ request()->is('admin/internship/tasks*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('internship.admin.tasks.index') }}">
    <i class="fas fa-fw fa-tasks"></i>
    <span>Tasks</span>
  </a>
</li>
@endcan

@can('manage-logbooks')
<!-- Nav Item - Logbooks -->
<li class="nav-item {{ request()->is('admin/internship/logbooks*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('internship.admin.logbooks.index') }}">
    <i class="fas fa-fw fa-book"></i>
    <span>Logbooks</span>
  </a>
</li>
@endcan

@can('manage-evaluations')
<!-- Nav Item - Evaluations -->
<li class="nav-item {{ request()->is('admin/internship/evaluations*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('internship.admin.evaluations.index') }}">
    <i class="fas fa-fw fa-star"></i>
    <span>Evaluations</span>
  </a>
</li>
@endcan

@can('manage-certificates')
<!-- Nav Item - Certificates -->
<li class="nav-item {{ request()->is('admin/internship/certificates*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('internship.admin.certificates.index') }}">
    <i class="fas fa-fw fa-certificate"></i>
    <span>Certificates</span>
  </a>
</li>
@endcan

@can('view-reports')
<!-- Nav Item - Reports -->
<li class="nav-item {{ request()->is('admin/internship/reports*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('internship.admin.reports.index') }}">
    <i class="fas fa-fw fa-chart-bar"></i>
    <span>Reports</span>
  </a>
</li>
@endcan

<!-- Divider -->
<hr class="sidebar-divider">

<!-- Nav Item - Contact Messages -->
<li class="nav-item {{ request()->is('admin/contact-us*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('admin.contact-us.visitor-message.index') }}">
    <i class="fas fa-fw fa-envelope"></i>
    <span>Messages</span>
  </a>
</li>

<!-- Nav Item - Social Media -->
<li class="nav-item {{ request()->is('admin/social-media*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('admin.social-media.index') }}">
    <i class="fas fa-fw fa-share-alt"></i>
    <span>Social Media</span>
  </a>
</li>

<!-- Divider -->
<hr class="sidebar-divider">

<!-- Nav Item - Bio Link -->
<li class="nav-item {{ request()->is('admin/bio-*') || request()->is('admin/my-socials*') ? 'active' : '' }}">
  <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBioLink"
    aria-expanded="true" aria-controls="collapseBioLink">
    <i class="fas fa-fw fa-link"></i>
    <span>Bio Link</span>
  </a>
  <div id="collapseBioLink" class="collapse {{ request()->is('admin/bio-*') || request()->is('admin/my-socials*') ? 'show' : '' }}"
    aria-labelledby="headingBioLink" data-parent="#accordionSidebar">
    <div class="bg-white py-2 collapse-inner rounded">
      <a class="collapse-item {{ request()->is('admin/bio-profile*') ? 'active' : '' }}" href="{{ route('admin.bio-profile.index') }}">
        <i class="fas fa-user fa-sm me-1"></i> Profile
      </a>
      <a class="collapse-item {{ request()->is('admin/bio-link') ? 'active' : '' }}" href="{{ route('admin.bio-link.index') }}">
        <i class="fas fa-link fa-sm me-1"></i> Links
      </a>
      <a class="collapse-item {{ request()->is('admin/my-socials*') ? 'active' : '' }}" href="{{ route('admin.my-socials.index') }}">
        <i class="fas fa-share-alt fa-sm me-1"></i> Social Media
      </a>
    </div>
  </div>
</li>
