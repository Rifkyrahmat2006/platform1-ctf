<form action="{{ route($route.'.update') }}" id="edit-data-form" method="post" enctype="multipart/form-data" accept-charset="utf-8">
  {{ csrf_field() }}
  {{ method_field('PUT') }}
  <input id="id" type="hidden" name="id" required="required" value="{{ $data->id }}">
  <div class="row">
    <div class="col-lg-10 col-md-12">
      <div class="form-group">
        <div class="row mb-3">
          <div class="col-lg-3 col-md-4 col-12">
            <label for="normal-input" class="form-control-label">Gambar</label>
          </div>
          <div class="col-lg-7 col-md-6 col-12">
            @php
            $inputImageName = 'image';
            @endphp
            <img src="{{ $data->{$inputImageName} ? asset($data->{$inputImageName.'Path'}) : asset('img/service/default.png') }}" id="previewEdit{{ ucwords($inputImageName) }}" class="img-thumbnail photo-preview">
            <input type="file" name="edit{{ ucwords($inputImageName) }}" class="file image-input d-none" accept="image/jpg,image/jpeg,image/png,image/webp">
            <div class="input-group mt-3">
              <input type="text" class="form-control form-control-sm @error('edit'.ucwords($inputImageName)) is-invalid @enderror" disabled placeholder="Unggah gambar..." id="fileEdit{{ ucwords($inputImageName) }}">
              <div class="input-group-append">
                <button type="button" class="browse btn btn-sm btn-primary">Pilih</button>
              </div>
            </div>
            <small class="form-text text-muted">Rasio 16:9. Ekstensi .jpg, .jpeg, .png, .webp. Maks 256 KB.</small>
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
            <label for="normal-input" class="form-control-label">Tampil</label>
          </div>
          <div class="col-lg-4 col-md-6 col-12">
            <input id="editActive" name="editActive" class="edit-active-toggle" type="checkbox" data-toggle="toggle" data-on="Ya" data-off="Tidak" data-onstyle="success" data-offstyle="danger" data-size="small" {{ old('editActive',$data->is_active) ? 'checked' : null }} >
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
      <button type="button" class="btn btn-light" data-dismiss="modal">Kembali</button>
    </div>
    <div class="col-6 text-right">
      <input id="save-data" type="submit" class="btn btn-primary" value="Simpan">
    </div>
  </div>
</form>

<script>
  $('input[name="editActive"]').bootstrapToggle({
    width: 60
  });
</script>