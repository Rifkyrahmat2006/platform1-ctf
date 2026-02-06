@extends('template.home.master')

@section('title')
  {{ $active }}
@endsection

@section('headmeta')
  <style>
    .position-hero {
      background: linear-gradient(135deg, #16b69c 0%, #0e7a69 100%);
      padding: 120px 0 60px;
      color: white;
    }

    .position-hero .breadcrumb {
      background: transparent;
      padding: 0;
      margin-bottom: 20px;
    }

    .position-hero .breadcrumb a {
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
    }

    .position-hero .breadcrumb a:hover {
      color: white;
    }

    .position-hero .breadcrumb-item.active {
      color: white;
    }

    .position-hero .breadcrumb-item+.breadcrumb-item::before {
      color: rgba(255, 255, 255, 0.6);
    }

    .position-hero h1 {
      font-size: 2.2rem;
      font-weight: 700;
      margin-bottom: 15px;
    }

    .position-hero .department-badge {
      background: rgba(255, 255, 255, 0.2);
      padding: 8px 20px;
      border-radius: 30px;
      display: inline-block;
      font-size: 0.95rem;
    }

    .position-meta-hero {
      display: flex;
      flex-wrap: wrap;
      gap: 25px;
      margin-top: 25px;
    }

    .meta-item-hero {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .meta-item-hero i {
      font-size: 1.2rem;
      opacity: 0.9;
    }

    .content-section {
      padding: 60px 0;
    }

    .main-content {
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 30px rgba(0, 0, 0, 0.08);
      padding: 40px;
      margin-top: -40px;
      position: relative;
    }

    .content-block {
      margin-bottom: 35px;
    }

    .content-block h3 {
      color: #2d3748;
      font-weight: 600;
      font-size: 1.3rem;
      margin-bottom: 20px;
      padding-bottom: 10px;
      border-bottom: 2px solid #16b69c;
      display: inline-block;
    }

    .content-block p,
    .content-block li {
      color: #4a5568;
      line-height: 1.8;
    }

    .content-block ul {
      padding-left: 20px;
    }

    .content-block ul li {
      margin-bottom: 10px;
      position: relative;
    }

    .content-block ul li::marker {
      color: #16b69c;
    }

    .skill-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .skill-tag {
      background: linear-gradient(135deg, #e6f7f4 0%, #d4f1ec 100%);
      color: #0e7a69;
      padding: 8px 18px;
      border-radius: 25px;
      font-size: 0.9rem;
      font-weight: 500;
    }

    .sidebar-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 30px rgba(0, 0, 0, 0.08);
      padding: 30px;
      margin-bottom: 25px;
      position: sticky;
      top: 100px;
    }

    .sidebar-card h4 {
      color: #2d3748;
      font-weight: 600;
      margin-bottom: 25px;
      padding-bottom: 15px;
      border-bottom: 1px solid #e2e8f0;
    }

    .info-item {
      display: flex;
      align-items: flex-start;
      gap: 15px;
      margin-bottom: 20px;
    }

    .info-item i {
      color: #16b69c;
      font-size: 1.2rem;
      margin-top: 3px;
    }

    .info-item .info-label {
      font-size: 0.85rem;
      color: #718096;
      margin-bottom: 3px;
    }

    .info-item .info-value {
      font-weight: 600;
      color: #2d3748;
    }

    .deadline-alert {
      background: linear-gradient(135deg, #fff5f5 0%, #fed7d7 100%);
      border: 1px solid #feb2b2;
      border-radius: 10px;
      padding: 15px 20px;
      margin-bottom: 25px;
    }

    .deadline-alert i {
      color: #e53e3e;
    }

    .deadline-alert .days-left {
      font-weight: 700;
      color: #e53e3e;
    }

    .btn-apply-main {
      background: linear-gradient(135deg, #16b69c 0%, #0e7a69 100%);
      color: white;
      border: none;
      padding: 15px 30px;
      border-radius: 10px;
      font-size: 1.1rem;
      font-weight: 600;
      width: 100%;
      display: block;
      text-align: center;
      text-decoration: none;
      transition: all 0.3s;
    }

    .btn-apply-main:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(22, 182, 156, 0.4);
      color: white;
    }

    .btn-apply-main:disabled,
    .btn-apply-main.disabled {
      background: #cbd5e0;
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
    }

    .btn-login-to-apply {
      background: transparent;
      border: 2px solid #16b69c;
      color: #16b69c;
      padding: 12px 30px;
      border-radius: 10px;
      font-weight: 600;
      width: 100%;
      display: block;
      text-align: center;
      text-decoration: none;
      transition: all 0.3s;
      margin-top: 15px;
    }

    .btn-login-to-apply:hover {
      background: #16b69c;
      color: white;
    }

    .how-to-apply-card {
      background: linear-gradient(135deg, #f0fff4 0%, #c6f6d5 100%);
      border: 1px solid #9ae6b4;
      border-radius: 10px;
      padding: 20px;
      margin-top: 20px;
    }

    .how-to-apply-card h5 {
      color: #276749;
      font-weight: 600;
      margin-bottom: 15px;
    }

    .apply-step {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      margin-bottom: 12px;
    }

    .apply-step-number {
      width: 24px;
      height: 24px;
      background: #276749;
      color: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.75rem;
      font-weight: 700;
      flex-shrink: 0;
    }

    .apply-step p {
      margin: 0;
      font-size: 0.9rem;
      color: #2f855a;
    }

    .related-section {
      background: #f8f9fa;
      padding: 60px 0;
    }

    .related-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
      padding: 25px;
      height: 100%;
      transition: all 0.3s;
    }

    .related-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
    }

    .related-card h5 {
      font-weight: 600;
      margin-bottom: 10px;
    }

    .related-card h5 a {
      color: #2d3748;
      text-decoration: none;
    }

    .related-card h5 a:hover {
      color: #16b69c;
    }

    .related-card .meta {
      font-size: 0.85rem;
      color: #718096;
      margin-bottom: 15px;
    }

    .share-section {
      margin-top: 30px;
      padding-top: 25px;
      border-top: 1px solid #e2e8f0;
    }

    .share-section h6 {
      color: #718096;
      font-size: 0.9rem;
      margin-bottom: 15px;
    }

    .share-buttons {
      display: flex;
      gap: 10px;
    }

    .share-btn {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-decoration: none;
      transition: all 0.3s;
    }

    .share-btn:hover {
      transform: translateY(-3px);
      color: white;
    }

    .share-btn.whatsapp {
      background: #25D366;
    }

    .share-btn.linkedin {
      background: #0077B5;
    }

    .share-btn.copy {
      background: #16b69c;
      cursor: pointer;
    }

    @media (max-width: 768px) {
      .position-hero {
        padding: 100px 0 40px;
      }

      .position-hero h1 {
        font-size: 1.6rem;
      }

      .main-content {
        padding: 25px;
        margin-top: -20px;
      }

      .sidebar-card {
        position: static;
        margin-top: 30px;
      }
    }
  </style>
@endsection

@section('content')
  {{-- HERO --}}
  <section class="position-hero">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('homes.index') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('homes.internship.index') }}">Program Magang</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($position->title, 40) }}</li>
        </ol>
      </nav>

      <h1>{{ $position->title }}</h1>

      @if ($position->department)
        <span class="department-badge">
          <i class="fas fa-building me-2"></i>{{ $position->department->name }}
        </span>
      @endif

      <div class="position-meta-hero">
        <div class="meta-item-hero">
          <i class="fas fa-clock"></i>
          <span>{{ $position->duration_months }} Bulan</span>
        </div>
        <div class="meta-item-hero">
          <i class="fas fa-map-marker-alt"></i>
          <span>{{ $position->work_location ?? 'Tangerang' }}</span>
        </div>
        <div class="meta-item-hero">
          <i class="fas fa-laptop-house"></i>
          <span>{{ ucfirst($position->work_type ?? 'Onsite') }}</span>
        </div>
        @if ($position->is_paid)
          <div class="meta-item-hero">
            <i class="fas fa-money-bill-wave"></i>
            <span>Rp {{ number_format($position->allowance_amount, 0, ',', '.') }}/bulan</span>
          </div>
        @endif
      </div>
    </div>
  </section>

  {{-- CONTENT --}}
  <section class="content-section">
    <div class="container">
      <div class="row">
        {{-- MAIN CONTENT --}}
        <div class="col-lg-8">
          <div class="main-content">
            {{-- Description --}}
            <div class="content-block">
              <h3><i class="fas fa-info-circle me-2"></i>Deskripsi Posisi</h3>
              <div>{!! nl2br(e($position->description)) !!}</div>
            </div>

            {{-- Responsibilities --}}
            @if ($position->responsibilities)
              <div class="content-block">
                <h3><i class="fas fa-tasks me-2"></i>Tanggung Jawab</h3>
                <ul>
                  @foreach (explode("\n", $position->responsibilities) as $item)
                    @if (trim($item))
                      <li>{{ trim($item) }}</li>
                    @endif
                  @endforeach
                </ul>
              </div>
            @endif

            {{-- Requirements --}}
            @if ($position->requirements)
              <div class="content-block">
                <h3><i class="fas fa-clipboard-list me-2"></i>Persyaratan</h3>
                <ul>
                  @foreach (explode("\n", $position->requirements) as $item)
                    @if (trim($item))
                      <li>{{ trim($item) }}</li>
                    @endif
                  @endforeach
                </ul>
              </div>
            @endif

            {{-- Qualifications --}}
            @if ($position->qualifications)
              <div class="content-block">
                <h3><i class="fas fa-graduation-cap me-2"></i>Kualifikasi</h3>
                <ul>
                  @foreach (explode("\n", $position->qualifications) as $item)
                    @if (trim($item))
                      <li>{{ trim($item) }}</li>
                    @endif
                  @endforeach
                </ul>
              </div>
            @endif

            {{-- Skills --}}
            @if ($position->skills_required)
              <div class="content-block">
                <h3><i class="fas fa-tools me-2"></i>Keahlian yang Dibutuhkan</h3>
                <div class="skill-tags">
                  @foreach (explode(',', $position->skills_required) as $skill)
                    <span class="skill-tag">{{ trim($skill) }}</span>
                  @endforeach
                </div>
              </div>
            @endif

            {{-- Share --}}
            <div class="share-section">
              <h6><i class="fas fa-share-alt me-2"></i>Bagikan Posisi Ini:</h6>
              <div class="share-buttons">
                @php
                  $shareUrl = route('homes.internship.show', ['slug' => $position->id . '-' . Str::slug($position->title)]);
                  $shareText = 'Lowongan Magang: ' . $position->title . ' di Digiyok';
                @endphp
                <a class="share-btn whatsapp"
                  href="https://wa.me/?text={{ urlencode($shareText . ' ' . $shareUrl) }}" target="_blank">
                  <i class="fab fa-whatsapp"></i>
                </a>
                <a class="share-btn linkedin"
                  href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($shareUrl) }}" target="_blank">
                  <i class="fab fa-linkedin-in"></i>
                </a>
                <span class="share-btn copy" data-url="{{ $shareUrl }}" onclick="copyToClipboard(this)">
                  <i class="fas fa-link"></i>
                </span>
              </div>
            </div>
          </div>
        </div>

        {{-- SIDEBAR --}}
        <div class="col-lg-4">
          <div class="sidebar-card">
            <h4><i class="fas fa-file-alt me-2"></i>Informasi Lamaran</h4>

            {{-- Deadline Alert --}}
            @php
              $daysLeft = now()->diffInDays($position->application_deadline, false);
            @endphp
            @if ($daysLeft >= 0)
              <div class="deadline-alert">
                <i class="fas fa-clock me-2"></i>
                <span class="days-left">{{ $daysLeft }} hari lagi</span> untuk mendaftar!
              </div>
            @endif

            <div class="info-item">
              <i class="fas fa-calendar-alt"></i>
              <div>
                <div class="info-label">Deadline Pendaftaran</div>
                <div class="info-value">{{ $position->application_deadline->format('d F Y') }}</div>
              </div>
            </div>

            <div class="info-item">
              <i class="fas fa-play-circle"></i>
              <div>
                <div class="info-label">Tanggal Mulai</div>
                <div class="info-value">{{ $position->start_date ? $position->start_date->format('d F Y') : 'Fleksibel' }}</div>
              </div>
            </div>

            <div class="info-item">
              <i class="fas fa-users"></i>
              <div>
                <div class="info-label">Slot Tersedia</div>
                <div class="info-value">{{ $position->remaining_slots }} dari {{ $position->available_slots }} posisi</div>
              </div>
            </div>

            <div class="info-item">
              <i class="fas fa-clock"></i>
              <div>
                <div class="info-label">Durasi Magang</div>
                <div class="info-value">{{ $position->duration_months }} Bulan</div>
              </div>
            </div>

            @if ($position->is_paid)
              <div class="info-item">
                <i class="fas fa-wallet"></i>
                <div>
                  <div class="info-label">Tunjangan/Bulan</div>
                  <div class="info-value">Rp {{ number_format($position->allowance_amount, 0, ',', '.') }}</div>
                </div>
              </div>
            @endif

            <hr>

            {{-- CTA Buttons --}}
            @if ($daysLeft >= 0 && $position->remaining_slots > 0)
              @auth
                @if (auth()->user()->hasRole('Intern'))
                  <a class="btn-apply-main" href="{{ route('internship.intern.applications.show-position', $position) }}">
                    <i class="fas fa-paper-plane me-2"></i>Lamar Sekarang
                  </a>
                @else
                  <a class="btn-apply-main disabled">
                    <i class="fas fa-lock me-2"></i>Hanya untuk Akun Magang
                  </a>
                @endif
              @else
                <a class="btn-apply-main" href="{{ route('internship.register', ['redirect' => route('internship.intern.applications.show-position', $position)]) }}">
                  <i class="fas fa-user-plus me-2"></i>Daftar untuk Melamar
                </a>
                <a class="btn-login-to-apply" href="{{ route('internship.login', ['redirect' => route('internship.intern.applications.show-position', $position)]) }}">
                  <i class="fas fa-sign-in-alt me-2"></i>Sudah Punya Akun? Login
                </a>
              @endauth
            @else
              <button class="btn-apply-main" disabled>
                <i class="fas fa-times-circle me-2"></i>
                {{ $daysLeft < 0 ? 'Pendaftaran Ditutup' : 'Slot Penuh' }}
              </button>
            @endif

            {{-- How to Apply --}}
            <div class="how-to-apply-card">
              <h5><i class="fas fa-lightbulb me-2"></i>Cara Mendaftar</h5>
              <div class="apply-step">
                <div class="apply-step-number">1</div>
                <p>Buat akun magang dengan klik tombol "Daftar"</p>
              </div>
              <div class="apply-step">
                <div class="apply-step-number">2</div>
                <p>Login ke dashboard dengan akun Anda</p>
              </div>
              <div class="apply-step">
                <div class="apply-step-number">3</div>
                <p>Lengkapi profil dan upload dokumen (CV, Cover Letter, dll)</p>
              </div>
              <div class="apply-step">
                <div class="apply-step-number">4</div>
                <p>Klik "Lamar Sekarang" dan tunggu konfirmasi</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- RELATED POSITIONS --}}
  @if ($relatedPositions->count() > 0)
    <section class="related-section">
      <div class="container">
        <div class="section-title text-center mb-5">
          <h2>Posisi Magang Lainnya</h2>
        </div>
        <div class="row g-4">
          @foreach ($relatedPositions as $related)
            <div class="col-lg-4 col-md-6">
              <div class="related-card">
                <h5>
                  <a href="{{ route('homes.internship.show', ['slug' => $related->id . '-' . Str::slug($related->title)]) }}">
                    {{ $related->title }}
                  </a>
                </h5>
                <div class="meta">
                  <i class="fas fa-clock me-1"></i> {{ $related->duration_months }} Bulan
                  <span class="mx-2">•</span>
                  <i class="fas fa-map-marker-alt me-1"></i> {{ $related->work_location ?? 'Tangerang' }}
                </div>
                <p class="text-muted mb-0" style="font-size: 0.9rem;">
                  {{ Str::limit(strip_tags($related->description), 100) }}
                </p>
              </div>
            </div>
          @endforeach
        </div>
        <div class="text-center mt-4">
          <a class="btn btn-outline-success" href="{{ route('homes.internship.index') }}">
            <i class="fas fa-th-list me-2"></i>Lihat Semua Posisi
          </a>
        </div>
      </div>
    </section>
  @endif
@endsection

@section('footjs')
  <script>
    function copyToClipboard(element) {
      const url = element.getAttribute('data-url');
      navigator.clipboard.writeText(url).then(function() {
        // Show tooltip or change icon temporarily
        const icon = element.querySelector('i');
        icon.className = 'fas fa-check';
        setTimeout(() => {
          icon.className = 'fas fa-link';
        }, 2000);
      });
    }
  </script>
@endsection
