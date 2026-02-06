@extends('template.home.master')

@section('title')
  {{ $active }}
@endsection

@section('content')
  {{-- BREADCUM --}}
  {{-- <section id="breadcrum-services">
    <nav aria-label="breadcrumb" style="--bs-breadcrumb-divider: '/';">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">ui/ux design</li>
      </ol>
    </nav>
  </section> --}}
  {{-- BREADCUM --}}

  {{-- HERO SECTION --}}
  <section id="hero">
    <div class="carousel slide carousel-fade" id="heroCarousel" data-bs-interval="5000" data-bs-ride="carousel">
      <div class="carousel-inner" role="listbox">
        <!-- Slide 1 -->
        <div class="carousel-item active"
          style="background-image: url({{ asset('img/carosel_services/service-uiux.png') }}); object-fit:scale-down">
        </div>
      </div>
      <ol class="carousel-indicators " id="hero-carousel-indicators"></ol>
    </div>
  </section>
  {{-- END HERO SECTION --}}

  <main id="main">

    {{-- HEADER SECTION --}}
    <section class="our-mission" id="our-mission">

      {{-- logic --}}
      {{-- jika id == genap maka tampilkan row-reverse --}}

      {{-- @foreach ($data as $key => $d)
        @if ($key % 2 != 0)
          tampilan ganjil
        @else
          tampilan genap
        @endif
      @endforeach --}}
      <div class="section-title">
        <h2>Our Mission</h2>
      </div>

      <div class="container" data-aos="fade-up">
        <div class="row content mt-2 justify-content-between">
          <div class="col-lg-6" data-aos="fade-right">
            <h2>Menciptakan pengalaman visual yang menarik dan berkesan bagi setiap pengunjung</h2>
            <h3>Misi ini menekankan pentingnya desain yang memukau dalam menarik perhatian pengguna. Desain yang menawan
              dapat menciptakan kesan yang kuat dan membedakan website dari pesaing. Ini melibatkan penggunaan elemen
              desain yang kreatif, palet warna yang menarik, serta ilustrasi atau grafik yang memukau.</h3>
          </div>
          <div class="col-lg-5 pt-4 pt-lg-0" data-aos="fade-left">
            <img class="headline-img" src="{{ asset('img/ourMission_services/uiux-1.png') }}" alt="">
          </div>
        </div>

        {{-- reverse --}}
        <div class="row d-flex flex-row-reverse content mt-5">
          <div class="col-lg-6 text-end" data-aos="fade-right">
            <h2>Menghasilkan pengalaman yang sederhana namun memikat, memberikan keterampilan pengguna yang lancar tanpa
              menghilangkan estetika.</h2>
            <h3>Misi ini menekankan pentingnya kesederhanaan dalam desain UI/UX, namun tanpa mengorbankan estetika dan
              daya tarik visual. Desain yang sederhana memastikan pengguna dapat dengan mudah berinteraksi dengan website,
              sementara elemen-elemen desain yang menarik memastikan pengalaman tetap memukau.</h3>
          </div>
          <div class="col-lg-5 pt-4 pt-lg-0 text-start" data-aos="fade-left">
            <img class="headline-img" src="{{ asset('img/ourMission_services/uiux-2.png') }}" alt="">
          </div>
        </div>

        <div class="row content mt-5 justify-content-between">
          <div class="col-lg-6" data-aos="fade-right">
            <h2>Menciptakan pengalaman visual yang menarik dan berkesan bagi setiap pengunjung</h2>
            <h3>Misi ini menekankan pentingnya desain yang memukau dalam menarik perhatian pengguna. Desain yang menawan
              dapat menciptakan kesan yang kuat dan membedakan website dari pesaing. Ini melibatkan penggunaan elemen
              desain yang kreatif, palet warna yang menarik, serta ilustrasi atau grafik yang memukau.</h3>
          </div>
          <div class="col-lg-5 pt-4 pt-lg-0" data-aos="fade-left">
            <img class="headline-img" src="{{ asset('img/ourMission_services/uiux-1.png') }}" alt="">
          </div>
        </div>

      </div>
    </section>
    {{-- END HEADER SECTION --}}

    {{-- FEATURE SERVICES --}}
    {{-- <section class="features" id="features">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>TENTANG UI/UX</h2>
          <p>DIGIYOK memandang UI/UX sebagai fondasi krusial untuk menciptakan
            pengalaman digital yang luar biasa. Desain
            UI kami mengusung konsep keindahan, keterbacaan, dan navigasi intuitif, memastikan setiap interaksi dengan
            website menjadi pengalaman yang menyenangkan. Elemen-elemen, dari palet warna hingga tata letak, dipilih
            dengan cermat untuk membangun pengalaman visual yang memikat dan konsisten.
          </p>
        </div>

        <div class="row">

          <div class="col-lg-6 col-md-4 mt-4">
            <div class="icon-box">
              <div>
                <i class="bi bi-palette" style="color: #ffbb2c;"></i>
                <h3 class="mt-3"><a href="{{ route('services.ui/ux') }}">Estetika Visual yang Memukau
                  </a></h3>
                <p class="mt-3">Desain UI yang menawan menciptakan pengalaman visual yang memukau. Palet warna yang
                  cerah dan tata letak yang estetis memberikan kesan yang positif dan mengundang perhatian pengguna sejak
                  awal. Ini tidak hanya membuat website terlihat menarik, tetapi juga meningkatkan keinginan pengguna
                  untuk menjelajahi lebih lanjut.
                  .</p>
              </div>
            </div>
          </div>

          <div class="col-lg-6 col-md-4 mt-4">
            <div class="icon-box">
              <div>
                <i class="bi bi-compass" style="color: #ffbb2c;"></i>
                <h3 class="mt-3"><a href="{{ route('services.ui/ux') }}">Navigasi yang Intuitif
                  </a></h3>
                <p class="mt-3">UI yang baik menyajikan navigasi yang mudah dipahami. Dengan ikon yang jelas dan menu
                  yang terorganisir dengan baik, pengguna dapat dengan cepat dan mudah menemukan informasi yang mereka
                  cari. Navigasi yang intuitif menciptakan pengalaman tanpa hambatan dan membuat pengguna merasa lebih
                  nyaman dalam menjelajahi website.</p>
              </div>
            </div>
          </div>

          <div class="col-lg-6 col-md-4 mt-4">
            <div class="icon-box">
              <div>
                <i class="bi bi-globe" style="color: #ffbb2c;"></i>
                <h3 class="mt-3"><a href="{{ route('services.ui/ux') }}">Konsistensi Citra Merk
                  </a></h3>
                <p class="mt-3">Desain UI yang konsisten bukan hanya tentang tampilan, tetapi juga menciptakan identitas
                  merek yang berkemilau. Setiap elemen dirancang untuk mencerminkan esensi merek, memberikan kesan mewah
                  dan kualitas yang tak tertandingi.
                </p>
              </div>
            </div>
          </div>

          <div class="col-lg-6 col-md-4 mt-4">
            <div class="icon-box">
              <div>
                <i class="bi bi-graph-up-arrow" style="color: #ffbb2c;"></i>
                <h3 class="mt-3"><a href="{{ route('services.ui/ux') }}">Efisiensi yang Meningkat
                  </a></h3>
                <p class="mt-3">UX yang baik mengoptimalkan efisiensi pengguna. Dengan proses interaksi yang minim
                  hambatan, pengguna dapat mencapai tujuan mereka dengan cepat dan mudah. Ini menciptakan perasaan
                  kenyamanan dan kepuasan, serta meningkatkan efektivitas pengguna dalam menggunakan website.
                </p>
              </div>
            </div>
          </div>

          <div class="col-lg-6 col-md-4 mt-4">
            <div class="icon-box">
              <div>
                <i class="bi bi-graph-up-arrow" style="color: #ffbb2c;"></i>
                <h3 class="mt-3"><a href="{{ route('services.ui/ux') }}">Pengalaman yang Responsif
                  </a></h3>
                <p class="mt-3">Responsivitas adalah kunci dalam UX. Desain yang merespons perubahan perangkat atau
                  ukuran layar memberikan pengguna pengalaman yang seragam, baik mereka mengakses website melalui desktop,
                  tablet, atau ponsel. Ini menciptakan kesan kesinambungan dan fleksibilitas.
                </p>
              </div>
            </div>
          </div>

          <div class="col-lg-6 col-md-4 mt-4">
            <div class="icon-box">
              <div>
                <i class="bi bi-person-hearts" style="color: #ffbb2c;"></i>
                <h3 class="mt-3"><a href="{{ route('services.ui/ux') }}"> Interaksi Keterlibatan yang meningkat
                  </a></h3>
                <p class="mt-3">Desain UI/UX yang baik dapat menciptakan pengalaman yang begitu memikat sehingga
                  pengguna cenderung tinggal lebih lama. Ini tidak hanya meningkatkan statistik retensi pengguna tetapi
                  juga memberikan lebih banyak peluang untuk berinteraksi dengan konten atau layanan.
                </p>
              </div>
            </div>
          </div>


        </div>

      </div>
    </section> --}}
    {{-- description end --}}

    {{-- FEATURE SERVICES SECTION --}}
    <section class="service-features mt-2">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>TENTANG UI/UX</h2>
          <p>DIGIYOK memandang UI/UX sebagai fondasi krusial untuk menciptakan
            pengalaman digital yang luar biasa. Desain
            UI kami mengusung konsep keindahan, keterbacaan, dan navigasi intuitif, memastikan setiap interaksi dengan
            website menjadi pengalaman yang menyenangkan. Elemen-elemen, dari palet warna hingga tata letak, dipilih
            dengan cermat untuk membangun pengalaman visual yang memikat dan konsisten.
          </p>
        </div>

        <ul class="nav nav-tabs row gy-4 d-flex justify-content-center">
          <li class="nav-item col-6 col-md-4 col-lg-2">
            <a class="nav-link active show" data-bs-toggle="tab" data-bs-target="#data1">
              <h4 class="text-center"><i class="bi bi-palette"></i></h4>
            </a>
          </li>
          <li class="nav-item col-6 col-md-4 col-lg-2">
            <a class="nav-link " data-bs-toggle="tab" data-bs-target="#data2">
              <h4 class="text-center"><i class="bi bi-compass"></i></h4>
            </a>
          </li>
          <li class="nav-item col-6 col-md-4 col-lg-2">
            <a class="nav-link " data-bs-toggle="tab" data-bs-target="#data3">
              <h4 class="text-center"><i class="bi bi-globe"></i></h4>
            </a>
          </li>
          <li class="nav-item col-6 col-md-4 col-lg-2">
            <a class="nav-link " data-bs-toggle="tab" data-bs-target="#data4">
              <h4 class="text-center"><i class="bi bi-graph-up-arrow"></i></h4>
            </a>
          </li>
          <li class="nav-item col-6 col-md-4 col-lg-2">
            <a class="nav-link " data-bs-toggle="tab" data-bs-target="#data5">
              <h4 class="text-center"><i class="bi bi-graph-up-arrow"></i></h4>
            </a>
          </li>
          <li class="nav-item col-6 col-md-4 col-lg-2">
            <a class="nav-link " data-bs-toggle="tab" data-bs-target="#data6">
              <h4 class="text-center"><i class="bi bi-person-hearts"></i></h4>
            </a>
          </li>
        </ul>

        <div class="tab-content">
          <div class="tab-pane active show" id="data1">
            <div class="row gy-4 mt-3">
              <div class="col-lg-6 col-md-12 mt-4">
                <div class="icon-box">
                  <div>
                    <i class="bi bi-palette"></i>
                    <h3 class="mt-3">Estetika Visual yang Memukau</h3>
                    <p class="mt-3">Desain UI yang menawan menciptakan pengalaman visual yang memukau. Palet warna yang
                      cerah dan tata letak yang estetis memberikan kesan yang positif dan mengundang perhatian pengguna
                      sejak
                      awal. Ini tidak hanya membuat website terlihat menarik, tetapi juga meningkatkan keinginan pengguna
                      untuk menjelajahi lebih lanjut.
                      .</p>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center" data-aos="fade-up" data-aos-delay="200">
                <img class=" img-fluid" src="{{ asset('img/about_services/about_uiux_1.png') }}" alt="">
              </div>
            </div>
          </div>




        </div>
      </div>
    </section>
    {{-- FEATURE SECTION END --}}

    {{-- CALL TO ACTION --}}
    <section class="call-to-action" id="call-to-action">
      <img src="{{ asset('img/cta_image.webp') }}" alt="">
      <div class="container">
        <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
          <div class="col-xl-10">
            <div class="text-center">
              <h3>Call To Action</h3>
              <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
                Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est
                laborum.</p>
              <a class="cta-btn" href="#">Call To Action</a>
            </div>
          </div>
        </div>
      </div>
    </section>
    {{-- END CALL TO ACTION --}}

    {{-- PREVIOUS WORK --}}
    <section class="previous-work section-bg-dark-green" id="previous-work">
      <div class="container" data-aos="fade-up">

        <div class="section-title text-white">
          <h2>previous WORK</h2>
        </div>

        <div class="previous-work-slider" data-aos="fade-up" data-aos-delay="100">
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <a class="portfolio-lightbox preview-link" data-gallery="portfolioGallery"
                href="{{ asset('img/previous_work/uiux_1.png') }}">
                <img class="img-thumbnail" src="{{ asset('img/previous_work/uiux_1.png') }}" alt="">
              </a>
              <h3>PT Berkah Rosita Mandiri</h3>
            </div>

            <div class="swiper-slide">
              <a class="portfolio-lightbox preview-link" data-gallery="portfolioGallery"
                href="{{ asset('img/previous_work/uiux_2.png') }}">
                <img class="img-thumbnail" src="{{ asset('img/previous_work/uiux_2.png') }}" alt="">
              </a>
              <h3>PT Lumintoo Sukses Incomso</h3>
            </div>

            <div class="swiper-slide">
              <a class="portfolio-lightbox preview-link" data-gallery="portfolioGallery"
                href="{{ asset('img/previous_work/uiux_2.png') }}">
                <img class="img-thumbnail" src="{{ asset('img/previous_work/uiux_2.png') }}" alt="">
              </a>
              <h3>PT Lumintoo Sukses Incomso</h3>
            </div>

          </div>
        </div>

        {{-- <section class="portfolio" id="portfolio">
          <div class="container">
            <div class="row portfolio-container" data-aos="fade-up">
              <div class="col-lg-4 col-md-6 portfolio-item filter-app">
                <img class="img-fluid" src="{{ asset('img/carousel/company_1.jpg') }}" alt="">
                <div class="portfolio-info">
                  <h4>App </h4>
                  <a class="portfolio-lightbox preview-link" data-gallery="portfolioGallery"
                    href="{{ asset('img/carousel/company_1.jpg') }}"><i class="bx bx-chevron-up"></i></a>
                  <a class="details-link" href="portfolio-details.html" title="More Details"><i
                      class="bx bx-link"></i></a>
                </div>
              </div>
              <div class="col-lg-4 col-md-6 portfolio-item filter-app">
                <img class="img-fluid" src="{{ asset('img/services/services_4.png') }}" alt="">
                <div class="portfolio-info">
                  <h4>App </h4>
                  <a class="portfolio-lightbox preview-link" data-gallery="portfolioGallery"
                    href="{{ asset('img/services/services_4.png') }}"><i class="bx bx-chevron-up"></i></a>
                  <a class="details-link" href="portfolio-details.html" title="More Details"><i
                      class="bx bx-link"></i></a>
                </div>
              </div>
            </div>
          </div>
        </section> --}}

      </div>
    </section>
    {{-- END PREVIOUS WORK --}}


  </main>
@endsection
