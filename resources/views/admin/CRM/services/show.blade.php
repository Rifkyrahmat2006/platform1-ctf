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
      <li class="breadcrumb-item"><a href="{{ route('crm.index') }}">CRM</a></li>
      <li class="breadcrumb-item"><a href="{{ route('crm.services.index') }}">Services</a></li>
      <li class="breadcrumb-item active" aria-current="page">Detail</li>
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-4">
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Informasi Service</h6>
        </div>
        <div class="card-body">
          <table class="table table-borderless">
            <tr>
              <td width="40%"><strong>Nama</strong></td>
              <td>{{ $service->name }}</td>
            </tr>
            <tr>
              <td><strong>Nomor Service</strong></td>
              <td><span class="badge badge-info">{{ $service->service_number }}</span></td>
            </tr>
            <tr>
              <td><strong>Status</strong></td>
              <td>
                <span class="badge {{ $service->is_active ? 'badge-success' : 'badge-secondary' }}">
                  {{ $service->is_active ? 'Aktif' : 'Tidak Aktif' }}
                </span>
              </td>
            </tr>
            <tr>
              <td><strong>Jumlah Project</strong></td>
              <td><span class="badge badge-primary">{{ $service->projects->count() }}</span></td>
            </tr>
            <tr>
              <td><strong>Deskripsi</strong></td>
              <td>{{ $service->description ?: '-' }}</td>
            </tr>
            <tr>
              <td><strong>Dibuat Oleh</strong></td>
              <td>{{ $service->createdBy->name ?? '-' }}</td>
            </tr>
            <tr>
              <td><strong>Dibuat Pada</strong></td>
              <td>{{ $service->created_at->format('d M Y H:i') }}</td>
            </tr>
            <tr>
              <td><strong>Diupdate Pada</strong></td>
              <td>{{ $service->updated_at->format('d M Y H:i') }}</td>
            </tr>
          </table>

          <div class="mt-3">
            <a href="{{ route('crm.services.index') }}" class="btn btn-secondary btn-sm">
              <i class="mdi mdi-arrow-left"></i> Kembali
            </a>
            @can('crm.services.edit')
            <a href="{{ route('crm.services.edit', $service->id) }}" class="btn btn-warning btn-sm">
              <i class="mdi mdi-pencil"></i> Edit
            </a>
            @endcan
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Projects dengan Service Ini</h6>
        </div>
        <div class="card-body">
          @if($service->projects->count() > 0)
          <div class="table-responsive">
            <table class="table table-bordered table-hover">
              <thead class="thead-light">
                <tr>
                  <th>No</th>
                  <th>Nama Project</th>
                  <th>Client</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach($service->projects as $index => $project)
                <tr>
                  <td>{{ $index + 1 }}</td>
                  <td>{{ $project->name }}</td>
                  <td>{{ $project->client->name ?? '-' }}</td>
                  <td>
                    @php
                      $statusColors = [
                        'pipeline' => 'secondary',
                        'running' => 'primary',
                        'done' => 'success',
                        'cancelled' => 'danger',
                      ];
                    @endphp
                    <span class="badge badge-{{ $statusColors[$project->status] ?? 'secondary' }}">
                      {{ ucfirst($project->status) }}
                    </span>
                  </td>
                  <td>
                    <a href="{{ route('crm.projects.show', $project->id) }}" class="btn btn-info btn-sm">
                      <i class="mdi mdi-eye"></i>
                    </a>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          @else
          <p class="text-muted text-center">Belum ada project dengan service ini.</p>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection

@section('footjs')
  @include('template.footjs.global.tooltip')
@endsection