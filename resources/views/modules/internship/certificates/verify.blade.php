<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ config('app.name') }} - Verifikasi Sertifikat</title>
    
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
            padding: 30px 15px;
        }
        
        .verify-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .verify-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 25px 80px rgba(0,0,0,0.15);
            overflow: hidden;
        }
        
        /* Header */
        .verify-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }
        
        .verify-header::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 40px;
            background: #fff;
            border-radius: 50%;
        }
        
        .verify-badge {
            width: 90px;
            height: 90px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            backdrop-filter: blur(10px);
            border: 3px solid rgba(255,255,255,0.3);
        }
        
        .verify-badge i {
            font-size: 42px;
            color: #fff;
        }
        
        .verify-header h1 {
            color: #fff;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .verify-header p {
            color: rgba(255,255,255,0.9);
            font-size: 0.95rem;
            margin: 0;
        }
        
        /* Content */
        .verify-content {
            padding: 40px 30px;
        }
        
        /* Section Title */
        .section-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--secondary);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-title i {
            color: var(--primary);
        }
        
        .section-title::after {
            content: '';
            flex: 1;
            height: 2px;
            background: linear-gradient(90deg, var(--primary-light), transparent);
        }
        
        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        @media (max-width: 576px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .info-item {
            background: #f8fafb;
            border-radius: 12px;
            padding: 16px 20px;
            border-left: 4px solid var(--primary);
        }
        
        .info-item label {
            font-size: 0.75rem;
            color: #8898aa;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            display: block;
        }
        
        .info-item .value {
            font-size: 1rem;
            font-weight: 600;
            color: var(--secondary);
        }
        
        .info-item .badge {
            font-size: 0.8rem;
            padding: 6px 14px;
            border-radius: 20px;
        }
        
        .badge-completion {
            background: var(--primary);
            color: #fff;
        }
        
        .badge-recommendation {
            background: #17a2b8;
            color: #fff;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        
        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        .stat-card {
            background: linear-gradient(145deg, #f8fafb, #ffffff);
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            border: 1px solid #eef2f5;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        
        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 1.2rem;
        }
        
        .stat-icon.primary { background: rgba(74, 202, 159, 0.15); color: var(--primary-dark); }
        .stat-icon.warning { background: rgba(255, 193, 7, 0.15); color: #e0a800; }
        .stat-icon.success { background: rgba(40, 167, 69, 0.15); color: #28a745; }
        .stat-icon.info { background: rgba(23, 162, 184, 0.15); color: #17a2b8; }
        
        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 4px;
        }
        
        .stat-label {
            font-size: 0.75rem;
            color: #8898aa;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Score Card */
        .score-card {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 20px;
            padding: 35px;
            text-align: center;
            color: #fff;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }
        
        .score-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        }
        
        .score-card .score-label {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            opacity: 0.9;
            margin-bottom: 10px;
        }
        
        .score-card .score-value {
            font-size: 4rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 5px;
        }
        
        .score-card .score-max {
            font-size: 1.2rem;
            opacity: 0.8;
        }
        
        .score-card .grade-badge {
            display: inline-block;
            background: rgba(255,255,255,0.25);
            padding: 8px 25px;
            border-radius: 25px;
            font-size: 1.1rem;
            font-weight: 600;
            margin-top: 15px;
            backdrop-filter: blur(5px);
        }
        
        /* Footer */
        .verify-footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #eef2f5;
        }
        
        .verify-footer p {
            color: #8898aa;
            font-size: 0.85rem;
            margin-bottom: 8px;
        }
        
        .verify-footer .company {
            color: var(--secondary);
            font-weight: 600;
        }
        
        /* Period Cards */
        .period-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        
        @media (max-width: 576px) {
            .period-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .period-card {
            background: #f8fafb;
            border-radius: 12px;
            padding: 18px;
            text-align: center;
        }
        
        .period-card i {
            font-size: 1.5rem;
            color: var(--primary);
            margin-bottom: 10px;
        }
        
        .period-card .label {
            font-size: 0.7rem;
            color: #8898aa;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        
        .period-card .value {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--secondary);
        }
    </style>
</head>
<body>
    <div class="verify-container">
        <div class="verify-card">
            <!-- Header -->
            <div class="verify-header">
                <div class="verify-badge">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1>Sertifikat Terverifikasi</h1>
                <p>Sertifikat ini resmi dan tervalidasi</p>
            </div>

            <div class="verify-content">
                <!-- Certificate Info -->
                <div class="section-title">
                    <i class="fas fa-certificate"></i>
                    <span>Informasi Sertifikat</span>
                </div>
                
                <div class="info-grid">
                    <div class="info-item">
                        <label>Nomor Sertifikat</label>
                        <div class="value">{{ $certificate->certificate_number }}</div>
                    </div>
                    <div class="info-item">
                        <label>Tipe</label>
                        <div class="value">
                            @if($certificate->certificate_type == 'completion')
                                <span class="badge badge-completion">Sertifikat Penyelesaian</span>
                            @else
                                <span class="badge badge-recommendation">Surat Rekomendasi</span>
                            @endif
                        </div>
                    </div>
                    <div class="info-item">
                        <label>Nama Peserta</label>
                        <div class="value">{{ $certificate->intern->name }}</div>
                    </div>
                    <div class="info-item">
                        <label>Tanggal Terbit</label>
                        <div class="value">{{ $certificate->issue_date->format('d F Y') }}</div>
                    </div>
                    <div class="info-item">
                        <label>Posisi</label>
                        <div class="value">{{ $certificate->placement->position->title ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <label>Departemen</label>
                        <div class="value">{{ $certificate->placement->department->name ?? '-' }}</div>
                    </div>
                </div>

                <!-- Period -->
                <div class="section-title">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Periode Magang</span>
                </div>
                
                <div class="period-grid">
                    <div class="period-card">
                        <i class="fas fa-play-circle"></i>
                        <div class="label">Tanggal Mulai</div>
                        <div class="value">{{ $certificate->placement->start_date->format('d M Y') }}</div>
                    </div>
                    <div class="period-card">
                        <i class="fas fa-stop-circle"></i>
                        <div class="label">Tanggal Selesai</div>
                        <div class="value">{{ $certificate->placement->end_date->format('d M Y') }}</div>
                    </div>
                    <div class="period-card">
                        <i class="fas fa-clock"></i>
                        <div class="label">Durasi</div>
                        <div class="value">{{ $certificate->placement->start_date->diffInMonths($certificate->placement->end_date) }} Bulan</div>
                    </div>
                </div>

                <!-- Stats -->
                <div class="section-title">
                    <i class="fas fa-chart-bar"></i>
                    <span>Statistik Kinerja</span>
                </div>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon primary">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-value">{{ $totalWorkDays }}</div>
                        <div class="stat-label">Hari Kerja</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <div class="stat-value">{{ number_format($totalWorkHours, 0) }}</div>
                        <div class="stat-label">Jam Kerja</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="stat-value">{{ $attendanceRate }}%</div>
                        <div class="stat-label">Kehadiran</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon info">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="stat-value">{{ $completedTasks }}/{{ $totalTasks }}</div>
                        <div class="stat-label">Tugas Selesai</div>
                    </div>
                </div>

                <!-- Score -->
                @if($latestEvaluation && $latestEvaluation->total_score)
                <div class="section-title">
                    <i class="fas fa-star"></i>
                    <span>Nilai Evaluasi</span>
                </div>
                
                <div class="score-card">
                    <div class="score-label">Nilai Keseluruhan</div>
                    <div class="score-value">{{ number_format($latestEvaluation->total_score, 0) }}</div>
                    <div class="score-max">dari 100</div>
                    @if($latestEvaluation->grade)
                    <div class="grade-badge">Grade {{ $latestEvaluation->grade }}</div>
                    @endif
                </div>
                @endif

                <!-- Footer -->
                <div class="verify-footer">
                    <p><i class="fas fa-shield-alt mr-1"></i> Diverifikasi pada {{ now()->format('d F Y, H:i') }} WIB</p>
                    <p class="company">{{ config('app.name') }} - PT. Lumintoo Sukses Incomso.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
