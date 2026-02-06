<form id="edit-data-form" action="{{ route($route . '.update') }}" method="post" enctype="multipart/form-data"
  accept-charset="utf-8">
  {{ csrf_field() }}
  {{ method_field('PUT') }}
  <input id="id" name="id" type="hidden" value="{{ $data->id }}" required="required">
  <div class="row">
    <div class="col-lg-10 col-md-12">
      <div class="form-group">
        <div class="row mb-3">
          <div class="col-lg-3 col-md-4 col-12">
            <label class="form-control-label" for="normal-input">Nama</label>
          </div>
          <div class="col-lg-9 col-md-8 col-12">
            <input class="form-control form-control-sm @error('editName') is-invalid @enderror" id="editName"
              name="editName" type="text" value="{{ old('editName', $data->name) }}" maxlength="255"
              required="required">
            @error('editName')
              <span class="text-danger">{{ $message }}</span>
            @enderror
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-lg-10 col-md-12">
      <div class="form-group">
        <div class="row">
          <div class="col-lg-3 col-md-4 col-12">
            <label class="form-control-label" for="normal-input">Bio</label>
          </div>
          <div class="col-lg-9 col-md-8 col-12">
            <textarea class="form-control form-control-sm @error('editBio') is-invalid @enderror" id="editBio" name="editBio"
              maxlength="255" rows="3" required="required">{{ old('editBio', $data->bio) }}</textarea>
            @error('editBio')
              <span class="text-danger">{{ $message }}</span>
            @enderror
          </div>
        </div>
      </div>
    </div>
  </div>
  {{-- <div class="row">
    <div class="col-lg-10 col-md-12">
      <div class="form-group">
        <div class="row mb-3">
          <div class="col-lg-3 col-md-4 col-12">
            <label class="form-control-label" for="select2Employee">SDM</label>
          </div>
          <div class="col-lg-9 col-md-8 col-12">
            <select class="select2 form-control @error('editEmployee') is-invalid @enderror" id="select2Employee"
              name="editEmployee">
              @foreach ($employees as $e)
                <option value="{{ $e->id }}"
                  {{ old('editEmployee', $data->employee_id) == $e->id ? 'selected' : '' }}>{{ $e->nameWithTitle }}
                </option>
              @endforeach
            </select>
            @error('editEmployee')
              <span class="text-danger">{{ $message }}</span>
            @enderror
          </div>
        </div>
      </div>
    </div>
  </div> --}}

  <div class="row mt-3">
    <div class="col-6 text-left">
      <button class="btn btn-light" data-dismiss="modal" type="button">Kembali</button>
    </div>
    <div class="col-6 text-right">
      <input class="btn btn-primary" id="save-data" type="submit" value="Simpan">
    </div>
  </div>
</form>

@include('template.footjs.global.select2')
