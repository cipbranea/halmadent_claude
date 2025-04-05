$(document).ready(function(){
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#data, #valabil, #data_livrare, #data_factura").datepicker({dateFormat: 'dd.mm.yy'});
	$("#data").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );	
	
	$('#finalizate').change(function(){
		$('#gridComenzi').DataTable().ajax.reload();
	})	
	
	SearchClient();
	SearchTehnicianV();
	SearchTehnicianS();
	loadgridComenzi();
	loadgridDetComenzi();
	loadgridResultSerie();
	loadgridResultContract();
	
	var table = $('#gridComenzi').DataTable();
	$('#tipul_search, #angajat_search').change(function(){
		table.rows('.selected').deselect();
		$('#gridComenzi').DataTable().ajax.reload();
	})	
	
	$('#star').rateit({ max: 3, step: 1, backingfld: '#urgent', resetable:false });
	$(function () { $('div.rateit, span.rateit').rateit(); });
	
});


function calcDataTableHeight() {
	return $(window).height() * 30 / 100;
}

function loadgridComenzi(){
	var dataTable = $('#gridComenzi').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadGridComenzi',
            type: "POST",
	        data: function(d) {
	            d.finalizate = $("#finalizate").is(':checked'),
	            d.tipul_search = $("#tipul_search").val(),
	            d.angajat_search = $("#angajat_search").val()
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
            {"data": "urgent",bSearchable: false},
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
            	//return '<button class="btn btn-sm green" type="button">depozit</button>';
            	return '<a class="dt-button btn green btn-outlines btn-sm">depozit</a>';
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
			{ extend: 'excel', className: 'btn purple btn-outline btn-sm exportComenzi hidden', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
	    	  filename: 'Comenzi OnService',
	    	  title: '*',
	    	  action: newExportAction
	        },
        ],
        "drawCallback": function( settings ) {
        	$(function () { $('div.rateit, span.rateit').rateit(); });
        },

        "initComplete": function(settings, json) {
        	$('#gridComenzi_search').on( 'keyup', function(e) {
            	//dataTable.search($('#gridComenzi_search').val()).draw();
            	if(e.keyCode == 13) {
                    dataTable.search( this.value ).draw();
                }
            });
        	//$('#selector').appendTo( $('#toolbars') );
        },
    });
	/*
    $('#gridComenzi_search').on( 'keyup', function(e) {
    	//dataTable.search($('#gridComenzi_search').val()).draw();
    	if(e.keyCode == 13) {
            dataTable.search( this.value ).draw();
        }
    });
	*/
	var table = $('#gridComenzi').DataTable();
	$('#gridComenzi tbody').on('click', 'tr', function () {			
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
            table.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }			
        var data = table.row(this).data();
        resetareForm('ComandaForm');
        resetareForm('DetComandaForm');
        $("#comandaid").val( data['comandaid'] );
		detaliiComanda( $("#comandaid").val() );    
		$('#gridDetComenzi').DataTable().ajax.reload(); 
		LoadGallery();
    });
	
	$('#gridComenzi tbody').on( 'click', 'a.to-miscari', function () {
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
	        		$('#gridComenzi').DataTable().ajax.reload();
	        	}	
	        	else{
	        		alert(obj.msg);
	        	}
	        }
	    }); 

    });
	
	/*
	$('#gridComenzi tbody').on( 'click', 'button', function () {
		var data = table.row( $(this).closest('tr') ).data(); 
		//alert(data['comandaid']);
	})
	*/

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
	
	
	function SearchClient(){				
		$( "#numeclient" ).autocomplete({		
			source: function( request, response ) {			
				$.ajax({
					type: "POST",
					url: web_path + lang + '/info-clienti/ajax/searchClient',
					dataType: "json",
					data: {search_key: request.term},
					success: function(data) {
						if (data.date != null) {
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
				$('#adresaid, #livrare_adresaid').find('option').remove();
				
				$.ajax({
					type: "POST",
					url: web_path + lang + '/info-clienti/ajax/searchAdresa',
					dataType: "json",
					data: {clientid: $("#clientid").val()},
					success: function(data) {
						if (data != null) {
							$.each(data.date, function(i, value) {
								var sediu = (value.sediu == 1) ? 'sediu - ' : ''; 
					            $('#adresaid').append($('<option>').text(sediu + value.adresa).attr('value', value.adresaid));
					            $('#livrare_adresaid').append($('<option>').text(sediu + value.adresa).attr('value', value.adresaid));
					        });
						};					
					}
				});
			},

			change: function(event,ui)	{
	        if (ui.item==null)	{
	            $(this).val('');
	            $("#clientid").val('');
	            $('#adresaid, #livrare_adresaid').find('option').remove();
	            $(this).focus();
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
			resetareForm('DetComandaForm');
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
		        		$("#gridComenzi").DataTable().ajax.reload();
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
							        		$("#gridComenzi").DataTable().ajax.reload();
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
				        		$('#gridComenzi').DataTable().ajax.reload();
				        		$('#gridDetComenzi').DataTable().ajax.reload();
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
			resetareForm('DetComandaForm');
			//_log($("#angajatid").data("user"));
			$("#angajatid").val( $("#angajatid").data("user") );
			$('#status').prop("disabled", true );
			$('#adresaid').find('option').remove();
			$('#livrare_adresaid').find('option').remove();
			$('#gridComenzi').find('.trSelected').removeClass('trSelected');
			$('#gridDetComenzi').DataTable().ajax.reload();
		}
	}
	
	
	function loadgridDetComenzi(){
		var dataTable = $('#gridDetComenzi').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridDetComenzi',
	            type: "POST",
		        data: function(d) {
		            d.comandaid = $("#comandaid").val()
		        },
		        dataSrc: function (json){
		        	//_log(json.totalRON);
		            var total = json.totalRON;
		            $('.totalRon').text(json.totalRON);
		            $('.totalEuro').text(json.totalEuro);
		            $('.totalFact').text(json.total);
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
		        {title: 'PV <input type="checkbox" style="width:30px">', data: "pv", sortable: false, className:"dt-center"},
	            {title: "id", data: "comanda_det_id", visible:false},
	            {title: "articolid", data: "articolid"},  
	            {title: "Cod", data: "ext_articolid"},    
	            {title: "Denumire", data: "denumire"},  
	            {title: "Cant", data: "cant", className:"dt-body-right"},
	            //{title: "Com.", data: "comandat", className:"dt-body-right"},
	            {title: "Pret", data: "pret", className:"dt-body-right"},
	            {title: "Pret &euro;", data: "pretEuro", className:"dt-body-right"},//	            
	            {title: "Observatii", data: "observatii"},
	            {title: "Obs.client", data: "observatii_client"},
	            {title: "Serie", data: "serie", "width":"100px", "className": "col-wrap", visible:false},
	            {title: "Serie", data: "serie_pv", "width":"100px", "className": "col-wrap"},
	            {title: "Garantie", data: "garantie"},
	            {title: "Angajat", data: "angajat"},
	            {title: "Stoc", data: "stoc","bVisible": false}
	        ],	        
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [0,1,2,3,4,5,6,7,8] },
				//{ "bSearchable": false, "aTargets": [0,1,2,3,4,5,6,7,8] },				
				//{ "className": "dt-body-center", "targets": [3]},
				//{ "className": "dt-body-right", "targets": [1,3,4,5,8]},
				//{"bVisible": false, "aTargets": [0]}, 
				
				//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
				//{"width": "50px", "targets": [0]},
				//{ "bAutoWidth": false, "aTargets": [1]},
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
	                    
				{ className: 'btn green btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
					action: function ( e, dt, node, config ) {
				        editDetComanda('add');
				    }
				},
				{ className: 'btn blue btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
					action: function ( e, dt, node, config ) {
						editDetComanda('edit');
				    }				
				},
				{ className: 'btn red btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
					action: function ( e, dt, node, config ) {
						editDetComanda('delete');
				    }				
				},
				{ extend: 'excel', className: 'btn purple btn-outline btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
		    	  filename: 'Detalii comanda OnService',
		    	  title: '*',
		    	  action: newExportAction
		        }
				
	        ]
	    });		
		
		var table = $('#gridDetComenzi').DataTable();
		$('#gridDetComenzi tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();	
	        resetareForm('DetComandaForm');      
	        $("#comanda_det_id").val( data['comanda_det_id'] );
	        $("#articolid").val( data['articolid'] );
	        $("#denumire").val( data['denumire'] );
	        $("#cant").val( data['cant'] );
	        $("#pret").val( data['pret'] );
	        $("#pretEuro").val( data['pretEuro'] );
	        $("#garantie").val( data['garantie'] );
	        $("#observatii").val( br2nl(data['observatii']) );
	        $("#observatii_client").val( br2nl(data['observatii_client']) );
	        $("#serie").val( data['serie'] );
	        $("#serie_pv").val( data['serie_pv'] );
	        $("#cod_ext").val(data['cod_ext']);
	        $("#ext_articolid").val(data['ext_articolid']);
	        $("#stoc").text(data['stoc']);
	        
	        if (data['comanda'] == '1') $("#comanda" ).prop('checked', 'checked');
	        $.ajax({
				type: "POST",
				url: web_path + lang + '/solicitari/ajax/getStoc',
				dataType: "json",
				data: {
					articolid: $("#articolid").val(), 
					comp: 2
				},
				context: this,
				success: function(data) {
		        	if(data.err != true) {
		        		$("#stoc").text(data.stoc);
		        	}
				}
			});		
			        
	        //editDetComanda('edit');
	    });		
	}
	
		
	$( "#denumire" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: web_path + lang + '/articole/ajax/searchArticol', //url: req + 'searchMatMan',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val()},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.ext_articolid + ' - ' + item.value + ' - ' + item.stoc + ' buc. - ' + item.furnizor,//label: item.value,
								value: item.value,
								id: item.id,
								saga: item.ext_articolid,
								stoc: item.stoc,
								pret: item.pret,
								cod_ext: item.cod_ext,
								pretEuro: item.pretEuro,
								listaid: item.listaid,
								garantie: item.garantie
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#articolid").val( ui.item.id ).data("saga", ui.item.saga);
			$("#ext_articolid").val( ui.item.id ).val(ui.item.ext_articolid);
			$("#denumire").data("old", ui.item.value);
			$("#pret").val(ui.item.pret);
			$("#pretEuro").val(ui.item.pretEuro);
			$("#stoc").text(ui.item.stoc);
			$("#cod_ext").val(ui.item.cod_ext);
			$("#ext_articolid").val(ui.item.saga);
			$("#listaid").val(ui.item.listaid);
			$("#garantie").val(ui.item.garantie);
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#articolid").val('');
	            $("#ext_articolid").val('');
	            $("#cod_ext").val('');
	            $("#listaid").val('');
	            $("#stoc").text('');
	            $("#pret").val('');
	            $("#pretEuro").val('');
	            $("#garantie").val('');
	        }	        
	    },
	    open: function(event, ui){
	    	if ($('.ui-autocomplete > li').length == 1) {
	    		$(".ui-menu-item:eq(0)").trigger("click");
	    		return false;
	    	}
	    }
	});		
	
	$( "#denumire" ).bind( "keyup", function() {
		$("#articolid").val('');
        $("#ext_articolid").val('');
        $("#cod_ext").val('');
        $("#listaid").val('');
        $("#stoc").text('');
        $("#pret").val('');
        $("#pretEuro").val('');
	});	
	
	$('#modal_DetComanda').on('shown.bs.modal', function() {
		$("#denumire").focus();
	});
	
	
	function editDetComanda(mode){
		if($('#status').val() > 2){
			alert('Nu puteti modifica o comanda inchisa.');
			return false;
		}
		
		if (mode == 'add'){
			if ($('#comandaid').val() != '') {
				$('#modal_DetComanda').modal('show');				
				resetareForm('DetComandaForm'); 				
				$("#cod_ext").text('');
	            $("#stoc").text('');
	            $('#gridDetComenzi').find('.trSelected').removeClass('trSelected');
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
						context: $('#DetComandaForm'),
						data: "comanda_det_id=" + $('#comanda_det_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$('#gridDetComenzi').DataTable().ajax.reload();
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

		/*
		if (mode == 'add') {
			resetareInput('DetComandaForm');
			$('#gridDetComenzi').find('.trSelected').removeClass('trSelected');
		}
		*/
	}
	
	$('#DetComandaForm_save').click(function(){
		var addArticol = false;
		
		if (!$('#articolid').val() && $('#denumire').val() != ''){
			if(confirm('Acest articol nu exista.\n\Doriti adaugarea si comandarea lui ?')){
				var addArticol = true;
				$( "#comanda" ).prop( "checked", true );
			}
		}
		
		var Form = $("#DetComandaForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveDetComenzi',
	        //context: this,
	        context: $('#DetComandaForm'),
	        data: Form.serialize()+'&comandaid=' + $('#comandaid').val() + '&addArticol=' + addArticol + '&stoc=' + $('#stoc').html(),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#gridDetComenzi").DataTable().ajax.reload();
	        		$("#comanda_det_id").val(obj.comanda_det_id);
	        		$('#modal_DetComanda').modal('hide');
	        	}
	        }
	    });
		
	})
	
	
	$('#print_print').click(function(){
		if ( $('#data_livrare').val() != ''){
			alert($('#company').val());
			$.ajax({  
		        type: "POST",  
		        url: req + 'saveDataComanda',
		        data: 'data_livrare='+$('#data_livrare').val()+'&comandaid=' + $('#comandaid').val()+'&print_ids=' + $('#print_ids').val() +'&doc_type=' + $('#doc_type').val()+'&company=' + $('#company').val(),
		        context: this,
		        success: function (responseText){		        	
		        	if(responseText.err != true) {
		        		$('#valabil').val( $('#data_livrare').val() );
		        		printDoc( $('#doc_type').val() );
		        		$('#modal_data_livrare').modal('hide');
		        	}	
		        }
		    }); 
		} else {
			alert('Nu ati completat data.');
		}
	});
	
	
	$('#print_save').click(function(){
		if ( $('#data_livrare').val() != ''){
			alert($('#company').val());
			$.ajax({  
		        type: "POST",  
		        url: req + 'saveDataComanda',
		        data: 'data_livrare='+$('#data_livrare').val()+'&comandaid=' + $('#comandaid').val()+'&print_ids=' + $('#print_ids').val() +'&doc_type=' + $('#doc_type').val()+'&company=' + $('#company').val(),
		        context: this,
		        success: function (responseText){		        	
		        	if(responseText.err != true) {
		        		$('#print_print').attr('disabled', $('#data_livrare').val() == '');
		        	}	
		        }
		    }); 
		} else {
			alert('Nu ati completat data.');
		}
	});
	
	$('#PrintPV_punere_functiune').click(function(){
		if ( $('#comandaid').val() != ''){			
			var ids = [];
			var dataTableCD = $('#gridDetComenzi').DataTable();
			var rows = $( dataTableCD.$('tr').map(function () {
				if ($(this).find('.pv').is(":checked")) ids.push(dataTableCD.row(this).data()['comanda_det_id']);
			}));
			$('#print_ids').val(ids);
			
			$('#print_print').attr('disabled', $('#data_livrare').val() == '');
			$('#modal_data_livrare').modal('show');
			$('#doc_type').val('pv_punere_functiune');
			//PrintSetup({'type':'pv_punere_functiune', 'data':{comandaid : $('#comandaid').val()} }); 
			//return false;
			//printDoc('pv_punere_functiune');
		} else {
			alert('Nu ati selectat nici o comanda pentru tiparire.');
		}
	});
	
	$('#PrintPV_predare_primire').click(function(){
		if ( $('#comandaid').val() != ''){
			//PrintSetup({'type':'pv_predare_primire', 'data':{comandaid : $('#comandaid').val()} });
			//return false;
			//printDoc('pv_predare_primire');
			var ids = [];
			var dataTableCD = $('#gridDetComenzi').DataTable();
			var rows = $( dataTableCD.$('tr').map(function () {
				if ($(this).find('.pv').is(":checked")) ids.push(dataTableCD.row(this).data()['comanda_det_id']);
			}));
			$('#print_ids').val(ids);
			
			$('#print_print').attr('disabled', $('#data_livrare').val() == '');
			$('#modal_data_livrare').modal('show');
			$('#doc_type').val('pv_predare_primire');
		} else {
			alert('Nu ati selectat nici o comanda pentru tiparire.');
		}
	});
	
		
	$('#PrintPV_instructaj').click(function(){
		if ( $('#comandaid').val() != ''){
			var ids = [];
			var dataTableCD = $('#gridDetComenzi').DataTable();
			var rows = $( dataTableCD.$('tr').map(function () {
				if ($(this).find('.pv').is(":checked")) ids.push(dataTableCD.row(this).data()['comanda_det_id']);
			}));
			$('#print_ids').val(ids);
			
			$('#print_print').attr('disabled', $('#data_livrare').val() == '');
			$('#modal_data_livrare').modal('show');
			$('#doc_type').val('pv_instructaj');
		} else {
			alert('Nu ati selectat nici o comanda pentru tiparire.');
		}
	});
	
	$('#PrintPV_predare_primire_intern').click(function(){
		if ( $('#comandaid').val() != ''){
			//PrintSetup({'type':'pv_predare_primire_intern', 'data':{comandaid : $('#comandaid').val()} });
			//return false;
			//printDoc('pv_predare_primire_intern');
			$('#print_print').attr('disabled', $('#data_livrare').val() == '');
			$('#modal_data_livrare').modal('show');
			$('#doc_type').val('pv_predare_primire_intern');
		} else {
			alert('Nu ati selectat nici o comanda pentru tiparire.');
		}
	});
	
	$('.proforma').click(function(){
		if ( $('#comandaid').val() != ''){
			PrintSetup({'type':'factura', 'data':{comandaid : $('#comandaid').val(), firma : $(this).attr('id')} });
			return false;
		} else {
			alert('Nu ati selectat nici comanda pentru generare proforma.');
		}
	});
	
	function printDoc(tip){
		PrintSetup({'type':tip, 'data':{comandaid : $('#comandaid').val(), company : $('#company').val()} });
		return false;
	}
	
	$('#exportFactura').click(function(){
		if ( $('#comandaid').val() != ''){
			$.ajax({  
		        type: "POST",  
		        url: req + 'exportFactura',
		        data: 'comandaid='+$('#comandaid').val(),
		        context: this,
		        success: function (responseText){	
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		alert('Factura a fost exportata.');
		        		$('#gridComenzi').DataTable().ajax.reload();
		        	}
		        	else{
		        		alert(obj.msg);
		        	}
		        	//window.location = req + 'exportFactura';		        	
		        }
		    }); 
		} else {
			alert('Nu ati selectat nici o comanda pentru export.');
		}
	});
	
	$('#Printcontract_service').click(function(){
		if ( $('#comandaid').val() != ''){
			var ids = [];
			var dataTableCD = $('#gridDetComenzi').DataTable();
			var rows = $( dataTableCD.$('tr').map(function () {
				if ($(this).find('.pv').is(":checked")) ids.push(dataTableCD.row(this).data()['comanda_det_id']);
			}));
			$('#print_ids').val(ids);
			
			$('#print_print').attr('disabled', $('#data_livrare').val() == '');			
			$('#modal_data_livrare').modal('show');
			$('#gridResultContract').DataTable().ajax.reload();
			$('#doc_type').val('contract_service');
		} else {
			alert('Nu ati selectat nici o comanda pentru tiparire.');
		}
	});
	
	$('#exportComenzi').click(function(){
		$('.exportComenzi').trigger('click');
	});
	
	$('#exportArticoleComenzi').click(function(){

		$.ajax({
	  		type : "POST",
	  		url: req +'exportArticoleComenzi',
	  		data: {
	  				search: $("#gridComenzi_search").val(),
        			finalizate: $("#finalizate").is(':checked'),
        			tipul_search: $("#tipul_search").val()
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
		  		    $a.attr("download","export_articole_comenzi.xlsx");
		  		    $a[0].click();
		  		    $a.remove();
	  			}
	  		}
	  	});

	});
	
	function loadgridResultContract(){
		var dataTable = $('#gridResultContract').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridResultContract',
	            type: "POST",
		        data: function(d) {
		            d.clientid = $("#clientid").val();
		            d.livrare_adresaid = $("#livrare_adresaid").val();
		        }
	        },
	        "scrollY": "200px",//calcDataTableHeight(),
	        "scrollX": true,
	        "dom": 'ZB<"#toolbar">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": false,
	        "searching": false,
	        "columns": [
	            {title:"Contractid", data: "contractid","width":"100px","bSearchable": false},
	            {title:"Nr. contract", data: "contractid","width":"100px","bSearchable": false},
	            {title:"Data", data: "data","width":"100px","bSearchable": false},  
	            {title:"Tip", data: "tipcontract","bSearchable": false,"className": "dt-body-center"},	            
	            {title:"Client", data: "client", width:"100px","bSearchable": false},
	            {title:"Localitate", data: "localitate","bSearchable": false}, 
	            {title:"Adresa", data: "adresa","bSearchable": false}   
	        ],
	        "aoColumnDefs": [],
			"columnDefs": [],
	        "order": [
	            [0, "desc"]
	        ],
	        "buttons": []
	    });
		
		var table = $('#gridResultContract').DataTable();
		$('#gridResultContract tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();
	        /*
	        resetareForm('ComandaForm');
	        $("#comandaid").val( data['comandaid'] );
			detaliiComanda( $("#comandaid").val() );    	   		
			$('#gridDetComenzi').DataTable().ajax.reload(); 
			*/
	    });		

	}
	

	$('#openImagini').on('click', (function(event){
		if ( $('#comandaid').val() != ''){
			$('#modal_imagini').modal('show');
			
			LoadGallery();
			
		} else {
			alert('Nu ati selectat nici o comanda.');
		}
	}));
	
	
	$('#search_serie').on('click', (function(event){	
		$('#src_serie').val('');
		$('#gridResultSerie').DataTable().ajax.reload();
		$('#modal_cauta_serie').modal('show');

	}));

    $('#src_serie').bind('keyup', function(e) {
        if(e.keyCode == 13) {
        	$('#gridResultSerie').DataTable().ajax.reload(); 
        }
    });     
	
    
    
    
	function loadgridResultSerie(){
		var dataTable = $('#gridResultSerie').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridResultSerie',
	            type: "POST",
		        data: function(d) {
		            d.src_serie = $("#src_serie").val();
		            d.src_tip = $("#tipul_search").val();
		        }
	        },
	        "scrollY": "400px",//calcDataTableHeight(),
	        "scrollX": true,
	        "dom": 'ZB<"#toolbar">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": true,
	        "searching": false,	 
	        "columns": [
	            {title:"Comanda", data: "comandaid","bSearchable": false},
	            {title:"Data", data: "data","bSearchable": false},  
	            {title:"Tip", data: "tipul","bSearchable": false,"className": "dt-body-center"},
	            {title:"Status", data: "status","bSearchable": false,"className": "dt-body-center"},
	            {title:"Client", data: "client", width:"100px","bSearchable": false},
	            {title:"Judet", data: "judet","bSearchable": true},
	            {title:"Localitate", data: "localitate","bSearchable": true},           
	            {title:"Denumire", data: "denumire"},
	            {title:"Cant", data: "cant"},
	            {title:"Serie", data: "serie"},
	            {title:"Serie_pv", data: "serie_pv"},
	            {title:"Observatii", data: "obs"},
	            {title:"Articolid", data: "articolid"},
	            {title:"Saga", data: "ext_articolid"}
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				//{ "bSearchable": false, "aTargets": [0,1,2,3,4,5] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2,3]},
				//{ "className": "dt-body-right", "targets": [7,8,9]},
				//{"width": "50px", "targets": [0]},
				{"bVisible": false, "aTargets": []}, 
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
	        	{ extend: 'excel', className: 'btn purple btn-outline btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
	          	  filename: 'Comenzi OnService',
	          	  title: '*',
	          	  action: newExportAction
	            }
	        ]
	    });
		
		var table = $('#gridResultSerie').DataTable();
		$('#gridResultSerie tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();
	        resetareForm('ComandaForm');
	        $("#comandaid").val( data['comandaid'] );
			detaliiComanda( $("#comandaid").val() );    	   		
			$('#gridDetComenzi').DataTable().ajax.reload(); 
	    });		

	}
	
	$('#sincronizareFacturi').on('click', (function(event){	
	
		$('#gridComenzi_processing').css({display:'block'});
		$.ajax({  
	        type: "POST",  
	        url: req + 'importIesiriSaga',
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridComenzi').DataTable().ajax.reload();
	        		$('#gridComenzi_processing').css({display:'none'});
	        		//alert('Import finalizat \r Au fost importate '+obj.import_count+' articole.');
	        		alert(obj.import_count);
	        	}
	        }
	    })

	}));
	
	
	$('#validare').on('click', (function(event){			
		if ( $('#comandaid').val() != ''){
			$('#gridComenzi_processing').css({display:'block'});
			var ids = [];
			/*			
			// ok pentru prima coloana 
			var dataTableCD = $('#gridDetComenzi').DataTable();
			var rows = $( dataTableCD.$('input:checked').map(function () {
				var rw = $(this).closest('tr');
				ids.push(dataTableCD.row(rw).data()['comanda_det_id']);
			}));
			*/
			
			var dataTableCD = $('#gridDetComenzi').DataTable();
			var rows = $( dataTableCD.$('tr').map(function () {
				if ($(this).find('.validat').prop('checked')) ids.push(dataTableCD.row(this).data()['comanda_det_id']);
				//if ($(this).find('.pv').prop('checked')) ids_pv.push(dataTableCD.row(this).data()['comanda_det_id']);
			}));
			//_log('v' + ids);

			$.ajax({  
		        type: "POST",  
		        url: req + 'validareComanda',
		        data: 'comandaid='+$('#comandaid').val()+'&com_ids='+ids,
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$('#gridComenzi').DataTable().ajax.reload();
		        		$('#gridDetComenzi').DataTable().ajax.reload();
		        		$('#gridComenzi_processing').css({display:'none'});
		        		alert(obj.mesaj);
		        	}
		        }
		    })

			
		} else {
			alert('Nu ati selectat nici o comanda.');
		}
	}));
	
	
	
	$('#validare1').on('click', (function(event){			
		if ( $('#comandaid').val() != ''){
			$('#gridComenzi_processing').css({display:'block'});
			var ids = [];
			
			var dataTableCD = $('#gridDetComenzi').DataTable();			
			var selectedIds = dataTableCD.columns().checkboxes.selected()[0];
			//_log(dataTableCD.columns().names().indexOf( 'cant' ));
			selectedIds.forEach(function(selectedId) {
				ids.push(selectedId);
			});
			//_log(ids);
			
			//var rows = $( dataTableCD.$('input[type="checkbox"]').map(function () {
			var rows = $( dataTableCD.$('input:checked').map(function () {
				  //return $(this).closest('tr');
				
				var row1 = $(this).closest('tr');
				det_data = dataTableCD.row(this).data();
				//var row_data = dataTableCD.row(row1).data();
				_log(dataTableCD.row(row1).data()['cant']);
			}));
			
			$.ajax({  
		        type: "POST",  
		        url: req + 'validareComanda',
		        data: 'comandaid='+$('#comandaid').val()+'&com_ids='+ids,
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$('#gridComenzi').DataTable().ajax.reload();
		        		$('#gridDetComenzi').DataTable().ajax.reload();
		        		$('#gridComenzi_processing').css({display:'none'});
		        		alert(obj.mesaj);
		        	}
		        }
		    })
			
		} else {
			alert('Nu ati selectat nici o comanda.');
		}
	}));
	