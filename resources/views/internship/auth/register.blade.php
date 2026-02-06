@extends('template.login.master')

@section('title')
  Daftar Magang
@endsection

@section('content')
  <div class="container">

    <div class="container">

      <div class="card o-hidden border-0 shadow-lg my-5">
        <div class="card-body p-0">
          <!-- Nested Row within Card Body -->
          <div class="row">
            <div class="col-lg-5 d-none d-lg-block bg-register-image"></div>
            <div class="col-lg-7">
              <div class="p-5">
                @if (Session::has('success'))
                  <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ Session::get('success') }}
                    <button class="close" data-dismiss="alert" type="button" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                @endif
                @if (Session::has('danger'))
                  <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ Session::get('danger') }}
                    <button class="close" data-dismiss="alert" type="button" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                @endif
                <div class="text-center">
                  <i class="fas fa-user-graduate fa-3x text-brand-green-dark mb-3"></i>
                  <h1 class="h4 text-gray-900 mb-4">Daftar Akun Magang</h1>
                </div>
                <form class="user" method="POST" action="{{ route('internship.register.submit') }}">
                  @csrf

                  <div class="form-group">
                    <input class="form-control form-control-user @error('name') is-invalid @enderror" id="name"
                      name="name" type="text" value="{{ old('name') }}" required autocomplete="name" autofocus
                      placeholder="Nama Lengkap">
                    @error('name')
                      <span class="invalid-feedback text-center" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>
                  <div class="form-group">
                    <input class="form-control form-control-user @error('email') is-invalid @enderror" id="email"
                      name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                      placeholder="Alamat Email">
                    @error('email')
                      <span class="invalid-feedback text-center" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>

                  <div class="form-group row">
                    <div class="col-sm-6 mb-3 mb-sm-0">
                      <input class="form-control form-control-user @error('password') is-invalid @enderror" id="password"
                        name="password" type="password" required autocomplete="new-password" minlength="8"
                        placeholder="Password (Min. 8 karakter)">
                    </div>
                    <div class="col-sm-6">
                      <input class="form-control form-control-user" id="password-confirm" name="password_confirmation"
                        type="password" required autocomplete="new-password" minlength="8" placeholder="Ulangi Password">
                    </div>
                    @error('password')
                      <div class="col-12">
                        <span class="invalid-feedback text-center" role="alert" style="display:block">
                          <strong>{{ $message }}</strong>
                        </span>
                      </div>
                    @enderror
                  </div>
                  <button class="btn btn-brand-green-dark btn-user btn-block" type="submit">
                    Daftar Sekarang
                  </button>
                </form>
                <hr>
                <div class="text-center">
                  <a class="small" href="{{ route('internship.login') }}">Sudah punya akun? Masuk!</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
@endsection
