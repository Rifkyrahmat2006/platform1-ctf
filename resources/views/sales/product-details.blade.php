@extends('template.home.master')

@section('title')
  {{ $product->name }} - Produk Kami
@endsection

@section('headmeta')
  <style>
    .product-detail-hero {
      background: linear-gradient(135deg, #4aca9f 0%, #16b69c 100%);
      color: white;
      position: relative;
      overflow: hidden;
      margin-top: 40px;
      padding-top: 100px;
      padding-bottom: 80px;
    }
    
    .product-detail-hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="60" r="1.5" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="80" r="1" fill="rgba(255,255,255,0.1)"/></svg>');
      opacity: 0.5;
    }
    
    .product-detail-hero .container {
      position: relative;
      z-index: 1;
    }

    .breadcrumb {
      background-color: transparent;
      padding: 0;
      margin-bottom: 1rem;
    }

    .breadcrumb a {
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
    }

    .breadcrumb a:hover {
      color: white;
    }

    .breadcrumb-item.active {
      color: rgba(255, 255, 255, 0.7);
    }

    .breadcrumb-item + .breadcrumb-item::before {
      color: rgba(255, 255, 255, 0.6);
    }

    .product-showcase {
      background: white;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(74, 202, 159, 0.1);
      overflow: hidden;
      margin-top: -80px;
      position: relative;
      z-index: 2;
    }

    .product-image-section {
      background: linear-gradient(135deg, rgba(74, 202, 159, 0.05), rgba(22, 182, 156, 0.05));
      padding: 3rem;
      min-height: 400px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .product-image-section::before {
      content: '';
      position: absolute;
      top: 20px;
      right: 20px;
      width: 100px;
      height: 100px;
      background: linear-gradient(135deg, rgba(74, 202, 159, 0.1), rgba(22, 182, 156, 0.1));
      border-radius: 50%;
    }

    .product-image-section i {
      font-size: 120px;
      color: rgba(74, 202, 159, 0.3);
      position: relative;
      z-index: 1;
    }

    .product-info-section {
      padding: 3rem;
    }

    .category-badge {
      background: linear-gradient(135deg, #4aca9f, #16b69c);
      color: white;
      padding: 0.5rem 1rem;
      border-radius: 50px;
      font-size: 0.85rem;
      font-weight: 600;
      display: inline-block;
      margin-bottom: 1rem;
      border: none;
    }

    .product-title {
      font-size: 2.5rem;
      font-weight: 700;
      color: #3a4753;
      margin-bottom: 1rem;
      line-height: 1.2;
    }

    .product-code {
      background: rgba(74, 202, 159, 0.1);
      color: #16b69c;
      padding: 0.75rem 1rem;
      border-radius: 12px;
      font-family: 'Courier New', monospace;
      font-weight: 600;
      display: inline-block;
      margin-bottom: 2rem;
    }

    .info-section {
      margin-bottom: 2.5rem;
    }

    .info-section h5 {
      color: #3a4753;
      font-weight: 700;
      font-size: 1.25rem;
      margin-bottom: 1rem;
      position: relative;
      padding-left: 1rem;
    }

    .info-section h5::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 4px;
      background: linear-gradient(135deg, #4aca9f, #16b69c);
      border-radius: 2px;
    }

    .description-text {
      line-height: 1.8;
      color: #485664;
      font-size: 1rem;
    }

    .tech-stack-list {
      display: flex;
      flex-wrap: wrap;
      gap: 0.75rem;
    }

    .tech-badge {
      background: rgba(74, 202, 159, 0.1);
      color: #16b69c;
      padding: 0.5rem 1rem;
      border-radius: 50px;
      font-size: 0.85rem;
      font-weight: 600;
      border: 2px solid rgba(74, 202, 159, 0.2);
      transition: all 0.3s ease;
    }

    .tech-badge:hover {
      background: rgba(74, 202, 159, 0.2);
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(74, 202, 159, 0.2);
    }

    .dependency-badge {
      background: rgba(255, 193, 7, 0.1);
      color: #856404;
      border-color: rgba(255, 193, 7, 0.3);
    }

    .status-info {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 2rem;
      background: rgba(143, 159, 174, 0.05);
      padding: 1.5rem;
      border-radius: 15px;
    }

    .status-item h6 {
      font-size: 0.75rem;
      color: #8f9fae;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 0.5rem;
    }

    .status-item .value {
      font-weight: 600;
      color: #3a4753;
    }

    .action-buttons {
      display: flex;
      gap: 1rem;
      margin-top: 2rem;
    }

    .action-buttons .btn {
      flex: 1;
      padding: 0.875rem 1.5rem;
      font-weight: 600;
      border-radius: 50px;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .btn-primary {
      background: linear-gradient(135deg, #4aca9f, #16b69c);
      border: none;
      color: white;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #16b69c, #0e7a69);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(74, 202, 159, 0.35);
    }

    .btn-outline-primary {
      border: 2px solid #4aca9f;
      color: #4aca9f;
      background: transparent;
    }

    .btn-outline-primary:hover {
      background: #4aca9f;
      color: white;
      transform: translateY(-2px);
    }

    .related-products {
      margin-top: 4rem;
      padding-top: 3rem;
    }

    .related-products h3 {
      color: #3a4753;
      font-weight: 700;
      margin-bottom: 2rem;
      text-align: center;
    }

    .related-product-card {
      border: none;
      border-radius: 20px;
      box-shadow: 0 8px 30px rgba(74, 202, 159, 0.1);
      transition: all 0.4s ease;
      height: 100%;
      overflow: hidden;
    }

    .related-product-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 50px rgba(74, 202, 159, 0.2);
    }

    .related-product-card .card-body {
      padding: 1.5rem;
    }

    .related-product-placeholder {
      height: 150px;
      background: linear-gradient(135deg, rgba(74, 202, 159, 0.1), rgba(22, 182, 156, 0.05));
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
    }

    .related-product-placeholder i {
      font-size: 3rem;
      color: rgba(74, 202, 159, 0.4);
    }

    .empty-related {
      text-align: center;
      padding: 3rem;
      background: rgba(143, 159, 174, 0.05);
      border-radius: 20px;
      border: 2px dashed rgba(143, 159, 174, 0.2);
    }

    .back-button {
      position: fixed;
      bottom: 2rem;
      right: 2rem;
      background: linear-gradient(135deg, #4aca9f, #16b69c);
      color: white;
      border: none;
      border-radius: 50%;
      width: 60px;
      height: 60px;
      font-size: 1.2rem;
      box-shadow: 0 8px 25px rgba(74, 202, 159, 0.3);
      transition: all 0.3s ease;
      z-index: 1000;
    }

    .back-button:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 35px rgba(74, 202, 159, 0.4);
    }

    @media (max-width: 768px) {
      .product-showcase {
        margin-top: -40px;
      }
      
      .product-image-section {
        padding: 2rem;
        min-height: 250px;
      }

      .product-image-section i {
        font-size: 80px;
      }

      .product-info-section {
        padding: 2rem;
      }

      .product-title {
        font-size: 2rem;
      }

      .action-buttons {
        flex-direction: column;
      }

      .status-info {
        grid-template-columns: 1fr;
        gap: 1rem;
      }
    }
  </style>
@endsection

@section('content')
  <!-- Hero Section -->
  <section class="product-detail-hero">
    <div class="container">      
      <div class="row align-items-center">
        <div class="col-lg-8">
          <span class="category-badge">{{ $product->category->name ?? 'Uncategorized' }}</span>
          <h1 class="display-5 fw-bold mb-3 text-white">{{ $product->name }}</h1>
          <p class="text-light lead mb-0 opacity-90">{{ Str::limit(strip_tags($product->description), 150) }}</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Product Showcase -->
  <section class="pb-5">
    <div class="container">
      <div class="product-showcase">
        <div class="row g-0">
          <!-- Product Visual -->
          <div class="col-lg-5">
            <div class="product-image-section">
              @if($product->image)
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded" style="max-width: 100%; max-height: 400px; object-fit: cover;">
              @else
                <i class="fas fa-cube"></i>
              @endif
            </div>
          </div>
          
          <!-- Product Information -->
          <div class="col-lg-7">
            <div class="product-info-section">
              <!-- Product Code -->
              <div class="mb-3">
                <div class="product-code">
                  <i class="fas fa-code me-2"></i>{{ $product->product_code }}
                </div>
              </div>

              <!-- Description -->
              @if ($product->description)
                <div class="info-section">
                  <h5>Deskripsi Produk</h5>
                  <p class="description-text">{{ $product->description }}</p>
                </div>
              @endif

              <!-- Technology Stack -->
              @if ($product->technology_stack)
                <div class="info-section">
                  <h5>Stack Teknologi</h5>
                  <div class="tech-stack-list">
                    @if (is_array($product->technology_stack))
                      @foreach ($product->technology_stack as $tech)
                        <span class="tech-badge">{{ trim($tech) }}</span>
                      @endforeach
                    @else
                      @foreach (explode(',', $product->technology_stack) as $tech)
                        <span class="tech-badge">{{ trim($tech) }}</span>
                      @endforeach
                    @endif
                  </div>
                </div>
              @endif

              <!-- Dependencies -->
              @if ($product->dependencies)
                <div class="info-section">
                  <h5>Dependensi</h5>
                  <div class="tech-stack-list">
                    @if (is_array($product->dependencies))
                      @foreach ($product->dependencies as $dep)
                        <span class="tech-badge dependency-badge">{{ trim($dep) }}</span>
                      @endforeach
                    @else
                      @foreach (explode(',', $product->dependencies) as $dep)
                        <span class="tech-badge dependency-badge">{{ trim($dep) }}</span>
                      @endforeach
                    @endif
                  </div>
                </div>
              @endif

              <!-- Version and Status Info -->
              <div class="info-section">
                <div class="status-info">
                  <div class="status-item">
                    <h6>Status</h6>
                    <div class="value">
                      @if ($product->is_active)
                        <span class="badge bg-success">Aktif</span>
                      @else
                        <span class="badge bg-danger">Tidak Aktif</span>
                      @endif
                    </div>
                  </div>
                  
                  @if ($product->version_label)
                    <div class="status-item">
                      <h6>Versi</h6>
                      <div class="value">
                        <span class="badge bg-info">{{ $product->version_label }}</span>
                      </div>
                    </div>
                  @endif
                </div>
              </div>

              <!-- Action Buttons -->
              <div class="action-buttons">
                <a href="{{ route('homes.product-buy', $product->slug) }}" class="btn btn-primary">
                  <i class="fas fa-shopping-cart me-2"></i>Pesan Sekarang
                </a>
                <a href="{{ route('homes.product-list') }}" class="btn btn-outline-primary">
                  <i class="fas fa-arrow-left me-2"></i>Kembali ke Produk
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Related Products -->
  <section class="related-products">
    <div class="container">
      <h3>
        <i class="fas fa-cubes text-primary me-3"></i>
        Produk Serupa
      </h3>
      
      @php
        $relatedProducts = \App\Models\Sales\Product::where('category_id', $product->category_id)
          ->where('is_active', true)
          ->where('id', '!=', $product->id)
          ->limit(3)
          ->get();
      @endphp

      @if ($relatedProducts->count() > 0)
        <div class="row g-4">
          @foreach ($relatedProducts as $related)
            <div class="col-md-4">
              <div class="card related-product-card">
                <div class="card-body">
                  <div class="position-relative mb-3">
                    <span class="badge bg-primary position-absolute top-0 end-0">
                      {{ $related->category->name ?? 'Produk' }}
                    </span>
                    <div class="related-product-placeholder">
                      <i class="fas fa-cube"></i>
                    </div>
                  </div>
                  
                  <h6 class="card-title fw-bold mb-2">{{ $related->name }}</h6>
                  <p class="card-text text-muted small mb-3">
                    {{ Str::limit(strip_tags($related->description), 80) }}
                  </p>
                  
                  <div class="d-flex gap-2">
                    <a href="{{ route('homes.product-details', $related->slug) }}" 
                       class="btn btn-outline-primary btn-sm flex-fill">
                      <i class="fas fa-eye me-1"></i>Detail
                    </a>
                    <a href="{{ route('homes.product-buy', $related->slug) }}" 
                       class="btn btn-primary btn-sm flex-fill">
                      <i class="fas fa-shopping-cart me-1"></i>Beli
                    </a>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="empty-related">
          <i class="fas fa-box-open fa-3x mb-3 text-muted"></i>
          <h5 class="text-muted mb-2">Tidak ada produk serupa</h5>
          <p class="text-muted mb-0">Belum ada produk lain dalam kategori yang sama.</p>
        </div>
      @endif
    </div>
  </section>

  <!-- Back to Top Button -->
  <button class="back-button" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" title="Kembali ke atas">
    <i class="fas fa-arrow-up"></i>
  </button>
@endsection

@section('footjs')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Smooth animations for product showcase
      const showcase = document.querySelector('.product-showcase');
      if (showcase) {
        showcase.style.opacity = '0';
        showcase.style.transform = 'translateY(30px)';
        showcase.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
        
        setTimeout(() => {
          showcase.style.opacity = '1';
          showcase.style.transform = 'translateY(0)';
        }, 300);
      }
      
      // Animate tech badges on scroll
      const techBadges = document.querySelectorAll('.tech-badge');
      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
          if (entry.isIntersecting) {
            setTimeout(() => {
              entry.target.style.opacity = '1';
              entry.target.style.transform = 'translateY(0)';
            }, index * 100);
          }
        });
      }, { threshold: 0.1 });
      
      techBadges.forEach((badge) => {
        badge.style.opacity = '0';
        badge.style.transform = 'translateY(20px)';
        badge.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
        observer.observe(badge);
      });
      
      // Animate related products
      const relatedCards = document.querySelectorAll('.related-product-card');
      relatedCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        
        setTimeout(() => {
          card.style.opacity = '1';
          card.style.transform = 'translateY(0)';
        }, 800 + (index * 200));
      });
      
      // Back button visibility
      const backButton = document.querySelector('.back-button');
      if (backButton) {
        window.addEventListener('scroll', () => {
          if (window.scrollY > 500) {
            backButton.style.display = 'block';
            backButton.style.opacity = '1';
            backButton.style.transform = 'scale(1)';
          } else {
            backButton.style.opacity = '0';
            backButton.style.transform = 'scale(0.8)';
          }
        });
        
        // Initial state
        backButton.style.opacity = '0';
        backButton.style.transform = 'scale(0.8)';
        backButton.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
      }
      
      console.log('Product details page loaded for: {{ $product->name }}');
    });
  </script>
@endsection
