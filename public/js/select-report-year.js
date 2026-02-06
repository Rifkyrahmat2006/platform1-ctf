function selectCheckRelation($first,$second,$firstChild = false,$subject = null,$allOption = false){
	console.log('Load '+$second+' data');
    $('select[name="'+$first+'"]').on('change',function(){
        console.log($first+' has been changed');
		var unit = $('select[name="unit"]').val();
        var firstId = $(this).val();
        if(firstId)
        {
            $('select[name="'+$second+'"]').prop("disabled", true);
			if($firstChild || $allOption){
				$('select[name="'+$second+'"]').children("option:first-child").val('').html("Memuat...");
			}
			else{
				$('select[name="'+$second+'"]').prepend('<option value="" selected="selected">Memuat...</option>');
			}
			var firstLink = null;
			if($subject && $subject.length > 0) firstLink = $subject;
			else firstLink = $first;
			if(unit) unit = '/'+unit;
            $.ajax({
                url : '/check/'+firstLink+'/'+$second+'/'+firstId+unit,
                type : "GET",
                dataType : "json",
                success:function(data)
                {
                    $('select[name="'+$second+'"]').prop("disabled", false);
                    $('select[name="'+$second+'"]').children("option").not(':first').remove();
					if($firstChild){
						$('select[name="'+$second+'"]').children("option:first-child").html("Pilih salah satu");
					}
					else if($allOption){
						$('select[name="'+$second+'"]').children("option:first-child").val('all').html("Semua");
					}
					else{
						$('select[name="'+$second+'"]').children("option:first-child").remove();
					}
                    $.each(data,function(key,value){
                        $('select[name="'+$second+'"]').append('<option value="'+key+'">'+value+'</option>');
                    });
                }
            });
        }
        else
        {
            $('select[name="'+$second+'"]').children("option").not(':first').remove();
        }
    });
}