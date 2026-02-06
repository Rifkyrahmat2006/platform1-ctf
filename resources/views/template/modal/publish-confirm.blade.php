<div class="modal fade" id="publish-confirm" tabindex="-1" role="dialog" aria-labelledby="publishModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog modal-confirm" role="document">
    <div class="modal-content">
      <div class="modal-header flex-column">
        <div class="icon-box border-success">
          <i class="material-icons text-success">&#xE5CA;</i>
        </div>
        <h4 class="modal-title w-100">Apakah Anda yakin?</h4>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
      </div>
      
      <div class="modal-body p-1">
        Apakah Anda yakin ingin mempublikasi <span class="item text-lowercase"></span> <span class="title font-weight-bold"></span>?
      </div>

      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-danger mr-1" data-dismiss="modal">Tidak</button>
        <form action="#" id="delete-link" method="post">
          {{ csrf_field() }}
          {{ method_field('PUT') }}
          <input id="id" type="hidden" name="id" required="required">
          <input id="ref" type="hidden" name="ref">
          <button type="submit" class="btn btn-success">Ya, Publikasi</button>
        </form>
      </div>
    </div>
  </div>
</div>