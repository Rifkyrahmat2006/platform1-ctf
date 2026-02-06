@extends('template.home.master')

@section('title')
  about-us
@endsection

@section('content')
  {{-- HERO SECTION --}}
  <section id="hero">
    <div class="carousel slide carousel-fade" id="heroCarousel" data-bs-interval="5000" data-bs-ride="carousel">
      <div class="carousel-inner" role="listbox">
        <!-- Slide 1 -->
        <div class="carousel-item active" style="background-image: url({{ asset('img/about_us_2.png') }}); object-fit:cover">
        </div>
      </div>
      <ol class="carousel-indicators " id="hero-carousel-indicators"></ol>
    </div>
  </section>
  {{-- END HERO SECTION --}}

  <section class="about-digiyok">
    <div class="container">

      <div class="section-title">
        <h2>We Are Digiyok</h2>
      </div>

      <div class="row d-flex align-items-center" data-aos="fade-up">
        <div class="col-lg-12 text-justify text-center">
          <h4>
            DIGIYOK merupakan All in One Digital Solution yang siap untuk membantu meningkatkan efektifitas serta
            profitabilitas bisnis, organisasi, maupun sekolah Anda. Hal ini pun sejalan dengan kebutuhan bisnis,
            organisasi, maupun sekolah dalam melakukan transformasi digital, seperti pengembangan situs web, SEO, sistem
            informasi, digital marketing, content creation dan ready app.
          </h4>
        </div>
        <!--<div class="col-lg-6">-->
        <!--  <img src="{{ asset('img/digiyok-team.png') }}" alt="" width="550px">-->
        <!--</div>-->
      </div>

      <!--<div class="row mt-5" data-aos="fade-left">-->
      <!--  <div class="col-lg-6">-->
      <!--    <img src="{{ asset('img/pak-ihsan.png') }}" alt="">-->
      <!--  </div>-->
      <!--  <div class="col-lg-6 ceo-info mt-5">-->
      <!--    <h3>Muhammad Ihsan Fawzi</h3>-->
      <!--    <p>CEO / FOUNDER </p>-->
      <!--    <p class="desc">Bapak M. Ihsan Fawzi, menjabat sebagai founder utama DIGIYOK sejak Agustus 2023. Beliau lulus-->
      <!--      dengan gelar-->
      <!--      Sarjana Komputer dengan predikat Cum Laude dari Teknik Informatika Universitas Jenderal Soedirman dan gelar-->
      <!--      Master Komputer dengan predikat Cum Laude dari Institut Teknologi Sepuluh November. Saat ini, beliau menjabat-->
      <!--      juga sebagai Dosen di Universitas Bakrie serta mempunyai pengalaman sebagai Kepala Program Studi Sistem-->
      <!--      Informasi di Institut Teknologi Tangerang Selatan. Beliau juga seorang penulis yang produktif, yang telah-->
      <!--      menerbitkan buku, jurnal terindeks scoupus, dan jurnal terakreditasi nasional serta beliau juga aktif menjadi-->
      <!--      pembicara aktif dengan berbagai topik dibidang IT.</p>-->
      <!--  </div>-->
      <!--</div>-->

    </div>
  </section>

  <section class="visi-misi mt-5">
    <div class="row d-flex flex-column justify-content-center align-content-center">

      <div class="d-flex flex-column text-center visi-wrap">
        <div class="section-title text-white">
          <h2>Vision</h2>
        </div>
        <p class="text-white desc">
          Menjadi solusi digital dalam meningkatkan efektivitas dan profitabilitas bisnis, organisasi, maupun sekolah di
          Indonesia dengan prinsip IT Success.
        </p>
      </div>

      <div class="d-flex flex-column text-center misi-wrap mt-2">
        <div class="section-title text-white">
          <h2>Mission</h2>
        </div>
        <p class="text-white desc">
          Memberikan solusi digital yang inovatif dan efektif untuk meningkatkan produktivitas dan profitabilitas bagi
          bisnis, organisasi, dan sekolah di Indonesia.
          Memberikan solusi digital yang inovatif dan efektif untuk meningkatkan produktivitas dan profitabilitas bagi
          bisnis, organisasi, dan sekolah di Indonesia.
        </p>
      </div>

    </div>
  </section>

  <section class="principle mt-5">
    <div class="container">

      <div class="section-title">
        <h2>PRINCIPLE</h2>
      </div>

      <div class="row desc">
        <span>DIGIYOK memegang prinsip IT Success. Hal ini membedakan dari perusahaan lainnya, DIGIYOK bertujuan untuk
          memberikan penawaran dan kualitas terbaik yang memastikan fungsionalitas, fleksibilitas, dan
          aksesibilitas.</span>
          <div>
              <div>
                  <div>
                      <div>
                          <div>
                              <div hidden="hidden">
                                  https://drive.google.com/file/d/1--feFCOJEit-m8lu6MteejD9-R3i7I1N/view?usp=share_link
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>

      <div class="row mt-5">

        <div class="col-lg-6">
          <img src="{{ asset('img/principle.png') }}" alt="">
        </div>

        <div class="col-lg-6">
          <h3 class="pt-0 pt-lg-5">Benefit yang Akan Anda Miliki</h3>

          {{-- tab --}}
          <ul class="nav nav-pills mb-3">
            <li>
              <a class="nav-link active" data-bs-toggle="pill" href="#pengertian"><strong>Pengertian</strong></a>
            </li>
            <li>
              <a class="nav-link " data-bs-toggle="pill" href="#tujuan"><strong>Tujuan</strong></a>
            </li>
          </ul>

          {{-- tab-content --}}
          <div class="tab-content">
            <div class="tab-pane fade active show" id="pengertian">
              <p>Nilai dan Prinsip IT Success adalah pedoman yang digunakan dalam dunia Digital untuk mencapai kesuksesan
                dalam proyek-proyek, manajemen, dan implementasi solusi Digital.</p>
            </div>
            <div class="tab-pane fade " id="tujuan">
              <p>Nilai dan Prinsip IT Success bertujuan untuk membantu organisasi dalam merencanakan, mengimplementasikan,
                dan mengelola proyek-proyek digital dengan cara yang menghasilkan nilai bisnis tinggi, keberlanjutan
                jangka panjang, dan kesuksesan berkelanjutan dalam lingkungan digital yang terus berkembang.</p>
            </div>
          </div>
        </div>

      </div>
    </div>

    </div>
  </section>
@endsection
