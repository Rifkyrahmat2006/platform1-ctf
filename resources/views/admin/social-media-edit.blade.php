<form action="{{ route($route.'.update') }}" id="edit-data-form" method="post" enctype="multipart/form-data" accept-charset="utf-8">
  {{ csrf_field() }}
  {{ method_field('PUT') }}
  <input id="id" type="hidden" name="id" required="required" value="{{ $data->id }}">
  <div class="row">
    <div class="col-lg-10 col-md-12">
      <div class="form-group">
        <div class="row">
          <div class="col-lg-3 col-md-4 col-12">
            <label for="normal-input" class="form-control-label">Nama</label>
          </div>
          <div class="col-lg-9 col-md-8 col-12">
            <input type="text" id="inputEditName" class="form-control form-control-sm @error('editName') is-invalid @enderror" name="editName" value="{{ old('editName',$data->name) }}" maxlength="255" required="required">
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
            <label for="normal-input" class="form-control-label">Ikon</label>
          </div>
          <div class="col-lg-6 col-md-5 col-12">
            <div class="input-group input-group-sm">
              <input type="text" id="inputEditIcon" class="form-control icon-input @error('editIcon') is-invalid @enderror" name="editIcon" value="{{ old('editIcon',$data->icon) }}" placeholder="mis. fas fa-question" maxlength="100" required="required">
              <div class="input-group-append">
                <span class="input-group-text" id="inputEditIconPreview"><i class="{{ $data->icon ? $data->icon : 'fas fa-question' }}"></i></span>
              </div>
            </div>
            <small class="form-text text-muted">Gunakan kelas ikon dari <a href="https://icons.getbootstrap.com" target="_blank">Bootstrap Icons</a>, <a href="https://fontawesome.com/v5/search" target="_blank">Font Awesome</a>, atau <a href="https://materialdesignicons.com" target="_blank">Material Design Icons</a></small>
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
            <label for="normal-input" class="form-control-label">Tautan</label>
          </div>
          <div class="col-lg-9 col-md-8 col-12">
            <input type="text" id="inputEditLink" class="form-control form-control-sm @error('editLink') is-invalid @enderror" name="editLink" value="{{ old('editLink',$data->link) }}" maxlength="100" required="required">
            @error('editLink')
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
