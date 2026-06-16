var data, det_data;

$(document).ready(function(){
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#data_comanda, #data_livrare, #data_new_comanda").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );
	$("#filtru_comenzi, #date_from_rulaje, #date_to_rulaje").datepicker({dateFormat: 'dd.mm.yy'});
	$('.selectpicker').selectpicker('refresh');
	$('.selectpicker').selectpicker('setStyle', 'btn-sm', 'add');
	
	loadGridComenzi();	
	loadGridComenziDet();	
	loadGridNecesar();
	loadGridRulaje();
	
	$('#grid_status').change(function(){
		$('#GridComenzi').DataTable().ajax.reload();
	});
	
	$('#finalizate').change(function(){
		$('#gridComenzi').DataTable().ajax.reload();
	});	
	
	$('#filtru_comenzi, #no_furnizor').change(function(){
		$('#gridNecesar').DataTable().ajax.reload();
	});
	
	$('#date_from_rulaje, #date_to_rulaje').change(function(){
		$('#gridRulaje').DataTable().ajax.reload();
	});
	
	
});

function calcDataTableHeight(val) {
	return $(window).height() * val / 100;
}

function loadGridComenzi(){
	//datatable
	var dataTable = $('#gridComenzi').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadgridComenzi',
            type: "POST",
	        data: function(d) {
	            d.finalizate = $("#finalizate").is(':checked')
	            //d.status = $("#grid_status").val()
	        },
	        "deferRender": true
        },
        "scrollY": calcDataTableHeight(70),
        "scrollX": true,
        "dom": 'ZBf<"#toolbar">rtiS',
        "deferRender": true,
        "responsive": false,
        "autoWidth": true,
        "colReorder": false,
        "rowId": 'com_fur_id',
        "select": true,
        "columns": [
        	 {title: "Comanda", "data": "com_fur_id", className: "dt-body-right"},
             {title: "Tip", "data": "tip", "visible": false},
             {title: "Furnizor", "data": "furnizor"},
             {title: "Data", "data": "data_comanda", "width":"50px"}, 
             {title: "Statusid", "data": "stat", "visible": false,"searchable": false, "sortable": false},
             {title: "Status", "data": "status", "visible": true, "sortable": true},
             {title: "Data livrare", "data": "data_livrare", "width":"50px"}, 
			 {title: "Angajat", "data": "angajat"},
             {title: "Obs.", "data": "observatii"},              
             {title: "furnizorid", "data": "furnizorid", "visible": false}
        ],
        "aoColumnDefs": [
			//{ "bSortable": false, "aTargets": [9] },
			//{ "bSearchable": false, "aTargets": [] },
			//{ "bAutoWidth": false, "aTargets": [1]},
			//{ "className": "dt-body-center", "targets": [2,3]},
			//{ "className": "dt-body-right", "targets": []},
			//{"width": "50px", "targets": [0]},
			//{"bVisible": false, "aTargets": [3,5,6,7]}, 
			//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
		],
		"columnDefs": [
           //{"width": "10%", "targets": [0,1,2] },
           //{"visible": false, "searchable": false, "targets": [0,3,4]},
           //{ responsivePriority: 1, targets: 0 },
           //{ responsivePriority: 2, targets: 1 }
        ],
        "order": [
            [0, "desc"]
        ],
        "buttons": [
        	{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
				action: function ( e, dt, node, config ) {
					editComenzi('add');
			    }
			},
			{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
				action: function ( e, dt, node, config ) {
			        editComenzi('edit');
			    }				
			},		
			{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
				action: function ( e, dt, node, config ) {
					editComenzi('delete');
			    }				
			}
        ],
        initComplete: function(){  
        	$('#selector_comenzi').appendTo( $('#toolbar_left') );
        },  
        fnInitComplete: function (oSettings, json) {
            //dataTable.fnFilterOnReturn();
    		//$('#gridComenziDet').$('input').removeAttr( 'checked' );
        },
    });

	$('#gridComenzi tbody').on('click', 'tr', function () {			
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
        	dataTable.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }			
        dataTabComenzi = dataTable.row(this).data();
        resetareForm('ComenziForm');
    	resetareForm('ComenziDetForm');
        $.each(dataTabComenzi, function(key, value) {
        	$("#" + key).val( dataTabComenzi[key] );
		});
        $('#furnizorid').val( dataTabComenzi['furnizorid'] );
        $('#obs').val( br2nl( dataTabComenzi['observatii']) );
        $('#gridComenziDet').DataTable().ajax.reload();	
    });

}
 

	function editComenzi(mode){
		//$('#result_table').html('');
		
		if (mode == 'add' || mode == 'add_batch'){			
			$('#modal_Miscari').modal('show');			
			resetareForm('ComenziForm');			
			if(mode == 'add') {
				$('#com_fur_id').prop("readonly", true);
			}
			else{
				$('#com_fur_id').prop("readonly", false);
				$('#furnizor').val( $('#search_furnizor').val() );
				$('#furnizorid').val( $('#search_furnizorid').val() );
			};
			$("#data_comanda, #data_livrare").datepicker('setDate', (new Date())).datepicker({dateFormat: 'dd.mm.yy'});
			$('#gridComenzi').find('.selectat').removeClass('selectat');
			$('#gridComenziDet').DataTable().ajax.reload();
			$('#stat').prop("disabled", true);
		}		
		if (mode == 'edit') {			
			var id = $("#com_fur_id").val();	
			$('#ids').val('');
			if (id) {
				//$('#result_tab').hide();
				$('#modal_Miscari').modal('show');	
				$('#stat').prop("disabled", false);
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}		
		if (mode == 'delete') {
			if ($('#com_fur_id').val()){
				/*
				$("#confirm-delete").on("show.bs.modal", function(e) {
					 $('#confirm-body').html('Doriti stergerea acestei inregistrari?');
		        });
		        */				
				if(confirm('Doriti stergerea acestei inregistrari?')){
					//$('#btn-confirm-delete').on('click', function(e) {
						$.ajax({
							type: "POST",
							url: req + 'deleteComenzi',
							dataType: "json",
							context: this,
							data: "com_fur_id=" + $('#com_fur_id').val(),
							success: function(responseText){
					        	if(responseText.err != true) {
					        		resetareForm('ComenziForm');
					        		resetareForm('ComenziDetForm');
					        		$('#gridComenzi').DataTable().ajax.reload();
					        		$('#gridComenziDet').DataTable().ajax.reload();
					        		return false;
					        	}
					        	else {
					        		alert(responseText.msg);
					        	}
					        }
						});	
				//});
				};			

			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
			return false;
		}		
	}

	$('#ComenziForm_save').click(function(){
		var Form = $("#ComenziForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveComenzi',
	        data: Form.serialize(),//  + '&data=' + ids,// ids provine de la liniile selectate in necesar
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridComenzi').DataTable().ajax.reload();
	        		$('#gridNecesar').DataTable().ajax.reload(); //poate e genrat bulk	        		
	        		//$("#com_fur_id").val(obj.com_fur_id);
	        		$('#modal_Miscari').modal('hide');
	        		//resetareForm('ComenziForm');
	        	}
	        }
	    }); 
	})
	
	$('#MiscariSplitForm_save').click(function(){
		var Form = $("#MiscariSplitForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'splitComenziFurnizor',
	        data: Form.serialize()  + '&com_fur_id=' + $('#com_fur_id').val(),// ids provine de la liniile selectate in necesar
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridComenzi').DataTable().ajax.reload();
	        		$('#gridComenziDet').DataTable().ajax.reload(); //poate e genrat bulk	        		
	        		//$("#com_fur_id").val(obj.com_fur_id);
	        		$('#modal_MiscariSplit').modal('hide');
	        		resetareForm('MiscariSplitForm');
	        	}
	        }
	    }); 
	})
	
	$('#searchTip').click(function(){		
		$.ajax({  
	        type: "POST",  
	        url: req + 'searchPartener',
	        data: {tip_id: $('#tip_id').val()},
	        context: this,
	        success: function (response){
	        	var obj = jQuery.parseJSON(response);
	        	if(obj.err != true) {
	        		$('#partener').val(obj.data.partener);
	        		$('#nume_partener').val(obj.data.nume_partener);	        		
	        	}
	        }
	    }); 
	})
	
	
	function loadGridComenziDet(){
		//datatable
		var gridComDet = $('#gridComenziDet').DataTable({
	        "processing": true,
	        "serverSide": true, 
	        "stateSave": false,
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadgridComenziDet',
	            type: "POST",
		        data: function(d) {
		        	d.com_fur_id = $("#com_fur_id").val()
		        },
		        //"deferRender": false
	        },
	        "scrollY": calcDataTableHeight(70),
	        "scrollX": true,
	        "dom": 'ZBf<"#toolbar">rtiS',
	        //"deferRender": true,
	        "responsive": false,
	        "autoWidth": true,
	        "colReorder": false,
	        "columns": [
	        	{data:"com_fur_det_id", 'checkboxes': {
		               'selectRow': false
		            }
		        },
	        	{title:"No.", data: null, bVisible: true, bSearchable: false, "bSortable": false, className: "dt-body-right"},
	            {title:"Det_id", data: "com_fur_det_id", bVisible: false, bSearchable: false, className: "dt-body-right"},
	            {title:"Articolid", data: "articolid", className: "dt-body-right"},
				{title:"SAGA", data: "ext_articolid", className: "dt-body-right"}, 				
	            {title:"Ref. Code", data: "cod_ext", className: "dt-body-right"},
	            {title:"Product", data: "denumire", className:"col-wrap"},
	            {title:"Qty", data: "cant", bSearchable: false, className: "dt-body-right"},
	            {title:"For", data: "pentru", bSearchable: false, className: "col-wraps"},
	            {title:"Notes", data: "observatii",className: "col-wrap"}
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				//{ "bSearchable": false, "aTargets": [1,2,3,4,5,6,7,8] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2,3]},
				//{ "className": "dt-body-right", "targets": [4]},
				//{"width": "50px", "targets": [0]},
				//{"bVisible": false, "aTargets": [0]}, 
				//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
			],
			"columnDefs": [
	           //{"width": "10%", "targets": [0,1,2] },
	           //{"visible": false, "searchable": false, "targets": [0,3,4]},
	           //{ responsivePriority: 1, targets: 0 },
	           //{ responsivePriority: 2, targets: 1 }
	        ],
	        "order": [
	            [2, "asc"]
	        ],
	        fnDrawCallback: function() {
	        	//gridComDet.columns().checkboxes.deselect(true);
	        	gridComDet.column(1, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
		            cell.innerHTML = i+1;
		        });
	        },
	        "buttons": [	
				{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
					action: function ( e, dt, node, config ) {
						editComenziDet('add');
				    }
				},
				{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
					action: function ( e, dt, node, config ) {
				        editComenziDet('edit');
				    }				
				},		
				{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
					action: function ( e, dt, node, config ) {
						editComenziDet('delete');
				    }				
				},
				{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-plane fa-lg"></i>', titleAttr: 'Modifica data livrare',
					action: function ( e, dt, node, config ) {
							
						var com_fur_det_ids = [];	
						var rows = $( gridComDet.$('input:checked').map(function () {
							var rw = $(this).closest('tr');
							com_fur_det_ids.push(gridComDet.row(rw).data()['com_fur_det_id']);		
						}));
						
						if (com_fur_det_ids.length > 0){				    	  
							$('#com_fur_det_ids').val(com_fur_det_ids.join(', '));		
							$('#modal_MiscariSplit').modal('show');							
						}
						else {
							alert('Nu ati selectat nici o inregistrare pentru modificare.');
							return false;
						}
				    }
				},
				/*
				{ extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
		    	  filename: 'Order' + $('#com_fur_id').val() + '',
		    	  title: '*',
		    	  action: newExportAction
				},
				*/
				{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i> Export', titleAttr: 'Descarca Excel',
					 action: function ( e, dt, node, config ) {
					     if ($('#com_fur_id').val() > 0){
						 //if($('#ids').val()) {
					    	  $.ajax({
						  		type : "POST",
						  		url: req +'exportOrder',
						  		//dataType: "json",
						  		data: {com_fur_id: $('#com_fur_id').val(), producator: $('#prod_search').val()},
						  		//contentType: 'application/json; charset=utf-8',
						  		success : function(data) {
						  			var obj = jQuery.parseJSON(data);
						  			//window.open(obj.file,'_blank' );
						  			//_log(data)
						  			//$('#gridComenzi').DataTable().ajax.reload();
						  			
						  			var $a = $("<a>");
						  		    $a.attr("href",obj.file);
						  		    $("body").append($a);
						  		    $a.attr("download","Order " + $('#com_fur_id').val() + ".xlsx");
						  		    $a[0].click();
						  		    $a.remove();
						  		    
						  		}
						  	});
					      }
					      else {
								alert('Nu ati selectat nici o inregistrare pentru export.');
								return false;
							}
					    }				
				}
	        ]
	    });
		/*
		gridComDet.on( 'order.dt search.dt', function () {
			gridComDet.column(1, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
	            cell.innerHTML = i+1;
	        });
	    }).draw();
	    */

		$('#gridComenziDet tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	gridComDet.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        dataComDet = gridComDet.row(this).data();	
	        resetareForm('ComenziDetForm');
	        
	        $.each(dataComDet, function(key, value) {
	        	$("#" + key).val( br2nl(dataComDet[key]) );
	        	//$('#denumire').val(dataComDet['denumire']);
			});		
	        
	        //editComenziDet('edit');
	    });

	}	

	$('#modal_ComenziDet').on('shown.bs.modal', function () {
	    $('#denumire').focus();
	}) 
	
	$('#modal_ComenziDet').on('hidden.bs.modal', function (e) {
		resetareForm('ComenziDetForm');
		var gridComDet = $('#gridComenziDet').DataTable();
		$('#gridComenziDet tr').each(function(){
			if ( $(this).hasClass('selectat') ) $(this).removeClass('selectat');
	     })
	})

	function editComenziDet(mode){
		
		if (mode == 'add'){
			if ($("#com_fur_id").val() != ''){
				$('#modal_ComenziDet').modal('show');	
				resetareForm('ComenziDetForm');
				$("#cod_ext").text('');
				$('#gridComenziDet').find('.selectat').removeClass('selectat');
				loadReclamatii();
				loadDezmembrari();
			} 
			else {
				alert('Nu ati selectat nici o comanda pentru adaugare');
				return false;
			}			
		}		
		if (mode == 'edit') {	
			//_log($("#com_fur_id").val());
			//var id = $("#miscari_det_id").val();		
			if ($("#com_fur_det_id").val() != '' && $("#com_fur_id").val() != '') {
				$('#result_tab').hide();
				$('#modal_ComenziDet').modal('show');
				//loadReclamatii();
				//loadDezmembrari();
				//$('#depozit').selectpicker('val', $('#depozit').data( "depozit") ).selectpicker('refresh');
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}		
		if (mode == 'delete') {
			if ($('#com_fur_det_id').val() != ''){	
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'deleteComenziDet',
						dataType: "json",
						context: this,
						data: "com_fur_det_id=" + $('#com_fur_det_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		resetareForm('ComenziDetForm');
				        		$('#gridComenziDet').DataTable().ajax.reload();
				        	}
				        	else {
				        		alert(responseText.msg);
				        	}
				        }
					});	
				    //$('#confirm-delete').modal('hide');
				};				
				//$('#confirm-delete').modal();
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
			return false;
		}		
	}

	$('#ComenziDetForm_save').click(function(){
		var Form = $("#ComenziDetForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveComenziDet',
	        data: Form.serialize() + '&com_fur_id=' + $("#com_fur_id").val(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridComenziDet').DataTable().ajax.reload();
	        		$("#com_fur_det_id").val(obj.com_fur_det_id);
	        		$('#modal_ComenziDet').modal('hide');
	        	}
	        }
	    }); 
	})
	
	$( "#denumire" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchArticol',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val()},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.ext_articolid + ' - ' + item.value,
								value: item.value,
								id: item.id,
								ext_articolid: item.ext_articolid,
								stoc: item.stoc,
								pretEuro: item.pretEuro,
								pret: item.pret,
								um: item.um,
								cod_ext: item.cod_ext,
								furnizor: item.furnizor,
								furnizorid: item.furnizorid		
							}
						}));
					};
				}
			});	
		},		
		minLength: 2,
		select: function( event, ui ) {	
			$("#articolid").val( ui.item.id );
			$("#denumire").data("old", ui.item.value);
			$("#pretEuro").val( ui.item.pretEuro );
			$("#pret").val( ui.item.pret);
			$("#um").val( ui.item.um );
			$("#ext_articolid").val( ui.item.ext_articolid );
			$("#furnizor").val( ui.item.furnizor );
			$("#furnizorid").val( ui.item.furnizorid );
			$("#listaid").val( ui.item.listaid );
			$("#cod_ext").val( ui.item.cod_ext );

			searchDepozit($("#articolid").val(), 'depozit');
			
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#articolid").val('');
	            $("#stoc").text('');
				$("#cod_ext").text('');
				$("#ext_articolid").val('');
	        }	        
	    },
	    open: function(event, ui){
	      //_log(ui.content.length);
	    	//var len = ui.content.length;
	    	//$(this).data('count',$('.ui-autocomplete > li').length);
	    	if ($('.ui-autocomplete > li').length == 1) {
	    		$(".ui-menu-item:eq(0)").trigger("click");
	    		return false;
	    	}
	    }
	});
	
	$( "#denumire" ).bind( "keyup", function() {
		$("#articolid").val('');
	});
	
	
	$( "#cod_ext" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchArticol',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val()},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.ext_articolid + ' - ' + item.value,
								value: item.value,
								id: item.id,
								saga: item.ext_articolid,
								stoc: item.stoc,
								pretEuro: item.pretEuro,
								pret: item.pret,
								um: item.um
							}
						}));
					};
				}
			});	
		},		
		minLength: 2,
		select: function( event, ui ) {	
			$("#articolid").val( ui.item.id ).data("saga", ui.item.saga);
			$("#denumire").data("old", ui.item.value);
			$("#stoc").text(ui.item.stoc);
			$("#cod_ext").text(ui.item.saga);
			$("#ext_articolid").val(ui.item.saga);
			$("#pret").val(ui.item.pret);
			$("#pretEuro").val(ui.item.pretEuro);

			searchDepozit($("#articolid").val(), 'depozit');
			
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#articolid").val('');
	            $("#stoc").text('');
				$("#cod_ext").text('');
				$("#ext_articolid").val('');
	        }	        
	    },
	    open: function(event, ui){
	      //_log(ui.content.length);
	    	//var len = ui.content.length;
	    	//$(this).data('count',$('.ui-autocomplete > li').length);
	    	if ($('.ui-autocomplete > li').length == 1) {
	    		$(".ui-menu-item:eq(0)").trigger("click");
	    		return false;
	    	}
	    }
	});
	
	$( "#cod_ext" ).bind( "keyup", function() {
		$("#articolid").val('');
	});
	
	
	$( "#dez_denumire" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchArticol',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val()},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.ext_articolid + ' - ' + item.value,
								value: item.value,
								id: item.id,
								saga: item.ext_articolid,
								stoc: item.stoc,
								pretEuro: item.pretEuro,
								pret: item.pret,
								um: item.um
							}
						}));
					};
				}
			});	
		},		
		minLength: 2,
		select: function( event, ui ) {	
			$("#dez_articolid").val( ui.item.id ).data("saga", ui.item.saga);
			$("#dez_denumire").data("old", ui.item.value);
			//$("#stoc").text(ui.item.stoc);
			//$("#cod_ext").text(ui.item.saga);
			//$("#ext_articolid").val(ui.item.saga);
			//$("#pret").val(ui.item.pret);
			//$("#pretEuro").val(ui.item.pretEuro);
			$.ajax({
				type: "POST",
				url: req + 'searchDepozit',
				dataType: "json",
				data: {articolid: $('#dez_articolid').val()},
				context: this,
				success: function(response) {
					if (response.err != true) {
						$.each(response.data, function(key, value) {
						     //$('#depozit').append($("<option></option>").attr("value",key).text(value));
						     //$('#depozit').append($('<option>').text( value ).attr('value', key))
						});
						//$('#dez_depozit').selectpicker('refresh');
					};
				}
			});	
			
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#dez_articolid").val('');
	            //$("#stoc").text('');
				//$("#cod_ext").text('');
				//$("#ext_articolid").val('');
	        }	        
	    },
	    open: function(event, ui){
	      //_log(ui.content.length);
	    	//var len = ui.content.length;
	    	//$(this).data('count',$('.ui-autocomplete > li').length);
	    	if ($('.ui-autocomplete > li').length == 1) {
	    		$(".ui-menu-item:eq(0)").trigger("click");
	    		return false;
	    	}
	    }
	});
	
	$( "#dez_denumire" ).bind( "keyup", function() {
		$("#dez_articolid").val('');
	});
	
	
	$( "#furnizor" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: web_path + lang + '/articole/ajax/searchFurnizor',
				dataType: "json",
				data: {search_key: request.term},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.furnizor,
								value: item.furnizor,
								id: item.furnizorid,
								
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#furnizorid").val( ui.item.id );//.data("furnizorid", ui.item.id);			
			$("#furnizor").data("old", ui.item.value);
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            //$("#furnizorid").val('');
	        }	        
	    }		 
	});		
	
	$( "#furnizor" ).bind( "keyup", function() {
		$("#furnizorid").val('');
	});	
	
	$( "#search_furnizor" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: web_path + lang + '/articole/ajax/searchFurnizor',
				dataType: "json",
				data: {search_key: request.term},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.furnizor,
								value: item.furnizor,
								id: item.furnizorid,
								
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#search_furnizorid").val( ui.item.id );//.data("furnizorid", ui.item.id);			
			$("#search_furnizor").data("old", ui.item.value);
			$('#gridNecesar').DataTable().ajax.reload();
		},
		change: function(event,ui)	{
			//$('#gridNecesar').DataTable().ajax.reload();
			/*
	        if (ui.item==null)	{
	            //$("#furnizorid").val('');
	        }	  
	        */      
	    }		 
	});		
	
	$( "#search_furnizor" ).bind( "keyup", function(e) {		
		if(e.keyCode == 13) {
        	$('#gridNecesar').DataTable().ajax.reload();
        }
		else{
			$("#search_furnizorid").val('');
		}
		
	});	
	
	function loadReclamatii(){
		//datatable
		var dataTableReclamatii = $('#gridReclamatii').DataTable({
			"destroy": true,
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridReclamatii',
	            type: "POST",
		        data: function(d) {
		        	d.status_search = "trimis",
		            d.furnizorid = $("#furnizorid").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(60),
	        "scrollX": true,
	        "dom": 'ZB<"#toolbar">rtiS',
	        "deferRender": false,
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": false,
	        //"searchDelay": 1000,
	        "columns": [
	        	{"title": "claimid", "data":"claimid"},//0
	        	{"title": "Nr.claim", "data":"claimid"},
	        	{"title": "Nr.Fisa", "data":"serviceid"},
	        	{"title": "Status", "data":"status"},
	        	{"title": "Producator", "data":"nume_producator"},//4
	        	{"title": "Cod ref.", "data": "cod_ext"},
	        	{"title": "Denumire", "data": "denumire", "width":"200px"},
	        	{"title": "Serie", "data": "serie"},//7
	            {"title": "Defect", "data": "defect"},
	            {"title": "Piesa solicitata", "data": "cod_ext_replace1"},//9
	            {"title": "Piesa solicitata", "data": "cod_ext_replace2"},//10
	            {"title": "Piesa solicitata", "data": "cod_ext_replace3"},//11	                         
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				//{ "bSearchable": false, "aTargets": [3,4,5,6] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2,3]},
				//{ "className": "dt-body-right", "targets": [3,4,5,6]},
				//{"width": "50px", "targets": [0]},
	        	{"bVisible": false, "aTargets": [0,2,3,4,7,8,9,10,11]}, 
				//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
			],
			"columnDefs": [],
	        "order": [
	            [1, "asc"]
	        ],
	        "buttons": [],             
	    });			
		
		$('#gridReclamatii tbody').on('click', 'tr', function () {	
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	dataTableReclamatii.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }		
	        data = dataTableReclamatii.row(this).data();	
	        
	        $("#cod_ext").val( data['cod_ext'] );
	        $("#denumire").val( data['denumire'] );
	        $("#observatii").val( data['observatii'] );
	        $("#claimid").val( data['claimid'] );
	    });

	}
	
	function loadDezmembrari(){
		//datatable
		var dataTableDezmembrari = $('#gridDezmembrari').DataTable({
			"destroy": true,
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridDezmembrari',
	            type: "POST",
		        data: function(d) {
		        	d.status_search = "trimis",
		            d.prod_search = $("#furnizorid").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(60),
	        "scrollX": true,
	        "dom": 'ZB<"#toolbar">rtiS',
	        "deferRender": false,
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": false,
	        //"searchDelay": 1000,
	        "columns": [
	        	{"title": "dez_id", "data":"dez_id"},//0
	        	{"title": "Cod ref", "data":"out_cod_ext"},
	        	{"title": "Denumire", "data":"out_denumire"},
	        	{"title": "Cant", "data":"out_cant"},
	        	{"title": "Din echipament", "data":"from_denumire"},
	        	{"title": "Serie echip.", "data": "from_serie"},                         
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				//{ "bSearchable": false, "aTargets": [3,4,5,6] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2,3]},
				//{ "className": "dt-body-right", "targets": [3,4,5,6]},
				//{"width": "50px", "targets": [0]},
				{"bVisible": false, "aTargets": [0]}, 
				//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
			],
			"columnDefs": [],
	        "order": [
	            [1, "asc"]
	        ],
	        "buttons": [],             
	    });			
		
		$('#gridDezmebrari tbody').on('click', 'tr', function () {	
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	dataTableDezmembrari.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }		
	        data = dataTableDezmebrari.row(this).data();	
	        
	        $("#cod_ext").val( data['cod_ext'] );
	        $("#denumire").val( data['denumire'] );
	        $("#observatii").val( data['observatii'] );
	        $("#claimid").val( data['claimid'] );
	    });

	}

	
	function loadGridNecesar(){
		//datatable
		var dataTableNecesar = $('#gridNecesar').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridNecesar',
	            type: "POST",
		        data: function(d) {
		        	d.finalizate = $("#finalizate").is(':checked'),
		            d.furnizorid = $("#search_furnizorid").val(),
		            d.filtru_comenzi = $("#filtru_comenzi").val(),
		            d.no_furnizor = $("#no_furnizor").is(':checked')
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(70),
	        "scrollX": true,
	        "dom": 'ZBf<"#toolbar_necesar">rtiS',
	        "deferRender": false,
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": false,
	        //"searchDelay": 1000,
	        "columns": [
	        	{"data":null, 'checkboxes': {
		               'selectRow': true
		            }
		        },
		        {"title": "com_fur_det_id", "data":"com_fur_det_id", "bVisible": false},//0
	        	{"title": "articolid", "data":"articolid", "className": "dt-body-right"},//0
	        	{"title": "Cod Saga", "data":"ext_articolid", "className": "dt-body-right"},//0
	        	{"title": "Cod fur.", "data":"cod_ext"},
	        	{"title": "Denumire", "data":"denumire", className: "col-wraps"},
	        	{"title": "Rec.", "data":"stoc_rec", "className": "dt-body-right", bSearchable: false},
	        	{"title": "Stoc", "data":"stoc", "className": "dt-body-right", bSearchable: false},
	        	{"title": "Rez.", "data":"rezervat", "className": "dt-body-right", bSearchable: false},
	        	{"title": "Com.", "data":"comandat", "className": "dt-body-right", bSearchable: false},
	        	{"title": "Cant", "data":"cant", "className": "dt-body-right bolded", bSearchable: false},
	        	{"title": "Limit", "data":"comenzi_limit", className: "dt-body-right", bVisible: true},
	        	{"title": "Pentru", "data":"explicatii"},
	        	{"title": "Observatii", "data":"observatii", className: "col-wraps", bSearchable: true, width : "250px"},
	        	//{"title": "Recomandat", "data":"stoc_rec"},
	        	//{"title": "Necesar", "data":"necesar"},
	        	{"title": "Furnizor", "data": "furnizor", bSearchable: false}, 
	        ],
	        //"rowId": "com_fur_det_id",
	        "select": {
	            "style": "multi"
	         },
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				//{ "bSearchable": false, "aTargets": [3,4,5,6] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2,3]},
				//{ "className": "dt-body-right", "targets": [3,4,5,6]},
				//{"width": "50px", "targets": [0]},
				//{"bVisible": false, "aTargets": [3,5,6,7]}, 
				//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
			],
			"columnDefs": [
	           //{"width": "10%", "targets": [0,1,2] },
	           //{"visible": false, "searchable": false, "targets": [0,3,4]},
	           //{ responsivePriority: 1, targets: 0 },
	           //{ responsivePriority: 2, targets: 1 }
	        ],
	        "order": [
	            [1, "desc"]
	        ],
	        "buttons": [		
	        	{ className: 'btn btn-primary btn-outlines btn-sm', text:'In comanda', titleAttr: 'trimite',	        		
				 action: function ( e, dt, node, config ) {
					//var rows_selected = dataTableNecesar.column(0).checkboxes.selected();
					//var rows_selected = dataTableNecesar.rows('.selected');
					//var ids = new Array();
					var ids = [];

						//actual, working
					
					dataTableNecesar.rows('.selected').every(function(rowIdx) {
						ids.push(dataTableNecesar.row(rowIdx).data());
					})   
					//_log('first ' + ids);
					

				 /*	
				  var ids1 = [];	  
			      $.each(rows_selected, function(index, rowId){
			    	  
			    	  //ids1.push(rowId);
			    	  ids1.push(dataTableNecesar.row(rowId).data());
			    	  _log(dataTableNecesar.row(rowId).data());
			    	  _log(data['denumire']);
			    	  _log(data['cant']);
			    	  var line = {
		    			  com_fur_det_id: data['com_fur_det_id'],
		    			  articolid:data['articolid'],
		    			  cant:data['cant']
	    			  }
			    	  _log(line);
			    	  ids1.push(line);
			    	  
			      });
			      
			      _log('ids1:' + ids1);
			      _log(JSON.stringify(ids1));
				  */    
				      
					  /*
				      $.each(rows_selected, function(index, rowId, value){	
				    	  //_log(rows_selected.data());
				    	  data = dataTableNecesar.row(rowId).data();
				    	  //var line = [];
				    	  _log(data['denumire']);
				    	  //var line = new Array(data['com_fur_det_id'],data['articolid'],data['cant']);
				    	  
				    	  var line={
				    			  com_fur_det_id: data['com_fur_det_id'],
				    			  articolid:data['articolid'],
				    			  cant:data['cant']
				    			  }
				    	  
				    	  //ids.push(rowId);
				    	  ids.push(line);
				      });
				      */
				     //_log(ids);
					/*
					rows_selected.data().each(function (value, index) {
					    _log(value.denumire);
					});
					*/
				      //_log(ids);
				     //if (ids != 0 && $('#prod_search').val() > 0){
				      if (ids.length > 0){				    	  
				    	  editComenzi("add_batch");
				    	  $('#ids').val(JSON.stringify(ids));					  		
				      }
				      else {
							alert('Nu ati selectat nici o inregistrare pentru export.');
							return false;
						}
				    }
				    				
				},
				{ extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
		    	  filename: 'Export comenzi furnizori',
		    	  title: '*',
		    	  action: newExportAction
		    	  /*
		    	  action: function( e, dt, node, config ){
		    		  var ids = [];
					
		    		  dataTableNecesar.rows('.selected').every(function(rowIdx) {
		    			  ids.push(dataTableNecesar.row(rowIdx).data());
		    		  }); 
		    		  $('#ids').val(JSON.stringify(ids));
		    		  
		    		  	$.ajax({
					  		type : "POST",
					  		url: req +'exportGridNecesar',
					  		data: {furnizorid: $('#search_furnizorid').val(), ids: $('#ids').val()},
					  		success : function(data) {
					  			var obj = jQuery.parseJSON(data);			  			
					  			var $a = $("<a>");
					  		    $a.attr("href",obj.file);
					  		    $("body").append($a);
					  		    $a.attr("download","export_comenzi_furnizor.xlsx");
					  		    $a[0].click();
					  		    $a.remove();				  		    
					  		}
					  	});
		    	  }
		    	  */
		        }
	        ],	        
	        initComplete: function(){  
	        	$('#gridNecesar_filter input').unbind();
	            $('#gridNecesar_filter input').bind('keyup', function(e) {
	                if(e.keyCode == 13) {
	                	dataTableNecesar.search( this.value ).draw();
	                }
	                if(this.value.length == 0) dataTableNecesar.search('');
	            }); 
	            
	        	$('#selector_necesar').appendTo( $('#toolbar_necesar') );
	        },
	        fnDrawCallback: function() {
	        	dataTableNecesar.$('input').removeAttr( 'checked' );
	        	$(".dt-checkboxes").each(function () {
	                //$(this).prop("checked", false);
	            }); 	        	
	        	dataTableNecesar.rows().deselect();
	        }
	    });
		
		$('#gridNecesar tbody').on('click', 'tr', function () {	
			/*
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	dataTable.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }	
	        */		
	        data = dataTableNecesar.row(this).data();
	    });
		
	}
	
	
	function loadGridRulaje(){
		//datatable
		var dataTableRulaje = $('#gridRulaje').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridRulaje',
	            type: "POST",
		        data: function(d) {
		        	d.finalizate = $("#finalizate").is(':checked'),
		            d.furnizorid = $("#rulaj_furnizorid").val(),
		        	d.date_from = $("#date_from_rulaje").val(),
		        	d.date_to = $("#date_to_rulaje").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(70),
	        "scrollX": true,
	        "dom": 'ZBf<"#toolbar_rulaje">rtiS',
	        "deferRender": false,
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": false,
	        //"searchDelay": 1000,
	        "columns": [
	        	{"data":null, 'checkboxes': {
		               'selectRow': true
		            }
		        },
		        {"title": "articolid", "data":"articol", "className": "dt-body-right"},//0
	        	{"title": "Cod fur.", "data":"cod_ext"},
	        	{"title": "Denumire", "data":"nume", className: "col-wraps"},	        	
	        	{"title": "Cant", "data":"cant", "className": "dt-body-right bolded", bSearchable: false},
	        	{"title": "Furnizor", "data": "furnizor", bSearchable: false}, 

	        ],	        
	        "order": [
	            [1, "asc"]
	        ],
	        "buttons": [
				{ extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
		    	  filename: 'Export comenzi furnizori',
		    	  title: '*',
		    	  action: newExportAction
				}
	        ],	        
	        initComplete: function(){  
	        	$('#gridRulaje_filter input').unbind();
	            $('#gridRulaje_filter input').bind('keyup', function(e) {
	                if(e.keyCode == 13) {
	                	dataTableRulaje.search( this.value ).draw();
	                }
	                if(this.value.length == 0) dataTableRulaje.search('');
	            }); 
	            
	        	$('#selector_rulaje').appendTo( $('#toolbar_rulaje') );
	        },
	    });
		
		$('#gridNecesar tbody').on('click', 'tr', function () {		
	        data = dataTableRulaje.row(this).data();
	    });
		
	}
	
	
	function loadGridRulaje1(){
		//datatable
		var dataTableRulaje = $('#gridRulaje').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridNecesar1',
	            type: "POST",
		        data: function(d) {
		        	d.finalizate = $("#finalizate").is(':checked'),
		            d.furnizorid = $("#rulaj_furnizorid").val(),
		        	d.date_from = $("#date_from_rulaje").val(),
		        	d.date_to = $("#date_to_rulaje").val()
		        },
		        "deferRender": true,
	        },
	        "scrollY": calcDataTableHeight(70),
	        "scrollX": true,
	        "dom": 'ZBf<"#toolbar_rulaje">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": false,
	        "columns": [

	        	{"title": "articolid", "data":"articolid", "className": "dt-body-right"},//0
	        	{"title": "Cod fur.", "data":"cod_ext"},
	        	{"title": "Denumire", "data":"denumire", className: "col-wraps"},	        	
	        	{"title": "Cant", "data":"cant", "className": "dt-body-right bolded", bSearchable: false},
	        	{"title": "Furnizor", "data": "furnizor", bSearchable: false}, 

	        ],
	        "order": [
	            [2, "asc"]
	        ],
	        "buttons": [
				{ extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
		    	  filename: 'Export comenzi furnizori',
		    	  title: '*',
		    	  action: newExportAction
		        }
	        ],	        
	        initComplete: function(){  
	        	$('#gridRulaje_filter input').unbind();
	            $('#gridRulaje_filter input').bind('keyup', function(e) {
	                if(e.keyCode == 13) {
	                	dataTableRulaje.search( this.value ).draw();
	                }
	                if(this.value.length == 0) dataTableRulaje.search('');
	            }); 
	            
	        	$('#selector_rulaje').appendTo( $('#toolbar_rulaje') );
	        }
	    });
		
		$('#gridRulaje tbody').on('click', 'tr', function () {		
	        data = dataTableRulaje.row(this).data();
	    });
		
	}
	
	$( "#rulaj_furnizor" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: web_path + lang + '/articole/ajax/searchFurnizor',
				dataType: "json",
				data: {search_key: request.term},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.furnizor,
								value: item.furnizor,
								id: item.furnizorid,
								
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#rulaj_furnizorid").val( ui.item.id );//.data("furnizorid", ui.item.id);			
			$("#rulaj_furnizor").data("old", ui.item.value);
			$('#gridRulaje').DataTable().ajax.reload();
		},
		change: function(event,ui)	{
			//$('#gridNecesar').DataTable().ajax.reload();
			/*
	        if (ui.item==null)	{
	            //$("#furnizorid").val('');
	        }	  
	        */      
	    }		 
	});		
	
	$( "#rulaj_furnizor" ).bind( "keyup", function(e) {		
		if(e.keyCode == 13) {
        	$('#gridRulaje').DataTable().ajax.reload();
        }
		else{
			$("#rulaj_furnizorid").val('');
		}		
	});	
	
	