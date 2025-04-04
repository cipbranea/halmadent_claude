$(document).ready(function(){
	
		$('#fur_cif').blur(function(){
			if ( $("#fur_pj-1").is(":checked") ) {
				var str = $('#fur_cif').val();
				var cif = str.replace(/ro/gi,"");
				$.ajax({
					type: 'POST',
					//url: 'http://legacy.openapi.ro/api/companies/' + cif + '.json',
					url: web_path + lang + '/info-clienti/ajax/getCompanyOpenApi',
					data: 'cif=' + cif,
			        context: this,
			        timeout: 3000,
					beforeSend: function(xhr) {
						$('#fur_cif').addClass("input_prel");
			        },
					success: function(response) {
						var resp = jQuery.parseJSON(response);
						if(resp.err != true) {
							$('#fur_nume').val(resp.data.denumire);				
							$('#fur_regcom').val(resp.data.numar_reg_com);
							$('#fur_adresa1').val(resp.data.adresa);
							$('#fur_localitate').val(resp.data.localitate);
							$('#fur_judet').val(resp.data.judet);
							$('#fur_codpost').val(resp.data.cod_postalzip);
							$('#fur_telefonF').val(resp.data.telefon);						
							if (resp.data.tva == 1) $('#fur_cif').val('RO ' + resp.data.cif);
						}
					},
					error: function(x, t, m) {
				        if(t==="timeout") {
				        	//alert('Nu am gasit ');
				        }
				    },
					complete: function(){
						$('#fur_cif').removeClass("input_prel");
					}
				})
			}
		})
	
});	



	$('#FurnizorForm_save').click(function(){
		var Form = $("#FurnizorForm");
		$.ajax({  
	        type: "POST",  
	        url: web_path + lang + '/info-furnizori/ajax/saveFurnizor',
	        data: Form.serialize(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		//$('#gridClienti').flexReload();
	        		$('#fur_adresaid').val(obj.fur_adresaid);
	        		$('#furnizorid').val(obj.furnizorid);
	        		$('#numefurnizor').val( $('#fur_nume').val() );
					
					//verific daca are adresa completata, daca nu, o completez
	        		$('#fur_adresaid').find('option').remove();
	        		$('#fur_adresaid').append($('<option>').text( $('#fur_adresa1').val() ).attr('value', obj.fur_adresaid));	
	        		
	        		/*
					if( !$('#fur_adresaid').val() ){
						$('#fur_adresaid').append($('<option>').text( $('#fur_adresa1').val() ).attr('value', obj.fur_adresaid));	
						$('#fur_adresaid').val(obj.fur_adresaid);
					}
					*/
	        		
					$("#editFurnizor").dialog('close');
	        	}
	        }
	    }); 
	})
