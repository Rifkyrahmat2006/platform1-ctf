@extends('template.home.master')

@section('title')
  {{ $activeCat && $activeCat->name ? $activeCat->name : $active }}
@endsection

@section('content')
  <!-- ======= Blog Section ======= -->
  <section class="blog" id="blog">
    <div class="container" data-aos="fade-up">

      <div class="section-title">
        <h2>Tech Update</h2>
      </div>

      <div class="row">
        <div class="col-lg-12">

          <div class="sidebar">

            @if (!$articles || ($articles && count($articles) < 1))
              @if ($query)
                <h3 class="sidebar-title">Search</h3>
                <div class="sidebar-item search-form">
                  <form action="{{ route($route . '.index') }}" method="get" enctype="multipart/form-data"
                    accept-charset="utf-8">
                    <input name="q" type="text" value="{{ $query }}" placeholder="cari disini...">
                    <button type="submit"><i class="bi bi-search"></i></button>
                  </form>
                </div>

                <div class="my-5 py-5">
                  <h3 class="mt-4">Mohon Maaf,</h3>
                  <h6 class="font-weight-light mb-3">Tidak ditemukan pencarian dengan kata kunci: {{ $query }}</h6>
                  <a href="{{ route('homes.news.index') }}">Klik Untuk Kembali</a>
                </div>
              @else
                <div class="text-center my-5 py-5">
                  <h3 class="mt-4">Mohon Maaf,</h3>
                  <h6 class="font-weight-light mb-3">Saat ini belum ditemukan artikel apa pun. Coba lagi nanti.</h6>
                  <a href="{{ route('homes.news.index') }}">Klik Untuk Kembali</a>
                </div>
              @endif
            @else
              <h3 class="sidebar-title">Search</h3>
              <div class="sidebar-item search-form">
                <form action="{{ route($route . '.index') }}" method="get" enctype="multipart/form-data"
                  accept-charset="utf-8">
                  <input name="q" type="text" value="{{ $query }}" placeholder="cari disini...">
                  <button type="submit"><i class="bi bi-search"></i></button>
                </form>
              </div>


              <h3 class="sidebar-title">Kategori</h3>
              <div class="sidebar-item tags">
                <ul>
                  <li>
                    <a class="{{ !isset($category) || ($category && $category == 'latest') ? ' active' : null }}"
                      href="{{ route($route . '.index', ['q' => $query]) }}">
                      Terbaru</a>
                  </li>
                  @foreach ($categories as $c)
                    <li><a class="{{ $category == $c->slug ? 'active' : null }}"
                        href="{{ route($route . '.index', ['q' => $query, 'cat' => $c->slug]) }}">{{ $c->name }}</a>
                    </li>
                  @endforeach
                </ul>
              </div><!-- End sidebar tags-->
            @endif
          </div><!-- End sidebar -->
        </div><!-- End blog sidebar -->
      </div>

      {{-- blog --}}
      <div class="row" data-aos="zoom-in">

        <div class="section-title-artikel mb-5 mt-2">
          <h3>Artikel</h3>
        </div>

        @foreach ($articles as $a)
          <div class="col-lg-4 entries mt-3">
            <article class="entry">
              <div class="entry-img">
                <img class="img-fluid" src="{{ asset($a->showThumbnailSm) }}" alt="{{ $a->title }}">
              </div>
              <h2 class="entry-title">
                <a href="{{ route($route . '.show', ['slug' => $a->idSlug]) }}">{{ $a->title }}</a>
              </h2>
              <div class="entry-meta">
                <ul>
                  <li class="d-flex align-items-center"><i class="bi bi-person"></i> <a
                      href="{{ route($route . '.show', ['slug' => $a->idSlug]) }}">{{ $a->author->name }}</a>
                  </li>
                  <li class="d-flex align-items-center mt-1"><i class="bi bi-clock"></i> <a
                      href="{{ route($route . '.show', ['slug' => $a->idSlug]) }}"><time>{{ $a->published_at ? $a->publishedAtIdFull : $a->createdAtId }}</time></a>
                  </li>
                </ul>
              </div>
              {{-- <div class="entry-content">
                <div class="read-more">
                  <a href="blog-single.html">Read More</a>
                </div>
              </div> --}}
            </article>
          </div>
        @endforeach


        <div class="blog-pagination">
          @if ($articles->hasPages())
            <div class="btn-next d-flex justify-content-between">
              @if (!$articles->onFirstPage())
                <a href="{{ $articles->appends(request()->input())->previousPageUrl() }}"><i
                    class="mdi mdi-arrow-left"></i> Kembali</a>
              @else
                <a class="disabled" href="javascript:void(0)">Kembali</a>
              @endif
              @if ($articles->hasMorePages())
                <a href="{{ $articles->appends(request()->input())->nextPageUrl() }}">Selanjutnya <i
                    class="mdi mdi-arrow-right"></i></a>
              @else
                <a class="disabled" href="javascript:void(0)">Selanjutnya</a>
              @endif
            </div>
          @endif
        </div><!-- End blog pagination -->

      </div>

    </div>
  </section><!-- End Blog Section -->
@endsection
