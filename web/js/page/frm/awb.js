$(document).ready(function(){

	$('#exportAWB, .exportAWB').on('click', (function(event){
		if ( $('#comandaid').val() != ''){
			$('#modal_awb').modal('show');
			
			loadSpecificForm('AwbForm');
			resetareForm('AwbForm');
			
			if($('#awb').val()){
				$.ajax({
					type: "POST",
					url: req + 'getAWB',
					dataType: "json",
					data: {awb: $("#awb").val()},
					context: this,
					success: function(obj) {
						//var obj = jQuery.parseJSON(responseText);
			        	if(obj.err != true) {
			        		if (obj.awb != null) {
								$.each(obj.awb, function(field, value) {
									$('#awb_' + field).val( value );
									if (field == 'observatii') $('#awb_' + field).selectpicker('val', value.split(','));
									if (field == 'optiuni') $('#awb_' + field).selectpicker('val', value.split(','));
									if (field == 'zip') $('#awb_codpost').val(value); 
						        });
							};
			        	}
					}
				});
			}
			
			$('#awb').trigger("change");
			
		    var $options = $("#adresaid > option").clone();
		    $('#awb_adresaid').find('option').remove();
		    $('#awb_adresaid').append($options);
		    getAWBAddress($('#adresaid').val());
		    		    
		    $('#awb_adresaid').change(function () {
		    	getAWBAddress($(this).val());
		    })
			
			$('#AwbForm_save').off('click').on('click', (function(){
				var Form = $('#AwbForm');
				$.ajax({  
			        type: "POST",  
			        url: req + 'saveAwb',
			        data: Form.serialize() + '&serviceid='+$('#serviceid').val() + '&comandaid='+$('#comandaid').val() + '&schimb_id='+$('#schimb_id').val() + '&clientid='+$('#clientid').val() + '&adresaid='+$('#adresaid').val() + '&numeclient='+$('#numeclient').val(),
			        context: this,
			        //contentType: "application/octet-stream",
			        success: function (responseText){
			        	var obj = jQuery.parseJSON(responseText);
			        	if(obj.err != true) {
			        		//$('#modal_awb').modal('hide');
			        		$('#awb_id').val(obj.awb_id).trigger("change");
			        		$('#awb').val(obj.awb);
			        		$('#awbNo').val(obj.awb);
			        		$('#data_send_client').datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );

			        		//window.open(obj.awb_print_link, 'window name');
			        		//return false;
			        		
			        		var WinId = window.open('', 'newwin');
			                WinId.document.open();
			                WinId.document.write(obj.awb_print_html);
			        		
			        		/*
			        		window.open("data:application/pdf," + obj.awb_print_pdf);
			        		
			        		var a = document.createElement('a');
			        		a.href= "data:application/octet-stream;base64,"+ obj.awb_print_pdf;
			        		a.target = '_blank';
			        		//a.download = 'filename.pdf';
			        		a.click();
			        		*/
			        		
			        	}
			        }
			    }); 
			}))
		} else {
			alert('Nu ati selectat nici o comanda.');
		}
	}));

	
	$('#awb').on('change', (function(){
		if( $(this).val() == '' ) {
			$('#AwbSendSms').prop('disabled', true);//.addClass('disabled');
		}
		else {
			$('#AwbSendSms').prop('disabled', false);//.removeClass('disabled');
		}
	}))
		
	
	function getAWBAddress(id){
		$.ajax({  
	        type: "POST",  
	        url : web_path + lang + '/info-clienti/ajax/getAdresaDetails',
	        //context: this,
	        data: 'adresaid=' + id,
	        success: function (responseText){	        	
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
		            $.each(obj.rows, function (name, val) {
		            
		            	var $el = $('[name="awb_'+name+'"]');
					    var type = $el.attr('type');
		                
					    switch(type){
					        case 'checkbox':
					        	var $ele = $('[name="awb_'+name+'"][value="'+val+'"]');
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
	
	
	$('#AwbSendSms').off('click').on('click', (function(){
		if ( $('#awb').val() != ''){
			var Form = $('#AwbForm');
			$.ajax({  
		        type: "POST",  
		        url: req + 'AwbSendSms',
		        data: Form.serialize() + '&comandaid='+$('#comandaid').val() + '&clientid='+$('#clientid').val() + '&adresaid='+$('#adresaid').val() + '&numeclient='+$('#numeclient').val() + '&awb='+$('#awb').val(),
		        context: this,
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$('#modal_awb').modal('hide');
		        		/*
		        		//$('#awb_id').val(obj.awb_id).trigger("change");
		        		//$('#awb').val(obj.awb);
		        		//$('#awbNo').val(obj.awb);
		        		//_log(obj.awbPrintLink);
		        		//window.open(obj.awb_print_link, 'window name');
		        		*/
		        		//return false;
		        	}
		        }
		    }); 
		} else {
			alert('Nici un AWB generat pentru trimitere SMS.');
		}
	}))
	
	
});	

	
