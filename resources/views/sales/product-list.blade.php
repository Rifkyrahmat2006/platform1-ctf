@extends('template.home.master')

@section('title')
  Produk Kami
@endsection

@section('headmeta')
  <style>
    .products-hero {
      background: linear-gradient(135deg, #4aca9f 0%, #16b69c 100%);
      color: white;
      position: relative;
      overflow: hidden;
      margin-top: 40px;
      padding-top: 100px;
      padding-bottom: 80px;
    }
    .products-hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="60" r="1.5" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="80" r="1" fill="rgba(255,255,255,0.1)"/></svg>');
      opacity: 0.5;
    }
    .products-hero .container {
      position: relative;
      z-index: 1;
    }
    
    .filter-card {
      border: none;
      border-radius: 18px;
      box-shadow: 0 8px 30px rgba(74, 202, 159, 0.1);
      background: white;
    }
    
    .filter-card .list-group-item {
      border: none;
      padding: 0.85rem 1rem;
      border-radius: 12px;
      color: #485664;
      text-decoration: none;
      transition: all 0.3s ease;
      margin-bottom: 0.5rem;
    }
    
    .filter-card .list-group-item:hover {
      background: rgba(74, 202, 159, 0.1);
      color: #16b69c;
      transform: translateX(5px);
    }
    
    .filter-card .list-group-item.active {
      background: linear-gradient(135deg, #4aca9f, #16b69c);
      color: white;
      font-weight: 600;
    }
    
    .filter-card .list-group-item .badge {
      background: rgba(72, 86, 100, 0.15);
      color: #485664;
      font-weight: 500;
    }
    
    .filter-card .list-group-item.active .badge {
      background: rgba(255, 255, 255, 0.25);
      color: white;
    }
    
    .product-card {
      border: none;
      border-radius: 20px;
      height: 100%;
      padding: 2rem;
      box-shadow: 0 8px 30px rgba(74, 202, 159, 0.08);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      background: white;
      position: relative;
      overflow: hidden;
    }
    
    .product-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(135deg, #4aca9f, #16b69c);
      transform: translateX(-100%);
      transition: transform 0.4s ease;
    }
    
    .product-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 50px rgba(74, 202, 159, 0.2);
    }
    
    .product-card:hover::before {
      transform: translateX(0);
    }
    
    .product-card h5 {
      font-weight: 700;
      margin-bottom: 0.75rem;
      color: #3a4753;
      font-size: 1.25rem;
    }
    
    .product-card .category-badge {
      background: rgba(74, 202, 159, 0.15);
      color: #16b69c;
      border-radius: 50px;
      font-weight: 600;
      padding: 0.4rem 1rem;
      font-size: 0.8rem;
      border: none;
    }
    
    .product-card .featured-label {
      color: #4aca9f;
      font-weight: 700;
      font-size: 0.85rem;
    }
    
    .product-card .tech-item {
      background: rgba(143, 159, 174, 0.15);
      color: #485664;
      font-size: 0.75rem;
      border-radius: 50px;
      padding: 0.35rem 0.75rem;
      display: inline-block;
      margin-right: 0.5rem;
      margin-bottom: 0.5rem;
      font-weight: 500;
      transition: all 0.2s ease;
    }
    
    .product-card .tech-item:hover {
      background: rgba(74, 202, 159, 0.2);
      color: #16b69c;
    }
    
    .product-card .btn {
      border-radius: 50px;
      padding: 0.6rem 1.5rem;
      font-weight: 600;
      transition: all 0.3s ease;
      text-decoration: none;
    }
    
    .product-card .btn-outline-primary {
      border: 2px solid #4aca9f;
      color: #4aca9f;
    }
    
    .product-card .btn-outline-primary:hover {
      background: #4aca9f;
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(74, 202, 159, 0.3);
    }
    
    .product-card .btn-primary {
      background: linear-gradient(135deg, #4aca9f, #16b69c);
      border: none;
      color: white;
    }
    
    .product-card .btn-primary:hover {
      background: linear-gradient(135deg, #16b69c, #0e7a69);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(22, 182, 156, 0.4);
    }

    .product-image-section {
      height: 180px; 
      overflow: hidden; 
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      margin-bottom: 1rem
    }

    .product-image-section i {
      font-size: 4rem; 
      color: rgba(74, 202, 159, 0.3);
    }
    
    .empty-state {
      border-radius: 20px;
      background: rgba(143, 159, 174, 0.1);
      color: #485664;
      border: 2px dashed rgba(143, 159, 174, 0.3);
    }
    
    .empty-state i {
      color: rgba(143, 159, 174, 0.6);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .products-hero {
        text-align: center;
      }
      
      .filter-card {
        margin-bottom: 2rem;
      }
      
      .product-card {
        padding: 1.5rem;
      }
    }
  </style>
@endsection

@section('content')
  <section class="products-hero">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-10 mx-auto text-center">
          <p class="text-uppercase small mb-2 fw-semibold opacity-75">Solusi Digital Digiyok</p>
          <h1 class="display-5 fw-bold mb-3">Produk yang siap scale bersama bisnis Anda</h1>
          <p class="text-light lead mb-0 opacity-90">Pilih paket terbaik dari koleksi solusi kami yang dirancang untuk mendukung pertumbuhan digital perusahaan Anda.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="pb-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-3">
          <div class="filter-card p-4">
            <h5 class="fw-bold mb-3 text-dark">Filter Produk</h5>
            <p class="small text-muted mb-4">Temukan kategori yang paling relevan untuk kebutuhan Anda.</p>
            <div class="list-group list-group-flush">
              <a href="{{ route('homes.product-list') }}" class="list-group-item d-flex justify-content-between align-items-center @if(!request('category')) active @endif">
                <span>Semua Produk</span>
                <span class="badge rounded-pill">{{ $totalProducts }}</span>
              </a>
              @foreach($categories as $category)
                <a href="{{ route('homes.product-list', ['category' => $category->id]) }}"
                   class="list-group-item d-flex justify-content-between align-items-center @if(request('category') == $category->id) active @endif">
                  <span>{{ $category->name }}</span>
                  <span class="badge rounded-pill">{{ $category->active_products_count ?? $category->products()->where('is_active', true)->count() }}</span>
                </a>
              @endforeach
            </div>
          </div>
        </div>

        <div class="col-lg-9">
          @if($products->isNotEmpty())
            <div class="row g-4">
              @foreach($products as $product)
                <div class="col-md-6 col-xl-4">
                  <div class="product-card">
                    <div class="product-image-section">
                      @if($product->image)
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="img-fluid w-100 h-100" style="object-fit: cover;">
                      @else
                        {{-- <div class="d-flex align-items-center justify-content-center h-100" style="background: linear-gradient(135deg, rgba(74, 202, 159, 0.1), rgba(22, 182, 156, 0.05));"> --}}
                          <i class="fas fa-cube"></i>
                        {{-- </div> --}}
                      @endif
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-3">
                      <span class="badge category-badge">{{ $product->category->name }}</span>
                      @if($product->is_featured)
                        <span class="featured-label">★ Unggulan</span>
                      @endif
                    </div>
                    
                    <h5>{{ $product->name }}</h5>
                    <p class="text-muted mb-3" style="font-size: 0.9rem; line-height: 1.6;">
                      {{ Str::limit(strip_tags($product->description), 120) }}
                    </p>

                    @if($product->technology_stack)
                      <div class="mb-4">
                        @php
                          $stacks = is_array($product->technology_stack)
                            ? $product->technology_stack
                            : explode(',', (string) $product->technology_stack);
                          $stacks = array_filter(array_map('trim', $stacks));
                        @endphp
                        @foreach(array_slice($stacks, 0, 3) as $stack)
                          <span class="tech-item">{{ $stack }}</span>
                        @endforeach
                        @if(count($stacks) > 3)
                          <span class="tech-item">+{{ count($stacks) - 3 }} lainnya</span>
                        @endif
                      </div>
                    @endif

                    <div class="d-flex gap-2 mt-auto">
                      <a href="{{ route('homes.product-details', $product->slug) }}" class="btn btn-outline-primary btn-sm flex-fill">
                        Detail Produk
                      </a>
                      <a href="{{ route('homes.product-buy', $product->slug) }}" class="btn btn-primary btn-sm flex-fill">
                        Beli Sekarang
                      </a>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          @else
            <div class="empty-state text-center py-5 px-4">
              <i class="fas fa-box-open fa-3x mb-4"></i>
              <h5 class="fw-semibold mb-2">Belum ada produk tersedia</h5>
              <p class="mb-0 text-muted">Produk pada kategori ini sedang dalam tahap pengembangan. Silakan coba kategori lainnya.</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>
@endsection

@section('footjs')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Smooth scroll to top on page load
      window.scrollTo({ top: 0, behavior: 'smooth' });
      
      // Add subtle parallax effect to hero section
      const hero = document.querySelector('.products-hero');
      if (hero) {
        window.addEventListener('scroll', function() {
          const scrolled = window.pageYOffset;
          const rate = scrolled * -0.5;
          hero.style.transform = `translateY(${rate}px)`;
        });
      }
      
      // Add loading animation to product cards
      const cards = document.querySelectorAll('.product-card');
      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
          }
        });
      }, { threshold: 0.1 });
      
      cards.forEach((card) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
      });
    });
  </script>
@endsection

