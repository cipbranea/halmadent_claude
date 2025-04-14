$(document).ready(function(){
	
	getAdresa();
	var custom_field;
	
	$("#editAdresa").on('show.bs.modal', function(event){
        $(this).find('.modal-title').text( $(event.relatedTarget).data('title') );
        var action = $(event.relatedTarget).data('action');
        custom_field = $(event.relatedTarget).data('custom_field');
        resetareForm("AdresaForm");
        if (action == "add"){
        	$('#ad_clientid').val( $('#clientid').val() );	
        	//resetareForm("AdresaForm");
        }
        else {
			$('#ad_clientid').val( $('#clientid').val() );
			$('#ad_adresaid').val( $('#adresaid').val() );
			var custom_adresaid = $('#' + custom_field).val();
			if(typeof(custom_field) !== 'undefined') $('#ad_adresaid').val( custom_adresaid );			
			getAdresa();			
		}        
        
    });
	
	function getAdresa(){
		if ($('#clientid').val() && $('#ad_adresaid').val() != ""){
			$.ajax({  
		        type: "POST",  
		        url : web_path + lang + '/info-clienti/ajax/getAdresaDetails',
		        //context: this,
		        data: 'adresaid=' + $('#ad_adresaid').val(),
		        success: function (responseText){	        	
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
			            $.each(obj.rows, function (name, val) {
			            
			            	var $el = $('[name="ad_'+name+'"]');
						    var type = $el.attr('type');
			            	
			            	//if (name == 'pj') $('#cli_pj-' + val).prop('checked', true);
			                //if (name == 'urban') $('#cli_urban-' + val).prop('checked', true);
			                
						    switch(type){
						        case 'checkbox':
						        	var $ele = $('[name="ad_'+name+'"][value="'+val+'"]');
						        	$ele.prop('checked', true);
						            break;
						        case 'radio':
						            $el.filter('[value="'+val+'"]').attr('checked', 'checked');
						            break;
						        default:
						            $el.val(val);
						    }
			            })
	
		        	}
		        }        
		    }); 
		}		
	}
	

	$('#AdresaForm_save').click(function(){
		var Form = $("#AdresaForm");
		$.ajax({  
	        type: "POST",  
	        url: web_path + lang + '/info-clienti/ajax/saveAdresa',
	        data: Form.serialize(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {	        		
	        		//verific daca are adresa completata, daca nu, o completez
	        		
	        		var adresa_field = (typeof(custom_field) !== 'undefined') ? custom_field : "adresaid";

					if( !$('#' + adresa_field).val() ){
						$('#' + adresa_field).append($('<option>').text( 'sediu - ' + $('#ad_adresa1').val() ).attr('value', obj.adresaid));
						$('#' + adresa_field).val(obj.adresaid);
					}
					else {					
						var adresa = $('#' + adresa_field +' option[value="' + obj.adresaid + '"]').text();
						var sediu = '';
						if (adresa.indexOf("sediu") > -1) sediu = 'sediu - ';
						$('#' + adresa_field +' option[value="' + obj.adresaid + '"]').text( sediu + $('#ad_adresa1').val() );
						if (adresa == '') $('#' + adresa_field).append($('<option>').text( $('#ad_adresa1').val() ).attr('value', obj.adresaid));
					}
					
					$('#' + adresa_field).val(obj.adresaid);
	        		$('#ad_gps').val(obj.gps);
	        		$('#ad_codpost').val(obj.codpost);
	        		//$("#editAdresa").modal('hide');
	        	}
	        }
	    });
	})
	
	
	$('#getClientLocationAddress').click(function(){
		var win = window.open('https://www.google.com/maps/search/?api=1&query=' + $('#ad_gps').val(), '_blank');
	})
	
});	

	
