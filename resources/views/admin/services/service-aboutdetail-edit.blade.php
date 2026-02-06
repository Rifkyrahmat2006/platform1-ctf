<form id="edit-data-form" action="{{ route($route . '.update') }}" method="post" enctype="multipart/form-data"
  accept-charset="utf-8">
  {{ csrf_field() }}
  {{ method_field('PUT') }}
  <input id="id" name="id" type="hidden" value="{{ $data->id }}" required="required">
  <div class="col-lg-10 col-md-12">
    <div class="form-group">

      <div class="row">
        <div class="col-lg-10 col-md-12">
          <div class="form-group">
            <div class="row mb-3">
              <div class="col-lg-3 col-md-4 col-12">
                <label class="form-control-label" for="normal-input">Judul</label>
              </div>
              <div class="col-lg-9 col-md-8 col-12">
                <input class="form-control form-control-sm @error('editTitle') is-invalid @enderror" id="editTitle"
                  name="editTitle" type="text" value="{{ old('editTitle', $data->title) }}" maxlength="255"
                  required="required">
                @error('editTitle')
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
                <label class="form-control-label" for="normal-input">Deskripsi</label>
              </div>
              <div class="col-lg-9 col-md-8 col-12">
                <textarea class="form-control form-control-sm @error('editDesc') is-invalid @enderror" id="inputEditDesc"
                  name="editDesc" rows="3" required="required">{{ old('editDesc', $data->desc) }}</textarea>
                @error('editDesc')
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
                <label class="form-control-label" for="normal-input">Ikon</label>
              </div>
              <div class="col-lg-6 col-md-5 col-12">
                <div class="input-group input-group-sm">
                  <input class="form-control icon-input @error('editIcon') is-invalid @enderror" id="inputEditIcon"
                    name="editIcon" type="text" value="{{ old('editIcon', $data->icon) }}"
                    placeholder="mis. fas fa-question" maxlength="100" required="required">
                  <div class="input-group-append">
                    <span class="input-group-text" id="inputEditIconPreview"><i
                        class="{{ $data->icon ? $data->icon : 'fas fa-question' }}"></i></span>
                  </div>
                </div>
                <small class="form-text text-muted">Gunakan kelas ikon dari <a href="https://icons.getbootstrap.com"
                    target="_blank">Bootstrap Icons</a>, <a href="https://fontawesome.com/v5/search"
                    target="_blank">Font
                    Awesome</a>, atau <a href="https://materialdesignicons.com" target="_blank">Material Design
                    Icons</a></small>
                @error('editIcon')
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
                <label class="form-control-label" for="normal-input">Gambar</label>
              </div>
              <div class="col-lg-7 col-md-8 col-12">
                @php
                  $inputImageName = 'image';
                @endphp
                <img class="img-thumbnail photo-preview" id="previewEdit{{ ucwords($inputImageName) }}"
                  src="{{ $data->{$inputImageName} ? asset($data->{$inputImageName . 'Path'}) : asset('img/service/default.png') }}">
                <input class="file image-input d-none" name="edit{{ ucwords($inputImageName) }}" type="file"
                  accept="image/jpg,image/jpeg,image/png,image/webp">
                <div class="input-group mt-3">
                  <input
                    class="form-control form-control-sm @error('edit' . ucwords($inputImageName)) is-invalid @enderror"
                    id="fileEdit{{ ucwords($inputImageName) }}" type="text" disabled placeholder="Unggah photo...">
                  <div class="input-group-append">
                    <button class="browse btn btn-sm btn-primary" type="button">Pilih</button>
                  </div>
                </div>
                <small class="form-text text-muted">Rasio 1:1. Ekstensi .jpg, .jpeg, .png, .webp. Maks 500
                  KB.</small>
                @error($inputImageName)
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
                <input class="edit-active-toggle" id="editActive" name="editActive" data-toggle="toggle"
                  data-on="Ya" data-off="Tidak" data-onstyle="success" data-offstyle="danger" data-size="small"
                  type="checkbox" {{ old('editActive', $data->is_active) ? 'checked' : null }}>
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
