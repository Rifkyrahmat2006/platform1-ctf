@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.marketing')
@endsection

@section('title')
  Kalender {{ $active }}
@endsection

@section('headmeta')
  <!-- Select2 -->
  <link href="{{ asset('vendor/select2/dist/css/select2.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/select2/dist/css/select2-bootstrap4.min.css') }}" rel="stylesheet">
  <meta name="csrf-token" content="{{ Session::token() }}" />
  <style>
    .calendar-container {
      overflow-x: auto;
    }
    .calendar-table {
      min-width: 800px;
    }
    .calendar-table th {
      text-align: center;
      background-color: #1cc88a;
      color: white;
      padding: 10px;
    }
    .calendar-table td {
      vertical-align: top;
      height: 120px;
      width: 14.28%;
      border: 1px solid #e3e6f0;
      padding: 5px;
    }
    .calendar-table td.other-month {
      background-color: #f8f9fc;
    }
    .calendar-table td.today {
      background-color: #fff3cd;
    }
    .day-number {
      font-weight: bold;
      font-size: 0.9rem;
      margin-bottom: 5px;
    }
    .calendar-event {
      font-size: 0.75rem;
      padding: 3px 6px;
      margin-bottom: 3px;
      border-radius: 3px;
      cursor: pointer;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      transition: transform 0.1s;
    }
    .calendar-event:hover {
      transform: scale(1.02);
    }
    .event-more {
      font-size: 0.7rem;
      color: #858796;
      cursor: pointer;
    }
    .nav-month {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1rem;
    }
    .select2-results__option .badge {
      font-size: 0.8rem;
      padding: 0.3em 0.5em;
    }
    .select2-selection__rendered .badge {
      font-size: 0.8rem;
      padding: 0.3em 0.5em;
    }
  </style>
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">Kalender {{ $active }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Beranda</a></li>
      <li class="breadcrumb-item"><a href="{{ route('digital-marketing.index') }}">{{ $module }}</a></li>
      <li class="breadcrumb-item"><a href="{{ route($route . '.index') }}">{{ $active }}</a></li>
      <li class="breadcrumb-item active" aria-current="page">Kalender</li>
    </ol>
  </div>

  {{-- Filter Section --}}
  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-body py-3">
          <form action="{{ route($route . '.calendar') }}" method="GET">
            <input type="hidden" name="month" value="{{ $month }}">
            <input type="hidden" name="year" value="{{ $year }}">
            <div class="row">
              <div class="col-md-3 mb-2">
                <label class="small mb-1">PIC</label>
                <select name="pic_id" class="form-control form-control-sm select2">
                  <option value="">Semua PIC</option>
                  @foreach($pics as $pic)
                    <option value="{{ $pic->id }}" {{ request('pic_id') == $pic->id ? 'selected' : '' }}>{{ $pic->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-2">
                <label class="small mb-1">Channel</label>
                <select name="channel_id" class="form-control form-control-sm select2-color">
                  <option value="">Semua Channel</option>
                  @foreach($channels as $channel)
                    <option value="{{ $channel->id }}" data-color="{{ $channel->color ?? '#6c757d' }}" {{ request('channel_id') == $channel->id ? 'selected' : '' }}>{{ $channel->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-2">
                <label class="small mb-1">Status</label>
                <select name="status_id" class="form-control form-control-sm select2-color">
                  <option value="">Semua Status</option>
                  @foreach($statuses as $status)
                    <option value="{{ $status->id }}" data-color="{{ $status->color ?? '#6c757d' }}" {{ request('status_id') == $status->id ? 'selected' : '' }}>{{ $status->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-2">
                <label class="small mb-1">Tipe Content</label>
                <select name="type_id" class="form-control form-control-sm select2-color">
                  <option value="">Semua Tipe</option>
                  @foreach($types as $type)
                    <option value="{{ $type->id }}" data-color="{{ $type->color ?? '#6c757d' }}" {{ request('type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-2">
                <label class="small mb-1">Pillar</label>
                <select name="pillar_id" class="form-control form-control-sm select2-color">
                  <option value="">Semua Pillar</option>
                  @foreach($pillars as $pillar)
                    <option value="{{ $pillar->id }}" data-color="{{ $pillar->color ?? '#6c757d' }}" {{ request('pillar_id') == $pillar->id ? 'selected' : '' }}>{{ $pillar->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-2">
                <label class="small mb-1">Brand</label>
                <select name="brand_id" class="form-control form-control-sm select2-color">
                  <option value="">Semua Brand</option>
                  @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" data-color="{{ $brand->color ?? '#6c757d' }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-2">
                <label class="small mb-1">File/Link</label>
                <select name="has_file" class="form-control form-control-sm select2">
                  <option value="">Semua</option>
                  <option value="1" {{ request('has_file') === '1' ? 'selected' : '' }}>Ada File/Link</option>
                  <option value="0" {{ request('has_file') === '0' ? 'selected' : '' }}>Tidak Ada</option>
                </select>
              </div>
            </div>
            <div class="row mt-2">
              <div class="col-12 d-flex justify-content-between">
                <div>
                  <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-filter"></i> Filter</button>
                  @if(request('pic_id') || request('status_id') || request('channel_id') || request('pillar_id') || request('brand_id') || request('type_id') || request('has_file') !== null)
                    <a href="{{ route($route . '.calendar', ['month' => $month, 'year' => $year]) }}" class="btn btn-sm btn-secondary ml-1"><i class="fas fa-times"></i> Reset</a>
                  @endif
                </div>
                <div>
                  <a href="{{ route($route . '.index') }}" class="btn btn-sm btn-info"><i class="fas fa-list"></i> Tampilan List</a>
                  <a href="{{ route($route . '.create') }}" class="btn btn-sm btn-success ml-1"><i class="fas fa-plus"></i> Tambah</a>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  {{-- Calendar --}}
  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-header py-3">
          <div class="nav-month">
            @php
              $prevMonth = $month - 1;
              $prevYear = $year;
              if ($prevMonth < 1) {
                $prevMonth = 12;
                $prevYear--;
              }
              $nextMonth = $month + 1;
              $nextYear = $year;
              if ($nextMonth > 12) {
                $nextMonth = 1;
                $nextYear++;
              }
            @endphp
            <a href="{{ route($route . '.calendar', array_merge(['month' => $prevMonth, 'year' => $prevYear], request()->only(['pic_id', 'channel_id', 'status_id', 'type_id', 'pillar_id', 'brand_id', 'has_file']))) }}" class="btn btn-sm btn-outline-success">
              <i class="fas fa-chevron-left"></i> Sebelumnya
            </a>
            <h5 class="m-0 font-weight-bold text-success">
              {{ \Carbon\Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y') }}
            </h5>
            <a href="{{ route($route . '.calendar', array_merge(['month' => $nextMonth, 'year' => $nextYear], request()->only(['pic_id', 'channel_id', 'status_id', 'type_id', 'pillar_id', 'brand_id', 'has_file']))) }}" class="btn btn-sm btn-outline-success">
              Berikutnya <i class="fas fa-chevron-right"></i>
            </a>
          </div>
        </div>
        <div class="card-body">
          <div class="calendar-container">
            <table class="table calendar-table">
              <thead>
                <tr>
                  <th>Minggu</th>
                  <th>Senin</th>
                  <th>Selasa</th>
                  <th>Rabu</th>
                  <th>Kamis</th>
                  <th>Jumat</th>
                  <th>Sabtu</th>
                </tr>
              </thead>
              <tbody>
                @php
                  $firstDay = $startDate->copy()->startOfMonth();
                  $lastDay = $endDate->copy()->endOfMonth();
                  $currentDate = $firstDay->copy()->startOfWeek(\Carbon\Carbon::SUNDAY);
                  $today = \Carbon\Carbon::today();
                @endphp
                @while($currentDate <= $lastDay->copy()->endOfWeek(\Carbon\Carbon::SATURDAY))
                  <tr>
                    @for($i = 0; $i < 7; $i++)
                      @php
                        $dateKey = $currentDate->format('Y-m-d');
                        $dayEvents = $data->get($dateKey, collect());
                        $isCurrentMonth = $currentDate->month == $month;
                        $isToday = $currentDate->isSameDay($today);
                      @endphp
                      <td class="{{ !$isCurrentMonth ? 'other-month' : '' }} {{ $isToday ? 'today' : '' }}">
                        <div class="day-number {{ !$isCurrentMonth ? 'text-muted' : '' }}">{{ $currentDate->day }}</div>
                        @foreach($dayEvents->take(3) as $event)
                          <div class="calendar-event text-white" 
                               style="background-color: {{ $event->status->color ?? '#6c757d' }};"
                               data-toggle="tooltip" 
                               title="{{ $event->title }} - {{ $event->formattedPostTime }} | {{ $event->channel->name ?? '' }}"
                               onclick="window.location='{{ route($route . '.show', ['id' => $event->id]) }}'">
                            <small>{{ $event->planned_post_time ? \Carbon\Carbon::parse($event->planned_post_time)->format('H:i') : '' }}</small>
                            {{ Str::limit($event->title, 15) }}
                          </div>
                        @endforeach
                        @if($dayEvents->count() > 3)
                          <div class="event-more" onclick="window.location='{{ route($route . '.index', ['date_filter' => 'custom', 'start_date' => $dateKey, 'end_date' => $dateKey]) }}'">
                            +{{ $dayEvents->count() - 3 }} lainnya
                          </div>
                        @endif
                      </td>
                      @php $currentDate->addDay(); @endphp
                    @endfor
                  </tr>
                @endwhile
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Legend --}}
  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-header py-2">
          <h6 class="m-0 font-weight-bold text-success"><i class="mdi mdi-information mr-2"></i>Keterangan Status</h6>
        </div>
        <div class="card-body py-2">
          <div class="d-flex flex-wrap">
            @foreach($statuses as $status)
              <div class="mr-4 mb-2">
                <span class="badge" style="background-color: {{ $status->color ?? '#6c757d' }}; color: #fff;">{{ $status->name }}</span>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('footjs')
  <!-- Select2 -->
  <script src="{{ asset('vendor/select2/dist/js/select2.min.js') }}"></script>
  @include('template.footjs.global.select2-default')
  @include('template.footjs.global.tooltip')

  <script>
    $(document).ready(function() {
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
    });
  </script>
@endsection
