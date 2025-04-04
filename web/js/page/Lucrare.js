$(document).ready(function(){
	
	$('#label_tab_1').click(function(){
		//loadGridDetaliiLucrare();
	})
	
})	
	/*
	datecontract = [];
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#data_contract").datepicker({dateFormat: 'dd.mm.yy'}).datepicker();
	$("#data_executat").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) ).datepicker('disable');
	
	
	$('#imagini').click(function(){
		LoadGallery();
	})
	
	SearchClient();
	loadGridLucrari();	
	GetContractSerial('lucrare');
	
	$('#sel_lucrare').on('change', 'select', function() {
		//alert('changed');
		$('#nrcontract').val($(this).val());
	}).click(function(){
	   if($('#sel_lucrare option').length == 1) {
		   $('#sel_lucrare').change();
		   //alert('change');
	   }
	});

	
	
	$("#tehnicieni").multiselect({
		multiple: true,
		checkAllText: 'Toti',
		uncheckAllText: 'Niciunul',
		noneSelectedText: 'Selectati',
		selectedText: '# selectati',
		classes: 'full-width',
		minWidth: 200
	});
	
	$("#tehnicieni_det").multiselect({
		multiple: true,
		checkAllText: 'Toti',
		uncheckAllText: 'Niciunul',
		noneSelectedText: 'Selectati',
		selectedText: '# selectati',
		classes: 'full-width',
		minWidth: 200
	});

});

	function GetContractSerial(doc_type){
		var select = $('.nrlucrare').empty();	
		$.ajax({
			type: "POST",
			url: req + 'SerieDocAjax',
			dataType: "json",
			data: {doc_type: doc_type},
			context: this,
			success: function(responseText) {
			    for (var i=0; i<responseText.data.length; i++) {
			        select.append('<option value="' + responseText.data[i] + '">' + responseText.data[i] + '</option>');
			    }
			    if (responseText.data.length == 1) $('#nrlucrare').val(responseText.data[0]);
			}
		});	
	}

	function loadGridLucrari() {	
		$("#gridLucrari").flexigrid({
			url: req + 'LoadGridLucrari',
			dataType: 'json',
			colModel : [
				{display: 'Lucrare', name : 'lucrareid', unit:'px', width : 50, sortable : true, align: 'right', hide:false},
				{display: 'Nr. lucrare', name : 'nrlucrare', unit:'px', width : 60, sortable : true, align: 'right', hide:false},	
				{display: 'Data', name : 'eventStart', width : 60, sortable : true, align: 'center'},
				{display: 'Status', name : 'status', width : 100, sortable : true, align: 'center'},
				{display: 'Contract', name : 'nrcontract', width : 50, sortable : false, align: 'left'},
				{display: 'Contract', name : 'contract', width : 50, sortable : false, align: 'left'},
				{display: 'Client', name : 'nume', width : 150, sortable : true, align: 'left'},
				{display: 'Adresa', name : 'adresa', width : 200, sortable : true, align: 'left', },
				{display: 'Valoare lucrare', name : 'valoare', width : 80, sortable : true, align: 'right', },
				//{display: 'Incasat', name : 'incasat', width : 80, sortable : true, align: 'right', },
				{display: 'Sold client', name : 'sold', width : 80, sortable : true, align: 'right', },
				],		
			sortname: "lucrareid",
			sortorder: "desc",
			usepager: true,
			useRp: true,
			rp: 20,		
			singleSelect: true,
			showTableToggleBtn: true,
			showToggleBtn: false,
			//height: 300,
			searchitems : [			
				{display: 'Nume', name : 'nume', isdefault: true},
				{display: 'Adresa', name : 'adresa1'},
			],
			onSubmit: function(){ 
		        $('#gridLucrari').flexOptions({params: [ 
		            {name:'finalizate', value: $('#finalizate').is(':checked')}, 
		        ]}); 
		        return true; 
    		}
		})
		$('#gridLucrari').flexReload();
	}
	
	$('#finalizate').change(function(){
		$('#gridLucrari').flexReload();
	})
	
	$('#gridLucrari').click(function(event){
    	$('.trSelected', this).each( function(){
    		$("#lucrareid").val( $('td[abbr="lucrareid"] >div', this).text().trim() );
    		resetFormDetalii();
    		detaliiLucrare( $("#lucrareid").val() );    		
    		$('#gridDetaliiLucrare').flexReload();
    		$('#gridEventLucrare').flexReload();
    		$("#LucrareEventForm").get(0).reset();
    		
    		LoadGallery();
    		//event
    		resetFormEvent();
    		$("#tehnicieni").multiselect("uncheckAll");
    		$('html,body').animate({scrollTop: $("#tabs").offset().top},'slow');
    	})
    	$('#gridConfigClient').flexReload();
    	
	});
	
	
	function detaliiLucrare(id) {
		$.ajax({  
	        type: "POST",  
	        url: req + 'getLucrare',
	        context: this,
	        data: 'lucrareid=' + id,
	        success: function (responseText){	        	
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		//select adrese
	        		$('#adresaid').find('option').remove();
	        		if (obj.date != null) {
						$.each(obj.date, function(i, value) {
							//_log(obj.date);
							var sediu = (value.sediu == 1) ? 'sediu - ' : ''; 
				            $('#adresaid').append($('<option>').text(sediu + value.adresa).attr('value', value.adresaid));
				        });
					};	        		
	        		
		            $.each(obj.rows, function (field, value) {
		            	if ( value ){value = '' + value.replace(/\\n|\\r\\n/g, '\n')};
		            	$('#' + field).val( value );
		                if(field == 'nrcontract') {
		                	if(!value) { $('#valoare').attr('disabled', false) }
		                	else { $('#valoare').attr('disabled', true) }
		                }
		            });
	        	}
	        }
	    }); 
	}	
	
	
	function SearchClient(){				
		$( "#numeclient" ).autocomplete({		
			source: function( request, response ) {			
				$.ajax({
					type: "POST",
					url: web_path + lang + '/info-clienti/ajax/searchClient',
					dataType: "json",
					data: {search_key: request.term},
					context: this,
					success: function(data) {
						if (data != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.nume,
									value: item.nume,
									desc: item.clientid
								}
							}))
						};					
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {				
				$("#clientid").val( ui.item.desc );
				$('#adresaid').find('option').remove();
				
				$.ajax({
					type: "POST",
					url: web_path + lang + '/info-clienti/ajax/searchAdresa',
					dataType: "json",
					data: {clientid: $("#clientid").val()},
					context: this,
					success: function(data) {
						if (data != null) {
							$.each(data.date, function(i, value) {
								var sediu = (value.sediu == 1) ? 'sediu - ' : ''; 
					            $('#adresaid').append($('<option>').text(sediu + value.adresa).attr('value', value.adresaid));
					        });
						};					
					}
				});
				FindContract();
			},

			change: function(event,ui)	{
	        if (ui.item==null)	{
	            $(this).val('');
	            $("#clientid").val('');
	            $('#adresaid').find('option').remove();
	            $(this).focus();
	            }
	        }						
		});		
	}
	
	
	function FindContract(){		
		var select = $('.nrcontract').empty();
		select.append('<option value="">-selectati-</option>');		
		$.ajax({
			type: "POST",
			url: req + 'FindContract',
			dataType: "json",
			data: {clientid: $('#clientid').val()},
			context: this,
			success: function(responseText) {
				datecontract = responseText.data;
				if (datecontract != null) {
				    for (var i=0; i<responseText.data.length; i++) {
				        select.append('<option value="' + responseText.data[i].nrcontract + '">' + responseText.data[i].nrcontract + '</option>');
				    }					
				}
			}
		});	
	}
	
	function SelectContract(){
		$('#nrcontract').val($('#sel_contract').val());
		data = datecontract;
		for (var i=0; i<data.length; i++) {
			if (data[i].nrcontract == $('#nrcontract').val() ){
				$('#adresaid').val(data[i].adresaid);
				$('#contractid').val(data[i].contractid);
				//$('#locatie').val(data[i].adresa1);
			}
	    }		
	}
	
	function editClient(field, value) {
		$("#editClient").dialog({
	        modal: true,
	        title: 'Editeaza client',
	        showTitle:true,
	        minWidth: 300,
	        width: 700,
	        open: function(event, ui) {            
	            $('.ui-dialog-titlebar').removeClass('ui-corner-all').addClass('ui-corner-top'); 
	     		$("#editClient").find("input").val("");		
	        },
	        close: function(event, ui) {
		    	$("#editClient").dialog("destroy");
	        },
	    }).show();	
		var path = web_path + lang + '/edit/editClient/' + value;
		$("#editClient").load(path).dialog('open');
	}
	
	function editAdresa(field, value){
		$("#editAdresa").dialog({
	        modal: true,
	        title: 'Editeaza adresa',
	        showTitle:true,
	        minWidth: 300,
	        width: 400,
	        open: function(event, ui) {            
	            $('.ui-dialog-titlebar').removeClass('ui-corner-all').addClass('ui-corner-top'); 
	     		$("#editAdresa").find("input").val("");		
	        },
	        close: function(event, ui) {
		    	$("#editAdresa").dialog("destroy");
	        },
	    }).show();	
		var path = web_path + lang + '/edit/editAdresa/' + value;
		$("#editAdresa").load(path).dialog('open');	
	}
	
	
	function editLucrare(mode){		
		if (mode == 'edit') {			
			var lucrareid = $("#lucrareid").val();
			if (lucrareid) {
				
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}
		
		if (mode == 'delete') {
			if ($('#lucrareid').val()){
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'DeleteLucrare',
						dataType: "json",
						context: $('#LucrareForm'),
						data: "lucrareid=" + $('#lucrareid').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$('#gridLucrari').flexReload();
				        	}
				        }
					});
				}
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
				return false;
			}			
		}
		
		if (mode == 'add') {
			$("#LucrareForm").get(0).reset();
			$('#adresaid').find('option').remove();
			$("#LucrareForm").find('.check-error').removeClass('check-error');
			$("#LucrareForm").find('.error').removeClass('error');
			$('#gridLucrari').find('.trSelected').removeClass('trSelected');
    		$('#gridDetaliiLucrare').flexReload();
    		$('#gridEventLucrare').flexReload();
    		$("#LucrareEventForm").get(0).reset();
    		$('#valoare').attr('disabled', false);
    		LoadGallery();
    		//event
    		resetFormEvent();
    		angajatid.length = 0;
    		$("#tehnicieni").multiselect("uncheckAll");
		}
	}
	
	$('#LucrareForm_save').click(function(){
		var Form = $("#LucrareForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveLucrare',
	        data: Form.serialize(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridLucrari').flexReload();
	        		$("#lucrareid").val(obj.lucrareid);
	        	}
	        }
	    }); 
	})
	
	$('#Lucrare_print').click(function(){
		if ($('#lucrareid').val()){
			$("#msgPrintLucrare").dialog({
		        modal: true,
		        showTitle:false,
		        width: 500,
		    }).show();
			
			$("#print_lucrareId").val( $('#lucrareid').val() );
			
			$('#gridExecLucrare1').click(function(event){
		    	$('.trSelected', this).each( function(){
		    		$("#print_eventId").val( $('td[abbr="eventId"] >div', this).text().trim() );
		    	})
			});
			
		    $("#print_cancel").click(function(){
		    	$("#msgPrintLucrare").dialog('close');
		    });
		    
		    $("#print_accept").click(function(){
		    	if ($('#print_eventId').val()){
		    		PrintSetup({'type':'lucrare', 'data':{lucrareid : $('#print_lucrareId').val(), eventId : $('#print_eventId').val()}, 'print_options':['observatii'] });
		    		$("#msgPrintLucrare").dialog('close');
		    		$("#msgPrintLucrare").dialog("destroy");
			   		$("#print_accept").unbind('click');
			   		$("#print_cancel").unbind('click');
		    	}
		    	else {
					alert('Nu ati selectat nici o lucrare.');
				}		
		    });
		}
		else {
			alert('Salvati prima data datele lucrarii, sau selectati o lucrare din lista.');
		}
	})
	
	
	
	$('#pay_button').click(function(){
		if ($('#lucrareid').val()){
			$("#payPop").dialog({
		        modal: true,
		        title: 'Incasare client',
		        showTitle:true,
		        minWidth: 300,
		        width: 400,
		        minHeight: 200,
		        open: function(event, ui) {            
		            $('.ui-dialog-titlebar').removeClass('ui-corner-all').addClass('ui-corner-top'); 
		        },
		        close: function(event, ui) {
		        	//$("#PayForm_save").unbind('click');
			   		//$("#PayForm_close").unbind('click');
			    	$("#payPop").dialog("destroy");
		        },
		    }).show();	
			var path = web_path + lang + '/edit/Pay/';
			$("#payPop").load(path).dialog('open');	
		}
		else {
			alert('Salvati prima data datele lucrarii, sau selectati o lucrare din lista.');
		}
	})
	*/
	