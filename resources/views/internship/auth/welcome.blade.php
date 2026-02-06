<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <title>Program Magang - {{ config('app.name') }}</title>

    <!-- Fonts -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #16b69c 0%, #0e7a69 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            width: 100%;
        }

        .hero {
            text-align: center;
            color: white;
            margin-bottom: 60px;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .hero p {
            font-size: 1.3rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 50px 40px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
        }

        .card-icon {
            width: 100px;
            height: 100px;
            margin: 0 auto 30px;
            background: linear-gradient(135deg, #16b69c 0%, #0e7a69 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-icon i {
            font-size: 3rem;
            color: white;
        }

        .card h2 {
            font-size: 1.8rem;
            color: #2d3748;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .card p {
            color: #718096;
            margin-bottom: 30px;
            font-size: 1rem;
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #16b69c 0%, #0e7a69 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(22, 182, 156, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(22, 182, 156, 0.5);
            color: white;
        }

        .btn-outline {
            background: white;
            color: #16b69c;
            border: 2px solid #16b69c;
        }

        .btn-outline:hover {
            background: #16b69c;
            color: white;
            transform: translateY(-2px);
        }

        .features {
            margin-top: 60px;
            text-align: center;
        }

        .features h3 {
            color: white;
            font-size: 2rem;
            margin-bottom: 40px;
            font-weight: 700;
        }

        .feature-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .feature-item {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 30px 20px;
            border-radius: 15px;
            color: white;
            transition: all 0.3s ease;
        }

        .feature-item:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-5px);
        }

        .feature-item i {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .feature-item h4 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .footer {
            text-align: center;
            margin-top: 80px;
            padding-top: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }

        .footer a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.3s ease;
        }

        .footer a:hover {
            opacity: 0.8;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="hero">
            <h1><i class="fas fa-graduation-cap"></i> Program Magang</h1>
            <p>Bergabunglah dengan program magang kami dan kembangkan kemampuan Anda bersama para profesional. Dapatkan pengalaman berharga yang akan membentuk karir Anda.</p>
        </div>

        <div class="cards">
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h2>Daftar Sekarang</h2>
                <p>Belum punya akun? Daftar sekarang dan mulai perjalanan karir Anda bersama kami.</p>
                <a href="{{ route('internship.register') }}" class="btn btn-primary">
                    <i class="fas fa-user-plus mr-2"></i> Daftar
                </a>
            </div>

            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-sign-in-alt"></i>
                </div>
                <h2>Sudah Punya Akun?</h2>
                <p>Masuk ke dashboard Anda dan lanjutkan program magang yang sedang berjalan.</p>
                <a href="{{ route('internship.login') }}" class="btn btn-outline">
                    <i class="fas fa-sign-in-alt mr-2"></i> Masuk
                </a>
            </div>
        </div>

        <div class="features">
            <h3>Mengapa Bergabung dengan Kami?</h3>
            <div class="feature-list">
                <div class="feature-item">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <h4>Mentoring Profesional</h4>
                    <p>Belajar langsung dari para ahli di bidangnya</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-project-diagram"></i>
                    <h4>Proyek Nyata</h4>
                    <p>Kerjakan proyek yang berdampak langsung</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-certificate"></i>
                    <h4>Sertifikat Resmi</h4>
                    <p>Dapatkan sertifikat setelah menyelesaikan program</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-users"></i>
                    <h4>Networking</h4>
                    <p>Bangun koneksi dengan profesional lainnya</p>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p class="mt-2">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Kembali ke Beranda</a> | 
                <a href="{{ route('login') }}" class="ml-3"><i class="fas fa-user-shield mr-1"></i> Login Admin</a>
            </p>
        </div>
    </div>
</body>
</html>
