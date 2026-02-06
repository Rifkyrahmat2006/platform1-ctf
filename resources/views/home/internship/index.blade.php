@extends('template.home.master')

@section('title')
  {{ $active }}
@endsection

@section('headmeta')
  <style>
    .internship-hero {
      background: linear-gradient(135deg, #16b69c 0%, #0e7a69 100%);
      padding: 120px 0 80px;
      color: white;
      margin-bottom: 0;
    }

    .internship-hero h1 {
      font-size: 2.8rem;
      font-weight: 700;
      margin-bottom: 20px;
    }

    .internship-hero p {
      font-size: 1.2rem;
      opacity: 0.95;
      max-width: 700px;
    }

    .hero-stats {
      display: flex;
      gap: 40px;
      margin-top: 30px;
    }

    .hero-stat {
      text-align: center;
    }

    .hero-stat .number {
      font-size: 2.5rem;
      font-weight: 700;
    }

    .hero-stat .label {
      font-size: 0.9rem;
      opacity: 0.9;
    }

    .hero-buttons {
      margin-top: 30px;
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
    }

    .btn-hero-primary {
      background: white;
      color: #16b69c;
      padding: 12px 30px;
      border-radius: 50px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s;
    }

    .btn-hero-primary:hover {
      background: #f8f9fa;
      transform: translateY(-2px);
      color: #0e7a69;
    }

    .btn-hero-secondary {
      background: transparent;
      color: white;
      border: 2px solid white;
      padding: 10px 30px;
      border-radius: 50px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s;
    }

    .btn-hero-secondary:hover {
      background: rgba(255, 255, 255, 0.1);
      color: white;
    }

    .how-it-works {
      background: #f8f9fa;
      padding: 60px 0;
    }

    .step-card {
      text-align: center;
      padding: 30px 20px;
    }

    .step-number {
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, #16b69c 0%, #0e7a69 100%);
      color: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      font-weight: 700;
      margin: 0 auto 20px;
    }

    .step-card h4 {
      font-weight: 600;
      margin-bottom: 10px;
      color: #2d3748;
    }

    .step-card p {
      color: #718096;
      font-size: 0.95rem;
    }

    .step-arrow {
      display: flex;
      align-items: center;
      justify-content: center;
      color: #16b69c;
      font-size: 2rem;
    }

    .filter-section {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
      margin-bottom: 30px;
    }

    .position-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
      transition: all 0.3s;
      height: 100%;
      overflow: hidden;
    }

    .position-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
    }

    .position-card .card-header {
      background: linear-gradient(135deg, #16b69c 0%, #0e7a69 100%);
      color: white;
      padding: 20px;
      border: none;
    }

    .position-card .card-header h5 {
      font-weight: 600;
      margin-bottom: 5px;
      font-size: 1.1rem;
    }

    .position-card .card-header .department {
      font-size: 0.85rem;
      opacity: 0.9;
    }

    .position-card .card-body {
      padding: 20px;
    }

    .position-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      margin-bottom: 15px;
    }

    .position-meta-item {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 0.85rem;
      color: #718096;
    }

    .position-meta-item i {
      color: #16b69c;
    }

    .position-description {
      color: #4a5568;
      font-size: 0.9rem;
      line-height: 1.6;
      margin-bottom: 15px;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .position-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 15px;
    }

    .position-tag {
      background: #e6f7f4;
      color: #16b69c;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 500;
    }

    .position-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-top: 15px;
      border-top: 1px solid #e2e8f0;
    }

    .deadline-badge {
      font-size: 0.8rem;
      color: #e53e3e;
      font-weight: 500;
    }

    .deadline-badge i {
      margin-right: 5px;
    }

    .slots-badge {
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 500;
    }

    .btn-apply {
      background: linear-gradient(135deg, #16b69c 0%, #0e7a69 100%);
      color: white;
      border: none;
      padding: 8px 20px;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 500;
      text-decoration: none;
      transition: all 0.3s;
    }

    .btn-apply:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(22, 182, 156, 0.4);
      color: white;
    }

    .cta-section {
      background: linear-gradient(135deg, #16b69c 0%, #0e7a69 100%);
      padding: 60px 0;
      color: white;
      text-align: center;
    }

    .cta-section h2 {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 15px;
    }

    .cta-section p {
      font-size: 1.1rem;
      opacity: 0.95;
      max-width: 600px;
      margin: 0 auto 30px;
    }

    .cta-buttons {
      display: flex;
      gap: 15px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .empty-state {
      text-align: center;
      padding: 60px 20px;
    }

    .empty-state i {
      font-size: 4rem;
      color: #cbd5e0;
      margin-bottom: 20px;
    }

    .empty-state h4 {
      color: #4a5568;
      margin-bottom: 10px;
    }

    .empty-state p {
      color: #718096;
    }

    @media (max-width: 768px) {
      .internship-hero {
        padding: 100px 0 60px;
        text-align: center;
      }

      .internship-hero h1 {
        font-size: 2rem;
      }

      .hero-stats {
        justify-content: center;
      }

      .hero-buttons {
        justify-content: center;
      }

      .step-arrow {
        transform: rotate(90deg);
        margin: 10px 0;
      }
    }
  </style>
@endsection

@section('content')
  {{-- HERO SECTION --}}
  <section class="internship-hero">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-7">
          <h1><i class="fas fa-graduation-cap text-white me-3"></i>Program Magang Digiyok</h1>
          <p class="text-white">Mulai perjalanan karir Anda bersama kami! Dapatkan pengalaman nyata, mentoring profesional, dan kesempatan
            mengerjakan proyek digital yang menantang.</p>

          <div class="hero-stats">
            <div class="hero-stat">
              <div class="number">{{ $positions->total() }}+</div>
              <div class="label">Posisi Tersedia</div>
            </div>
            <div class="hero-stat">
              <div class="number">1-6</div>
              <div class="label">Bulan Program</div>
            </div>
            <div class="hero-stat">
              <div class="number">100%</div>
              <div class="label">Sertifikat</div>
            </div>
          </div>

          <div class="hero-buttons">
            @auth
              <a class="btn-hero-primary" href="#positions">
                <i class="fas fa-search me-2"></i>Lihat Posisi
              </a>
            @else
              <a class="btn-hero-primary" href="{{ route('internship.register') }}">
                <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
              </a>
              <a class="btn-hero-secondary" href="{{ route('internship.login') }}">
                <i class="fas fa-sign-in-alt me-2"></i>Sudah Punya Akun
              </a>
            @endauth
          </div>
        </div>
        <div class="col-lg-5 d-none d-lg-block text-center">
          <img alt="Internship" src="{{ asset('img/favicon/logo-transparan-12.png') }}" style="max-width: 300px; opacity: 0.9;">
        </div>
      </div>
    </div>
  </section>

  {{-- HOW IT WORKS --}}
  <section class="how-it-works">
    <div class="container">
      <div class="section-title text-center mb-5">
        <h2>Cara Mendaftar</h2>
        <p class="text-muted">Ikuti langkah mudah berikut untuk bergabung dengan program magang kami</p>
      </div>

      <div class="row align-items-center">
        <div class="col-lg-2 col-md-4 col-6">
          <div class="step-card">
            <div class="step-number">1</div>
            <h4>Buat Akun</h4>
            <p>Daftar akun magang dengan email valid</p>
          </div>
        </div>
        <div class="col-auto d-none d-lg-flex">
          <div class="step-arrow"><i class="fas fa-chevron-right"></i></div>
        </div>
        <div class="col-lg-2 col-md-4 col-6">
          <div class="step-card">
            <div class="step-number">2</div>
            <h4>Login</h4>
            <p>Masuk ke dashboard peserta magang</p>
          </div>
        </div>
        <div class="col-auto d-none d-lg-flex">
          <div class="step-arrow"><i class="fas fa-chevron-right"></i></div>
        </div>
        <div class="col-lg-2 col-md-4 col-6">
          <div class="step-card">
            <div class="step-number">3</div>
            <h4>Pilih Posisi</h4>
            <p>Temukan posisi sesuai minat Anda</p>
          </div>
        </div>
        <div class="col-auto d-none d-lg-flex">
          <div class="step-arrow"><i class="fas fa-chevron-right"></i></div>
        </div>
        <div class="col-lg-2 col-md-4 col-6">
          <div class="step-card">
            <div class="step-number">4</div>
            <h4>Apply</h4>
            <p>Kirim lamaran beserta dokumen</p>
          </div>
        </div>
        <div class="col-auto d-none d-lg-flex">
          <div class="step-arrow"><i class="fas fa-chevron-right"></i></div>
        </div>
        <div class="col-lg-2 col-md-4 col-6">
          <div class="step-card">
            <div class="step-number">5</div>
            <h4>Mulai Magang</h4>
            <p>Selamat! Mulai pengalaman Anda</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- POSITIONS LIST --}}
  <section class="py-5" id="positions">
    <div class="container">
      <div class="section-title text-center mb-4">
        <h2>Posisi Magang Tersedia</h2>
        <p class="text-muted">Temukan posisi yang sesuai dengan passion dan skill Anda</p>
      </div>

      {{-- FILTER --}}
      <div class="filter-section">
        <form action="{{ route('homes.internship.index') }}#positions" method="GET">
          <div class="row g-3 align-items-end">
            <div class="col-md-5">
              <label class="form-label fw-semibold">Cari Posisi</label>
              <div class="input-group">
                <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                <input class="form-control" name="q" type="text" value="{{ $query }}"
                  placeholder="Cari berdasarkan judul, skill, atau deskripsi...">
              </div>
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold">Tipe Kerja</label>
              <select class="form-select" name="type">
                <option value="">Semua Tipe</option>
                @foreach ($workTypes as $type)
                  <option value="{{ $type }}" {{ $selectedType == $type ? 'selected' : '' }}>
                    {{ ucfirst($type) }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-2">
              <button class="btn bg-primary-dark text-white w-100" type="submit">
                <i class="fas fa-filter me-1"></i> Filter
              </button>
            </div>
            <div class="col-md-2">
              <a class="btn btn-outline-secondary w-100" href="{{ route('homes.internship.index') }}#positions">
                <i class="fas fa-redo me-1"></i> Reset
              </a>
            </div>
          </div>
            </form>
            <script>
              // Fallback: if user arrived with filter query params but no hash, jump to #positions
              (function(){
                try {
                  var hasQuery = window.location.search && window.location.search.length > 1;
                  if (hasQuery && !window.location.hash) {
                    // only jump when there are query params (user likely filtered)
                    window.location.hash = '#positions';
                  }
                } catch (e) {
                  // ignore
                }
              })();
            </script>
      </div>

      {{-- POSITIONS GRID --}}
      @if ($positions->count() > 0)
        <div class="row g-4">
          @foreach ($positions as $position)
            <div class="col-lg-4 col-md-6">
              <div class="position-card">
                <div class="card-header">
                  <h5>{{ $position->title }}</h5>
                  @if ($position->department)
                    <div class="department"><i class="fas fa-building me-1"></i> {{ $position->department->name }}</div>
                  @endif
                </div>
                <div class="card-body">
                  <div class="position-meta">
                    <div class="position-meta-item">
                      <i class="fas fa-clock"></i>
                      <span>{{ $position->duration_months }} Bulan</span>
                    </div>
                    <div class="position-meta-item">
                      <i class="fas fa-map-marker-alt"></i>
                      <span>{{ $position->work_location ?? 'Tangerang' }}</span>
                    </div>
                    <div class="position-meta-item">
                      <i class="fas fa-laptop-house"></i>
                      <span>{{ ucfirst($position->work_type ?? 'Onsite') }}</span>
                    </div>
                    @if ($position->is_paid)
                      <div class="position-meta-item">
                        <i class="fas fa-money-bill-wave"></i>
                        <span>Rp {{ number_format($position->allowance_amount, 0, ',', '.') }}</span>
                      </div>
                    @endif
                  </div>

                  <p class="position-description">
                    {{ Str::limit(strip_tags($position->description), 150) }}
                  </p>

                  @if ($position->skills_required)
                    <div class="position-tags">
                      @foreach (array_slice(explode(',', $position->skills_required), 0, 3) as $skill)
                        <span class="position-tag">{{ trim($skill) }}</span>
                      @endforeach
                    </div>
                  @endif

                  <div class="position-footer">
                    <div>
                      <div class="deadline-badge">
                        <i class="fas fa-calendar-alt"></i>
                        Deadline: {{ $position->application_deadline->format('d M Y') }}
                      </div>
                      @php
                        $slots = $position->remaining_slots;
                        $slotClass = 'slots-badge mt-2 d-inline-block ';
                        if ($slots >= 1 && $slots <= 3) {
                          $slotClass .= 'bg-danger text-white';
                        } elseif ($slots >= 4 && $slots <= 5) {
                          $slotClass .= 'bg-warning text-dark';
                        } elseif ($slots > 5) {
                          $slotClass .= 'bg-primary-dark text-white';
                        } else {
                          $slotClass .= 'bg-secondary text-white';
                        }
                      @endphp
                      <span class="{{ $slotClass }}">
                        <i class="fas fa-users me-1"></i>{{ $position->remaining_slots }} slot tersisa
                      </span>
                    </div>
                    <a class="btn-apply" href="{{ route('homes.internship.show', ['slug' => $position->id . '-' . Str::slug($position->title)]) }}">
                      Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        {{-- PAGINATION --}}
        @if ($positions->hasPages())
          <div class="d-flex justify-content-center mt-5">
            {{ $positions->appends(request()->input())->links() }}
          </div>
        @endif
      @else
        <div class="empty-state">
          <i class="fas fa-briefcase"></i>
          <h4>Belum Ada Posisi Tersedia</h4>
          <p>Saat ini belum ada posisi magang yang dibuka. Silakan cek kembali nanti atau daftar untuk mendapatkan
            informasi.</p>
        </div>
      @endif
    </div>
  </section>

  {{-- BENEFITS SECTION --}}
  <section class="py-5 bg-light">
    <div class="container">
      <div class="section-title text-center mb-5">
        <h2>Mengapa Magang di Digiyok?</h2>
      </div>
      <div class="row g-4 justify-content-center">
        @foreach ($reasons as $reason)
          <div class="col-lg-3 col-md-6">
            <div class="text-center p-4">
              <div class="mb-3">
                <i class="{{ $reason->icon }} fa-3x" style="color: #16b69c;"></i>
              </div>
              <h5>{{ $reason->title }}</h5>
              <p class="text-muted">{{ $reason->description }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- CTA SECTION --}}
  <section class="cta-section">
    <div class="container">
      <h2><i class="fas fa-rocket me-2"></i>Siap Memulai Perjalanan Karir Anda?</h2>
      <p class="text-white">Bergabunglah dengan ratusan peserta magang lainnya dan dapatkan pengalaman berharga di Digiyok!</p>
      <div class="cta-buttons">
        @auth
          <a class="btn-hero-primary" href="{{ route('internship.intern.dashboard') }}">
            <i class="fas fa-tachometer-alt me-2"></i>Dashboard Saya
          </a>
        @else
          <a class="btn-hero-primary" href="{{ route('internship.register') }}">
            <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
          </a>
          <a class="btn-hero-secondary" href="{{ route('internship.login') }}">
            <i class="fas fa-sign-in-alt me-2"></i>Login
          </a>
        @endauth
      </div>
    </div>
  </section>
@endsection
