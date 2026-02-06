@extends('template.admin.sidebar')

@php
    use App\Models\Services\Service;
    $services = Service::active()->get();
@endphp

@section('sidebar-menu')
    {{-- beranda --}}
    @can('admin.dashboard.view')
    <li class="nav-item {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard.index') }}">
            <i class="mdi mdi-view-dashboard"></i>
            <span>Beranda</span></a>
    </li>
    @endcan

    <!-- Bio Link Section -->
    @can('tools.biolink.view')
    <hr class="sidebar-divider">
    <div class="sidebar-heading">
        Bio Links
    </div>

    <li class="nav-item {{ request()->routeIs('admin.bio-profile.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.bio-profile.index') }}">
            <i class="mdi mdi-account-circle"></i>
            <span>Profil Bio</span></a>
    </li>
    <li class="nav-item {{ request()->routeIs('admin.bio-link.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.bio-link.index') }}">
            <i class="mdi mdi-share-variant"></i>
            <span>Tautan Bio</span></a>
    </li>
    <li class="nav-item {{ request()->routeIs('admin.my-socials.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.my-socials.index') }}">
            <i class="mdi mdi-instagram"></i>
            <span>Medsos Saya</span></a>
    </li>
    @endcan

    <!-- Carousel section -->
    <hr class="sidebar-divider">
    @can('admin.carousel.view')
    <li class="nav-item {{ request()->routeIs('admin.carousel.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.carousel.index') }}">
            <i class="mdi mdi-view-carousel"></i>
            <span>Korsel</span>
        </a>
    </li>
    @endcan

    <!-- News/Articles section -->
    @can('admin.articles.view')
    <li class="nav-item {{ request()->routeIs('admin.article.*') || request()->routeIs('admin.article-category.*') || request()->routeIs('admin.author.*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->routeIs('admin.article.*') || request()->routeIs('admin.article-category.*') || request()->routeIs('admin.author.*') ? '' : 'collapsed' }}"
            data-toggle="collapse" data-target="#collapseNews" href="#"
            aria-expanded="{{ request()->routeIs('admin.article.*') || request()->routeIs('admin.article-category.*') || request()->routeIs('admin.author.*') ? 'true' : 'false' }}"
            aria-controls="collapseNews">
            <i class="mdi mdi-newspaper"></i>
            <span>Berita</span>
        </a>
        <div class="collapse {{ request()->routeIs('admin.article.*') || request()->routeIs('admin.article-category.*') || request()->routeIs('admin.author.*') ? 'show' : '' }}"
            id="collapseNews" data-parent="#accordionSidebar" aria-labelledby="headingNews" style="">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Berita</h6>
                <a class="collapse-item {{ request()->routeIs('admin.article.*') ? 'active' : '' }}"
                    href="{{ route('admin.article.index') }}">
                    <i class="mdi mdi-pin"></i>
                    <span>Artikel</span>
                </a>
                <hr class="sidebar-divider">
                <a class="collapse-item {{ request()->routeIs('admin.article-category.*') ? 'active' : '' }}"
                    href="{{ route('admin.article-category.index') }}">
                    <i class="mdi mdi-cog"></i>
                    <span>Kategori</span>
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.author.*') ? 'active' : '' }}"
                    href="{{ route('admin.author.index') }}">
                    <i class="mdi mdi-cog"></i>
                    <span>Penulis</span>
                </a>
            </div>
        </div>
    </li>
    @endcan

    <!-- Partners section -->
    @can('admin.partners.view')
    <li class="nav-item {{ request()->routeIs('admin.partners.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.partners.index') }}">
            <i class="mdi mdi-handshake"></i>
            <span>Partners</span>
        </a>
    </li>
    @endcan

    <!-- Contact Us section -->
    @can('admin.contact-us.view')
    @php $collapse = 'ContactUs' @endphp
    <li class="nav-item {{ request()->routeIs('admin.contact-us.*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->routeIs('admin.contact-us.*') ? '' : 'collapsed' }}" data-toggle="collapse"
            data-target="#collapse{{ $collapse }}" href="#"
            aria-expanded="{{ request()->routeIs('admin.contact-us.*') ? 'true' : 'false' }}"
            aria-controls="collapse{{ $collapse }}">
            <i class="mdi mdi-phone-classic"></i>
            <span>Kontak Kami</span>
        </a>
        <div class="collapse {{ request()->routeIs('admin.contact-us.*') ? 'show' : '' }}"
            id="collapse{{ $collapse }}" data-parent="#accordionSidebar" aria-labelledby="heading{{ $collapse }}"
            style="">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Kontak Kami</h6>
                <a class="collapse-item {{ request()->routeIs('admin.contact-us.visitor-message.*') ? 'active' : '' }}"
                    href="{{ route('admin.contact-us.visitor-message.index') }}">
                    <i class="mdi mdi-inbox"></i>
                    <span>Pesan Pengunjung</span>
                </a>
            </div>
        </div>
    </li>
    @endcan

    <!-- Footer/Social Media section -->
    @can('admin.social-media.view')
    <li class="nav-item {{ request()->routeIs('admin.unit-social-media.*') || request()->routeIs('admin.social-media.*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->routeIs('admin.unit-social-media.*') || request()->routeIs('admin.social-media.*') ? '' : 'collapsed' }}"
            data-toggle="collapse" data-target="#collapseFooter" href="#"
            aria-expanded="{{ request()->routeIs('admin.unit-social-media.*') || request()->routeIs('admin.social-media.*') ? 'true' : 'false' }}"
            aria-controls="collapseFooter">
            <i class="mdi mdi-page-layout-footer"></i>
            <span>Footer</span>
        </a>
        <div class="collapse {{ request()->routeIs('admin.unit-social-media.*') || request()->routeIs('admin.social-media.*') ? 'show' : '' }}"
            id="collapseFooter" data-parent="#accordionSidebar" aria-labelledby="headingFooter" style="">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Footer</h6>
                <hr class="sidebar-divider">
                <a class="collapse-item {{ request()->routeIs('admin.social-media.*') ? 'active' : '' }}"
                    href="{{ route('admin.social-media.index') }}">
                    <i class="mdi mdi-cog"></i>
                    <span>Media Sosial</span>
                </a>
            </div>
        </div>
    </li>
    @endcan

    <!-- Services section -->
    @can('admin.services.view')
    <hr class="sidebar-divider">
    <div class="sidebar-heading">
        Services
    </div>

    <li class="nav-item {{ request()->routeIs('admin.services.index') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.services.index') }}">
            <i class="mdi mdi-list-status"></i>
            <span>Services</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.services.*.*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->routeIs('admin.services.*.*') ? '' : 'collapsed' }}" data-toggle="collapse"
            data-target="#collapseServices" href="#"
            aria-expanded="{{ request()->routeIs('admin.services.*') ? 'true' : 'false' }}"
            aria-controls="collapseServices">
            <i class="mdi mdi-newspaper"></i>
            <span>Daftar Services</span>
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
    @endcan
@endsection
