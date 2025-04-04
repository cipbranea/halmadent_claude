jQuery(document).ready(function(){
	
	
	//Menu.init();

	/*
	$.ajax({  
        type: "POST",  
        url: web_path + lang +'/info-pacienti/ajax/getGridTotals',
        success: gridTotals
    });  
	
	$.ajax({  
        type: "POST",  
        url: req + 'getActivity',
        success: valActivity
    }); 
    */ 
	//loadTopRecall();
	
	/*
	$('#update').click(function(){
		$('#update').attr('disabled', 'disabled');
		$('#update_failed').css({'display':'none'});
		$.ajax({
			type: "POST",
			url: req + 'Update',
			dataType: "json",
			//data: {doc_type: 'contract'},
			context: this,
			success: function(responseText) {
				if(responseText.err != true) {
					window.location = responseText.redirect;
				}
				else {
					$(this).removeAttr('disabled', 'disabled');
					$('#update_failed').addClass('error').css({'display':'block'});
				}
			}
		});
		
	});
	*/
});