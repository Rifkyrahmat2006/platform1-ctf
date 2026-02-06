<!DOCTYPE html>
<html lang="en">

<head>
  @include('template.home.head')
  @yield('headmeta')
</head>

<body>
  {{-- NAVBAR --}}
  <header class="fixed-top header" id="header">
    <div class="aksen"></div>
    <div class="container d-flex align-items-center">

      {{-- <h1 class="logo me-auto"><a href="index.html"><span>Com</span>pany</a></h1> --}}
      <!-- Uncomment below if you prefer to use an image logo -->
      <a class="logo me-auto" href="/"><img class="img-fluid" src={{ asset('img/favicon/logo-transparan-12.png') }}
          alt="logo transparan digiyok" he></a>

      <nav class="navbar order-last order-lg-0" id="navbar">
        <ul>
          <li><a class="{{ request()->routeIs('homes.index') ? 'active' : '' }}" href="{{ route('homes.index') }}">Home</a></li>

          {{-- <li class="dropdown"><a href="#"><span>About</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="about.html">About Us</a></li>
              <li><a href="team.html">Team</a></li>
              <li><a href="testimonials.html">Testimonials</a></li>
              <li class="dropdown"><a href="#"><span>Deep Drop Down</span> <i class="bi bi-chevron-right"></i></a>
                <ul>
                  <li><a href="#">Deep Drop Down 1</a></li>
                  <li><a href="#">Deep Drop Down 2</a></li>
                  <li><a href="#">Deep Drop Down 3</a></li>
                  <li><a href="#">Deep Drop Down 4</a></li>
                  <li><a href="#">Deep Drop Down 5</a></li>
                </ul>
              </li>
            </ul>
          </li> --}}

          {{-- <li><a href="pricing.html">Digiyok Training</a></li> --}}
          <li><a href="/#services" >Services</a></li>
          <li><a href="{{ route('homes.news.index') }}">Tech Update</a></li>
          <li><a class="{{ request()->routeIs('homes.internship.*') ? 'active' : '' }}" href="{{ route('homes.internship.index') }}">Internship</a></li>
          <li><a href="{{ route('homes.about-us') }}">About Digiyok</a></li>
          <li><a class="{{ request()->routeIs('homes.product*') ? 'active' : '' }}" href="{{ route('homes.product-list') }}">Ready App</a></li>

          <div class="ms-auto contact-us">
            <li><a href="{{ route('homes.contact') }}" class="{{ request()->routeIs('homes.contact') ? '': 'active' }}" >Contact Us</a></li>
          </div>

        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

      {{-- <div class="header-social-links d-flex">
        <a class="twitter" href="#"><i class="bu bi-twitter"></i></a>
        <a class="facebook" href="#"><i class="bu bi-facebook"></i></a>
        <a class="instagram" href="#"><i class="bu bi-instagram"></i></a>
        <a class="linkedin" href="#"><i class="bu bi-linkedin"></i></i></a>
      </div> --}}

    </div>
  </header>
  {{-- END NAVBAR --}}

  {{-- CONTENT --}}
  @yield('content')

  {{-- FOOTER --}}
  <footer id="footer">
    <div class="footer-top">
      <div class="container">
        <div class="row">

          <div class="col-lg-5 col-md-6 footer-contact">
            <img class="mb-5" src="{{ asset('img/favicon/favicon.ico') }}" alt="">
            <h3>Digiyok</h3>
            <h1 class="fs-6 fst-normal">
              DIGIYOK merupakan All in One Digital Solution yang siap untuk membantu meningkatkan efektifitas serta
              profitabilitas bisnis, organisasi, maupun sekolah Anda.
              {{-- <strong>Phone:</strong> +62855-8824-806<br>
              <strong>Email:</strong> admin@digiyok.com<br> --}}
            </h1>
          </div>

          <div class="col-lg-3 col-md-6 footer-links">
            <h4>NAVIGATION</h4>
            <ul>
              <li><i class="bx bx-chevron-right"></i> <a href="{{ route('homes.index') }}">Home</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="/#services">Service</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="{{ route('homes.news.index') }}">Tech Update</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="{{ route('homes.internship.index') }}">Program Magang</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="{{ route('homes.about-us') }}">About us</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="{{ route('homes.contact') }}">Contact us</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="{{ route('homes.police-privacy') }}">Privacy policy</a>
              </li>
            </ul>
          </div>

          {{-- @php
            use App\Models\Services\Service;
            $services = Service::active()->get();
          @endphp --}}

          <div class="col-lg-4 col-md-6 footer-links">
            <h4>HUBUNGI KAMI</h4>
            <ul>
              <li>
                <i class="bx bx-pin"></i> Jl. Puri Beta Utara No.13, RT.004/RW.012, Larangan Utara, Kec. Larangan, Kota
                Tangerang, Banten 15154
              </li>
              <li>
                <i class="bx bx-phone"></i> Phone: +62 855-8824-806
              </li>
              <li>
                <i class="bi bi-mailbox"></i> Email: admin@digiyok.com
              </li>
              {{-- @foreach ($services as $s)
                <li><i class="bx bx-chevron-right"></i> <a href="{{ $s->slug }}">{{ $s->name }}</a></li>
              @endforeach --}}
            </ul>
          </div>

        </div>
      </div>
    </div>

    <div class="container d-md-flex py-4">

      <div class="me-md-auto text-center text-md-start">
        <div class="copyright">
          &copy; Copyright <strong><span>Pt Lumintoo Sukses Incomso</span></strong>. All Rights Reserved
        </div>
        {{-- <div class="credits">Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
        </div> --}}
      </div>

      <div class="social-links text-center text-md-right pt-3 pt-md-0">
        <a class="tiktok" href="https://www.tiktok.com/@digiyok"><i class="bx bxl-tiktok"></i></a>
        <a class="linkedin" href="https://www.linkedin.com/company/digiyok/"><i class="bx bxl-linkedin"></i></a>
        <a class="instagram" href="https://www.instagram.com/digiyok/"><i class="bx bxl-instagram"></i></a>
        <a class="whatsapp"
          href="https://api.whatsapp.com/send/?phone=8558824806&text&type=phone_number&app_absent=0"><i
            class="bx bxl-whatsapp"></i></a>
      </div>
    </div>
  </footer>
  {{-- END FOOTER --}}

  <a class="scroll-top d-flex align-items-center justify-content-center" href="#"><i
      class="bi bi-arrow-up-short"></i></a>

  {{-- JS PLUGIN --}}
  @include('template.home.plugin')
  @yield('footjs')
</body>

</html>
