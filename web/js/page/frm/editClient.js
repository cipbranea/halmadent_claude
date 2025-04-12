$(document).ready(function(){

	$('#ad_clientid').val( $('#clientid').val() );		
	$('#cli_star').rateit({ max: 5, step: 1, backingfld: '#cli_rate', resetable:false, value:0 });
	$(function () { $('div.rateit, span.rateit').rateit(); });
	
	//getClient();
	
	$("#editClient").on('show.bs.modal', function(event){
        // Get button that triggered the modal
        //var button = $(event.relatedTarget);
        // Extract value from data-* attributes
        //var titleData = button.data('title');
        //$(this).modal({remote: 'frm/editClient.phtml'});
        //$(this).find('.modal-title').text(titleData + ' Form');
		$(this).find('.modal-title').text( $(event.relatedTarget).data('title') );
		//_log($(event.relatedTarget).data('action'));
        var action = $(event.relatedTarget).data('action');
        resetareForm("ClientForm");
        $('#cli_star').rateit('value',0);
        if (action == "add"){
        	//resetareForm("ClientForm");
        }
        else {
			$('#cli_clientid').val( $('#clientid').val() );
			getClient();			
		}
    });
	
});	

	function getClient(){
		if ($('#clientid').val() != ''){
			$.ajax({  
		        type: "POST",  
		        url : web_path + lang + '/info-clienti/ajax/getClientDetails',
		        //context: this,
		        data: 'clientid=' + $('#cli_clientid').val(),
		        success: function (responseText){	        	
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
			            $.each(obj.rows, function (name, val) {
			            
			            	var $el = $('[name="cli_'+name+'"]');
						    var type = $el.attr('type');
			            	
			            	if (name == 'pj') $('#cli_pj-' + val).prop('checked', true);
			                if (name == 'urban') $('#cli_urban-' + val).prop('checked', true);			                
			                if (name == 'rate') $('#cli_star').rateit('value', val);
			                //if (name == 'rate') _log(val);
						    switch(type){
						        case 'checkbox':
						        	var $ele = $('[name="cli_'+name+'"][value="'+val+'"]');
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
	
	
	$('#getClientApi').click(function(){
		//if ( $("#cli_pj-1").is(":checked") ) {
		//_log('api');
			var str = $('#cli_cif').val();
			var cif = str.replace(/ro/gi,"");
			$.ajax({
				type: "POST",  
		        url: web_path + lang + '/info-clienti/ajax/getCompanyOpenApi',
		        data: 'cif=' + cif,
		        context: this,
		        timeout: 3000,
				beforeSend: function(xhr) {					
					$('#getClientApi').find('.fa-spin').toggleClass('hidden show');
					$('#getClientApi').find('.fa-fw').toggleClass('show hidden');
		        },
				success: function(response) {
					var resp = jQuery.parseJSON(response);
					if(resp.err != true) {
						if (resp.data.clientid){
							$('#clientid').val(resp.data.clientid);
							$('#cli_clientid').val(resp.data.clientid);	
							getClient();
						}
						else {
							$('#cli_nume').val(resp.data.denumire);				
							$('#cli_regcom').val(resp.data.numar_reg_com);
							$('#cli_adresa1').val(resp.data.adresa);
							$('#cli_localitate').val(resp.data.localitate);
							$('#cli_judet').val(resp.data.judet);
							$('#cli_codpost').val(resp.data.cod_postalzip);
							$('#cli_telefonF').val(resp.data.telefon);
							if (resp.data.tva == 1) $('#cli_cif').val('RO ' + resp.data.cif);
						}
					}
				},
				error: function(x, t, m) {
			        if(t==="timeout") {
			        	//alert('Nu am gasit ');
			        }
			    },
				complete: function(){
					$('#getClientApi').find('.fa-fw').toggleClass('hidden show');//addClass("show").removeClass("hidden");
					$('#getClientApi').find('.fa-spin').toggleClass('show hidden');//addClass("hidden").removeClass("show");
				}
			})
		//}		
	})
	
	
	$('#ClientForm_save').click(function(){
		var Form = $("#ClientForm");
		$.ajax({  
	        type: "POST",  
	        url: web_path + lang + '/info-clienti/ajax/saveClient',
	        data: Form.serialize(),
	        context: $(this).attr('id'),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		//$('#gridClienti').flexReload();
	        		$('#cli_adresaid').val(obj.adresaid);
	        		$('#cli_clientid').val(obj.clientid);
	        		$('#cli_gps').val(obj.gps);
	        		$('#cli_codpost').val(obj.codpost);
	        		$('#adresaid').val(obj.adresaid);
	        		$('#clientid').val(obj.clientid);
	        		$('#numeclient').val( $('#cli_nume').val() );
					
					//verific daca are adresa completata, daca nu, o completez
					if( !$('#adresaid').val() ){
						$('#adresaid').append($('<option>').text( 'sediu - ' + $('#cli_adresa1').val() ).attr('value', obj.adresaid));	
						$('#adresaid').val(obj.adresaid);
					}
					/*
					else {
						//$('#adresaid option[value="' + obj.adresaid + '"]').text( 'sediu - ' + $('#cli_adresa1').val() );
						var adresa = $('#adresaid option[value="' + obj.adresaid + '"]').text();
						var sediu = '';
						if (adresa.indexOf("sediu") > -1) {
							sediu = 'sediu - ';
						}
						$('#adresaid option[value="' + obj.adresaid + '"]').text( sediu + $('#cli_adresa1').val() );						
					}	
					*/		
					
					$("#editClient").modal('hide');//.dialog('close');
	        	}
	        }
	    }); 
	})
	
	$('#getClientLocation').click(function(){
		var win = window.open('https://www.google.com/maps/search/?api=1&query=' + $('#cli_gps').val(), '_blank');
	})
