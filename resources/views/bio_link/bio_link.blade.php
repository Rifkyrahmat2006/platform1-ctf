<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Digiyok Present</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href={{ asset('img/favicon/favicon.ico') }} rel="icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400;500&family=Inter:wght@400;500&family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href={{ asset('vendor/bootstrap/5/css/bootstrap.min.css') }} rel="stylesheet">
  <link href={{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }} rel="stylesheet">
  <link href={{ asset('vendor/swiper/swiper-bundle.min.css') }} rel="stylesheet">
  <link href={{ asset('vendor/glightbox/css/glightbox.min.css') }} rel="stylesheet">
  <link href={{ asset('vendor/aos/aos.css') }} rel="stylesheet">

  <!-- Template Main CSS Files -->
  <link href={{ asset('css/landing/landing.css') }} rel="stylesheet">


</head>

<body>
  <div class="contaier">
    {{-- Brand logo --}}
    <div class="brand-logo">
      <img class="img-fluid"
        src="{{ $data['bioLogo'] ? asset($data['bioLogo']) : asset('img/bio_link/bio-link-default.png') }}"
        alt="">
    </div>

    @if ($data['companyName'])
      <h3 class="title">{{ $data['companyName'] }}</h3>
    @endif

    <div class="container content-lp ">
      @if ($links && count($links) > 0)
        @foreach ($links as $l)
          <a href={{ $l->link }} target="_blank">
            <h5 class="service"> <img class="img-fluid img-icon" src="{{ asset($l->showIcon) }}"
                alt="{{ strtolower($l->name) }}"> {{ $l->name }}</h5>
          </a>
        @endforeach
      @endif
    </div>

    @if ($mysocial && count($mysocial) > 0)
      <div class="title-social-media container d-flex justify-content-center">
        <h2>My Socials</h2>
      </div>

      <div class="container social-media">
        @foreach ($mysocial as $ms)
          <a class="sosmed" href={{ $ms->link }} target="_blank">
            <i class="{{ $ms->socialMedia ? $ms->socialMedia->icon : 'bi bi-web' }}"></i>
          </a>
        @endforeach
      </div>
    @endif




  </div>

  <!-- ======= Footer ======= -->
  <footer class="footer" id="footer">
    <div class="copyright">
      © Copyright
      <script>
        document.write(new Date().getFullYear());
      </script> Digiyok.

    </div>
  </footer>

  <a class="scroll-top d-flex align-items-center justify-content-center" href="#"><i
      class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src={{ asset('vendor/bootstrap/5/js/bootstrap.bundle.min.js') }}></script>
  <script src={{ asset('vendor/swiper/swiper-bundle.min.js') }}></script>
  <script src={{ asset('vendor/glightbox/js/glightbox.min.js') }}></script>
  <script src={{ asset('/vendor/aos/aos.js') }}></script>
  <script src={{ asset('vendor/php-email-form/validate.js') }}></script>

  <!-- Template Main JS File -->
  <script src={{ asset('js/main.js') }}></script>

</body>

</html>
