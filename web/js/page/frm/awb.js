var curier;
$(document).ready(function(){	

	/*
	$('#exportAWB, .exportAWB').on('click', (function(event){
		//_log('comanda' + $('#comandaid').val() + ', service' + $('#serviceid').val() + ', schimb' + $('#schimb_id').val());
		
		if ( $('#comandaid').val() > 0 || $('#serviceid').val() > 0 || $('#schimb_id').val() > 0){
			curier = $(this).data('page');			
			const url = web_path + 'web/view/default/frm/awb_'+curier+'.php';
			$('#modal_awb').find('.modal-title').text('Editare AWB ' + curier.charAt(0).toUpperCase() + curier.slice(1) );
	
			$('#modal_body_awb').load(url, function(){
		        $('#modal_awb').modal({show:true});
		        
		        loadAwbForm();
		    });	
			
		} else {
			alert('Nu ati selectat nici o inregistrare.');
		}
	}));
	*/
});		
	
	
	function loadAwbForm(){
		//_log('loadForm');	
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
	}

	
	$('#awbNo').on('change', (function(){
		if( $(this).val() > 0 ) {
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
	
	$('#modal_awb').on('click', '#AwbSendSms', function() {
	//$('#AwbSendSms').off('click').on('click', (function(){
		if ( $('#awbNo').val() != ''){
			var Form = $('#AwbForm');
			$.ajax({  
		        type: "POST",  
		        url: req + 'AwbSendSms',
		        data: Form.serialize() + '&comandaid='+$('#comandaid').val() + '&clientid='+$('#clientid').val() + '&adresaid='+$('#adresaid').val() + '&numeclient='+$('#numeclient').val() + '&awb='+$('#awbNo').val(),
		        context: this,
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err !== true) {
		        		$('#modal_awb').modal('hide');
		        	}
		        }
		    }); 
		} else {
			alert('Nici un AWB generat pentru trimitere SMS.');
		}
	});
	
	
	$('#modal_awb').on('click', '#AwbForm_save', function() {
	//$('#AwbForm_save').off('click').on('click', (function(){
		var Form = $('#AwbForm');
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveAwb',
	        data: Form.serialize() + '&serviceid='+$('#serviceid').val() + '&comandaid='+$('#comandaid').val() + '&schimb_id='+$('#schimb_id').val() + '&clientid='+$('#clientid').val() + '&adresaid='+$('#adresaid').val() + '&numeclient='+$('#numeclient').val(),
	        context: this,
	        //contentType: "application/octet-stream",
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	//var obj = JSON.parse(responseText);
	        	if(obj.err !== true) {
	        		//$('#modal_awb').modal('hide');
	        		$('#awb_id').val(obj.awb_id).trigger("change");
	        		$('#awb').val(obj.awb);
	        		$('#awbNo').val(obj.awb);
	        		$('#data_send_client').datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );
	        		
	        		if(obj.awb_print_html !== null){
		        		var WinId = window.open('', 'newwin');
		                WinId.document.open();
		                WinId.document.write(obj.awb_print_html);
	        		}
	        		
	        		if(obj.awb_print_pdf !== null){
		        		var pdf = obj.awb_print_pdf.replace(/"/g, "");
		        		var WinId = window.open('', 'newwin');
		                WinId.document.open();
		                WinId.document.write(atob(pdf));
					}	        		
	        		
	        		/*
	        		var pdf = obj.awb_print_pdf.replace(/"/g, "");
	        		// Crearea unui URL de tip data:
					var dataUrl = "data:application/pdf;base64," + pdf;
					
					// Deschiderea într-o fereastră nouă
					var w = window.open(dataUrl, '_blank');
					//w.document.write(dataUrl); // Această linie nu este necesară dacă folosești window.open cu URL-ul direct
	        		*/
	        		
	        		//window.open("data:application/pdf," + pdf);
	        		
	        		/*
	        		var a = document.createElement('a');
	        		a.href= "data:application/octet-stream;base64," + pdf;
	        		a.target = '_blank';
	        		//a.download = 'filename.pdf';
	        		a.click();
	        		*/
	        		
	        		
	        	}
	        }
	    }); 
	});
	



	function AWB(curier, subiect_tip, subiect_id){
		//_log(subiect_id);
		if ( subiect_id > 0){
			//curier = $(this).data('page');			
			const url = web_path + 'web/view/default/frm/awb_'+curier+'.php';
			$('#modal_awb').find('.modal-title').text('Editare AWB ' + curier.charAt(0).toUpperCase() + curier.slice(1) );
	
			$('#modal_body_awb').load(url, function(){
		        $('#modal_awb').modal({show:true});	
		        loadSpecificForm('AwbForm');
		        resetareForm('AwbForm');	        
		        loadAwbForm();
		        $('#curier').val(curier);
		        $('#subiect_tip').val(subiect_tip);
		        $('#subiect_id').val(subiect_id);
		    });	
		}
		else{
			alert('Nu ati selectat nici o inregistrare.');
		}	
	}
