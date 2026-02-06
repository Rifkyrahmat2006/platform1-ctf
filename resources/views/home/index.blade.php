@extends('template.home.master')

@section('title')
  {{ $active }}
@endsection

@section('content')
  {{-- hero section --}}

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
          <ol class="carousel-indicators" id="hero-carousel-indicators"></ol>
        </div>
    </section>
  @endif

  {{-- end hero --}}

  {{-- main --}}
  <main id="main">

    {{-- service --}}
    @if ($services && count($services) > 1)
      <section class="services" id="services">
        <div class="container-fluid" data-aos="fade-up">
          <div class="section-title">
            <h2>Pilih Layanan Kami</h2>
          </div>

          <div class="row text-center">
            @foreach ($services as $s)
              <div class="col-lg-4 col-md-6 d-flex align-items-stretch justify-content-center p-1  mt-4" data-aos="zoom-in" data-aos-delay="100">
                <a href="services/{{ $s->slug }}">
                  <div class="card">
                    <img class="card-img-top" src="{{ asset($s->showImage) }}" alt="{{ $s->name }}">
                    <div class="card-img-overlay d-flex flex-column align-items-center justify-content-center">
                      <div class="card-details">
                        <h3 class="card-title">{{ $s->name }}</h3>
                        {{-- <p class="card-desc">{{ $s->desc }}
                        </p> --}}
                      </div>
                      {{-- <div class="text-center card-warding w-100">
                        <a class="btn-get-started" href="{{ route('services.ui/ux') }}">Learn More</a>
                      </div> --}}
                    </div>
                  </div>
                </a>
              </div>
            @endforeach
          </div>

        </div>
      </section>
    @endif

    {{-- recent blog --}}
    @if ($articles && count($articles) > 1)
      <section class="recent-blog" id="recent-blog">
        <div class="container" data-aos="fade-up">
          <div class="section-title">
            <h2>Tech Update</h2>
          </div>

          <div class="row d-flex justify-content-center">
            @foreach ($articles as $a)
              <div class="mt-4 col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100"
                data-aos="zoom-in" data-aos-delay="100"" col-md-6 d-flex align-items-stretch">
                <div class="card">
                  <img class="card-img-top" src="{{ asset($a->showThumbnailSm) }}" alt="{{ $a->title }}">
                  <div class="card-body">
                    <h6 class="date">{{ $a->published_at ? $a->publishedAtIdFull : $a->createdAtId }}</h6>
                    <a href="{{ route('homes.news.show', ['slug' => $a->idSlug]) }}">
                      <h5 class="card-title mt-2">{{ $a->title }}</h5>
                    </a>
                    @if ($a->categories()->count() > 0)
                      <p class="category mt-4">
                        @foreach ($a->categories()->take(2)->get() as $c)
                          {{ $c->name }}
                          @if (!$loop->last)
                            <span>.</span>
                          @endif
                        @endforeach
                      </p>
                    @endif
                  </div>
                </div>
              </div>
            @endforeach
          </div>

          <div class="mt-5 d-flex justify-content-center">
            <a class="btn btn-success btn-blog" href="{{ route('homes.news.index') }}">Read More</a>
          </div>

        </div>
      </section>
    @endif
    {{-- end recent blog --}}

    {{-- client --}}
    @if ($partners && count($partners) > 1)
      <section class="clients mt-5" id="clients">
        <div class="container" data-aos="zoom-out">
          <div class="section-title mt-5">
            <h2>Happy Partners</h2>
          </div>

          <div class="clients-slider swiper">
            <div class="swiper-wrapper align-items-center">
              @foreach ($partners as $p)
                @if ($p->id % 2 != 0)
                  <div class="swiper-slide"><img class="img-fluid" src="{{ asset($p->showphoto) }}"
                      alt="{{ $p->name }}">
                  </div>
                @endif
              @endforeach
            </div>
          </div>

          <div class="clients-slider-2 swiper mt-5">
            <div class="swiper-wrapper align-items-center">
              @foreach ($partners as $p)
                @if ($p->id % 2 == 0)
                  <div class="swiper-slide"><img class="img-fluid" src="{{ asset($p->showphoto) }}"
                      alt="{{ $p->name }}">
                  </div>
                @endif
              @endforeach
            </div>
          </div>

        </div>
      </section>
    @endif
    {{-- clinet section end --}}

  </main>
@endsection
