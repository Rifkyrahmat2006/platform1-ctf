@extends('template.home.master')

@section('title')
  CONTACT
@endsection

@section('content')
  {{-- HERO SECTION --}}
  <section id="hero">
    <div class="carousel slide carousel-fade" id="heroCarousel" data-bs-interval="5000" data-bs-ride="carousel">
      <div class="carousel-inner" role="listbox">
        <!-- Slide 1 -->
        <div class="carousel-item active" style="background-image: url({{ asset('img/contact.png') }}); object-fit:cover">
        </div>
      </div>
      <ol class="carousel-indicators " id="hero-carousel-indicators"></ol>
    </div>
  </section>
  {{-- END HERO SECTION --}}


  <section class="contact" id="contact">
    <div class="container">

      <div class="row justify-content-center" data-aos="fade-up">
        <div class="col-lg-6 d-flex flex-column gap-3">
          <h3>Join Us. Dive into how we can customize solutions to suit your needs.</h3>
          <p>“Need more information? Contact us via our social media profiles below and let's start the conversation.”</p>
          <div class="left-wrap">
            <div class="d-flex gap-3">
              <i class="bi bi-instagram icon-green-dark"></i>
              <p>@digiyok</p>
            </div>
            <div class="d-flex gap-3">
              <i class="bi bi-tiktok icon-green-dark"></i>
              <p>@digiyok</p>
            </div>
            <div class="d-flex gap-3">
              <i class="bi bi-linkedin icon-green-dark"></i>
              <a href="https://www.linkedin.com/company/digiyok/">https://www.linkedin.com/company/digiyok/</a>
            </div>
          </div>
        </div>

        <div class="col-lg-6 mt-5">
          <form class="php-email-form" role="form" action="contact-us/store" method="POST">
            @csrf
            <div class="row">
              <div class="col-md-6 form-group">
                <input class="form-control" id="name" name="name" type="text" placeholder="Name" required>
              </div>
              <div class="col-md-6 form-group mt-3 mt-md-0">
                <input class="form-control" id="company-name" name="companyName" type="text"
                  placeholder="Company/Institution Name" required>
              </div>
            </div>
            <div class="row mt-3">
              <div class="col-md-6 form-group">
                <input class="form-control" id="phone" name="phone" type="number" placeholder="Phone Number"
                  required>
              </div>
              <div class="col-md-6 form-group mt-3 mt-md-0">
                <input class="form-control" id="email" name="email" type="email" placeholder="Your Email"
                  required>
              </div>
            </div>
            <div class="form-group mt-3">
              <input class="form-control" id="subject" name="subject" type="text" placeholder="Subject" required>
            </div>
            <div class="form-group mt-3">
              <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
            </div>
            {{-- <div class="my-3">
              <div class="loading">Loading</div>
              <div class="error-message"></div>
              <div class="sent-message">Your message has been sent. Thank you!</div>
            </div> --}}
            <div class="text-center"><button class="w-100" type="submit">Kirim Pesan</button></div>
          </form>
        </div>
        @if (Session::has('success'))
          <script>
            alert('{{ Session::get('success') }}');
          </script>
        @endif
        @if (Session::has('danger'))
          <script>
            alert('{{ Session::get('danger') }}');
          </script>
        @endif
      </div>

      <div class="row mt-5 justify-content-start" data-aos="fade-up">
        <div class="col-lg-6 d-flex flex-column gap-3">
          <h3>DIGIYOK OFFICE</h3>
          <p>“Need more information? Contact us via our social media profiles below and let's start the conversation.”</p>
          <div class="left-wrap">
            <div class="d-flex gap-3">
              <i class="bi bi-pin-map icon-green-dark"></i>
              <p>Jl. Puri Beta Utara No.13, RT.004/RW.012, Larangan Utara, Kec. Larangan, Kota Tangerang, Banten 15154</p>
            </div>
            <div class="d-flex gap-3">
              <i class="bi bi-phone-fill icon-green-dark"></i>
              <p>Phone: +62 855-8824-806</p>
            </div>
            <div class="d-flex gap-3">
              <i class="ri ri-mail-add-fill icon-green-dark"></i>
              <p>Email: admin@digiyok.com</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section><!-- End Contact Section -->
@endsection
