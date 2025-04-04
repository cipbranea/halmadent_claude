$(document).ready(function(){
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#data_send_service, #data_receive_service, #data_send_client").datepicker({dateFormat: 'dd.mm.yy'});//.datepicker('setDate', (new Date()) );
	$("#data_intrare").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );//.datepicker('disable');
	
	
	$('#imagini').click(function(){
		LoadGallery();
	})
	
	SearchClient();
	SearchFurnizor();
	loadGridService();	

});


	function loadGridService() {	
		$("#gridService").flexigrid({
			url: req + 'LoadGridService',
			dataType: 'json',
			colModel : [
				{display: 'Nr. fisa', name : 'serviceid', unit:'px', width : 50, sortable : true, align: 'right', hide:false},				
				{display: 'Intrat', name : 'data_intrare', width : 70, sortable : true, align: 'center'},
				//{display: 'Status', name : 'status', width : 100, sortable : true, align: 'center'},
				{display: 'Client', name : 'nume', width : 150, sortable : true, align: 'left'},
				{display: 'Echipament', name : 'echipament', width : 200, sortable : true, align: 'left'},
				{display: 'Defect', name : 'defect', width : 200, sortable : true, align: 'left'},
				{display: 'Trimis service', name : 'data_send_service', width : 75, sortable : true, align: 'left'},
				{display: 'Sosit service', name : 'data_receive_service', width : 75, sortable : true, align: 'left'},
				{display: 'Trimis client', name : 'data_send_client', width : 75, sortable : true, align: 'left'},
				{display: 'Rezolvare', name : 'rezolvare', width : 200, sortable : true, align: 'left'}
				],		
			sortname: "serviceid",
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
		        $('#gridService').flexOptions({params: [ 
		            {name:'finalizate', value: $('#finalizate').is(':checked')}, 
		        ]}); 
		        return true; 
    		}
		})
		$('#gridService').flexReload();
	}
	
	$('#finalizate').change(function(){
		$('#gridService').flexReload();
	})
	
	$('#gridService').click(function(event){
    	$('.trSelected', this).each( function(){
    		$("#serviceid").val( $('td[abbr="serviceid"] >div', this).text().trim() );
    		detaliiService( $("#serviceid").val() );    		
    		$('#griddetaliiService').flexReload();   		
    		LoadGallery();
    		$('html,body').animate({scrollTop: $("#tabs").offset().top},'slow');
    	})
	});
	
	
	function detaliiService(id) {
		$.ajax({  
	        type: "POST",  
	        url: req + 'getService',
	        context: this,
	        data: 'serviceid=' + id,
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
		            	if (field == 'alt_furnizor') $('#alt_furnizor_' + value).attr('checked',true);
		                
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
	
	function SearchFurnizor(){				
		$( "#numefurnizor" ).autocomplete({		
			source: function( request, response ) {			
				$.ajax({
					type: "POST",
					url: web_path + lang + '/info-furnizori/ajax/searchFurnizor',
					dataType: "json",
					data: {search_key: request.term},
					context: this,
					success: function(data) {
						if (data != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.nume,
									value: item.nume,
									desc: item.furnizorid
								}
							}))
						};					
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {				
				$("#furnizorid").val( ui.item.desc );
				$('#fur_adresaid').find('option').remove();
				
				$.ajax({
					type: "POST",
					url: web_path + lang + '/info-furnizori/ajax/searchAdresa',
					dataType: "json",
					data: {furnizorid: $("#furnizorid").val()},
					context: this,
					success: function(data) {
						if (data != null) {
							$.each(data.date, function(i, value) {
								//var sediu = (value.sediu == 1) ? 'sediu - ' : ''; 
					            $('#fur_adresaid').append($('<option>').text(value.adresa1).attr('value', value.adresaid));
					        });
						};					
					}
				});
			},

			change: function(event,ui)	{
	        if (ui.item==null)	{
	            $(this).val('');
	            $("#furnizorid").val('');
	            $('#adresaid').find('option').remove();
	            $(this).focus();
	            }
	        }						
		});		
	}
	
	
	$( "#material" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchMatMan',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val()},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.value,
								value: item.value,
								id: item.id
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#materialid").val( ui.item.id );
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#materialid").val('');
	        }	        
	    }		 
	});	
	
	
	$( "#material" ).bind( "keyup", function() {
			$("#materialid").val('');
	});

	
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
	
	function editFurnizor(field, value) {
		$("#editFurnizor").dialog({
	        modal: true,
	        title: 'Editeaza furnizor',
	        showTitle:true,
	        minWidth: 300,
	        width: 700,
	        open: function(event, ui) {            
	            $('.ui-dialog-titlebar').removeClass('ui-corner-all').addClass('ui-corner-top'); 
	     		$("#editFurnizor").find("input").val("");		
	        },
	        close: function(event, ui) {
		    	$("#editFurnizor").dialog("destroy");
	        },
	    }).show();	
		var path = web_path + lang + '/edit/editFurnizor/' + value;
		$("#editFurnizor").load(path).dialog('open');
	}
	
	
	function showTehnicieni(tehnicieni){
		if (tehnicieni != '0') {
			tehnicieni = tehnicieni + ",";
			var list = tehnicieni.split(",");
			for(i = 0; i < list.length; i++)	{
			    $('#tehnician_' + list[i]).prop('selected', true);
			}
		}
		$("#tehnicieni").multiselect({
			multiple: true,
			checkAllText: 'Toti',
			uncheckAllText: 'Niciunul',
			noneSelectedText: 'Selectati',
			selectedText: '# selectati',
			classes: 'full-width',
			minWidth: '200',
		});		
	}
	
	
	function editService(mode){		
		if (mode == 'edit') {			
			var lucrareid = $("#serviceid").val();
			if (lucrareid) {
				
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}
		
		if (mode == 'delete') {
			if ($('#serviceid').val()){
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'DeleteService',
						dataType: "json",
						context: $('#ServiceForm'),
						data: "serviceid=" + $('#serviceid').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$('#gridService').flexReload();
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
			$("#ServiceForm").get(0).reset();
			$('#adresaid').find('option').remove();
			$("#ServiceForm").find('.check-error').removeClass('check-error');
			$("#ServiceForm").find('.error').removeClass('error');
			$('#gridService').find('.trSelected').removeClass('trSelected');
    		LoadGallery();
		}
	}
	
	$('#ServiceForm_save').click(function(){
		var Form = $("#ServiceForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveService',
	        data: Form.serialize(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridService').flexReload();
	        		$("#serviceid").val(obj.serviceid);
	        	}
	        }
	    }); 
	})
	
	$('#service_print').click(function(){
		
		if ($('#serviceid').val()){
			if ( $('#print_select').val() == '0'){
				PrintSetup({'type':'fisa_service', 'data':{serviceid : $('#serviceid').val()} });
			}
			else if ( $('#print_select').val() == '1'){
				PrintSetup({'type':'pv_ridicare_produs', 'data':{serviceid : $('#serviceid').val()} });
			}
			else if ( $('#print_select').val() == '2'){
				PrintSetup({'type':'fisa_service_furnizor', 'data':{serviceid : $('#serviceid').val()} });
			}
			else if ( $('#print_select').val() == '3'){
				PrintSetup({'type':'fisa_service_client', 'data':{serviceid : $('#serviceid').val()} });
			}
			else if ($('#print_select').val() == '') {
				alert('Nu ati selectat nici un tip document pentru tiparire.');
			}
		}
		else {
			alert('Salvati prima data datele, sau selectati o inregistrare din lista.');
		}
		
	})
	