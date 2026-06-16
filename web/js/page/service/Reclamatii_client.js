$(document).ready(function(){
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#data_intrare, #data_factura").datepicker({dateFormat: 'dd.mm.yy'});
	$("#data_intrare").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );	
	
	$('#finalizate').change(function(){
		$('#gridComenzi').DataTable().ajax.reload();
	})	
	
	SearchClient();
	loadgridComenziService();
	loadgridDetComenziProd();
	loadgridFindProduct();
	
	var table = $('#gridComenzi').DataTable();
	$('#tipul_search').change(function(){
		table.rows('.selected').deselect();
		$('#gridComenzi').DataTable().ajax.reload();
	})	
	
});


function calcDataTableHeight() {
	return $(window).height() * 30 / 100;
}

function loadgridComenziService(){
	var dataTable = $('#gridComenzi').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadGridComenziService',
            type: "POST",
	        data: function(d) {
	            d.finalizate = $("#finalizate").is(':checked'),
	            d.tipul_search = $("#tipul_search").val()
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
            {title:"Nr.",data: "serviceid"},
            {title:"Data",data: "data_intrare"},
            {title:"Claimid",data: "claimid",className:"dt-body-center"},
            {title:"Comanda",data: "comandaid",className:"dt-body-center"},
            {title:"Serie",data: "serie"},
            {title:"Denumire",data: "denumire"},
            {title:"Client",data: "nume"},
            //{title:"Garantie",data: "garantie"}, 
            {title:"Articolid",data: "articolid",className:"dt-body-right", "bVisible": false},
            //{title:"Saga",data: "ext_articolid",className:"dt-body-right"}
        ],
        "aoColumnDefs": [
			{ "bSortable": false, "aTargets": [] },
			//{ "bSearchable": false, "aTargets": [0,3,4,5,6] },
			//{ "bAutoWidth": false, "aTargets": [1]},
			//{ "className": "dt-body-center", "targets": [3,4]},
			//{ "className": "dt-body-right", "targets": [7,8,9]},
			//{"width": "50px", "targets": [0]},
			//{"bVisible": false, "aTargets": [7,10,11]}, 
		],
        "order": [
            [0, "desc"]
        ],
        "buttons": [			
        ],
        "drawCallback": function( settings ) {
        	$(function () { $('div.rateit, span.rateit').rateit(); });
        },

        "initComplete": function(settings, json) {
        	/*
            $('#gridComenzi_filter input').unbind();
            $('#gridComenzi_filter input').bind('keyup', function(e) {
                if(e.keyCode == 13) {
                    dataTable.search( this.value ).draw();
                }
            });
            */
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
        $("#serviceid").val( data['serviceid'] );
		detaliiService( $("#serviceid").val() );    
		$("#com_claimid").val( data['claimid'] );
		$('#gridDetComenzi').DataTable().ajax.reload(); 
		LoadGallery();
    });
	
	$('#gridComenzi tbody').on( 'click', 'a.to-comenzi', function () {
        var data = table.row( $(this).closest('tr') ).data(); 
        $("#serviceid").val( data['serviceid'] );
    });


}

	$('#generare_claim').on('click', function(){
		var data = $('#gridDetComenzi').DataTable().rows().data();
		if ($('#serviceid').val()){
			if (data.length > 0) {
			
				openClaim();
		        				
		        $.ajax({  
			        type: "POST",  
			        url: req + '/getDetReclamatii',
			        context: this,
			        data: 'serviceid=' + $('#serviceid').val(),
			        success: function (responseText){	        	
			        	var obj = jQuery.parseJSON(responseText);
			        	if (obj.data != null) {
			        		//_log(obj.data[0].cod_ext);
			        		if(obj.data[0].cod_ext) $('#cod_ext_replace1').val(obj.data[0].cod_ext);
			        		if(obj.data[1].cod_ext) $('#cod_ext_replace2').val(obj.data[1].cod_ext);
			        		if(obj.data[2].cod_ext) $('#cod_ext_replace3').val(obj.data[2].cod_ext);
						};   		
			        }
			    });
			    
			}
			else{
				alert('Nu puteti genera claim fara repere solicitate.');
				return false;
			}		      
		}
		else {
			alert('Nu ati selectat nici o inregistrare.');
			return false;
		}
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
		            	if ( value ){value = '' + value.replace(/\\n|\\r\\n/g, '\n')};
		            	$('#' + field).val( value );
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
					context: this,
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
	
	
	$('#ComandaForm_add').click(function(){
		editComanda('add');
	})
	
	$('#ComandaForm_save').click(function(){
		if(!$('#com_claimid').val()){
			editComanda('save');
		}
		else{
			alert('Nu puteti modifica aceasta comanda.');
		}		
	})
	
	$('#ComandaForm_delete').click(function(){
		if (!$(this).hasClass('cancel')) {
			if(!$('#com_claimid').val()){
				editComanda('delete');
			}
			else{
				alert('Nu puteti modifica aceasta comanda.');
			}
		}
	})
	
		
	function editComanda(mode){		
		if (mode == 'save') {			
			var Form = $("#ComandaForm");
			$.ajax({  
		        type: "POST",  
		        url: req + 'saveFisaService',
		        context: this,
		        data: Form.serialize()+ '&status=2',
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$("#gridComenzi").DataTable().ajax.reload();
		        		$("#serviceid").val(obj.serviceid);
		        	}
		        }
		    }); 
		}
		
		if (mode == 'delete') {
			if ($('#serviceid').val()){
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'DeleteService',
						dataType: "json",
						context: $('#ComandaForm'),
						data: "serviceid=" + $('#serviceid').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		resetareForm('ComandaForm');
				        		$('#adresaid, #livrare_adresaid').find('option').remove();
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
			$("#data_intrare").datepicker('setDate', (new Date()) );
			$("#angajatid").val( $("#angajatid").data("user") );
			resetareForm('DetComandaForm');
			$('#status').prop("disabled", true );
			$('#adresaid').find('option').remove();
			$('#gridComenzi').find('.trSelected').removeClass('trSelected');
			$('#gridDetComenzi').DataTable().ajax.reload();
		}
	}
	
	
	function loadgridDetComenziProd(){
		var dataTable = $('#gridDetComenzi').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridDetService',
	            type: "POST",
		        data: function(d) {
		            d.serviceid = $("#serviceid").val()
		        },
		        dataSrc: function (json){
		        	//_log(json.totalRON);
		            var total = json.totalRON;
		            $('.totalRon').text(total);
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
	            {title: "id", data: "det_serviceid", visible:true},
	            {title: "Articol", data: "det_articolid"},    
	            {title: "Denumire", data: "det_denumire"},            
	            {title: "Cant", data: "det_cant", className:"dt-body-right"},
	            {title: "Pret", data: "det_pret", className:"dt-body-right"},
	            {title: "Pret&euro;", data: "det_pretEuro", className:"dt-body-right"},//	            
	            {title: "Serie", data: "det_serie", "width":"100px", "className": "col-wrap"},
	            {title: "Garantie", data: "det_garantie"},
	            {title: "Cod furnizor", data: "cod_ext", visible:true}   

	        ],	        
	        "aoColumnDefs": [
			],
	        "order": [
	            [2, "asc"]
	        ],
	        "buttons": [
	                    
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
				{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
					action: function ( e, dt, node, config ) {
						editDetComanda('delete');
				    }				
				},
				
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
	        $("#det_serviceid").val( data['det_serviceid'] );
	        $("#det_articolid").val( data['det_articolid'] );
	        $("#det_denumire").val( htmlDecode(data['det_denumire']) );
	        $("#det_cant").val( data['det_cant'] );
	        $("#det_pret").val( data['det_pret'] );
	        $("#det_pretEuro").val( data['det_pretEuro'] );
	        $("#det_garantie").val( data['det_garantie'] );
	        //$("#det_observatii").val( br2nl(data['observatii']) );
	        //$("#det_observatii_client").val( br2nl(data['observatii_client']) );
	        $("#det_serie").val( data['det_serie'] );
	        $("#det_cod_ext").val(data['cod_ext']);
	        $("#det_ext_articolid").val(data['det_ext_articolid']);

	        if (data['comanda'] == '1') $("#comanda" ).prop('checked', 'checked');
	        $.ajax({
				type: "POST",
				url: web_path + lang + '/solicitari/ajax/getStoc',
				dataType: "json",
				data: {
					articolid: $("#det_articolid").val(), 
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
	
		
	$( "#det_denumire" ).autocomplete({	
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
								listaid: item.listaid
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#det_articolid").val( ui.item.id ).data("saga", ui.item.saga);
			$("#ext_articolid").val( ui.item.id ).val(ui.item.ext_articolid);
			$("#det_denumire").data("old", ui.item.value);
			$("#det_pret").val(ui.item.pret);
			$("#det_pretEuro").val(ui.item.pretEuro);
			$("#stoc").text(ui.item.stoc);
			$("#det_cod_ext").val(ui.item.cod_ext);
			$("#ext_articolid").val(ui.item.saga);
			$("#listaid").val(ui.item.listaid);
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#det_articolid").val('');
	            $("#det_ext_articolid").val('');
	            $("#cod_ext").val('');
	            $("#listaid").val('');
	            $("#stoc").text('');
	        }	        
	    }		 
	});		
	/*
	$( "#det_denumire" ).bind( "keyup", function() {
		$("#det_articolid").val('');
	});	
	*/
	$( "#denumire" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: web_path + lang + '/articole/ajax/searchArticol',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val(), all:true},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.ext_articolid + ' - ' + item.value + ' - ' + item.furnizor,//label: item.value,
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
			$("#articolid").val( ui.item.id );
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#articolid").val('');
	        }	        
	    }		 
	});		
	
	$( "#denumire" ).bind( "keyup", function() {
		$("#articolid").val('');
	});	
	
	
	function editDetComanda(mode){
		
		if(!$('#com_claimid').val()){
			if (mode == 'add'){
				if ($('#serviceid').val() != '') {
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
				if ($('#serviceid').val() != '' && $('#det_serviceid').val() != '' ) {
					$('#modal_DetComanda').modal('show');			
				}
				else {
					alert('Nu ati selectat nici o inregistrare pentru modificare');
					return false;
				}
			}		
			if (mode == 'delete') {
				if ($('#det_serviceid').val()){
					if(confirm('Doriti stergerea acestei inregistrari?')){
						$.ajax({
							type: "POST",
							url: req + 'deleteDetService',
							dataType: "json",
							context: $('#DetComandaForm'),
							data: "det_serviceid=" + $('#det_serviceid').val(),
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
		}
		else {
			alert('Nu puteti modifica aceasta comanda.');
			return false;
		}		
	}
	
	$('#DetComandaForm_save').click(function(){
		
		var addArticol = false;
		
		if ($('#det_articolid').val() == '' && $('#det_denumire').val() != ''){
			if(confirm('Acest articol nu exista.\n\Doriti adaugarea si comandarea lui ?')){
				var addArticol = true;
				$( "#det_comanda" ).prop( "checked", true );
			}
		}
		
		var Form = $("#DetComandaForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveDetService',
	        data: Form.serialize() + '&serviceid='+$('#serviceid').val()+'&addArticol=' + addArticol + '&det_data=' + $('#data_intrare').val() + '&stoc=' + $('#stoc').html(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridDetComenzi').DataTable().ajax.reload();
	        		$("#det_serviceid").val(obj.det_serviceid);
	        		$('#modal_DetComanda').modal('hide');
	        		if($('#garantial').val() == 1 ){
						//deschid fisa de preluare garantii
						openClaim();
					}
	        	}
	        }
	    }); 
		
	})
	
	

	$('#openImagini').on('click', (function(event){
		if ( $('#serviceid').val() != ''){
			$('#modal_imagini').modal('show');
			
			LoadGallery();
			
		} else {
			alert('Nu ati selectat nici o comanda.');
		}
	}));
  
	
    $('#findProduct').on('click', (function(event){	
    	if ( $('#clientid').val() != ''){	
    		$('#modal_findProduct').modal('show');
    		$('#gridFindProduct').DataTable().search('').draw();
			//$('#gridFindProduct').DataTable().ajax.reload();						
		} else {
			alert('Nu ati selectat nici o inregistrare.');
		}
	}));
    
    
	function loadgridFindProduct(){
		var dataTable = $('#gridFindProduct').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridFindProduct',
	            type: "POST",
		        data: function(d) {
		            d.clientid = $("#clientid").val();
		        }
	        },
	        "scrollY": "500px",//calcDataTableHeight(),
	        "scrollX": true,
	        //"dom": 'ZBf<"#toolbar">rtiS',
	        "dom": 'BfrtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": true,
	        "colReorder": true,
	        "searching": true,
	        "columns": [
	            {title:"Comanda", data: "comanda"},
	            {title:"Data", data: "data"}, 
	            {title:"Factura", data: "factura"},
	            {title:"Data fact.", data: "data_factura"},
	            {title:"Denumire", data: "denumire"},
	            {title:"Cant", data: "cant", className:"dt-body-right"},
	            {title:"Serie", data: "serie"},
	            {title:"Garantie", data: "garantie", className:"dt-body-right"},
	            {title:"Articolid", data: "articolid", className:"dt-body-right"},
	            {title:"Saga", data: "ext_articolid", className:"dt-body-right"}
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

			],
	        "order": [
	            [0, "desc"]
	        ],
	        "buttons": [		
	           
	        ]
	    });
		
		var table = $('#gridFindProduct').DataTable();
		$('#gridFindProduct tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();
	        $('#articolid').val( data['articolid'] ); 
	        $('#denumire').val( data['denumire'] ); 
	        $('#serie').val( data['serie'] ); 
	        $('#factura').val( data['factura'] ); 
	        $('#data_factura').val( data['data_factura'] ); 
	        $('#garantie').val( data['garantie'] );
	    });		

	}	