@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.crm')
@endsection

@section('title')
  {{ $active }}
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">{{ $active }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Beranda</a></li>
      <li class="breadcrumb-item active" aria-current="page">CRM</li>
    </ol>
  </div>

  <!-- Filter Section -->
  <div class="card bg-success shadow mb-4 text-white">
    <div class="card-body">
      <form method="GET" action="{{ route($route . '.overview.index') }}" id="filterForm">
        <div class="row align-items-end">
          <div class="col-md-3 mb-2">
            <label class="text-white-50 small mb-1">Filter Periode</label>
            <select name="filter_type" id="filter_type" class="form-control">
              <option value="all" {{ $filterType == 'all' ? 'selected' : '' }}>Semua Waktu</option>
              <option value="year" {{ $filterType == 'year' ? 'selected' : '' }}>Per Tahun</option>
              <option value="custom" {{ $filterType == 'custom' ? 'selected' : '' }}>Custom Range</option>
            </select>
          </div>
          
          <div class="col-md-2 mb-2" id="yearFilter" style="{{ $filterType == 'year' ? '' : 'display: none;' }}">
            <label class="text-white-50 small mb-1">Tahun</label>
            <select name="year" class="form-control">
              @foreach($availableYears as $year)
              <option value="{{ $year }}" {{ $filterYear == $year ? 'selected' : '' }}>{{ $year }}</option>
              @endforeach
            </select>
          </div>
          
          <div class="col-md-2 mb-2 customDateFilter" style="{{ $filterType == 'custom' ? '' : 'display: none;' }}">
            <label class="text-white-50 small mb-1">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
          </div>
          
          <div class="col-md-2 mb-2 customDateFilter" style="{{ $filterType == 'custom' ? '' : 'display: none;' }}">
            <label class="text-white-50 small mb-1">Tanggal Akhir</label>
            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
          </div>
          
          <div class="col-md-3 mb-2">
            <button type="submit" class="btn btn-light mr-2">
              <i class="mdi mdi-filter"></i> Terapkan Filter
            </button>
            <a href="{{ route($route . '.overview.index') }}" class="btn btn-outline-light">
              <i class="mdi mdi-refresh"></i> Reset
            </a>
          </div>
        </div>
      </form>
      
      @if($filterType != 'all')
      <div class="mt-2">
        <span class="filter-badge">
          <i class="mdi mdi-calendar-range"></i> Menampilkan data: {{ $filterLabel }}
        </span>
      </div>
      @endif
    </div>
  </div>

  <!-- Stats Cards Row -->
  <div class="row">
    <!-- Total Clients Card -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                Total Clients</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalClients }}</div>
              @if($filterType != 'all')
              <small class="text-muted">dalam periode</small>
              @endif
            </div>
            <div class="col-auto">
              <i class="mdi mdi-account-group mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Active Clients Card -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                Active Clients</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activeClients }}</div>
              <small class="text-muted">< 6 bulan terakhir</small>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-account-check mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Dormant Clients Card -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-warning shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                Dormant Clients</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $dormantClients }}</div>
              <small class="text-muted">> 6 bulan tanpa project</small>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-account-clock mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Total Projects Card -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-info shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                Total Projects</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalProjects }}</div>
              @if($filterType != 'all')
              <small class="text-muted">dalam periode</small>
              @endif
            </div>
            <div class="col-auto">
              <i class="mdi mdi-briefcase mdi-36px text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Status Cards Row -->
  <div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pipeline</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $projectStats['pipeline'] }}</div>
              <small class="text-muted">Rp {{ number_format($budgetStats['pipeline'], 0, ',', '.') }}</small>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-clipboard-list mdi-36px text-info"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Running</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $projectStats['running'] }}</div>
              <small class="text-muted">Rp {{ number_format($budgetStats['running'], 0, ',', '.') }}</small>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-run-fast mdi-36px text-warning"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Done</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $projectStats['done'] }}</div>
              <small class="text-muted">Rp {{ number_format($budgetStats['done'], 0, ',', '.') }}</small>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-check-circle mdi-36px text-success"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Cancelled</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $projectStats['cancelled'] }}</div>
            </div>
            <div class="col-auto">
              <i class="mdi mdi-close-circle mdi-36px text-danger"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Total Revenue Card -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow bg-primary text-white">
        <div class="card-body">
          <div class="row align-items-center">
            <div class="col">
              <h6 class="text-white-50 mb-1">Total Revenue (Pipeline + Running + Done)</h6>
              <h2 class="mb-0 font-weight-bold">Rp {{ number_format($budgetStats['total'], 0, ',', '.') }}</h2>
              @if($filterType != 'all')
              <small class="text-white-50">{{ $filterLabel }}</small>
              @endif
            </div>
            <div class="col-auto">
              <i class="mdi mdi-cash-multiple mdi-48px text-white-50"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <!-- Top Recurring Clients -->
    <div class="col-xl-6 col-lg-6 mb-4">
      <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">Top Recurring Clients</h6>
          <a href="{{ route($route . '.clients.index') }}" class="btn btn-sm btn-outline-primary">
            Lihat Semua
          </a>
        </div>
        <div class="card-body">
          @forelse($topClients as $client)
          <div class="d-flex align-items-center mb-3">
            <div class="mr-3">
              <div class="icon-circle bg-primary text-white">
                {{ strtoupper(substr($client->name, 0, 1)) }}
              </div>
            </div>
            <div class="flex-grow-1">
              <div class="font-weight-bold">{{ $client->name }}</div>
              <small class="text-muted">{{ $client->company ?? '-' }}</small>
            </div>
            <div class="text-right">
              <span class="badge badge-primary">{{ $client->projects_count }} projects</span>
            </div>
          </div>
          @empty
          <p class="text-muted text-center mb-0">Belum ada data client</p>
          @endforelse
        </div>
      </div>
    </div>

    <!-- Recent Projects -->
    <div class="col-xl-6 col-lg-6 mb-4">
      <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">Recent Projects</h6>
          <a href="{{ route($route . '.projects.index') }}" class="btn btn-sm btn-outline-primary">
            Lihat Semua
          </a>
        </div>
        <div class="card-body">
          @forelse($recentProjects as $project)
          <div class="d-flex align-items-center mb-3">
            <div class="mr-3">
              @php
                $statusClass = match($project->status) {
                  'pipeline' => 'bg-info',
                  'running' => 'bg-warning',
                  'done' => 'bg-success',
                  'cancelled' => 'bg-danger',
                  default => 'bg-secondary'
                };
              @endphp
              <div class="icon-circle {{ $statusClass }} text-white">
                <i class="mdi mdi-briefcase"></i>
              </div>
            </div>
            <div class="flex-grow-1">
              <div class="font-weight-bold">{{ $project->name }}</div>
              <small class="text-muted">{{ $project->client->name ?? '-' }}</small>
            </div>
            <div class="text-right">
              @php
                $badgeClass = match($project->status) {
                  'pipeline' => 'badge-info',
                  'running' => 'badge-warning',
                  'done' => 'badge-success',
                  'cancelled' => 'badge-danger',
                  default => 'badge-secondary'
                };
              @endphp
              <span class="badge {{ $badgeClass }}">{{ ucfirst($project->status) }}</span>
            </div>
          </div>
          @empty
          <p class="text-muted text-center mb-0">Belum ada data project</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <!-- Projects by Category -->
    <div class="col-xl-6 col-lg-6 mb-4">
      <div class="card shadow">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Projects by Category</h6>
        </div>
        <div class="card-body">
          @forelse($projectsByCategory as $category)
          <div class="mb-3">
            <div class="d-flex justify-content-between mb-1">
              <span>{{ $category->category }}</span>
              <span class="font-weight-bold">{{ $category->total }}</span>
            </div>
            <div class="progress" style="height: 10px;">
              @php
                $percentage = $totalProjects > 0 ? ($category->total / $totalProjects) * 100 : 0;
              @endphp
              <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $percentage }}%"></div>
            </div>
          </div>
          @empty
          <p class="text-muted text-center mb-0">Belum ada data kategori</p>
          @endforelse
        </div>
      </div>
    </div>

    <!-- Recent Clients -->
    <div class="col-xl-6 col-lg-6 mb-4">
      <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">Recent Clients</h6>
        </div>
        <div class="card-body">
          @forelse($recentClients as $client)
          <div class="d-flex align-items-center mb-3">
            <div class="mr-3">
              <div class="icon-circle bg-success text-white">
                {{ strtoupper(substr($client->name, 0, 1)) }}
              </div>
            </div>
            <div class="flex-grow-1">
              <div class="font-weight-bold">{{ $client->name }}</div>
              <small class="text-muted">{{ $client->company ?? '-' }} • {{ $client->created_at->diffForHumans() }}</small>
            </div>
            <div class="text-right">
              <a href="{{ $client->whatsapp_url }}" target="_blank" class="btn btn-sm btn-success">
                <i class="mdi mdi-whatsapp"></i>
              </a>
            </div>
          </div>
          @empty
          <p class="text-muted text-center mb-0">Belum ada data client</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  <!-- Monthly Trend -->
  @if($monthlyProjects->count() > 0)
  <div class="row">
    <div class="col-12 mb-4">
      <div class="card shadow">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">
            <i class="mdi mdi-chart-line"></i> Trend Project Bulanan
          </h6>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered table-sm">
              <thead class="thead-light">
                <tr>
                  <th>Bulan</th>
                  <th class="text-center">Jumlah Project</th>
                  <th class="text-right">Total Budget</th>
                </tr>
              </thead>
              <tbody>
                @foreach($monthlyProjects as $monthly)
                @php
                  $monthName = Carbon\Carbon::createFromDate($monthly->year, $monthly->month, 1)->translatedFormat('F Y');
                @endphp
                <tr>
                  <td>{{ $monthName }}</td>
                  <td class="text-center">
                    <span class="badge badge-primary">{{ $monthly->total }}</span>
                  </td>
                  <td class="text-right">Rp {{ number_format($monthly->total_budget ?? 0, 0, ',', '.') }}</td>
                </tr>
                @endforeach
              </tbody>
              <tfoot class="thead-light">
                <tr>
                  <th>Total</th>
                  <th class="text-center">{{ $monthlyProjects->sum('total') }}</th>
                  <th class="text-right">Rp {{ number_format($monthlyProjects->sum('total_budget'), 0, ',', '.') }}</th>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  @endif
@endsection

@section('footjs')
  @include('template.footjs.global.tooltip')
  
  <script>
    $(document).ready(function() {
      // Toggle filter fields based on filter type
      $('#filter_type').on('change', function() {
        var type = $(this).val();
        
        if (type === 'year') {
          $('#yearFilter').show();
          $('.customDateFilter').hide();
        } else if (type === 'custom') {
          $('#yearFilter').hide();
          $('.customDateFilter').show();
        } else {
          $('#yearFilter').hide();
          $('.customDateFilter').hide();
        }
      });

      // Validate custom date range
      $('#filterForm').on('submit', function(e) {
        var type = $('#filter_type').val();
        
        if (type === 'custom') {
          var startDate = $('input[name="start_date"]').val();
          var endDate = $('input[name="end_date"]').val();
          
          if (!startDate || !endDate) {
            e.preventDefault();
            Swal.fire({
              icon: 'warning',
              title: 'Perhatian',
              text: 'Silakan isi tanggal mulai dan tanggal akhir'
            });
            return false;
          }
          
          if (new Date(startDate) > new Date(endDate)) {
            e.preventDefault();
            Swal.fire({
              icon: 'warning',
              title: 'Perhatian',
              text: 'Tanggal mulai tidak boleh lebih besar dari tanggal akhir'
            });
            return false;
          }
        }
      });
    });
  </script>
@endsection