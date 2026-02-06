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
            <label class="form-control-label" for="selectEditSocialMedia">Media Sosial</label>
          </div>
          <div class="col-lg-9 col-md-8 col-12">
            <select class="form-control form-control-sm @error('editSocialMedia') is-invalid @enderror"
              id="selectEditSocialMedia" name="editSocialMedia" required="required">
              @foreach ($socialMedias as $s)
                <option value="{{ $s->id }}"
                  {{ old('editSocialMedia', $data->social_media_id) == $s->id ? 'selected' : '' }}>{{ $s->name }}
                </option>
              @endforeach
            </select>
            @error('editSocialMedia')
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
            <label class="form-control-label" for="normal-input">Username</label>
          </div>
          <div class="col-lg-9 col-md-8 col-12">
            <input class="form-control form-control-sm @error('editUsername') is-invalid @enderror" id="editUsername"
              name="editUsername" type="text" value="{{ old('editUsername', $data->username) }}" maxlength="255"
              required="required">
            @error('editUsername')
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
