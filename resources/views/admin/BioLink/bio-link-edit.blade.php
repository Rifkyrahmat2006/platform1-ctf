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
        <div class="row mb-3">
          <div class="col-lg-3 col-md-4 col-12">
            <label class="form-control-label" for="normal-input">Ikon</label>
          </div>
          <div class="col-lg-7 col-md-6 col-12">
            @php
              $inputImageName = 'icon';
            @endphp
            <img class="img-thumbnail link-icon-preview" id="previewEdit{{ ucwords($inputImageName) }}"
              src="{{ $data->{$inputImageName} ? asset($data->{$inputImageName . 'Path'}) : asset('img/bio_link/default.png') }}">
            <input class="file image-input d-none" name="edit{{ ucwords($inputImageName) }}" type="file"
              accept="image/jpg,image/jpeg,image/png,image/webp">
            <div class="input-group mt-3">
              <input class="form-control form-control-sm @error('edit' . ucwords($inputImageName)) is-invalid @enderror"
                id="fileEdit{{ ucwords($inputImageName) }}" type="text" disabled {!! $data->icon ? 'value="' . $data->icon . '"' : '' !!}
                placeholder="Unggah ikon...">
              <div class="input-group-append">
                <button class="browse btn btn-sm btn-primary" type="button">Ganti</button>
              </div>
            </div>
            <small class="form-text text-muted">Rasio 1:1. Ekstensi .jpg, .jpeg, .png, .webp. Maks 128 KB.</small>
            @error('edit' . ucwords($inputImageName))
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
        <div class="row mb-3">
          <div class="col-lg-3 col-md-4 col-12">
            <label class="form-control-label" for="normal-input">Tautan</label>
          </div>
          <div class="col-lg-9 col-md-8 col-12">
            <input class="form-control form-control-sm @error('editLink') is-invalid @enderror" id="editLink"
              name="editLink" type="url" value="{{ old('editLink', $data->link) }}" maxlength="255"
              required="required">
            @error('editLink')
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
            <label class="form-control-label" for="normal-input">Tampil</label>
          </div>
          <div class="col-lg-4 col-md-6 col-12">
            <input class="edit-active-toggle" id="editActive" name="editActive" data-toggle="toggle" data-on="Ya"
              data-off="Tidak" data-onstyle="success" data-offstyle="danger" data-size="small" type="checkbox"
              {{ old('editActive', $data->is_active) ? 'checked' : null }}>
            @error('editActive')
              <span class="text-danger">{{ $message }}</span>
            @enderror
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row mt-3">
    <div class="col-6 text-left">
      <button class="btn btn-light" data-dismiss="modal" type="button">Kembali</button>
    </div>
    <div class="col-6 text-right">
      <input class="btn btn-primary" id="save-data" type="submit" value="Simpan">
    </div>
  </div>
</form>

<script>
  $('input[name="editActive"]').bootstrapToggle({
    width: 60
  });
</script>
