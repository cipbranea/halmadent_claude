$(document).ready(function () {
    $.datepicker.setDefaults( $.datepicker.regional["ro"] );
    $("#data_in_service, #data_facturii").datepicker({dateFormat: 'dd.mm.yy'});
   
    /* deschide pop-up-ul din meniul drop-down */
    $('#generate_claim_popup').click(function(){
		openClaim();
	});
    
    $( "#furnizor" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: web_path + lang + '/articole/ajax/searchFurnizor',
				dataType: "json",
				data: {search_key: request.term},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.furnizor,
								value: item.furnizor,
								id: item.furnizorid								
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#furnizorid").val( ui.item.id );//.data("furnizorid", ui.item.id);			
			$("#furnizor").data("old", ui.item.value);
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            //$("#furnizorid").val('');
	        }	        
	    }		 
	});		
	
	$( "#furnizor" ).bind( "keyup", function() {
			
	});

});
    
    function openClaim(){
    	if ($('#serviceid').val() != '') {
			$('#generate_claim').modal('show');			
			getClaim();			
		}
		else {
			alert('Nu ati selectat nici o fisa pentru generare claim.');
		}
    }
    
    function getClaim(){
		if ($('#claimid').val() != ''){
			/* preiau datele salvate din claim */
			$.ajax({  
		        type: "POST",  
		        url : req + 'getClaim',
		        data: 'claimid=' + $('#claimid').val(),
		        success: function (responseText){	        	
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		
		        		resetareForm('GenerateClaimForm');
		        		
			            $.each(obj.rows, function (name, val) {	
			            	if ( val ){val = '' + val.replace(/\\n|\\r\\n/g, '\n')};
			            	var $el = $('[name="'+name+'"]');
						    var type = $el.attr('type');
			            	/* loop si asignare valori retunate de json direct in formular, fara a le mai scrie pe fiecare in parte */
						    switch(type){
						        case 'checkbox':
						        	var $ele = $('[name="'+name+'"][value="'+val+'"]');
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
		else{
			resetareForm('GenerateClaimForm');
			
			/* prepopulez formularul cu datele pe care le stiu din fisa de service, sau  */
			$.ajax({  
		        type: "POST",  
		        url : req + 'getPreClaim',
		        data: 'serviceid=' + $('#serviceid').val(),
		        success: function (responseText){	        	
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {		        		
			            $.each(obj.rows, function (name, val) {			            
			            	var $el = $('[name="'+name+'"]');
						    var type = $el.attr('type');
						    switch(type){
						        case 'checkbox':
						        	var $ele = $('[name="'+name+'"][value="'+val+'"]');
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
		    
			$('#claim_serviceid').val( $('#serviceid').val() );
			$('#claim_clientid').val( $('#clientid').val() );
			$('#claim_articolid').val( $('#articolid').val() );
			$('#claim_denumire').val( $('#denumire').val() );
			$('#claim_serie').val( $('#serie').val() );
			$('#data_in_service').val( $('#data_intrare').val() );
			$('#claim_client_nume').val( $('#numeclient').val().trim() );
			$('#claim_garantie').val( $('#garantie').val() );
		}
	}
	
    
    /* submit-ul */
    $('#GenerateClaimForm_save').on('click',function (e) {

        var Form = $('#GenerateClaimForm');       

        $.ajax({
            type: "POST",
            url: req + 'saveClaim',
            dataType: "json",
            context: Form,
	        data: Form.serialize()+'&din_comenzi=' + $('#din_comenzi').val() + '&defect=' + $('#defect').val(),// + "&" + $.param(formData), /* se foloseste form.serialize, se ataseaza parametrii doar daca nu fac parte din formular */
            success: function (responseText) {
                if (responseText.err == false){              
                    $('#generate_claim').modal('hide');
                    $('#gridReclamatii').DataTable().ajax.reload();
                    
                    resetareForm('ComandaForm');
                    $('#gridComenzi').DataTable().ajax.reload();	
	        		$('#adresaid, #livrare_adresaid').find('option').remove();
	        		$('#gridDetComenzi').DataTable().ajax.reload();
                }
            },
        });

    });

    $('#GenerateClaimForm_cancel').click(function () {
        resetareForm('GenerateClaimForm');        
    })
    
    
