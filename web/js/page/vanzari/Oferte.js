$(document).ready(function(){
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#data, #valabil").datepicker({dateFormat: 'dd.mm.yy'});//.datepicker('setDate', (new Date()) );
	$("#data").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );//.datepicker('disable');	
	
	$('#finalizate').change(function(){
		$('#gridOferte').DataTable().ajax.reload();
	})	
	
	SearchClient();
	loadgridOferte();
	loadgridDetOferte();

});

function calcDataTableHeight() {
	return $(window).height() * 30 / 100;
}

function loadgridOferte(){
	var dataTable = $('#gridOferte').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadGridOferte',
            type: "POST",
	        data: function(d) {
	            d.finalizate = $("#finalizate").is(':checked')
	        }
        },
        "scrollY": calcDataTableHeight(),
        "scrollX": true,
        "dom": 'ZBf<"#toolbar">rtiS',
        "deferRender": true,
        "responsive": false,
        "autoWidth": true,
        "colReorder": true,
        "columns": [
            {"data": "ofertaid"},
            {"data": "data"},            
            {"data": "client"},
            {"data": "localitate"},
            {"data": "adresa"},            
            {"data": "solicitare"},
            {"data": "valoare"},            
            {"data": "clientid"},
            {"data": "adresaid"},
        ],
        "aoColumnDefs": [
			//{ "bSortable": false, "aTargets": [9] },
			{ "bSearchable": false, "aTargets": [7,8] },
			//{ "bAutoWidth": false, "aTargets": [1]},
			//{ "className": "dt-body-center", "targets": [2,3]},
			//{ "className": "dt-body-right", "targets": [7,8,9]},
			//{"width": "50px", "targets": [0]},
			{"bVisible": false, "aTargets": [7,8]}, 
			//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
		],
		"columnDefs": [
           //{"width": "10%", "targets": [0,1,2] },
           //{"visible": false, "searchable": false, "targets": [0,7]},
           //{ responsivePriority: 1, targets: 0 },
           //{ responsivePriority: 2, targets: 1 }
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
        ]
    });
	
	var table = $('#gridOferte').DataTable();
	$('#gridOferte tbody').on('click', 'tr', function () {			
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
            table.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }			
        var data = table.row(this).data();
        resetareForm('OfertaForm');
        $("#ofertaid").val( data['ofertaid'] );
		detaliiOferta( $("#ofertaid").val() );    		
		$('#gridDetOferte').DataTable().ajax.reload();   		
    });

}
	
	function detaliiOferta(id) {
		$.ajax({  
	        type: "POST",  
	        url: req + 'getOferta',
	        context: this,
	        data: 'ofertaid=' + id,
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
	            $('#adresaid').find('option').remove();
	            $(this).focus();
	            }
	        }						
		});		
	}	
	
	
	$('#OfertaForm_add').click(function(){
		editOferta('add');
	})
	
	$('#OfertaForm_save').click(function(){
		editOferta('save');
	})
	
	$('#OfertaForm_delete').click(function(){
		editOferta('delete');
	})
	
		
	function editOferta(mode){		
		if (mode == 'save') {			
			var Form = $("#OfertaForm");
			$.ajax({  
		        type: "POST",  
		        url: req + 'saveOferta',
		        context: this,
		        data: Form.serialize(),
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$("#gridOferte").DataTable().ajax.reload();
		        		$("#ofertaid").val(obj.ofertaid);
		        	}
		        }
		    }); 
		}
		
		if (mode == 'delete') {
			if ($('#ofertaid').val()){
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'DeleteOferta',
						dataType: "json",
						context: $('#OfertaForm'),
						data: "ofertaid=" + $('#ofertaid').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		resetareForm('OfertaForm');
				        		$('#gridOferte').DataTable().ajax.reload();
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
			resetareForm('OfertaForm');
			resetareForm('DetOferteForm');
			$('#adresaid').find('option').remove();
			$('#gridOferte').find('.trSelected').removeClass('trSelected');
			$('#gridDetOferte').DataTable().ajax.reload();
		}
	}
	
	
	function loadgridDetOferte(){
		var dataTable = $('#gridDetOferte').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridDetOferte',
	            type: "POST",
		        data: function(d) {
		            d.ofertaid = $("#ofertaid").val()
		        }
	        },
	        "scrollY": 300,
	        "scrollX": true,
	        "dom": 'ZB<"#toolbar">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": false,
	        "columns": [
	            {"data": "of_det_id"},
	            {"data": "of_denumire", "width":"300px"},            
	            {"data": "of_cant", "width":"50px"},//
	            {"data": "of_pret", "width":"50px"},//
	            {"data": "of_pretEuro", "width":"50px"},//	            
	            {"data": "of_observatii"},
	            {"data": "of_garantie", "width":"50px"},//, "width":"100px"
	            {"data": "of_articolid"},
	            {"data": "of_comanda"},	            
	            {"data": "denumire"},
	        ],
	        "aoColumnDefs": [
				{ "bSortable": false, "aTargets": [0,1,2,3,4,5,6,7,8] },
				{ "bSearchable": false, "aTargets": [0,1,2,3,4,5,6,7,8] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				{ "className": "dt-body-center", "targets": [2]},
				{ "className": "dt-body-right", "targets": [3,4,6]},
				//{"width": "50px", "targets": [0]},
				{"bVisible": false, "aTargets": [0,7,8,9]}, 
				//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
			],
			"columnDefs": [
	           //{"width": "10%", "targets": [0,1,2] },
	           {"visible": false, "searchable": false, "targets": []},
	           //{ responsivePriority: 1, targets: 0 },
	           //{ responsivePriority: 2, targets: 1 }
	        ],
	        "order": [
	            [0, "asc"]
	        ],
	        "buttons": [
	                    
				{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
					action: function ( e, dt, node, config ) {
				        editDetOferte('add');
				    }
				},
				{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
					action: function ( e, dt, node, config ) {
						editDetOferte('edit');
				    }				
				},
				{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
					action: function ( e, dt, node, config ) {
						editDetOferte('delete');
				    }				
				},
				
	        ]
	    });		
		
		var table = $('#gridDetOferte').DataTable();
		$('#gridDetOferte tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();	
	        resetareForm('DetOferteForm');      
	        $("#of_det_id").val( data['of_det_id'] );
	        $("#of_articolid").val( data['of_articolid'] );
	        $("#of_denumire").val( data['denumire'] );
	        $("#of_cant").val( data['of_cant'] );
	        $("#of_pret").val( data['of_pret'] );
	        $("#of_pretEuro").val( data['of_pretEuro'] );
	        $("#of_garantie").val( data['of_garantie'] );
	        $("#of_observatii").val( br2nl(data['of_observatii']) );

	        if (data['of_comanda'] == '1') $("#of_comanda" ).prop('checked', 'checked');
	        $.ajax({
				type: "POST",
				url: web_path + lang + '/solicitari/ajax/getStoc',
				dataType: "json",
				data: {
					articolid: $("#of_articolid").val(), 
					comp: 2
				},
				context: this,
				success: function(data) {
		        	if(data.err != true) {
		        		$("#stoc").text(data.stoc);
		        	}
				}
			});	
	        
	        editDetOferte('edit');
	    });		
	}
	
	$( "#of_denumire" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: web_path + lang + '/solicitari/ajax/searchMatMan', //url: req + 'searchMatMan',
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
								pret: item.pret
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#of_articolid").val( ui.item.id ).data("saga", ui.item.saga);
			$("#of_denumire").data("old", ui.item.value);
			$("#of_pret").val(ui.item.pret);
			$("#of_pretEuro").val(ui.item.pretEuro);
			$("#stoc").text(ui.item.stoc);
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#of_articolid").val('');
	        }	        
	    }		 
	});		
	
	$( "#of_denumire" ).bind( "keyup", function() {
		$("#of_articolid").val('');
	});	
	
	
	function editDetOferte(mode){
		if (mode == 'add'){
			if ($('#ofertaid').val() != '') {
				$('#modal_DetOferte').modal('show');
				resetareForm('DetOferteForm');  
			}
			else {
				alert('Nu ati selectat nici o oferta pentru adaugare');
				return false;
			}
		}		
		if (mode == 'edit') {			
			if ($('#ofertaid').val() != '') {
				$('#modal_DetOferte').modal('show');			
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}		
		if (mode == 'delete') {
			if ($('#of_det_id').val()){
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'deleteDetOferte',
						dataType: "json",
						context: $('#DetOferteForm'),
						data: "of_det_id=" + $('#of_det_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$('#gridDetOferte').DataTable().ajax.reload();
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
			resetareInput('DetOferteForm');
			$('#gridDetOferte').find('.trSelected').removeClass('trSelected');
		}
	}
	
	$('#DetOferteForm_save').click(function(){
		var Form = $("#DetOferteForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveDetOferte',
	        //context: this,
	        context: $('#DetOferteForm'),
	        data: Form.serialize()+'&ofertaid=' + $('#ofertaid').val(),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#gridDetOferte").DataTable().ajax.reload();
	        		$("#of_det_id").val(obj.of_det_id);
	        		$('#modal_DetOferte').modal('hide');
	        	}
	        }
	    });
	})