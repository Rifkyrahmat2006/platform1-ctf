<script>
  $(document).ready(function() {
    $('input[name="defaultLogoOpt"]').on('change', function() {
      var defaultLogoOpt = $(this).val();
      if (defaultLogoOpt == 'custom') {
        $('#customLogoRow').fadeIn('normal');
      } else {
        $('#customLogoRow').fadeOut('normal');
      }
    });
  });
</script>
