<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ config('app.name') }} - Sertifikat Tidak Ditemukan</title>
    
      <!-- Favicon -->
    <link href="{{ asset('img/favicon/apple-touch-icon.png') }}" rel="apple-touch-icon" sizes="180x180">
    <link type="image/png" href="{{ asset('img/favicon/favicon-32x32.png') }}" rel="icon" sizes="32x32">
    <link type="image/png" href="{{ asset('img/favicon/favicon-16x16.png') }}" rel="icon" sizes="16x16">
    <link href="{{ asset('img/favicon/site.webmanifest') }}" rel="manifest">
    <link href="{{ asset('img/favicon/safari-pinned-tab.svg') }}" rel="mask-icon" color="#f7921c">
    <link href="{{ asset('img/favicon/favicon.ico') }}" rel="shortcut icon">
    <meta name="apple-mobile-web-app-title" content="{{ config('app.name') }} - @yield('title')">
    <meta name="application-name" content="{{ config('app.name') }}">
    <meta name="msapplication-TileColor" content="#f7921c">
    <meta name="theme-color" content="#ffffff">
    
    <!-- Icons -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Main styles -->
    <link href="{{ asset('css/admin/digiyok.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/home/variables.css') }}" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4aca9f;
            --primary-dark: #16b69c;
            --primary-light: #adf0a6;
            --secondary: #485664;
            --danger: #e74c3c;
            --danger-light: #fadbd8;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            min-height: 100vh;
            font-family: 'Montserrat', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }
        
        .error-container {
            max-width: 480px;
            width: 100%;
        }
        
        .error-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 25px 80px rgba(0,0,0,0.15);
            overflow: hidden;
            text-align: center;
        }
        
        .error-header {
            background: linear-gradient(135deg, var(--danger) 0%, #c0392b 100%);
            padding: 50px 30px 60px;
            position: relative;
        }
        
        .error-header::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 40px;
            background: #fff;
            border-radius: 50%;
        }
        
        .error-badge {
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            backdrop-filter: blur(10px);
            border: 3px solid rgba(255,255,255,0.3);
        }
        
        .error-badge i {
            font-size: 48px;
            color: #fff;
        }
        
        .error-header h1 {
            color: #fff;
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0;
        }
        
        .error-content {
            padding: 50px 35px 40px;
        }
        
        .error-content p {
            color: var(--secondary);
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 25px;
        }
        
        .error-content code {
            background: #f8f9fa;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            color: var(--danger);
            font-weight: 600;
        }
        
        .btn-home {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #fff;
            padding: 14px 30px;
            border-radius: 50px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(74, 202, 159, 0.35);
        }
        
        .btn-home:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(74, 202, 159, 0.45);
            color: #fff;
            text-decoration: none;
        }
        
        .btn-home i {
            font-size: 1.1rem;
        }
        
        .error-footer {
            padding: 20px;
            background: #f8fafb;
            border-top: 1px solid #eef2f5;
        }
        
        .error-footer p {
            color: #8898aa;
            font-size: 0.8rem;
            margin: 0;
        }
        
        .error-footer .company {
            color: var(--secondary);
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-card">
            <div class="error-header">
                <div class="error-badge">
                    <i class="fas fa-times-circle"></i>
                </div>
                <h1>Sertifikat Tidak Ditemukan</h1>
            </div>
            
            <div class="error-content">
                <p>
                    Sertifikat dengan nomor <code>{{ $certificateNumber }}</code> tidak ditemukan dalam sistem kami.
                </p>
                <p>
                    Pastikan nomor sertifikat sudah benar atau hubungi administrator untuk bantuan lebih lanjut.
                </p>
                <a href="{{ url('/') }}" class="btn-home">
                    <i class="fas fa-home"></i>
                    Kembali ke Beranda
                </a>
            </div>
            
            <div class="error-footer">
                <p><span class="company">{{ config('app.name') }}</span> - PT. Lumintoo Sukses Incomso.</p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
