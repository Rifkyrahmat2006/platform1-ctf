@extends('template.home.master')

@section('title')
  @foreach ($active as $a)
    {{ $a->name }}
  @endforeach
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
  @if ($carousels && count($carousels) > 0)
    <section id="hero">
      <div class="carousel slide carousel-fade" id="heroCarousel" data-bs-interval="5000" data-bs-ride="carousel">
        <div class="carousel-inner" role="listbox">

          <!-- Slide 1 -->
          @foreach ($carousels as $c)
            <div class="carousel-item active" style="background-image: url({{ asset($c->ShowImage) }});">
            </div>
          @endforeach

          <a class="carousel-control-prev" data-bs-slide="prev" href="#heroCarousel" role="button">
            <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
          </a>
          <a class="carousel-control-next" data-bs-slide="next" href="#heroCarousel" role="button">
            <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
          </a>
          <ol class="carousel-indicators d-none" id="hero-carousel-indicators"></ol>
        </div>
    </section>
  @endif
  {{-- END HERO SECTION --}}

  <main id="main">

    {{-- OURMISSION SECTION --}}
    @if ($ourmission && count($ourmission) > 0)
      <section class="our-mission" id="our-mission">
        @php
            $om = $ourmission->firstWhere('service_id', 3);
        @endphp
        @if($om)
            <div class="section-title">
              <h2>Our Product</h2>
            </div>
        @else
            <div class="section-title">
              <h2>Our Mission</h2>
            </div>
        @endif


        <div class="container" data-aos="fade-up">
          @php
            $index = 0;
          @endphp
          @foreach ($ourmission as $om)
            @php
              $index++;
            @endphp

            @if ($index % 2 != 0)
              <div class="row content mt-5 justify-content-between">
                <div class="col-lg-6" data-aos="fade-right">
                  <h2>{{ $om->title }}</h2>
                  <h3>{{ $om->desc }}</h3>
                </div>
                <div class="col-lg-5 pt-4 pt-lg-0" data-aos="fade-left">
                  <img class="headline-img" src="{{ asset($om->showImage) }}" alt="">
                </div>
              </div>
            @else
              <div class="row d-flex flex-row-reverse content mt-5">
                <div class="col-lg-6 text-end" data-aos="fade-right">
                  <h2>{{ $om->title }}</h2>
                  <h3>{{ $om->desc }}</h3>
                </div>
                <div class="col-lg-5 pt-4 pt-lg-0 text-start" data-aos="fade-left">
                  <img class="headline-img" src="{{ asset($om->showImage) }}" alt="">
                </div>
              </div>
            @endif
          @endforeach
        </div>
      </section>
    @endif
    {{-- END OUR MISSION --}}

    {{-- FEATURE SERVICES SECTION --}}
    @if ($about && count($about) > 0)
      <section class="service-features mt-2">
        <div class="container" data-aos="fade-up">

          @foreach ($about as $a)
            <div class="section-title">
              <h2>About {{ $a->name }}</h2>
              <p>{{ $a->desc }}
              </p>
            </div>
          @endforeach

          @if ($aboutdetail && count($aboutdetail) > 0)
            <ul class="nav nav-tabs row gy-4 d-flex justify-content-center">
              @foreach ($aboutdetail as $ad)
                <li class="nav-item col-6 col-md-4 col-lg-2">
                  <a class="nav-link {{ $loop->first ? ' active show' : null }}" data-bs-toggle="tab"
                    data-bs-target="#{{ strtolower(preg_replace('/\s+/', '-', $ad->title)) }}">
                    <h4 class="text-center"><i class="{{ $ad->icon }}"></i></h4>
                  </a>
                </li>
              @endforeach
            </ul>

            @foreach ($aboutdetail as $ad)
              <div class="tab-content">
                <div class="tab-pane {{ $loop->first ? ' active show' : null }}"
                  id="{{ strtolower(preg_replace('/\s+/', '-', $ad->title)) }}">
                  <div class="row gy-4 mt-3">
                    <div class="col-lg-6 col-md-12 mt-4">
                      <div class="icon-box">
                        <div>
                          <i class="{{ $ad->icon }}"></i>
                          <h3 class="mt-3"> {{ $ad->title }}</h3>
                          <p class="mt-3">{{ $ad->desc }}</p>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 order-1 order-lg-2 text-center" data-aos="fade-up" data-aos-delay="200">
                      <img class=" img-fluid" src="{{ asset($ad->imagePath) }}" alt="">
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          @endif


        </div>
      </section>
    @endif
    {{-- FEATURE SECTION END --}}

    {{-- CALL TO ACTION --}}
    <section class="call-to-action" id="call-to-action">
      <img src="{{ asset('img/cta_image.webp') }}" alt="">
      <div class="container">
        <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
          <div class="col-xl-10">
            <div class="text-center">
              <h3>Join The Conversation </h3>
              <p> Discover How We Can Tailor Solutions Just for You.</p>
              <a class="cta-btn"
                href="https://api.whatsapp.com/send?phone=+628558824806&text=Halo%20admin%20Digiyok,%20saya%20mau%20tanya-tanya%20tentang%20service%20yang%20ada%20di%20digiyok..."
                target="_blank">Chat
                Now</a>
            </div>
          </div>
        </div>
      </div>
    </section>
    {{-- END CALL TO ACTION --}}

    {{-- PREVIOUS WORK --}}
    @if ($previousworks && count($previousworks) > 0)
      <section class="previous-work section-bg-dark-green" id="previous-work">
        <div class="container" data-aos="fade-up">

          <div class="section-title text-white">
            <h2>previous WORK</h2>
          </div>

          <div class="previous-work-slider" data-aos="fade-up" data-aos-delay="100">
            <div class="swiper-wrapper ">

              @foreach ($previousworks as $pw)
                <div class="swiper-slide">
                  <a class="portfolio-lightbox preview-link" data-gallery="portfolioGallery"
                    href="{{ asset($pw->imagePath) }}">
                    <img class="img-fluid" src="{{ asset($pw->imagePath) }}" alt="gambar-{{ $pw->title }}">
                  </a>
                  <h3>{{ $pw->title }}</h3>
                </div>
              @endforeach


            </div>
          </div>

        </div>
      </section>
    @endif
    {{-- END PREVIOUS WORK --}}


  </main>
@endsection
