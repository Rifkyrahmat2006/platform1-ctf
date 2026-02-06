@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.sales')
@endsection

@section('title')
  Laporan & Analitik
@endsection

@section('headmeta')
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <meta name="csrf-token" content="{{ Session::token() }}" />
  <style>
    .badge-status {
      font-size: 0.875rem;
      padding: 0.5rem 0.75rem;
    }
    .text-truncate-lg {
      max-width: 300px;
    }
    .border-left-primary {
        border-left: 0.25rem solid var(--primary-color, #4aca9f) !important;
    }
    .border-left-success {
        border-left: 0.25rem solid #1cc88a !important;
    }
    .border-left-info {
        border-left: 0.25rem solid #36b9cc !important;
    }
    .border-left-warning {
        border-left: 0.25rem solid #f6c23e !important;
    }
    .chart-area, .chart-pie {
        position: relative;
        height: 300px;
    }
    .rank-badge {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: white;
        font-size: 14px;
    }
    .rank-1 { background: #ffd700; }
    .rank-2 { background: #c0c0c0; }
    .rank-3 { background: #cd7f32; }
    .rank-4, .rank-5 { background: #858796; }
    .performance-score {
        padding: 4px 8px;
        border-radius: 12px;
        color: white;
        font-size: 12px;
        font-weight: bold;
    }
    .progress-sm {
        height: 6px;
    }
    .order-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: white;
        font-size: 12px;
    }
    .font-size-sm {
        font-size: 0.875rem;
    }
    .alert-item:hover, .order-item:hover {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 8px;
        margin: -8px;
        transition: all 0.2s;
    }
    .revenue-color-1 { color: #4aca9f; }
    .revenue-color-2 { color: #36b9cc; }
    .revenue-color-3 { color: #f6c23e; }
    .revenue-color-4 { color: #e74a3b; }
    .bg-gradient-primary {
        background: linear-gradient(45deg, #4aca9f, #16b69c);
    }
    .bg-gradient-success {
        background: linear-gradient(45deg, #1cc88a, #13855c);
    }
    .bg-gradient-info {
        background: linear-gradient(45deg, #36b9cc, #258391);
    }
    .bg-gradient-warning {
        background: linear-gradient(45deg, #f6c23e, #d4a12a);
    }
  </style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-2">
                <h1 class="h3 mb-0 text-gray-800">
                    Laporan & Analitik
                </h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Laporan & Analitik</li>
                </ol>
        </div>

        <div class="mb-3 d-flex flex-wrap">
                <div class="btn-group mr-2 mb-2" role="group">
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="refreshDashboard()">
                                <i class="mdi mdi-refresh"></i> Refresh
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-success" onclick="exportDashboard()">
                                <i class="mdi mdi-download"></i> Export Report
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-info" onclick="scheduledReports()">
                                <i class="mdi mdi-calendar-clock"></i> Schedule
                        </button>
                </div>
        </div>

        @if ($message = Session::get('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses!',
                        text: '{{ $message }}',
                        showConfirmButton: true,
                        confirmButtonColor: '#28a745'
                    });
                });
            </script>
        @endif

        @if ($message = Session::get('error'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: '{{ $message }}',
                        showConfirmButton: true,
                        confirmButtonColor: '#dc3545'
                    });
                });
            </script>
        @endif

    <!-- KPI Cards Row -->
    <div class="row mb-4">
        <!-- Total Revenue -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Revenue (Active Subscriptions)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                            </div>
                            <div class="mt-1">
                                <span class="badge badge-{{ $revenueGrowth >= 0 ? 'success' : 'danger' }} badge-sm">
                                    {{ $revenueGrowth >= 0 ? '+' : '' }}{{ number_format($revenueGrowth, 1) }}%
                                </span>
                                <small class="text-muted">vs last month</small>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="mdi mdi-cash-multiple fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Active Licenses
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($completedOrders) }}
                            </div>
                            <div class="mt-1">
                                <span class="badge badge-{{ $orderGrowth >= 0 ? 'success' : 'danger' }} badge-sm">
                                    {{ $orderGrowth >= 0 ? '+' : '' }}{{ number_format($orderGrowth, 1) }}%
                                </span>
                                <small class="text-muted">vs last month</small>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="mdi mdi-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Licenses -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Active Licenses
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($activeLicenses) }}
                            </div>
                            <div class="mt-1">
                                @if($recentLicenseSales > 0)
                                <span class="badge badge-success badge-sm">
                                    {{ $recentLicenseSales }} sales (30d)
                                </span>
                                @else
                                <span class="badge badge-secondary badge-sm">No recent sales</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="mdi mdi-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Average Order Value -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Avg Order Value
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($averageOrderValue, 0, ',', '.') }}
                            </div>
                            <div class="mt-1">
                                <small class="text-muted">{{ $completedOrders }} completed</small>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="mdi mdi-calculator fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Revenue Trend Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="mdi mdi-trending-up"></i>
                        Revenue Analytics
                    </h6>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-primary active" onclick="showRevenueChart('monthly', this)">Monthly</button>
                        <button type="button" class="btn btn-outline-primary" onclick="showRevenueChart('daily', this)">Daily</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="revenueChart" height="120"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Status Distribution -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="mdi mdi-chart-pie"></i>
                        Order Status Distribution
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="orderStatusChart"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        @foreach($orderStatusData as $status => $count)
                        <span class="mr-2 mb-1 d-inline-block">
                            <i class="mdi mdi-circle text-{{ $status == 'completed' ? 'success' : ($status == 'pending' ? 'warning' : ($status == 'cancelled' ? 'danger' : 'info')) }}"></i>
                            {{ ucfirst($status) }} ({{ $count }})
                        </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Grid -->
    <div class="row mb-4">
        <!-- Top Products Performance -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="mdi mdi-trophy"></i>
                        Top Performing Products
                    </h6>
                </div>
                <div class="card-body">
                    @forelse($topProducts as $index => $product)
                    <div class="d-flex align-items-center mb-3 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="mr-3">
                            <div class="rank-badge rank-{{ $index + 1 }}">
                                {{ $index + 1 }}
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 font-weight-bold">{{ $product->name }}</h6>
                            <div class="progress progress-sm mb-1">
                                <div class="progress-bar bg-primary" style="width: {{ min(($product->order_count / ($topProducts->max('order_count') ?: 1)) * 100, 100) }}%"></div>
                            </div>
                            <small class="text-muted">{{ $product->order_count }} orders • Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</small>
                        </div>
                        <div class="text-right">
                            <div class="performance-score bg-success">
                                {{ number_format(($product->order_count / ($topProducts->sum('order_count') ?: 1)) * 100, 1) }}%
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="mdi mdi-chart-line fa-2x mb-2"></i>
                        <p>No product data available</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Product Revenue Distribution -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="mdi mdi-chart-donut"></i>
                        Revenue Distribution
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie">
                        <canvas id="productRevenueChart"></canvas>
                    </div>
                    <div class="mt-3">
                        @foreach($productRevenueData->take(4) as $index => $product)
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="d-flex align-items-center">
                                <i class="mdi mdi-circle revenue-color-{{ $index + 1 }} mr-2"></i>
                                <span class="font-size-sm">{{ $product->name }}</span>
                            </div>
                            <span class="font-weight-bold font-size-sm">Rp {{ number_format($product->revenue, 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Brand & Category Performance -->
    <div class="row mb-4">
        <!-- Brand Performance -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="mdi mdi-domain"></i>
                        Brand Performance
                    </h6>
                </div>
                <div class="card-body">
                    @forelse($brandPerformance as $brand)
                    <div class="d-flex align-items-center mb-3 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="flex-grow-1">
                            <h6 class="mb-1 font-weight-bold">{{ $brand->name }}</h6>
                            <div class="progress progress-sm mb-1">
                                @php
                                    $brandMaxRevenue = $brandPerformance->max('total_revenue');
                                    $brandProgressWidth = ($brandMaxRevenue > 0) ? min(($brand->total_revenue / $brandMaxRevenue) * 100, 100) : 0;
                                @endphp
                                <div class="progress-bar bg-info" style="width: {{ $brandProgressWidth }}%"></div>
                            </div>
                            <small class="text-muted">{{ $brand->product_count }} products • {{ $brand->order_count }} orders</small>
                        </div>
                        <div class="text-right">
                            <div class="font-weight-bold text-primary">Rp {{ number_format($brand->total_revenue, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="mdi mdi-domain fa-2x mb-2"></i>
                        <p>No brand data available</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Category Performance -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="mdi mdi-shape"></i>
                        Category Performance
                    </h6>
                </div>
                <div class="card-body">
                    @forelse($categoryPerformance as $category)
                    <div class="d-flex align-items-center mb-3 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="flex-grow-1">
                            <h6 class="mb-1 font-weight-bold">{{ $category->name }}</h6>
                            <div class="progress progress-sm mb-1">
                                @php
                                    $categoryMaxRevenue = $categoryPerformance->max('total_revenue');
                                    $categoryProgressWidth = ($categoryMaxRevenue > 0) ? min(($category->total_revenue / $categoryMaxRevenue) * 100, 100) : 0;
                                @endphp
                                <div class="progress-bar bg-success" style="width: {{ $categoryProgressWidth }}%"></div>
                            </div>
                            <small class="text-muted">{{ $category->product_count }} products • {{ $category->order_count }} orders</small>
                        </div>
                        <div class="text-right">
                            <div class="font-weight-bold text-success">Rp {{ number_format($category->total_revenue, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="mdi mdi-shape fa-2x mb-2"></i>
                        <p>No category data available</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- License Type & Documentation Analytics -->
    <div class="row mb-4">
        <!-- License Type Distribution -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="mdi mdi-license"></i>
                        License Type Distribution
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie mb-3">
                        <canvas id="licenseTypeChart"></canvas>
                    </div>
                    <div class="mt-3">
                        @foreach($licenseTypeDistribution as $type => $count)
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="d-flex align-items-center">
                                <i class="mdi mdi-circle text-primary mr-2"></i>
                                <span class="font-size-sm">{{ $type }}</span>
                            </div>
                            <span class="badge badge-primary">{{ $count }} licenses</span>
                        </div>
                        @endforeach
                    </div>
                    <hr>
                    <h6 class="font-weight-bold mb-3">Revenue by License Type</h6>
                    @foreach($licenseTypeRevenue as $license)
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="font-size-sm">{{ $license->name }}</span>
                        <div>
                            <span class="font-weight-bold">Rp {{ number_format($license->revenue, 0, ',', '.') }}</span>
                            <small class="text-muted">({{ $license->order_count }} orders)</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Documentation Stats -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="mdi mdi-file-document"></i>
                        Documentation Analytics
                    </h6>
                    <span class="badge badge-info">{{ $documentationCoverage }}% Coverage</span>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="font-weight-bold mb-3">Documents by Type</h6>
                        @forelse($documentationStats['by_type'] as $type => $count)
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="font-size-sm text-capitalize">{{ str_replace('_', ' ', $type) }}</span>
                            <span class="badge badge-secondary">{{ $count }}</span>
                        </div>
                        @empty
                        <p class="text-muted text-center">No documentation types</p>
                        @endforelse
                    </div>
                    <hr>
                    <h6 class="font-weight-bold mb-3">Recent Updates</h6>
                    @forelse($documentationStats['recent'] as $doc)
                    <div class="d-flex align-items-center mb-2">
                        <i class="mdi mdi-file-document-outline text-muted mr-2"></i>
                        <div class="flex-grow-1">
                            <small class="font-weight-bold">{{ $doc->title }}</small>
                            <br>
                            <small class="text-muted">{{ $doc->product->name ?? 'N/A' }} • {{ $doc->updated_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-center">No recent documentation updates</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Customer Analytics -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="mdi mdi-account-multiple"></i>
                        Customer Growth Analytics (Last 30 Days)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="customerGrowthChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts and Recent Activity -->
    <div class="row mb-4">
        <!-- Recent License Activity -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="mdi mdi-license"></i>
                        Recent License Activity
                    </h6>
                    @if($recentLicenseSales > 0)
                    <span class="badge badge-success">{{ $recentLicenseSales }}</span>
                    @endif
                </div>
                <div class="card-body" style="max-height: 350px; overflow-y: auto;">
                    @forelse($recentLicenseActivity as $order)
                    <div class="d-flex align-items-center mb-3 alert-item">
                        <div class="mr-3">
                            <i class="mdi mdi-license text-success fa-lg"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 font-size-sm">{{ $order->license->product->name ?? 'N/A' }}</h6>
                            <small class="text-muted">
                                Customer: {{ $order->customer_name ?? $order->customer->name ?? 'N/A' }}
                                <br>
                                License Type: {{ $order->license->licenseType->name ?? 'N/A' }}
                            </small>
                        </div>
                        <div class="text-right">
                            <span class="badge badge-success badge-sm">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </span>
                            <br>
                            <small class="text-muted">
                                {{ $order->completed_at ? \Carbon\Carbon::parse($order->completed_at)->diffForHumans() : $order->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="mdi mdi-license fa-2x mb-2 text-muted"></i>
                        <p>No recent license sales</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="mdi mdi-format-list-bulleted"></i>
                        Recent Orders
                    </h6>
                </div>
                <div class="card-body" style="max-height: 350px; overflow-y: auto;">
                    @forelse($recentOrders as $order)
                    <div class="d-flex align-items-center mb-3 order-item">
                        <div class="mr-3">
                            <div class="order-avatar bg-primary">
                                {{ substr($order->customer_name, 0, 2) }}
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 font-size-sm">#{{ $order->order_number }}</h6>
                            <small class="text-muted">
                                {{ $order->customer_name }} • {{ $order->license->product->name ?? 'N/A' }}
                                <br>
                                {{ $order->created_at->diffForHumans() }}
                            </small>
                        </div>
                        <div class="text-right">
                            <div class="font-weight-bold font-size-sm">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                            <span class="badge badge-{{ $order->getStatusBadgeClass() }} badge-sm">
                                {{ $order->getStatusLabel() }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="mdi mdi-inbox fa-2x mb-2"></i>
                        <p>No recent orders</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-gradient-primary text-white shadow">
                <div class="card-body">
                    <div class="text-center">
                        <i class="mdi mdi-trending-up fa-3x mb-3"></i>
                        <div class="h4">{{ number_format(($completedOrders / max($totalOrders, 1)) * 100, 1) }}%</div>
                        <div class="font-weight-bold">Completion Rate</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-gradient-success text-white shadow">
                <div class="card-body">
                    <div class="text-center">
                        <i class="mdi mdi-account-multiple fa-3x mb-3"></i>
                        <div class="h4">{{ $customerGrowth->sum('customers') }}</div>
                        <div class="font-weight-bold">New Customers (30d)</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-gradient-info text-white shadow">
                <div class="card-body">
                    <div class="text-center">
                        <i class="mdi mdi-package fa-3x mb-3"></i>
                        <div class="h4">{{ $activeProducts }}</div>
                        <div class="font-weight-bold">Active Products</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-gradient-warning text-white shadow">
                <div class="card-body">
                    <div class="text-center">
                        <i class="mdi mdi-license fa-3x mb-3"></i>
                        <div class="h4">{{ $totalLicenseSales }}</div>
                        <div class="font-weight-bold">Total License Sales</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('footjs')
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Global chart data
const monthlyRevenueData = @json($monthlyRevenue);
const dailyRevenueData = @json($dailyRevenue);
const productRevenueData = @json($productRevenueData);
const customerGrowthData = @json($customerGrowth);

// Revenue Chart (Monthly/Daily toggle)
let revenueChart;
const revenueCtx = document.getElementById('revenueChart').getContext('2d');

function showRevenueChart(period, btn) {
    // Update toggle button states safely
    try {
        const group = btn ? btn.parentElement : document.querySelector('.card-header .btn-group.btn-group-sm');
        if (group) {
            group.querySelectorAll('.btn').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');
            else {
                // Ensure monthly is active on init when no btn provided
                const monthlyBtn = group.querySelector('button:nth-child(1)');
                if (monthlyBtn) monthlyBtn.classList.add('active');
            }
        }
    } catch (e) { /* no-op */ }
    
    const data = period === 'monthly' ? monthlyRevenueData : dailyRevenueData;
    const labels = data.map(item => period === 'monthly' ? item.period : item.date);
    const revenues = data.map(item => item.revenue);
    const orders = data.map(item => item.orders);
    
    if (revenueChart) {
        revenueChart.destroy();
    }
    
    revenueChart = new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Revenue (Rp)',
                data: revenues,
                borderColor: '#4aca9f',
                backgroundColor: 'rgba(74, 202, 159, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                yAxisID: 'y'
            }, {
                label: 'Orders',
                data: orders,
                borderColor: '#36b9cc',
                backgroundColor: 'rgba(54, 185, 204, 0.1)',
                borderWidth: 2,
                fill: false,
                tension: 0.4,
                yAxisID: 'y1'
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    beginAtZero: true,
                    grid: {
                        drawOnChartArea: false
                    }
                }
            }
        }
    });
}

// Initialize with monthly data
showRevenueChart('monthly');

// Order Status Pie Chart
const statusCtx = document.getElementById('orderStatusChart').getContext('2d');
const statusChart = new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: @json($orderStatusData->keys()),
        datasets: [{
            data: @json($orderStatusData->values()),
            backgroundColor: [
                '#1cc88a', // completed - success
                '#f6c23e', // pending - warning  
                '#e74a3b', // cancelled - danger
                '#36b9cc'  // processing - info
            ],
            borderWidth: 3,
            borderColor: '#fff'
        }]
    },
    options: {
        maintainAspectRatio: false,
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        cutout: '70%'
    }
});

// Product Revenue Distribution Chart
const productCtx = document.getElementById('productRevenueChart').getContext('2d');
const productChart = new Chart(productCtx, {
    type: 'doughnut',
    data: {
        labels: productRevenueData.map(item => item.name),
        datasets: [{
            data: productRevenueData.map(item => item.revenue),
            backgroundColor: [
                '#4aca9f',
                '#36b9cc',
                '#f6c23e', 
                '#e74a3b',
                '#858796',
                '#5a5c69'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        maintainAspectRatio: false,
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        cutout: '60%'
    }
});

// Customer Growth Chart
const customerCtx = document.getElementById('customerGrowthChart').getContext('2d');
const customerChart = new Chart(customerCtx, {
    type: 'bar',
    data: {
        labels: customerGrowthData.map(item => item.date),
        datasets: [{
            label: 'New Customers',
            data: customerGrowthData.map(item => item.customers),
            backgroundColor: 'rgba(74, 202, 159, 0.8)',
            borderColor: '#4aca9f',
            borderWidth: 1
        }]
    },
    options: {
        maintainAspectRatio: false,
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// License Type Distribution Chart
const licenseTypeData = @json($licenseTypeDistribution);
const licenseTypeCtx = document.getElementById('licenseTypeChart').getContext('2d');
const licenseTypeChart = new Chart(licenseTypeCtx, {
    type: 'doughnut',
    data: {
        labels: Object.keys(licenseTypeData),
        datasets: [{
            data: Object.values(licenseTypeData),
            backgroundColor: [
                '#4aca9f',
                '#36b9cc',
                '#f6c23e',
                '#e74a3b',
                '#858796'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        maintainAspectRatio: false,
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        cutout: '60%'
    }
});

// Utility Functions
function refreshDashboard() {
    Swal.fire({
        title: 'Refreshing Dashboard...',
        text: 'Updating all analytics data',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });
    
    setTimeout(() => {
        location.reload();
    }, 1000);
}

function exportDashboard() {
    Swal.fire({
        title: 'Export Dashboard Report',
        text: 'Choose export format',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'PDF Report',
        cancelButtonText: 'Excel Data',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Export as PDF
            Swal.fire('Processing...', 'Generating PDF report', 'info');
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            // Export as Excel
            Swal.fire('Processing...', 'Generating Excel report', 'info');
        }
    });
}

function scheduledReports() {
    Swal.fire({
        title: 'Schedule Reports',
        html: `
        <div class="text-left">
            <div class="form-group">
                <label>Report Frequency:</label>
                <select class="form-control" id="frequency">
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                </select>
            </div>
            <div class="form-group">
                <label>Email Recipients:</label>
                <input type="email" class="form-control" id="email" placeholder="admin@digiyok.com">
            </div>
        </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Schedule',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const frequency = document.getElementById('frequency').value;
            const email = document.getElementById('email').value;
            if (!email) {
                Swal.showValidationMessage('Email is required');
                return false;
            }
            return { frequency, email };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire('Scheduled!', 'Report scheduling has been set up', 'success');
        }
    });
}

function contactCustomer(email) {
    if (email) {
        window.location.href = `mailto:${email}?subject=License Renewal Reminder`;
    } else {
        Swal.fire('Error', 'Customer email not available', 'error');
    }
}

// Auto refresh every 5 minutes
setInterval(function() {
    console.log('Dashboard auto-refresh check...');
    // You can implement selective data refresh here
}, 300000);

// Real-time updates simulation
function simulateRealTimeUpdates() {
    // This would be connected to WebSocket or Server-Sent Events in production
    console.log('Simulating real-time updates...');
}

// Initialize real-time updates
setInterval(simulateRealTimeUpdates, 30000);
</script>
@endsection
