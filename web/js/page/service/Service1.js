
$(document).ready(function(){		

	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	//$('#star').rateit({ max: 3, step: 1, backingfld: '#urgenta', resetable:false })
	
	loadGridSolicitari();
	//SearchClient();
	
	$('#finalizate').change(function(){
		$('#gridSolicitari').flexReload();
	})

});

	function calcDataTableHeight() {
		return $(window).height() * 70 / 100;
	}

	function loadGridSolicitari(){
		//datatable
		var dataTable = $('#gridSolicitari').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'LoadgridSolicitari',
	            type: "POST",
		        data: function(d) {
		            d.finalizate = $("#finalizate").is(':checked')
		        }
	        },
	        "scrollY": calcDataTableHeight(),
	        "scrollX": true,
	        "dom": 'ZBf<"#toolbar">rtiS',
	        //"dom": "Zlfrtip",
	        "deferRender": true,
	        "responsive": false,
	        //"searching": true,
	        //"ordering": true,
	        //"bPaginate": true,
	        "autoWidth": true,
	        "colReorder": true,
	        //"fnDrawCallback": tableDrawn(),
	        //"sScrollX": "100%",
	        "columns": [
	            {"data": "solicitareid"},
	            {"data": "lucrareid"},
	            {"data": "solData"},
	            {"data": "urgenta"},
	            {"data": "client"},
	            {"data": "localitate"},
	            {"data": "adresa"},
	            {"data": "deranjament"},
	            {"data": "solicitant"},
	            {"data": "tel_solicitant"},
	            {"data": "status"},
	            {"data": "remediere"},
	            {"data": "observatii"}
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				//{ "bSearchable": false, "aTargets": [9] },
				{ "bAutoWidth": false, "aTargets": [1]},
				{ "className": "dt-body-center", "targets": [2,3]},
				//{ "className": "dt-body-right", "targets": [7,8,9]},
				//{"width": "50px", "targets": [0]},
				//{"bVisible": false, "aTargets": [ 0,1,2,3,6]}, 
				//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
			],
			"columnDefs": [
	           //{"width": "10%", "targets": [0,1,2] },
	           {"visible": false, "searchable": false, "targets": [0,6]},
	           //{ responsivePriority: 1, targets: 0 },
	           //{ responsivePriority: 2, targets: 1 }
	        ],
	        /*
	        "colResize": {
	        	"handleWidth": 10,
	            "resizeCallback": function(column) {
	                alert("Column Resized");
	            }
	        },
	        */
	        /*
	        responsive: {
	            details: {                   
	            }
	        },    
	        */        
	        "order": [
	            [0, "desc"]
	        ],
	        "buttons": [
	            { extend: 'print', 
	          	  customize: function ( win ) {
	                  $(win.document.body).find('table').addClass('compact')
	                  $(win.document.body).addClass('print');
	              },
	              className: 'btn btn-outline-dark', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
			    },
	            { extend: 'pdf', className: 'btn btn-outline-success', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf'},
	            { extend: 'excel', className: 'btn btn-outline-secondary-secondary', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'},
	            { extend: 'colvis', className: 'btn btn-outline-dark', text: 'Columns'},
	            { text: 'Reload', className: 'btn default',
	                action: function ( e, dt, node, config ) {
	                    dt.ajax.reload();
	                }
	            }
	        ],	
	        /*
	        "initComplete": function(){
	            //$("#toolbar").html('<button type="button" id="any_button">Click Me!</button>');  
	        	//$("#toolbar").html('<label for="finalizate">doar nefinalizate</label><input type="checkbox" id="finalizate" name="finalizate">');  
	        	//var data = dataTable.ajax.params();
	        	 _log(data);
	        	//_log('ceva');
	            //_log()
	        },
	        "drawCallback": function( settings ) {
	        	//$("div#toolbar").html('<b>Custom tool bar! Text/images etc.</b>');
	        	//_log(dataTable.ajax.params());
	        	$("#toolbar").html('<label for="finalizate">doar nefinalizate</label><input type="checkbox" id="finalizate" name="finalizate">');  
	        	var data = dataTable.ajax.params();
	        	_log(data);
	        	    //alert( 'Search term was: ' + data.finalizate );
	        }
	        */
	    });
		
		
		var table = $('#gridSolicitari').DataTable();
		$('#gridSolicitari tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();
	        $("#contractid").val( data['contractid'] );
	        detaliiContract( $("#contractid").val() );
	        //$('#gridDetaliiContracte').DataTable().ajax.reload();
	    });
		
		//$("#toolbar").html('<b>Custom tool bar! Text/images etc.</b>');	
		//$("div#toolbar").html('<b>Custom tool bar! Text/images etc.</b>');
	}
		
	

	/*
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
		   		//$("#TreatmentForm_save").unbind('click');
		   		//$("#TreatmentForm_delete").unbind('click');
		   		//$("#TreatmentForm_cancel").unbind('click');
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
		   		//$("#TreatmentForm_save").unbind('click');
		   		//$("#TreatmentForm_delete").unbind('click');
		   		//$("#TreatmentForm_cancel").unbind('click');
	        },
	    }).show();	
		var path = web_path + lang + '/edit/editAdresa/' + value;
		$("#editAdresa").load(path).dialog('open');	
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
						//var data = jQuery.parseJSON(responseText);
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
				
				$.ajax({
					type: "POST",
					url: web_path + lang + '/info-clienti/ajax/getClientDetails',
					dataType: "json",
					data: {clientid: $("#clientid").val()},
					context: this,
					success: function(data) {
						if (data != null) {
							$('#solicitant').val(data.rows.reprezentant);
							$('#tel_solicitant').val(data.rows.telefonM);							
						};					
					}
				});
			},
			change: function(event,ui)	{
	        if (ui.item==null)	{
	            $(this).val('');
	            $("#clientid").val('');
	            $(this).focus();
	            }
	        }						
		});		
	}
	
	
	
	$('#finalizate').change(function(){
		$('#gridSolicitari').flexReload();
	})
	
	$('#gridSolicitari').click(function(event){
		$('#SolicitareForm_lucrare').prop("disabled", false);
    	$('.trSelected', this).each( function(){
    		$("#solicitareid").val( $('td[abbr="solicitareid"] >div', this).text().trim() );
    		$("#lucrareid").val( $('td[abbr="lucrareid"] >div', this).text().trim() );
    		if($('#lucrareid').val()) $('#SolicitareForm_lucrare').prop("disabled", true);
    		//editSolicitare('edit');
    		loadGridDetaliiLucrare();
    	})
	});


	$('#SolicitareForm_save').click(function(){
		var Form = $("#SolicitareForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveSolicitare',
	        data: Form.serialize(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridSolicitari').flexReload();
	        		$("#solicitareid").val(obj.solicitareid);
	        		$("#SolicitareForm").dialog('close');
	        	}
	        }
	    }); 
	})
	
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
		   		//$("#TreatmentForm_save").unbind('click');
		   		//$("#TreatmentForm_delete").unbind('click');
		   		//$("#TreatmentForm_cancel").unbind('click');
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
		   		//$("#TreatmentForm_save").unbind('click');
		   		//$("#TreatmentForm_delete").unbind('click');
		   		//$("#TreatmentForm_cancel").unbind('click');
	        },
	    }).show();	
		var path = web_path + lang + '/edit/editAdresa/' + value;
		$("#editAdresa").load(path).dialog('open');	
	}
	
	function editSolicitare(mode){		
		if (mode == 'edit') {			
			var solicitareid = $("#solicitareid").val();
			if (solicitareid) {
				$.ajax({  
			        type: "POST",  
			        url: req + 'getSolicitareDetails',
			        context: this,
			        data: 'solicitareid=' + solicitareid,
			        success: function (responseText){	        	
			        	var obj = jQuery.parseJSON(responseText);
			        	if(responseText.err != true) {
			        		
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
				                if (field == 'urgenta') $('#star').rateit('value', value);
				                //if (field == 'solData') $("#solData").datetimepicker('setDate', (new Date(value)) );
				            });
			        	}
			        }
			    });
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}
		
		if (mode == 'delete') {
			if ($('#solicitareid').val()){
				
				var content = $('#msgDelete');
				$(content).dialog({
					resizable: false,
					modal: true,
					buttons: {
						"Sterge": function() {
							$.ajax({
								type: "POST",
								url: req + 'DeleteSolicitare',
								dataType: "json",
								context: this,
								data: "solicitareid=" + $('#solicitareid').val(),
								success: function(responseText){
						        	if(responseText.err != true) {
						        		$('#gridSolicitari').flexReload();
						        	}
						        	else {
						        		alert(responseText.msg);
						        	}
						        }
							});	
							$( this ).dialog( "close" );			
						},
						"Renunta": function() {
							$( this ).dialog( "close" );
						}
					},
					open:	function(event, ui) { 
						$('.ui-dialog-buttonpane').find('button:contains("Sterge")').addClass('btn-primary');
						$('.ui-dialog-buttonpane').find('button:contains("Renunta")').addClass('btn-danger');
			        }
				});				
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
			return false;
		}
		
		$("#SolicitareForm").dialog({
	        modal: true,
	        title: 'Editeaza sesizare',
	        showTitle:true,
	        minWidth: 600,
	        maxWidht:600,
	        width: 700,
	        open: function(event, ui) {            
	            $("#SolicitareForm").get(0).reset(); //reset form
	            $('#adresaid').find('option').remove();
	            
	            $("#solData, #progData").datetimepicker({
	    			dateFormat: 'dd.mm.yy',
	    			minuteGrid: 15,
	    			showOn: 'focus',
	            });
	            $("#solData").datetimepicker().datepicker('setDate', (new Date()) ).blur();
	            
	        },
	        close: function(event, ui) {
		    	$("#SolicitareForm").dialog("destroy");
		    	$("#solData, #progData").datetimepicker("destroy");
		   		//$("#TreatmentForm_save").unbind('click');
		   		//$("#TreatmentForm_delete").unbind('click');
		   		//$("#TreatmentForm_cancel").unbind('click');
		   		//$("#solData").datetimepicker('destroy');
	        },
	    }).show();
	}
	
	$('#SolicitareForm_close').click(function(){
		$("#SolicitareForm").dialog( "close" ).dialog("destroy");
	})
	
	$('#SolicitareForm_lucrare').click(function(){
		if ($('#solicitareid').val()){
			$.ajax({
				type: "POST",
				url: req + 'SolicitareToLucrare',
				dataType: "json",
		        context: this,
				data: "solicitareid=" + $('#solicitareid').val(),
				success: function(responseText){
		        	if(responseText.err != true) {
		        		$('#gridSolicitari').flexReload();
		        		$('#SolicitareForm_lucrare').prop("disabled", true);
		        	}
		        }
			});
		}
		else {
			alert('Selectati o inregistrare din lista.');
		}		
	})
	
	
	function loadGridDetaliiLucrare() {	
		$("#gridDetaliiLucrare").flexigrid({
			//url: req + 'LoadGridDetaliiLucrare',
			url: web_path + lang + '/lucrari/ajax/LoadGridDetaliiLucrare',
			dataType: 'json',
			colModel : [				
				//{display: 'Exec.', name : 'check', unit:'px', width : 30, sortable : false, align:'center'},
				{display: 'detaliuid', name : 'detaliuid', unit:'px', width : 50, sortable : true, align: 'left', hide:true},	
				{display: 'cat', name : 'cat', width : 30, sortable : true, align: 'left', hide:true},
				{display: 'comanda', name : 'comanda', width : 30, sortable : true, align: 'left', hide:true},
				{display: 'angajatid', name : 'angajatid', width : 30, sortable : true, align: 'left', hide:true},
				{display: 'Data', name : 'data', width : 70, sortable : true, align: 'right'},
				{display: 'Angajat', name : 'angajat', width : 150, sortable : true, align: 'left'},
				{display: 'Denumire', name : 'denumire', width : 200, sortable : true, align: 'left'},
				//{display: 'operatiuneid', name : 'operatiuneid', width : 300, sortable : true, align: 'left', hide:true},
				{display: 'UM', name : 'um', width : 30, sortable : true, align: 'center', },
				{display: 'Cant.', name : 'cant', width : 50, sortable : true, align: 'right', },
				{display: 'Pret', name : 'pret', width : 50, sortable : true, align: 'right', },
				{display: 'Valoare', name : 'valoare', width : 50, sortable : true, align: 'right', },
				//{display: 'Observatii', name : 'det_observatii', width : 200, sortable : true, align: 'left', },
				],		
			sortname: "detaliuid",
			sortorder: "asc",
			usepager: false,
			useRp: false,
			rp: 50,		
			singleSelect: true,
			showTableToggleBtn: true,
			showToggleBtn: false,
			nowrap: false,
			width: 'auto',
			height: '150',
			onSubmit: function(){ 
	        $('#gridDetaliiLucrare').flexOptions({params: [ 
  	                  	{name:'lucrareid', value: $("#lucrareid").val()},
  			        ]}); 
  			        return true; 
  		    },
 		})
		$('#gridDetaliiLucrare').flexReload();
	}
	
	function printReport(com, grid) {
		var h = web_path + lang + '/rapoarte/preview/print_grid';
		//$('body').append('<div id="print_dialog"></div>');
		$('body').append('<div id="print_dialog"><iframe id="print_preview" src="about:blank" name="print_preview"></iframe><iframe id="print_download" style="display:none;"></iframe></div>');
		$print_menu = "<button id='button_print'>Tipareste</button>";
		
		var wWidth = $(window).width();
        var dWidth = wWidth * 0.9;
        var wHeight = $(window).height();
        var dHeight = wHeight * 0.9;
		
		//if (com=='Print') {
			//Removing css to print
			
			
			$("#print_dialog").dialog({
    			width: dWidth,
				height: dHeight,
	            modal: true,
	            autoOpen: false,
	            dialogClass: 'print_menu',
	            close: function () {
	                //$("#print_preview").contents().find('body').html('');
	            	$("#print_preview").attr('src', "about:blank");
					$('#print_dialog').remove();        					
	            },
        		open: function(event, ui) {
        			$('.print_menu .ui-dialog-titlebar').removeClass('ui-corner-all').addClass('ui-corner-top').css({'padding':'0.5em'}); 
        			$('.print_menu .ui-dialog-title').css({'margin':'0.5em'});
        			$('.print_menu').children(".ui-dialog-titlebar").append($print_menu);
        			$('#print_preview').width($(this).width()).height($(this).height());//.attr({'src':'about:blank'}); 	
     	        },
     	        resize: function( event, ui ) {
     	    	  $("#print_preview").width($(this).width()).height($(this).height()); 
     	        }
	        });//.show();
    		$("#print_dialog").dialog('open');
    		//$('#print_preview').attr({'src':h}); 
    		
    		setTimeout(function() {    			
    			var grid = $('#print_preview').contents().find('body');
    			grid.addClass('landscape').html($('.flexigrid').html());
    			
    			grid.find("div.cDrag").remove();
    			grid.find("div.fbutton").remove();
    			grid.find("div.pDiv").remove();
    			grid.find("div.sDiv").remove();
    			grid.find("div.tDiv").remove();
    			grid.find("div.mDiv").css({'font-family' : 'Arial,Helvetica,sans-serif', 'font-size': '11px','font-weight': 'bold','margin-bottom':'16px'});
    			//grid.find("div.hDivBox table").css({'border': '1px solid #000000','font-family':'Arial,Helvetica,sans-serif','font-size': '11px'});
    			grid.find("div.hDivBox table, div.bDiv table, div.bDiv td").css({'background-color' : 'ffffff', 'border': '1px solid #000000', 'border-collapse':'collapse', 'border-spacing': '0', 'font-family':'Arial,Helvetica,sans-serif','font-size': '11px'});
    			//$('#print_preview').contents().find('#preview_grid');
    		}, 1000);

    		//$("#print_dialog").dialog( "option", "zIndex", 3999 );    		
    		
    		$('#button_print').click(function(){	
    			window.frames["print_preview"].print();
    			return false;
    		});
	        		
	        return false;
		//}
	}
	*/