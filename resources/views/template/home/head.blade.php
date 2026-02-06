<base href="./">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
<meta name="robots" content="index, follow">

<title>{{ config('app.name') }} - @yield('title')</title>

<!--SEO Optimize-->
<meta name="description" content="Dari website, SEO, iklan digital, hingga strategi media sosial Digiyok.com hadir dengan layanan lengkap untuk mendukung transformasi digital bisnis Anda.">
<meta name="keywords" content="@yield('keywords'), digiyok, home, website, konsultan IT, Pelatihan Digital, Ditigal Marketing">

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-7YEWGBV5JL"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-7YEWGBV5JL');
</script>

<!-- favicon -->
<link href="{{ asset('img/favicon/apple-touch-icon.png') }}" rel="apple-touch-icon" sizes="180x180">
<link type="image/png" href="{{ asset('img/favicon/favicon-32x32.png') }}" rel="icon" sizes="32x32">
<link type="image/png" href="{{ asset('img/favicon/favicon-16x16.png') }}" rel="icon" sizes="16x16">
<link href="{{ asset('img/favicon/site.webmanifest') }}" rel="manifest">
<link href="{{ asset('img/favicon/safari-pinned-tab.svg') }}" rel="mask-icon" color="#f7921c">
<link href="{{ asset('img/favicon/favicon.ico') }}" rel="shortcut icon">
<meta name="apple-mobile-web-app-title" content="{{ config('app.name') }} - @yield('title')">
<meta name="application-name" content="{{ config('app.name') }}">
<meta name="msapplication-TileColor" content="#16b69c">
<meta name="theme-color" content="#ffffff">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
<link
  href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Roboto:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
  rel="stylesheet">

<!-- Vendor Files -->
<link href={{ asset('vendor/bootstrap/5/css/bootstrap.min.css') }} rel="stylesheet">
<link href={{ asset('vendor/aos/aos.css') }} rel="stylesheet">
<link href={{ asset('vendor/glightbox/css/glightbox.min.css') }} rel="stylesheet">
<link href={{ asset('vendor/swiper/swiper-bundle.min.css') }} rel="stylesheet">
<link href={{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }} rel="stylesheet">
<link href={{ asset('vendor/remixicon/remixicon.css') }} rel="stylesheet">
<link href={{ asset('vendor/boxicons/css/boxicons.min.css') }} rel="stylesheet">
<link type="text/css" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
<link type="text/css" href="{{ asset('vendor/iconic/css/material-design-iconic-font.min.css') }}" rel="stylesheet">
<link type="text/css" href="{{ asset('vendor/materialdesign/css/materialdesignicons.min.css') }}" rel="stylesheet">

@yield('headvendor')

<!-- Variables CSS Files. Uncomment your preferred color scheme -->
<link href={{ asset('css/home/variables.css') }} rel="stylesheet">

<!-- Template Main CSS File -->
<link href={{ asset('css/home/main.css') }} rel="stylesheet">
