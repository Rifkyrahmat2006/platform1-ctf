@extends('template.admin.master')

@section('sidebar')
  @include('template.sidebar.admin.sales')
@endsection

@section('title')
  {{ $active }}
@endsection

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-2">
    <h1 class="h3 mb-0 text-gray-800">{{ $active }}</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item active" aria-current="page">{{ $active }}</li>
    </ol>
  </div>
  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow">
        <div class="card-body mx-4 my-2">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-sm text-brand-green-dark mb-1">
                Selamat Datang,</div>
              <div class="h2 mb-0 font-weight-bold text-gray-800">{{ Auth::user()->name }}</div>
            </div>
            <div class="col-auto">
              <img class="img-fluid px-3 px-sm-4 my-3" src="img/undraw_city_life_gnpr.svg" alt="Welcome"
                style="width: 25rem;">
            </div>
          </div>
          <div class="text-center">


          </div>
        </div>
      </div>
    </div>
  </div>
  <!--Row-->
@endsection

@section('footjs')
  <!-- Plugins and scripts required by this view-->

  <!-- Page level custom scripts -->
  @include('template.footjs.global.tooltip')
@endsection
