@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.marketing')
@endsection

@section('title')
  {{ $active }}
@endsection
@include('template.modal.delete-confirm')

@section('headmeta')
  <!-- Bootstrap Toggle -->
  <link href="{{ asset('vendor/bootstrap4-toggle/css/bootstrap4-toggle.min.css') }}" rel="stylesheet">
  <!-- Select2 -->
  <link href="{{ asset('vendor/select2/dist/css/select2.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/select2/dist/css/select2-bootstrap4.min.css') }}" rel="stylesheet">
  <!-- GLightbox -->
  <link href="{{ asset('vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <meta name="csrf-token" content="{{ Session::token() }}" />
  <style>
    .select2-container .select2-results__option[aria-disabled=true] {
      background-color: #dddfeb !important;
    }
    .badge-pillar {
      font-size: 0.75rem;
      padding: 0.35em 0.65em;
    }
    .upcoming-card {
      border-left: 4px solid;
      transition: transform 0.2s;
    }
    .upcoming-card:hover {
      transform: translateX(5px);
    }
    .select2-results__option .badge {
      font-size: 0.85rem;
      padding: 0.35em 0.65em;
    }
    .select2-selection__rendered .badge {
      font-size: 0.85rem;
      padding: 0.35em 0.65em;
    }
    /* Content Plan Card Styles */
    .content-plan-card {
      border-left: 5px solid;
      transition: all 0.3s ease;
      cursor: pointer;
      margin-bottom: 1.25rem;
    }
    .content-plan-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    .content-plan-card .card-body {
      padding: 1.25rem 1.5rem;
    }
    .content-plan-card .card-title {
      font-size: 1.25rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
      color: #2d3436;
      line-height: 1.3;
    }
    .content-plan-card .card-notes {
      font-size: 0.95rem;
      color: #636e72;
      margin-bottom: 1rem;
    }
    .content-plan-card .badge {
      font-size: 0.85rem;
      padding: 0.4em 0.75em;
      display: inline-flex;
      align-items: center;
      line-height: 1;
    }
    .content-plan-card .badge i {
      line-height: 1;
    }
    .content-plan-card .badge-brand {
      font-size: 0.95rem;
      padding: 0.5em 0.85em;
    }
    .content-plan-card .badge-brand img {
      height: 18px;
      width: auto;
      margin-right: 6px;
      vertical-align: middle;
    }
    .content-plan-card .info-row {
      display: flex;
      flex-wrap: wrap;
      gap: 0.6rem;
      margin-bottom: 0.75rem;
    }
    .content-plan-card .info-column {
      display: flex;
      flex-direction: column;
      gap: 0.4rem;
    }
    .content-plan-card .info-item {
      display: flex;
      align-items: center;
      font-size: 0.95rem;
      color: #5a5c69;
    }
    .content-plan-card .info-item i {
      margin-right: 0.4rem;
      width: 18px;
      text-align: center;
      font-size: 1.1rem;
    }
    .content-plan-card .action-buttons {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
      justify-content: center;
    }
    .content-plan-card .action-buttons .btn {
      padding: 0.5rem 0.75rem;
      font-size: 0.85rem;
    }
    .content-plan-card .dates-section {
      border-top: 1px solid #e3e6f0;
      padding-top: 0.75rem;
      margin-top: 0.75rem;
    }
    .content-plan-card .date-badge {
      font-size: 0.75rem;
      padding: 0.25em 0.5em;
    }
  </style>
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">{{ $active }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('digital-marketing.index') }}">{{ $module }}</a></li>
      <li class="breadcrumb-item active" aria-current="page">{{ $active }}</li>
    </ol>
  </div>

  {{-- Upcoming Posts Section --}}
  @if(count($upcomingPosts) > 0)
  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-success"><i class="mdi mdi-clock-outline mr-2"></i>Post Terdekat</h6>
        </div>
        <div class="card-body">
          <div class="row">
            @foreach($upcomingPosts as $upcoming)
            <div class="col-md-4 col-lg-3 mb-3">
              <a href="{{ route($route . '.show', ['id' => $upcoming->id]) }}" class="text-decoration-none">
                <div class="card upcoming-card h-100" style="border-left-color: {{ $upcoming->status->color ?? '#6c757d' }} !important;">
                  <div class="card-body py-2 px-3">
                    <small class="text-muted">{{ $upcoming->formattedDateTime }}</small>
                    <h6 class="mb-1 font-weight-bold text-dark">{{ Str::limit($upcoming->title, 30) }}</h6>
                    <div class="d-flex align-items-center justify-content-between">
                      <span class="badge" style="background-color: {{ $upcoming->status->color ?? '#6c757d' }}; color: #fff;">{{ $upcoming->status->name ?? '-' }}</span>
                      <small class="text-muted">{{ $upcoming->channel->name ?? '-' }}</small>
                    </div>
                  </div>
                </div>
              </a>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
  @endif

  {{-- Overdue Posts Section --}}
  @if(count($overduePosts) > 0)
  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-danger"><i class="mdi mdi-alert-circle mr-2"></i>Overdue</h6>
        </div>
        <div class="card-body">
          <div class="row">
            @foreach($overduePosts as $overdue)
            <div class="col-md-4 col-lg-3 mb-3">
              <a href="{{ route($route . '.show', ['id' => $overdue->id]) }}" class="text-decoration-none">
                <div class="card upcoming-card h-100" style="border-left-color: #e74a3b !important;">
                  <div class="card-body py-2 px-3">
                    <small class="text-muted">{{ $overdue->formattedDateTime }}</small>
                    <h6 class="mb-1 font-weight-bold text-dark">{{ Str::limit($overdue->title, 30) }}</h6>
                    <div class="d-flex align-items-center justify-content-between">
                      <span class="badge badge-danger">Telat {{ $overdue->overdueDuration }}</span>
                      <small class="text-muted">{{ $overdue->channel->name ?? '-' }}</small>
                    </div>
                  </div>
                </div>
              </a>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
  @endif

  {{-- Filter Section --}}
  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between collapsed" data-toggle="collapse" data-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse" style="cursor: pointer;">
          <h6 class="m-0 font-weight-bold text-success"><i class="mdi mdi-filter mr-2"></i>Filter</h6>
        </div>
        <div class="collapse" id="filterCollapse">
          <div class="card-body">
            <form action="{{ route($route . '.index') }}" method="GET">
              <div class="row">
                <div class="col-md-3 mb-3">
                  <label for="date_filter">Tanggal</label>
                  <select name="date_filter" id="date_filter" class="form-control">
                    <option value="">Semua Tanggal</option>
                  <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                  <option value="tomorrow" {{ request('date_filter') == 'tomorrow' ? 'selected' : '' }}>Besok</option>
                  <option value="this_week" {{ request('date_filter') == 'this_week' ? 'selected' : '' }}>Minggu Ini</option>
                  <option value="this_month" {{ request('date_filter') == 'this_month' ? 'selected' : '' }}>Bulan Ini</option>
                  <option value="upcoming" {{ request('date_filter') == 'upcoming' ? 'selected' : '' }}>Mendatang</option>
                  <option value="custom" {{ request('date_filter') == 'custom' ? 'selected' : '' }}>Custom Range</option>
                </select>
              </div>
              <div class="col-md-3 mb-3 custom-date-range" style="{{ request('date_filter') == 'custom' ? '' : 'display:none;' }}">
                <label for="start_date">Dari Tanggal</label>
                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date') }}">
              </div>
              <div class="col-md-3 mb-3 custom-date-range" style="{{ request('date_filter') == 'custom' ? '' : 'display:none;' }}">
                <label for="end_date">Sampai Tanggal</label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date') }}">
              </div>
              <div class="col-md-3 mb-3">
                <label for="pic_id">PIC</label>
                <select name="pic_id" id="pic_id" class="form-control select2">
                  <option value="">Semua PIC</option>
                  @foreach($pics as $pic)
                    <option value="{{ $pic->id }}" {{ request('pic_id') == $pic->id ? 'selected' : '' }}>{{ $pic->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-3">
                <label for="channel_id">Channel</label>
                <select name="channel_id" id="channel_id" class="form-control select2-color">
                  <option value="">Semua Channel</option>
                  @foreach($channels as $channel)
                    <option value="{{ $channel->id }}" data-color="{{ $channel->color ?? '#6c757d' }}" {{ request('channel_id') == $channel->id ? 'selected' : '' }}>{{ $channel->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-3">
                <label for="status_id">Status</label>
                <select name="status_id" id="status_id" class="form-control select2-color">
                  <option value="">Semua Status</option>
                  @foreach($statuses as $status)
                    <option value="{{ $status->id }}" data-color="{{ $status->color ?? '#6c757d' }}" {{ request('status_id') == $status->id ? 'selected' : '' }}>{{ $status->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-3">
                <label for="type_id">Tipe Content</label>
                <select name="type_id" id="type_id" class="form-control select2-color">
                  <option value="">Semua Tipe</option>
                  @foreach($types as $type)
                    <option value="{{ $type->id }}" data-color="{{ $type->color ?? '#6c757d' }}" {{ request('type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-3">
                <label for="pillar_id">Pillar</label>
                <select name="pillar_id" id="pillar_id" class="form-control select2-color">
                  <option value="">Semua Pillar</option>
                  @foreach($pillars as $pillar)
                    <option value="{{ $pillar->id }}" data-color="{{ $pillar->color ?? '#6c757d' }}" {{ request('pillar_id') == $pillar->id ? 'selected' : '' }}>{{ $pillar->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-3">
                <label for="brand_id">Brand</label>
                <select name="brand_id" id="brand_id" class="form-control select2-color">
                  <option value="">Semua Brand</option>
                  @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" data-color="{{ $brand->color ?? '#6c757d' }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-3">
                <label for="has_file">File/Link</label>
                <select name="has_file" id="has_file" class="form-control">
                  <option value="">Semua</option>
                  <option value="1" {{ request('has_file') === '1' ? 'selected' : '' }}>Ada File/Link</option>
                  <option value="0" {{ request('has_file') === '0' ? 'selected' : '' }}>Tidak Ada File/Link</option>
                </select>
              </div>
              <div class="col-md-3 mb-3">
                <label for="search">Cari</label>
                <input type="text" name="search" id="search" class="form-control" placeholder="Cari judul, caption..." value="{{ request('search') }}">
              </div>
            </div>
              <div class="row">
                <div class="col-12">
                  <button type="submit" class="btn btn-success"><i class="fas fa-filter"></i> Filter</button>
                  <a href="{{ route($route . '.index') }}" class="btn btn-secondary"><i class="fas fa-sync mr-1"></i> Reset</a>
                  <a href="{{ route($route . '.calendar') }}" class="btn btn-info float-right"><i class="fas fa-calendar mr-1"></i> Tampilan Kalender</a>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Content Plan Cards --}}
  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-success">{{ $active }} <span class="badge badge-secondary">{{ $data->total() }}</span></h6>
          <a class="m-0 float-right btn btn-success btn-sm" href="{{ route($route . '.create') }}">Tambah<i class="fas fa-plus-circle ml-2"></i></a>
        </div>
        @if (count($data) > 0)
          <div class="card-body">
            {{-- Pagination Top --}}
            @if($data->hasPages())
            <div class="d-flex justify-content-between align-items-center mb-3">
              <small class="text-muted">Menampilkan {{ $data->firstItem() }}-{{ $data->lastItem() }} dari {{ $data->total() }} data</small>
              <div>{{ $data->links() }}</div>
            </div>
            @endif

            @if (Session::has('success'))
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Sukses!</strong> {{ Session::get('success') }}
                <button class="close" data-dismiss="alert" type="button" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            @endif
            @if (Session::has('danger'))
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Gagal!</strong> {{ Session::get('danger') }}
                <button class="close" data-dismiss="alert" type="button" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            @endif

            {{-- Content Plan Cards List --}}
            @foreach ($data as $d)
              <div class="card content-plan-card shadow-sm" style="border-left-color: {{ $d->status->color ?? '#6c757d' }} !important;" onclick="window.location='{{ route($route . '.show', ['id' => $d->id]) }}'">
                <div class="card-body">
                  <div class="row">
                    {{-- Main Content Column --}}
                    <div class="col-md-10">
                      <div class="d-flex align-items-start justify-content-between mb-2">
                        <div class="d-flex align-items-center flex-wrap">
                          <h4 class="card-title mb-0 mr-2">{{ $d->title }}</h4>
                          <span class="badge" style="background-color: {{ $d->status->color ?? '#6c757d' }}; color: #fff;">
                            <i class="mdi mdi-flag mr-1"></i>{{ $d->status->name ?? '-' }}
                          </span>
                        </div>
                      </div>
                      @if($d->notes)
                        <p class="card-notes mb-2"><i class="mdi mdi-note-text mr-1"></i>{{ Str::limit($d->notes, 120) }}</p>
                      @endif
                      
                      {{-- Badges Row --}}
                      <div class="info-row mb-3">
                        {{-- Brand (Larger) --}}
                        @if($d->brand)
                          <span class="badge badge-brand" style="background-color: {{ $d->brand->color ?? '#6c757d' }}; color: #fff;">
                            @if($d->brand->logo)
                              <img src="{{ asset('storage/brands/' . $d->brand->logo) }}" alt="{{ $d->brand->name }}">
                            @else
                              <i class="mdi mdi-tag mr-1"></i>
                            @endif
                            {{ $d->brand->name }}
                          </span>
                        @endif
                        {{-- Channel --}}
                        @if($d->channel)
                          <span class="badge" style="background-color: {{ $d->channel->color ?? '#6c757d' }}; color: #fff;">
                            <i class="mdi mdi-share-variant mr-1"></i>{{ $d->channel->name }}
                          </span>
                        @endif
                        {{-- Pillar --}}
                        @if($d->pillar)
                          <span class="badge" style="background-color: {{ $d->pillar->color ?? '#6c757d' }}; color: #fff;">
                            <i class="mdi mdi-pillar mr-1"></i>{{ $d->pillar->name }}
                          </span>
                        @endif
                        {{-- Type --}}
                        @if($d->type)
                          <span class="badge" style="background-color: {{ $d->type->color ?? '#6c757d' }}; color: #fff;">
                            <i class="mdi mdi-file-multiple mr-1"></i>{{ $d->type->name }}
                          </span>
                        @endif
                      </div>

                      {{-- Info Column --}}
                      <div class="info-column">
                        {{-- Planned Date/Time --}}
                        <div class="info-item">
                          <i class="mdi mdi-calendar-clock text-primary"></i>
                          <strong>Rencana:</strong>&nbsp;{{ $d->formattedDateTime }}
                        </div>
                        {{-- Publish Date/Time --}}
                        @if($d->publish_date)
                          <div class="info-item text-success">
                            <i class="mdi mdi-calendar-check text-success"></i>
                            <strong>Publish:</strong>&nbsp;{{ $d->publish_date->format('d M Y') }}{{ $d->publish_time ? ' ' . \Carbon\Carbon::parse($d->publish_time)->format('H:i') : '' }}
                          </div>
                        @endif
                        {{-- PIC --}}
                        @if($d->pic)
                          <div class="info-item">
                            <i class="mdi mdi-account text-info"></i>
                            <strong>PIC:</strong>&nbsp;{{ $d->pic->name }}
                          </div>
                        @endif
                        {{-- File/Link --}}
                        <div class="info-item">
                          <i class="mdi mdi-paperclip {{ $d->files->count() > 0 ? 'text-success' : 'text-muted' }}"></i>
                          <strong>File:</strong>&nbsp;
                          @if($d->files->count() > 0)
                            <a href="#" class="text-success view-files-btn" data-id="{{ $d->id }}" onclick="event.stopPropagation();">Ada ({{ $d->files->count() }})</a>
                          @else
                            <span class="text-muted">Tidak ada</span>
                          @endif
                        </div>
                      </div>
                    </div>

                    {{-- Action Buttons Column --}}
                    <div class="col-md-2 d-flex align-items-center">
                      <div class="action-buttons w-100" onclick="event.stopPropagation();">
                        <a class="btn btn-sm btn-success btn-block" href="{{ route($route . '.show', ['id' => $d->id]) }}" data-toggle="tooltip" title="Lihat Detail">
                          <i class="fas fa-eye mr-1"></i> Detail
                        </a>
                        <button type="button" class="btn btn-sm btn-info btn-block btn-change-status" 
                                data-id="{{ $d->id }}" 
                                data-title="{{ $d->title }}" 
                                data-status-id="{{ $d->status_id }}"
                                data-publish-date="{{ $d->publish_date ? $d->publish_date->format('Y-m-d') : '' }}"
                                data-publish-time="{{ $d->publish_time ? \Carbon\Carbon::parse($d->publish_time)->format('H:i') : '' }}"
                                data-publish-proof-file="{{ $d->publish_proof_file }}"
                                data-publish-proof-link="{{ $d->publish_proof_link }}"
                                data-toggle="tooltip" title="Ubah Status">
                          <i class="fas fa-exchange-alt mr-1"></i> Status
                        </button>
                        <a class="btn btn-sm btn-warning btn-block" href="{{ route($route . '.edit', ['id' => $d->id]) }}" data-toggle="tooltip" title="Edit">
                          <i class="fas fa-pen mr-1"></i> Edit
                        </a>
                        <a class="btn btn-sm btn-danger btn-block" data-toggle="modal" data-target="#delete-confirm" href="#"
                          onclick="event.stopPropagation(); deleteModal('{{ $active }}', '{!! addslashes(htmlspecialchars($d->title)) !!}', '{{ route($route . '.destroy', ['id' => $d->id]) }}')" title="Hapus">
                          <i class="fas fa-trash mr-1"></i> Hapus
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach

            {{-- Pagination --}}
            <div class="d-flex justify-content-center mt-4">
              {{ $data->links() }}
            </div>
          </div>
        @else
          @if (Session::has('success'))
            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
              <strong>Sukses!</strong> {{ Session::get('success') }}
              <button class="close" data-dismiss="alert" type="button" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif
          @if (Session::has('danger'))
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
              <strong>Gagal!</strong> {{ Session::get('danger') }}
              <button class="close" data-dismiss="alert" type="button" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif
          <div class="text-center mx-3 my-5">
            <h3 class="text-center">Mohon Maaf,</h3>
            <h6 class="font-weight-light mb-3">Tidak ada data {{ strtolower($active) }} yang ditemukan</h6>
            <a href="{{ route($route . '.create') }}" class="btn btn-success">Tambah {{ $active }} Pertama</a>
          </div>
        @endif
      </div>
    </div>
  </div>

  @include('template.modal.delete-confirm')

  {{-- Change Status Modal --}}
  <div class="modal fade" id="changeStatusModal" tabindex="-1" role="dialog" aria-labelledby="changeStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header bg-info text-white">
          <h5 class="modal-title" id="changeStatusModalLabel"><i class="fas fa-exchange-alt mr-2"></i>Ubah Status</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="changeStatusForm" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="content_plan_id" id="statusContentPlanId">
          <div class="modal-body">
            <div class="mb-3">
              <strong>Content Plan:</strong>
              <span id="statusContentTitle" class="text-primary"></span>
            </div>
            
            <div class="form-group">
              <label for="modalStatusId">Status <span class="text-danger">*</span></label>
              <select class="form-control" id="modalStatusId" name="status_id" required>
                @foreach($statuses as $status)
                  <option value="{{ $status->id }}" data-name="{{ $status->name }}" data-color="{{ $status->color }}">{{ $status->name }}</option>
                @endforeach
              </select>
            </div>

            {{-- Publish Proof Section --}}
            <div id="publishProofSection" style="display: none;">
              <hr>
              <h6 class="font-weight-bold text-success mb-3"><i class="fas fa-check-circle mr-1"></i> Bukti Publish</h6>
              
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="modalPublishDate">Tanggal Publish <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="modalPublishDate" name="publish_date">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="modalPublishTime">Waktu Publish</label>
                    <input type="time" class="form-control" id="modalPublishTime" name="publish_time">
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label>Bukti Screenshot Saat Ini</label>
                <div id="currentProofContainer" style="display: none;">
                  <img id="currentProofImage" src="" alt="Current Proof" style="max-height: 100px; border: 1px solid #e3e6f0; border-radius: 4px; padding: 5px;">
                </div>
                <div id="noCurrentProof" class="text-muted">
                  <small>Belum ada bukti screenshot</small>
                </div>
              </div>

              <div class="form-group">
                <label for="modalPublishProofFile">Upload Bukti Screenshot</label>
                <input type="file" class="form-control-file" id="modalPublishProofFile" name="publish_proof_file" accept="image/*">
                <small class="form-text text-muted">Format: JPG, PNG, JPEG, GIF, WebP. Max 5MB</small>
                <img id="proofPreview" src="#" alt="Preview" style="max-height: 100px; margin-top: 10px; display: none; border: 1px solid #e3e6f0; border-radius: 4px; padding: 5px;">
              </div>

              <div class="form-group mb-0">
                <label for="modalPublishProofLink">Link Post</label>
                <input type="url" class="form-control" id="modalPublishProofLink" name="publish_proof_link" placeholder="https://...">
                <small class="form-text text-muted">Link ke postingan yang sudah dipublish</small>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times mr-1"></i> Batal</button>
            <button type="submit" class="btn btn-info"><i class="fas fa-save mr-1"></i> Simpan Status</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Files Modal --}}
  <div class="modal fade" id="filesModal" tabindex="-1" role="dialog" aria-labelledby="filesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="filesModalLabel"><i class="fas fa-paperclip mr-2"></i>Files & Links</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <strong>Content Plan:</strong>
            <span id="filesContentTitle" class="text-primary"></span>
          </div>
          <div id="filesContainer">
            {{-- Files will be loaded here --}}
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times mr-1"></i> Tutup</button>
        </div>
      </div>
    </div>
  </div>

@endsection

@section('footjs')
  <!-- Bootstrap Toggle -->
  <script src="{{ asset('vendor/bootstrap4-toggle/js/bootstrap4-toggle.min.js') }}"></script>
  <!-- Select2 -->
  <script src="{{ asset('vendor/select2/dist/js/select2.min.js') }}"></script>
  <!-- GLightbox -->
  <script src="{{ asset('vendor/glightbox/js/glightbox.min.js') }}"></script>

  @include('template.footjs.global.select2-default')
  @include('template.footjs.global.tooltip')
  @include('template.footjs.modal.get_delete')

  <script>
    $(document).ready(function() {
      // Handle custom date range visibility
      $('#date_filter').on('change', function() {
        if ($(this).val() === 'custom') {
          $('.custom-date-range').show();
        } else {
          $('.custom-date-range').hide();
        }
      });

      // Select2 with colored badge template
      function formatColorOption(option) {
        if (!option.id) {
          return option.text;
        }
        var color = $(option.element).data('color');
        if (color) {
          return $('<span class="badge" style="background-color: ' + color + '; color: #fff;">' + option.text + '</span>');
        }
        return option.text;
      }

      $('.select2-color').select2({
        theme: 'bootstrap4',
        templateResult: formatColorOption,
        templateSelection: formatColorOption,
        escapeMarkup: function(m) { return m; }
      });

      // Change Status Modal
      $('.btn-change-status').on('click', function() {
        var id = $(this).data('id');
        var title = $(this).data('title');
        var statusId = $(this).data('status-id');
        var publishDate = $(this).data('publish-date');
        var publishTime = $(this).data('publish-time');
        var publishProofFile = $(this).data('publish-proof-file');
        var publishProofLink = $(this).data('publish-proof-link');

        $('#statusContentPlanId').val(id);
        $('#statusContentTitle').text(title);
        $('#modalStatusId').val(statusId);
        $('#modalPublishDate').val(publishDate);
        $('#modalPublishTime').val(publishTime);
        $('#modalPublishProofLink').val(publishProofLink);

        // Show current proof if exists
        if (publishProofFile) {
          $('#currentProofImage').attr('src', '{{ asset("storage/content-plans/publish-proofs") }}/' + publishProofFile);
          $('#currentProofContainer').show();
          $('#noCurrentProof').hide();
        } else {
          $('#currentProofContainer').hide();
          $('#noCurrentProof').show();
        }

        // Set form action
        $('#changeStatusForm').attr('action', '{{ route($route . ".update-status") }}');

        // Check if status is Published
        togglePublishProof();

        $('#changeStatusModal').modal('show');
      });

      // Toggle publish proof section based on status
      function togglePublishProof() {
        var selectedOption = $('#modalStatusId option:selected');
        var statusName = selectedOption.data('name');
        
        if (statusName === 'Published') {
          $('#publishProofSection').slideDown();
          $('#modalPublishDate').attr('required', true);
        } else {
          $('#publishProofSection').slideUp();
          $('#modalPublishDate').attr('required', false);
        }
      }

      $('#modalStatusId').on('change', function() {
        togglePublishProof();
      });

      // Preview uploaded image
      $('#modalPublishProofFile').on('change', function() {
        var file = this.files[0];
        if (file) {
          var reader = new FileReader();
          reader.onload = function(e) {
            $('#proofPreview').attr('src', e.target.result).show();
          }
          reader.readAsDataURL(file);
        } else {
          $('#proofPreview').hide();
        }
      });

      // View Files Modal
      $('.view-files-btn').on('click', function(e) {
        e.preventDefault();
        var contentPlanId = $(this).data('id');
        
        // Find the content plan data
        $.ajax({
          url: '{{ route($route . ".ajax-edit") }}',
          method: 'POST',
          data: {
            _token: '{{ csrf_token() }}',
            id: contentPlanId
          },
          success: function(response) {
            if (response.success) {
              var data = response.data;
              $('#filesContentTitle').text(data.title);
              
              var filesHtml = '';
              
              if (data.files && data.files.length > 0) {
                filesHtml += '<div class="list-group">';
                
                data.files.forEach(function(file, index) {
                  if (file.type === 'file') {
                    var fileUrl = '{{ asset("storage") }}/' + file.file_path;
                    var isImage = /\.(jpg|jpeg|png|gif|webp)$/i.test(file.file_name);
                    var isVideo = /\.(mp4|mov|avi|webm)$/i.test(file.file_name);
                    
                    filesHtml += '<div class="list-group-item">';
                    filesHtml += '<div class="d-flex justify-content-between align-items-center">';
                    filesHtml += '<div class="d-flex align-items-center">';
                    filesHtml += '<i class="' + getFileIcon(file.file_name) + ' mr-2 text-primary" style="font-size: 1.5rem;"></i>';
                    filesHtml += '<div>';
                    filesHtml += '<strong>' + file.file_name + '</strong>';
                    filesHtml += '<br><small class="text-muted">File</small>';
                    filesHtml += '</div>';
                    filesHtml += '</div>';
                    filesHtml += '<div>';
                    
                    if (isImage) {
                      filesHtml += '<a href="' + fileUrl + '" class="btn btn-sm btn-primary glightbox" data-gallery="content-files-' + contentPlanId + '">';
                      filesHtml += '<i class="fas fa-eye mr-1"></i> Preview';
                      filesHtml += '</a> ';
                    } else if (isVideo) {
                      filesHtml += '<a href="' + fileUrl + '" class="btn btn-sm btn-primary glightbox" data-gallery="content-files-' + contentPlanId + '">';
                      filesHtml += '<i class="fas fa-play mr-1"></i> Play';
                      filesHtml += '</a> ';
                    }
                    
                    filesHtml += '<a href="' + fileUrl + '" class="btn btn-sm btn-success" download>';
                    filesHtml += '<i class="fas fa-download mr-1"></i> Download';
                    filesHtml += '</a>';
                    filesHtml += '</div>';
                    filesHtml += '</div>';
                    filesHtml += '</div>';
                  } else if (file.type === 'link') {
                    filesHtml += '<div class="list-group-item">';
                    filesHtml += '<div class="d-flex justify-content-between align-items-center">';
                    filesHtml += '<div class="d-flex align-items-center">';
                    filesHtml += '<i class="mdi mdi-link mr-2 text-info" style="font-size: 1.5rem;"></i>';
                    filesHtml += '<div>';
                    filesHtml += '<strong>' + (file.link_label || 'Link') + '</strong>';
                    filesHtml += '<br><small class="text-muted">' + file.link + '</small>';
                    filesHtml += '</div>';
                    filesHtml += '</div>';
                    filesHtml += '<div>';
                    filesHtml += '<a href="' + file.link + '" target="_blank" class="btn btn-sm btn-info">';
                    filesHtml += '<i class="fas fa-external-link-alt mr-1"></i> Buka';
                    filesHtml += '</a>';
                    filesHtml += '</div>';
                    filesHtml += '</div>';
                    filesHtml += '</div>';
                  }
                });
                
                filesHtml += '</div>';
              } else {
                filesHtml = '<div class="alert alert-info">Tidak ada file atau link.</div>';
              }
              
              $('#filesContainer').html(filesHtml);
              
              // Initialize GLightbox
              setTimeout(function() {
                if (typeof GLightbox !== 'undefined') {
                  const lightbox = GLightbox({
                    selector: '.glightbox',
                    touchNavigation: true,
                    loop: true,
                    autoplayVideos: true
                  });
                }
              }, 100);
              
              $('#filesModal').modal('show');
            }
          },
          error: function() {
            alert('Gagal mengambil data files');
          }
        });
      });

      // Helper function to get file icon
      function getFileIcon(filename) {
        var ext = filename.split('.').pop().toLowerCase();
        var icons = {
          'pdf': 'mdi mdi-file-pdf',
          'doc': 'mdi mdi-file-word',
          'docx': 'mdi mdi-file-word',
          'xls': 'mdi mdi-file-excel',
          'xlsx': 'mdi mdi-file-excel',
          'ppt': 'mdi mdi-file-powerpoint',
          'pptx': 'mdi mdi-file-powerpoint',
          'jpg': 'mdi mdi-file-image',
          'jpeg': 'mdi mdi-file-image',
          'png': 'mdi mdi-file-image',
          'gif': 'mdi mdi-file-image',
          'webp': 'mdi mdi-file-image',
          'mp4': 'mdi mdi-file-video',
          'mov': 'mdi mdi-file-video',
          'avi': 'mdi mdi-file-video',
          'webm': 'mdi mdi-file-video',
          'mp3': 'mdi mdi-file-music',
          'wav': 'mdi mdi-file-music',
          'zip': 'mdi mdi-folder-zip',
          'rar': 'mdi mdi-folder-zip'
        };
        return icons[ext] || 'mdi mdi-file';
      }
    });
  </script>
@endsection
