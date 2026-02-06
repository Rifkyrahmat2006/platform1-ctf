<form action="{{ route('internship.admin.reasons.update', $data->id) }}" id="edit-data-form" method="post" enctype="multipart/form-data">
  {{ csrf_field() }}
  {{ method_field('PUT') }}
  <input id="id" type="hidden" name="id" required="required" value="{{ $data->id }}">
  <div class="row">
    <div class="col-lg-10 col-md-12">
      <div class="form-group">
        <div class="row mb-3">
          <div class="col-lg-3 col-md-4 col-12">
            <label class="form-control-label" for="editTitle">Judul</label>
          </div>
          <div class="col-lg-9 col-md-8 col-12">
            <input class="form-control form-control-sm" id="editTitle" name="editTitle" type="text"
              value="{{ $data->title }}" maxlength="255" required="required">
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
            <label class="form-control-label" for="editIcon">Ikon</label>
          </div>
          <div class="col-lg-6 col-md-5 col-12">
            <div class="input-group input-group-sm">
              <input class="form-control icon-input" id="editIcon" name="editIcon" type="text"
                value="{{ $data->icon }}" placeholder="mis. fas fa-question" maxlength="100" required="required">
              <div class="input-group-append">
                <span class="input-group-text" id="editIconPreview"><i class="{{ $data->icon }}"></i></span>
              </div>
            </div>
            <small class="form-text text-muted">Gunakan kelas ikon dari <a href="https://icons.getbootstrap.com"
                target="_blank">Bootstrap Icons</a>, <a href="https://fontawesome.com/v5/search" target="_blank">Font
                Awesome</a>, atau <a href="https://materialdesignicons.com" target="_blank">Material Design
                Icons</a></small>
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
            <label class="form-control-label" for="editDescription">Deskripsi</label>
          </div>
          <div class="col-lg-9 col-md-8 col-12">
            <input class="form-control form-control-sm" id="editDescription" name="editDescription" type="text"
              value="{{ $data->description }}" maxlength="255" required="required">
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
