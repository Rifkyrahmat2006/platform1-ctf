<script>
    function publishModal(modal, title, item, url, id, ref = null)
    {
    	$('#'+modal).modal('show', {backdrop: 'static', keyboard :false});
    	$('#'+modal+' .title').text(title);
    	$('#'+modal+' .item').text(item);
    	$('#'+modal+' form').attr("action" , url);
    	$('#'+modal+' input[name="id"]').val(id);
		if(ref != null) $('#'+modal+' input[name="ref"]').val(ref);
    }
</script>
