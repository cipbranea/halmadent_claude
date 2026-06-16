$(document).ready(function(){
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#data, #valabil, #data_livrare, #data_factura, #date_from, #date_to").datepicker({dateFormat: 'dd.mm.yy'});
	$("#data").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );	
	
	$('#finalizate').change(function(){
		$('#gridComenzi_comision').DataTable().ajax.reload();
	})	
	
	//SearchClient();
	SearchTehnician();
	SearchTehnicianV();
	SearchTehnicianS();
	loadgridComenzi_comision();
	loadgridDetComenzi_comision();
	
	var table = $('#gridComenzi_comision').DataTable();
	$('#tipul_search, #angajat_search').change(function(){
		table.rows('.selected').deselect();
		$('#gridComenzi_comision').DataTable().ajax.reload();
	})
	
	$('#date_from, #date_to').change(function(){
		$('#gridComenzi_comision').DataTable().ajax.reload();
	})
	
});


function calcDataTableHeight() {
	return $(window).height() * 30 / 100;
}

function loadgridComenzi_comision(){
	var dataTable = $('#gridComenzi_comision').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadgridComenzi_comision',
            type: "POST",
	        data: function(d) {
	            d.finalizate = $("#finalizate").is(':checked'),
	            d.tipul_search = $("#tipul_search").val(),
	            d.angajat_search = $("#angajat_search").val(),
	            d.tehnicianid_search = $("#tehnicianid_search").val(),
	            d.date_from = $('#date_from').val(),
	            d.date_to = $('#date_to').val()
	        }
        },
        "scrollY": calcDataTableHeight(),
        "scrollX": true,
        "dom": 'ZB<"#toolbar">rtiS',
        //"dom": 'ZBf<"#toolbar">rtiS',
        /*
        "dom":	"Z<'row'<'col-sm-12 col-md-6'f><'col-sm-12 col-md-6'>>" +
        		"<'row'<'col-sm-12'tr>>" +
        		"<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'>>",
        */
        "deferRender": true,
        "responsive": false,
        "autoWidth": true,
        "colReorder": true,
        "columns": [
            {"data": "comandaid"},
            {"data": "data"},  
            {"data": "tipul",bSearchable: false},
            {"data": "tehnician",bSearchable: false},
            {"data": "status",bSearchable: false},
            {"data": "client", "width":"100px"},
            {"data": "localitate"},
            {"data": "adresa",bSearchable: false},            
            {"data": "solicitare"},
            {"data": "valoare",bSearchable: false},            
            {"data": "clientid",bSearchable: false},
            {"data": "adresaid",bSearchable: false},
            /*
            {"data": "adresaid",render: function (data, type, full, meta) {
            	//return '<button class="btn btn-sm btn-success" type="button">depozit</button>';
            	return '<a class="dt-button btn btn-success btn-outlines btn-sm">depozit</a>';
            }}
            */
        ],
        "aoColumnDefs": [
			//{ "bSortable": false, "aTargets": [9] },
			{ "bSearchable": false, "aTargets": [10,11] },
			//{ "bAutoWidth": false, "aTargets": [1]},
			{ "className": "dt-body-center", "targets": [3,4]},
			//{ "className": "dt-body-right", "targets": [7,8,9]},
			//{"width": "50px", "targets": [0]},
			{"bVisible": false, "aTargets": [7,10,11]}, 
		],
		"columnDefs": [
           //{"width": "10%", "targets": [0,1,2] },
           //{"visible": false, "searchable": false, "targets": [0,7]},
           //{ responsivePriority: 1, targets: 0 },
           //{ responsivePriority: 2, targets: 1 }
		   //{"targets": -1, "data": null, "defaultContent": "<button>Click!</button>"}

        ],
        "order": [
            [0, "desc"]
        ],
         "buttons": [
			{ extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm exportComenzi hidden', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
	    	  filename: 'Comenzi OnService',
	    	  title: '*',
	    	  action: newExportAction
	        },
        ],
        "drawCallback": function( settings ) {
        	//$(function () { $('div.rateit, span.rateit').rateit(); });
        },

        "initComplete": function(settings, json) {
        	$('#gridComenzi_comision_search').on( 'keyup', function(e) {
            	//dataTable.search($('#gridComenzi_comision_search').val()).draw();
            	if(e.keyCode == 13) {
                    dataTable.search( this.value ).draw();
                }
            });
        	//$('#selector').appendTo( $('#toolbars') );
        },
    });

	var table = $('#gridComenzi_comision').DataTable();
	$('#gridComenzi_comision tbody').on('click', 'tr', function () {			
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
            table.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }			
        var data = table.row(this).data();
        resetareForm('ComandaForm');
        resetareForm('DetComandaForm_comision');
        $("#comandaid").val( data['comandaid'] );
		detaliiComanda( $("#comandaid").val() );    
		$('#gridDetComenzi_comision').DataTable().ajax.reload(); 
    });
	
	$('#gridComenzi_comision tbody').on( 'click', 'a.to-miscari', function () {
        var data = table.row( $(this).closest('tr') ).data(); 

        $.ajax({  
	        type: "POST",  
	        url: web_path + lang + '/articole/ajax/sendToMiscari',
	        context: this,
	        data: 'comandaid=' + data['comandaid'],
	        success: function (responseText){	        	
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		//$(this).removeClass('icon-speech font-blue').addClass('icon-basket font-red');
	                //data['status'] = 1;
	        		$('#gridComenzi_comision').DataTable().ajax.reload();
	        	}	
	        	else{
	        		alert(obj.msg);
	        	}
	        }
	    }); 

    });

}

	
	function detaliiComanda(id) {
		$.ajax({  
	        type: "POST",  
	        url: req + 'getComanda',
	        context: this,
	        data: 'comandaid=' + id,
	        success: function (responseText){	        	
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		//select adrese
	        		$('#adresaid, #livrare_adresaid').find('option').remove();
	        		if (obj.date != null) {
						$.each(obj.date, function(i, value) {
							//_log(obj.date);
							var sediu = (value.sediu == 1) ? 'sediu - ' : ''; 
				            $('#adresaid').append($('<option>').text(sediu + value.adresa).attr('value', value.adresaid));	
				            $('#livrare_adresaid').append($('<option>').text(sediu + value.adresa).attr('value', value.adresaid));
				        });
					};	        		
		            $.each(obj.rows, function (field, value) {
		            	if ( value ){
		            		value = br2nl(value);
		            		value = '' + value.replace(/\\n|\\r\\n/g, '\n')
		            	};
		            	if (field == 'urgent') $('#star').rateit('value', value);
		            	if (field == 'valabil') $('#data_livrare').val( value );
		            	//$("#tip option[value='RC']").prop('disabled', true);
		            	$('#' + field).val( value );		                
		            });
		            $('#status').prop("disabled", false );
	        	}
	        }
	    }); 
	}	
	
		
	function SearchTehnicianV(){				
		$( "#tehnician_v" ).autocomplete({		
			source: function( request, response ) {			
				$.ajax({
					type: "POST",
					url: req + 'SearchTehnician',
					dataType: "json",
					data: {search_key: request.term},
					success: function(data) {
						if (data.date != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.nume,
									value: item.nume,
									desc: item.tehn_id,
									type: item.tehn_tip
								}
							}))
						};					
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {		
				$("#tehnician_v").val( ui.item.value );		
				$("#tehn_v_id").val( ui.item.desc );
				$("#tehn_v_tip").val( ui.item.type );
			},
			change: function(event,ui)	{
	        if (ui.item==null)	{
	            $(this).val('');
	            $("#tehn_v_id").val('');
	            $("#tehn_v_tip").val('');
	            $(this).focus();
	            }
	        }						
		});		
	}	
	
	function SearchTehnician(){				
		$( "#tehnician_search" ).autocomplete({		
			source: function( request, response ) {			
				$.ajax({
					type: "POST",
					url: req + 'SearchTehnician',
					dataType: "json",
					data: {search_key: request.term},
					success: function(data) {
						if (data.date != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.nume,
									value: item.nume,
									desc: item.tehn_id,
									type: item.tehn_tip
								}
							}))
						};					
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {		
				$("#tehnician_search").val( ui.item.value );		
				$("#tehnicianid_search").val( ui.item.desc );
				$('#gridComenzi_comision').DataTable().ajax.reload();
			},
			change: function(event,ui)	{
	        if (ui.item==null)	{
	            $(this).val('');
	            $("#tehnicianid_search").val('');
	            
	            }
	        }					
		});	
		
		$('#tehnician_search').bind('keyup', function(e) {
			$("#tehnicianid_search").val('');	
	        if(e.keyCode == 13) {				
	        	$('#gridComenzi_comision').DataTable().ajax.reload();
	        }        
	    }); 	
	}	
	
	function SearchTehnicianS(){				
		$( "#tehnician_s" ).autocomplete({		
			source: function( request, response ) {			
				$.ajax({
					type: "POST",
					url: req + 'SearchTehnician',
					dataType: "json",
					data: {search_key: request.term},
					success: function(data) {
						if (data.date != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.nume,
									value: item.nume,
									desc: item.tehn_id,
									type: item.tehn_tip
								}
							}))
						};					
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {		
				$("#tehnician_s").val( ui.item.value );		
				$("#tehn_s_id").val( ui.item.desc );
				$("#tehn_s_tip").val( ui.item.type );
			},
			change: function(event,ui)	{
	        if (ui.item==null)	{
	            $(this).val('');
	            $("#tehn_s_id").val('');
	            $("#tehn_s_tip").val('');
	            $(this).focus();
	            }
	        }						
		});		
	}	
	
	
	$('#ComandaForm_add').click(function(){
		editComanda('add');
	})
	
	$('#ComandaForm_save').click(function(){
		editComanda('save');
	})
	
	$('#ComandaForm_delete').click(function(){
		if (!$(this).hasClass('cancel')) {
			editComanda('delete');
		}
		else{
			resetareForm('ComandaForm');			
			resetareForm('DetComandaForm_comision');
			$('#adresaid').find('option').remove();
			$('#livrare_adresaid').find('option').remove();
		}
	})
	
		
	function editComanda(mode){		
		if (mode == 'save') {			
			var Form = $("#ComandaForm");
			$.ajax({  
		        type: "POST",  
		        url: req + 'saveComanda',
		        context: Form,
		        data: Form.serialize() + '&close=0&tip=' + $('#tip option:selected').val(),
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$("#gridComenzi_comision").DataTable().ajax.reload();
		        		$("#comandaid").val(obj.comandaid);
		        		$("#angajat").val(obj.angajat);
		        		if (obj.alert != ''){
		        			alert(obj.alert);
		        		}
		        		return false;
		        	}
		        	else{
		        		if(obj.close == true){
			        		//alert(obj.msg);
			        		if(confirm('Aceasta comanda nu are miscari.\r\nDoriti inchiderea ei?')){
								$.ajax({
									type: "POST",
									url: req + 'saveComanda',
							        context: Form,
							        data: Form.serialize() + '&close=1',
							        success: function (responseText){
							        	var obj = jQuery.parseJSON(responseText);
							        	if(obj.err != true) {
							        		$("#gridComenzi_comision").DataTable().ajax.reload();
							        		$("#comandaid").val(obj.comandaid);
							        		$("#angajat").val(obj.angajat);
							        	}
							        }
								})
							}
		        		}
		        		else{
		        			return false;
		        		}
						
		        	}		        	
		        }
		    }); 
		}
		
		if (mode == 'delete') {
			if ($('#comandaid').val()){
				var msg = '';
				if($('#status').val() > 0) msg = "Operatiunea va sterge si miscarile acesteia."
				if(confirm('Doriti stergerea acestei inregistrari? \r\n' + msg)){
					$.ajax({
						type: "POST",
						url: req + 'DeleteComanda',
						dataType: "json",
						context: $('#ComandaForm'),
						data: "comandaid=" + $('#comandaid').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		resetareForm('ComandaForm');
				    			$('#adresaid').find('option').remove();
				    			$('#livrare_adresaid').find('option').remove();
				        		$('#gridComenzi_comision').DataTable().ajax.reload();
				        		$('#gridDetComenzi_comision').DataTable().ajax.reload();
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
			resetareForm('ComandaForm');
			$("#data").datepicker('setDate', (new Date()) );			
			resetareForm('DetComandaForm_comision');
			//_log($("#angajatid").data("user"));
			$("#angajatid").val( $("#angajatid").data("user") );
			$('#status').prop("disabled", true );
			$('#adresaid').find('option').remove();
			$('#livrare_adresaid').find('option').remove();
			$('#gridComenzi_comision').find('.trSelected').removeClass('trSelected');
			$('#gridDetComenzi_comision').DataTable().ajax.reload();
		}
	}
	
	
	function loadgridDetComenzi_comision(){
		var dataTable = $('#gridDetComenzi_comision').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadgridDetComenzi_comision',
	            type: "POST",
		        data: function(d) {
		            d.comandaid = $("#comandaid").val()
		        },
		        dataSrc: function (json){
		        	//_log(json.totalRON);
		            var total = json.totalRON;
		            $('#total').val(json.total);
		            /*
		            $('.totalRon').text(json.totalRON);
		            $('.totalEuro').text(json.totalEuro);
		            $('.totalFact').text(json.total);
		            */
		        	return json.data;
		        },		        
	        },
	        "scrollY": 300,
	        "scrollX": true,
	        "dom": 'ZB<"#toolbar">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": true,
	        "columns": [
	        	/*
	        	{title:"ceva","data":"comanda_det_id", 'checkboxes': {
		               'selectRow': false
		            }
		        },
		        */
		        //{title: 'VD <input type="checkbox" style="width:30px">', data: "validat", sortable: false, className:"dt-center dt-body-center"},
		        //{title: 'PV <input type="checkbox" style="width:30px">', data: "pv", sortable: false, className:"dt-center"},
	            {title: "id", data: "comanda_det_id", visible:false},
	            {title: "articolid", data: "articolid"},   
	            {title: "Denumire", data: "denumire"},  
	            {title: "Cant", data: "cant", className:"dt-body-right"},
	            {title: "Pret", data: "pret", className:"dt-body-right"},
	            {title: "Valoare", data: "valoare", className:"dt-body-right"},
	            {title: "Comision", data: "comision", className:"dt-body-right"},
	            {title: "Data", data: "data_comision", className:"dt-body-right"}
	        ],	        
	        "aoColumnDefs": [
			],
	        "order": [
	            [1, "asc"]
	        ],
	        /*
	        "select": {
	            "style": "multi"
	         },
	         */
	        "buttons": [
				/*	                    
				{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
					action: function ( e, dt, node, config ) {
				        editDetComanda('add');
				    }
				},				
				{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
					action: function ( e, dt, node, config ) {
						editDetComanda('edit');
				    }				
				},
				{ extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
		    	  filename: 'Detalii comanda OnService',
		    	  title: '*',
		    	  action: newExportAction
		        }
				*/
	        ]
	    });		
		
		var table = $('#gridDetComenzi_comision').DataTable();
		$('#gridDetComenzi_comision tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();	
	        resetareForm('DetComandaForm_comision');      
	        $("#comanda_det_id").val( data['comanda_det_id'] );
	        $("#articolid").val( data['articolid'] );
	        $("#denumire").val( data['denumire'] );
	        $("#cant").val( data['cant'] );
	        $("#pret").val( data['pret'] );
	        $("#valoare").val( data['valoare'] );
	        $("#comision").val( data['comision'] );
	        editDetComanda('edit');
	    });		
	}
	
	$('#modal_DetComanda').on('shown.bs.modal', function() {
		$("#comision").focus();
	});
	
	
	function editDetComanda(mode){		
		
		if (mode == 'add'){
			if ($('#comandaid').val() != '') {
				$('#modal_DetComanda').modal('show');				
				resetareForm('DetComandaForm_comision'); 				
				$("#cod_ext").text('');
	            $("#stoc").text('');
	            $('#gridDetComenzi_comision').find('.trSelected').removeClass('trSelected');
			}
			else {
				alert('Nu ati selectat nici o oferta pentru adaugare');
				return false;
			}
		}		
		if (mode == 'edit') {			
			if ($('#comandaid').val() != '' && $('#comanda_det_id').val() != '' ) {
				$('#modal_DetComanda').modal('show');			
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}		
		if (mode == 'delete') {
			if ($('#comanda_det_id').val()){
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'deleteDetComenzi',
						dataType: "json",
						context: $('#DetComandaForm_comision'),
						data: "comanda_det_id=" + $('#comanda_det_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$('#gridDetComenzi_comision').DataTable().ajax.reload();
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

	}
	
	$('#DetComandaForm_comision_save').click(function(){
		var addArticol = false;
				
		var Form = $("#DetComandaForm_comision");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveDetComenzi_comision',
	        //context: this,
	        context: $('#DetComandaForm_comision'),
	        data: Form.serialize()+'&comandaid=' + $('#comandaid').val() + '&addArticol=' + addArticol + '&stoc=' + $('#stoc').html(),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#gridDetComenzi_comision").DataTable().ajax.reload();
	        		$("#comanda_det_id").val(obj.comanda_det_id);
	        		$('#modal_DetComanda').modal('hide');
	        	}
	        }
	    });
		
	})
	
	$('#exportArticoleComisioane').click(function(){

		$.ajax({
	  		type : "POST",
	  		url: req +'exportArticoleComisioane',
	  		data: {
	            finalizate: $("#finalizate").is(':checked'),
	            tipul_search: $("#tipul_search").val(),
	            angajat_search: $("#angajat_search").val(),
	            tehnicianid_search: $("#tehnicianid_search").val(),
	            date_from: $('#date_from').val(),
	            date_to: $('#date_to').val()
	        },
	  		success : function(data) {
	  			var obj = jQuery.parseJSON(data);
	  			if(obj.err){
	  				alert(obj.msg);
	  			}
	  			else{		  						  			
		  			var $a = $("<a>");
		  		    $a.attr("href",obj.file);
		  		    $("body").append($a);
		  		    $a.attr("download","export_comisioane.xlsx");
		  		    $a[0].click();
		  		    $a.remove();
	  			}
	  		}
	  	});

	});

	