$(document).ready(function(){
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#data, #valabil").datepicker({dateFormat: 'dd.mm.yy'});//.datepicker('setDate', (new Date()) );
	$("#data").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );//.datepicker('disable');	
	
	$('#finalizate').change(function(){
		$('#gridComenzi').DataTable().ajax.reload();
	})	
	
	SearchClient();
	loadgridComenzi();
	loadgridDetComenzi();
	loadgridResultSerie();
	
	var table = $('#gridComenzi').DataTable();
	$('#tipul_search').change(function(){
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
            {"data": "comandaid"},
            {"data": "data"},  
            {"data": "tipul"},
            {"data": "urgent"},
            {"data": "status"},
            {"data": "client", "width":"100px"},
            {"data": "localitate"},
            {"data": "adresa"},            
            {"data": "solicitare"},
            {"data": "valoare"},            
            {"data": "clientid"},
            {"data": "adresaid"},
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
            /*
            { extend: 'print', 
          	  customize: function ( win ) {
                  $(win.document.body).find('table').addClass('compact')
                  $(win.document.body).addClass('print');
              },
              className: 'btn btn-outline-dark', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
		    },
            { extend: 'pdf', className: 'btn btn-outline-success', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf'},
            { extend: 'excel', className: 'btn btn-outline-secondary-secondary', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'},
            //{ extend: 'colvis', className: 'btn btn-outline-dark', text: 'Columns'},
            { text: 'Reload', className: 'btn default',
                action: function ( e, dt, node, config ) {
                    dt.ajax.reload();
                }
            }
            */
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
		            	if ( value ){value = '' + value.replace(/\\n|\\r\\n/g, '\n')};
		            	if (field == 'urgent') $('#star').rateit('value', value);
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
		editComanda('save');
	})
	
	$('#ComandaForm_delete').click(function(){
		editComanda('delete');
	})
	
		
	function editComanda(mode){		
		if (mode == 'save') {			
			var Form = $("#ComandaForm");
			$.ajax({  
		        type: "POST",  
		        url: req + 'saveComanda',
		        context: this,
		        data: Form.serialize(),
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$("#gridComenzi").DataTable().ajax.reload();
		        		$("#comandaid").val(obj.comandaid);
		        	}
		        }
		    }); 
		}
		
		if (mode == 'delete') {
			if ($('#comandaid').val()){
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'DeleteComanda',
						dataType: "json",
						context: $('#ComandaForm'),
						data: "comandaid=" + $('#comandaid').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		resetareForm('ComandaForm');
				        		$('#gridComenzi').DataTable().ajax.reload();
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
			$("#angajatid").val( $("#angajatid").data("user") );
			resetareForm('DetComandaForm');
			$('#status').prop("disabled", true );
			$('#adresaid').find('option').remove();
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
		            $('.totalRon').text(total);
		        	return json.data;
		        },		        
	        },
	        "scrollY": 300,
	        "scrollX": true,
	        "dom": 'ZB<"#toolbar">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": true,
	        "colReorder": true,
	        //"fixedColumns": false,
	        /*
	        "columns1": [
	            {"data": "comanda_det_id"},
	            {"data": "ext_articolid"},    
	            {"data": "denumire"},            
	            {"data": "cant"},
	            {"data": "pret"},
	            {"data": "pretEuro"},//	            
	            {"data": "observatii"},
	            {"data": "observatii_client"},
	            {"data": "serie", "width":"100px", "className": "col-wrap"},
	            {"data": "garantie"},	            
	            //{"title": "articolid", "data": "articolid"},
	            //{"title": "comanda", "data": "comanda"},	            
	            //{"title": "ID", "data": "denumire"},
	            
	        ],
	        */
	        "columns": [
	            {"title": "id", "data": "comanda_det_id"},
	            {"title": "Cod", "data": "ext_articolid"},    
	            {"title": "Denumire", "data": "denumire"},            
	            {"title": "Cant", "data": "cant"},
	            {"title": "Pret", "data": "pret"},
	            {"title": "Pret&euro;", "data": "pretEuro"},//	            
	            {"title": "Observatii", "data": "observatii"},
	            {"title": "Obs.client", "data": "observatii_client"},
	            {"title": "Serie", "data": "serie", "width":"100px", "className": "col-wrap"},
	            {"title": "Garantie", "data": "garantie"},	            
	            //{"title": "articolid", "data": "articolid"},
	            //{"title": "comanda", "data": "comanda"},	            
	            //{"title": "ID", "data": "denumire"},	            
	        ],
	        
	        "aoColumnDefs": [
				{ "bSortable": false, "aTargets": [0,1,2,3,4,5,6,7,8] },
				{ "bSearchable": false, "aTargets": [0,1,2,3,4,5,6,7,8] },				
				//{ "className": "dt-body-center", "targets": [3]},
				{ "className": "dt-body-right", "targets": [1,3,4,5,8]},
				{"bVisible": false, "aTargets": [0]}, 
				
				//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
				//{"width": "50px", "targets": [0]},
				//{ "bAutoWidth": false, "aTargets": [1]},
			],
			"columnDefs": [
	           //{"width": "10%", "targets": [0,1,2] },
	           //{"visible": false, "searchable": false, "targets": []},
	           //{ responsivePriority: 1, targets: 0 },
	           //{ responsivePriority: 2, targets: 1 }
	        ],
	        "order": [
	            [0, "asc"]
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
	        $("#cod_ext").val(data['cod_ext']);
	        $("#ext_articolid").val(data['ext_articolid']);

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
								label: item.ext_articolid + ' - ' + item.value + ' - ' + item.furnizor,//label: item.value,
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
			$("#articolid").val( ui.item.id ).data("saga", ui.item.saga);
			$("#ext_articolid").val( ui.item.id ).val(ui.item.ext_articolid);
			$("#denumire").data("old", ui.item.value);
			$("#pret").val(ui.item.pret);
			$("#pretEuro").val(ui.item.pretEuro);
			$("#stoc").text(ui.item.stoc);
			$("#cod_ext").val(ui.item.cod_ext);
			$("#ext_articolid").val(ui.item.saga);
			$("#listaid").val(ui.item.listaid);
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#articolid").val('');
	            $("#ext_articolid").val('');
	            $("#cod_ext").val('');
	            $("#listaid").val('');
	            $("#stoc").text('');
	        }	        
	    }		 
	});		
	
	$( "#denumire" ).bind( "keyup", function() {
		$("#articolid").val('');
	});	
	
	
	function editDetComanda(mode){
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
	        data: Form.serialize()+'&comandaid=' + $('#comandaid').val() + '&addArticol=' + addArticol,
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
	
	
	$('#PrintPV_punere_functiune').click(function(){
		if ( $('#comandaid').val() != ''){
			PrintSetup({'type':'pv_punere_functiune', 'data':{comandaid : $('#comandaid').val()} }); 
			return false;
		} else {
			alert('Nu ati selectat nici o comanda pentru tiparire.');
		}
	});
	
	$('#PrintPV_predare_primire').click(function(){
		if ( $('#comandaid').val() != ''){
			PrintSetup({'type':'pv_predare_primire', 'data':{comandaid : $('#comandaid').val()} });
			return false;
		} else {
			alert('Nu ati selectat nici o comanda pentru tiparire.');
		}
	});
	
	$('#PrintPV_predare_primire_intern').click(function(){
		if ( $('#comandaid').val() != ''){
			PrintSetup({'type':'pv_predare_primire_intern', 'data':{comandaid : $('#comandaid').val()} });
			return false;
		} else {
			alert('Nu ati selectat nici o comanda pentru tiparire.');
		}
	});
	
	$('.proforma').click(function(){
		if ( $('#comandaid').val() != ''){
			_log($(this).attr('id'));
			PrintSetup({'type':'factura', 'data':{comandaid : $('#comandaid').val(), firma : $(this).attr('id')} });
			return false;
		} else {
			alert('Nu ati selectat nici comanda pentru generare proforma.');
		}
	});
	
	$('#exportFactura').click(function(){
		if ( $('#comandaid').val() != ''){
			$.ajax({  
		        type: "POST",  
		        url: req + 'exportFactura',
		        data: 'comandaid='+$('#comandaid').val(),
		        context: this,
		        success: function (responseText){		        	
		        	if(responseText.err != true) {
		        		alert('Factura a fost exportata.');
		        		$('#gridComenzi').DataTable().ajax.reload();
		        	}
		        	else{
		        		alert('Eroare la generarea facturii.');
		        	}
		        	//window.location = req + 'exportFactura';		        	
		        }
		    }); 
		} else {
			alert('Nu ati selectat nici o comanda pentru export.');
		}
	});
	
	

	$('#openImagini').on('click', (function(event){
		if ( $('#comandaid').val() != ''){
			$('#modal_imagini').modal('show');
			
			LoadGallery();
			
		} else {
			alert('Nu ati selectat nici o comanda.');
		}
	}));
	
	
	$('#search_serie').on('click', (function(event){	
		_log('ceva');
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
		        }
	        },
	        "scrollY": "500px",//calcDataTableHeight(),
	        "scrollX": true,
	        "dom": 'ZBf<"#toolbar">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": true,
	        "searching": false,
	        "columns": [
	            {"data": "comandaid"},
	            {"data": "data"},  
	            {"data": "tipul"},
	            {"data": "status"},
	            {"data": "client", "width":"100px"},
	            {"data": "localitate"},           
	            {"data": "denumire"},
	            {"data": "serie"},
	            {"data": "articolid"},
	            {"data": "ext_articolid"}
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				{ "bSearchable": false, "aTargets": [0,1,2,3,4,5] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				{ "className": "dt-body-center", "targets": [2,3]},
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
	