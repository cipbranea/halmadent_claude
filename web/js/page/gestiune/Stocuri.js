var data, det_data;

$(document).ready(function(){
	
	$('#catid_search, #furnizorid').change(function(){
		$('#gridArticole').DataTable().ajax.reload();
	});	
	
	
	loadGridArticole();	
	loadGridDepozite();
	loadGridArtSn();
	loadGridRezervari();
	//loadGridDetArticole();
	//SearchArticol();
	SearchDetArticol();
	
});

function calcDataTableHeight(val) {
	return $(window).height() * val / 100;
}

function loadGridArticole(){
	//datatable
	var dataTable = $('#gridArticole').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadGridStocuri',
            type: "POST",
	        data: function(d) {
	        	d.catid_search = $("#catid_search").val(),
	            d.furnizorid = $("#furnizorid").val()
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
        //"searchDelay": 1000,
        "columns": [
            {title:"Articolid", data: "articolid"},
            {title:"Saga", data: "ext_articolid"}, 
            {title:"Denumire", data: "denumire", "width":"300px"},            
            {title:"Stoc", data: "stoc_final", className: "dt-body-right", bSearchable: false},
            {title:"Rez.", data: "rezervat", className: "dt-body-right", bSearchable: false, "visible": true},
            {title:"UM", data: "um", bSearchable: false},
            {title:"Pret", data: "pret", className: "dt-body-right", bSearchable: false},
            {title:"Pret Euro", data: "pretEuro", className: "dt-body-right", bSearchable: false},
            {title:"Cod furniz.", data: "cod_ext"},
            {title:"Furnizor", data: "furnizor"},
        ],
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
            [0, "asc"]
        ],
        "buttons": [
			
        ],
        initComplete: function(){ 
        	$('#gridArticole_filter input').unbind();
            $('#gridArticole_filter input').bind('keyup', function(e) {
                if(e.keyCode == 13) {
                    dataTable.search( this.value ).draw();
                }
            }); 
        	$('#selector').appendTo( $('#toolbar') );
        }      
    });

	$('#gridArticole tbody').on('click', 'tr', function () {			
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
        	dataTable.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }			
        data = dataTable.row(this).data();
        
        $("#articolid").val( data['articolid'] );
        $("#ext_articolid").val( data['ext_articolid'] );
        $("#denumire").val( data['denumire'] );
        $("#inv").val( data['inv'] );
        $("#dif").val( data['dif'] );
        $("#stoc").val( data['stoc'] );
        $("#stoc1").val( data['stoc1'] );
        $("#stoc_final").val( data['stoc_final'] );
        $("#um").val( data['um'] );
        $("#pret").val( data['pret'] ); 
        $("#pretEuro").val( data['pretEuro'] ); 
        $("#garantie").val( data['garantie'] );
        
        $('#gridDepozite').DataTable().ajax.reload();
        $('#gridArtSn').DataTable().ajax.reload();
        $('#gridRezervari').DataTable().ajax.reload();
        
        //detaliiArticol( $("#articolid").val() );		
    });

}


	$('#ArticoleForm_add').click(function(){
		resetareForm('ArticoleForm');
		$('#gridDetArticole').dataTable().fnClearTable();
	})
	
	$('#ArticoleForm_save').click(function(){
		var Form = $("#ArticoleForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveArticol',
	        data: Form.serialize(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#articolid").val(obj.articolid);
	        		$('#gridArticole').DataTable().ajax.reload();	        		
	        	}
	        }
	    }); 
		//_log(data['denumire']);
		if ( $('#denumire').val() != data['denumire'] ){
			//alert('difera');
		}
		else {
			
		}
	})
	
	$('#ArticoleForm_delete').click(function(){
		if (!$(this).hasClass('cancel')) {
			if ($('#articolid').val()){				
				$("#confirm-delete").on("show.bs.modal", function(e) {
					 $('#confirm-body').html('Doriti stergerea acestei inregistrari?');
		        });
				$('#btn-confirm-delete').on('click', function(e) {
					$.ajax({
						type: "POST",
						url: req + 'DeleteArticol',
						dataType: "json",
						context: this,
						data: {articolid: $('#articolid').val()},
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$('#gridArticole').DataTable().ajax.reload();
				        	}
				        	else {
				        		alert(responseText.msg);
				        	}
				        }
					});	
				    $('#confirm-delete').modal('hide');
				});				
				$('#confirm-delete').modal();
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
			return false;
		}
	})
	
	
	function detaliiArticol(id) {		
		$.ajax({  
	        type: "POST",  
	        url: req + 'getArticol',
	        context: this,
	        data: {articolid: id, ext_articolid: $('#ext_articolid').val()},
	        success: function (responseText){	
	        	resetareForm('ArticoleForm');
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {        		
		            $.each(obj.rows, function (field, value) {		            	
		            	$('#' + field).val( value );		            	
		            });
		            //$('#gridDetArticole').dataTable().fnClearTable();
		            //if (obj.data.length > 0) $('#gridDetArticole').dataTable().fnAddData(obj.data);
		            $('#gridDetArticole').DataTable().ajax.reload();
	        	}
	        }
	    }); 
	}
	
	function loadGridDepozite(){
		//datatable
		var dataDetTable = $('#gridDepozite').DataTable({       
			"processing": true,
	        "serverSide": true,     
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        //"data": [],      
	        "ajax":{
	        	url : req + 'loadGridDepozite',
	            type: "POST",
		        data: function(d) {
		            d.articolid = $("#articolid").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(40),
	        "scrollX": false,
	        "dom": 'ZBrtiS',
	        "responsive": false,
	        "autoWidth": true,
	        "colReorder": true,
	        "columns": [
	            {"data": "depozit"},
	            {"data": "cant"}    
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				//{ "bSearchable": false, "aTargets": [] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2,3]},
				{ "className": "dt-body-right", "targets": [1]},
				//{"width": "50px", "targets": [0]},
				//{"bVisible": false, "aTargets": [0,1]}, 
				//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
			],
			"columnDefs": [
	           //{"width": "10%", "targets": [0,1,2] },
	           //{"visible": false, "searchable": false, "targets": [0,3,4]},
	           //{ responsivePriority: 1, targets: 0 },
	           //{ responsivePriority: 2, targets: 1 }
	        ],
	        "order": [
	            [0, "asc"]
	        ],
	        "buttons": [
	        ]
	    });
	}
	
	
	function loadGridDetArticole(){
		//datatable
		var dataDetTable = $('#gridDetArticole').DataTable({       
			"processing": true,
	        "serverSide": true,     
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        //"data": [],      
	        "ajax":{
	        	url : req + 'loadGridDetArticol',
	            type: "POST",
		        data: function(d) {
		            d.art_det_parent = $("#articolid").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(40),
	        "scrollX": true,
	        "dom": 'ZBrtiS',
	        "responsive": false,
	        "autoWidth": true,
	        "colReorder": true,
	        "columns": [
	            {"data": "art_det_id"},
	            {"data": "art_det_child"}, 
	            {"data": "art_det_ext_articolid"},
	            {"data": "art_det_denumire"},
	            {"data": "art_det_cant"},
	            {"data": "art_det_pretEuro"},
	            //{"data": "cod_ext"},
	            //{"data": "cod_int"},                        
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				{ "bSearchable": false, "aTargets": [] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2,3]},
				{ "className": "dt-body-right", "targets": [0,1,4,5]},
				//{"width": "50px", "targets": [0]},
				{"bVisible": false, "aTargets": [0,1]}, 
				//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
			],
			"columnDefs": [
	           //{"width": "10%", "targets": [0,1,2] },
	           //{"visible": false, "searchable": false, "targets": [0,3,4]},
	           //{ responsivePriority: 1, targets: 0 },
	           //{ responsivePriority: 2, targets: 1 }
	        ],
	        "order": [
	            [0, "asc"]
	        ],
	        "buttons": [
	            /*
				{ className: 'btn btn-primary btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga fisa',
					action: function ( e, dt, node, config ) {
				        editDetArticol('add');
				    }
				},
				{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge fisa',
					action: function ( e, dt, node, config ) {
				        editDetArticol('delete');
				    }
				
				}
				*/
	        ]
	    });

		$('#gridDetArticole tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	dataDetTable.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        det_data = dataDetTable.row(this).data();
	        resetareInput('DetArticoleForm');
	        $("#art_det_id").val( det_data['art_det_id'] );
	        $("#art_det_child").val( det_data['art_det_child'] );
	        $("#art_det_ext_articolid").val( det_data['art_det_ext_articolid'] );
	        $("#art_det_denumire").val( det_data['art_det_denumire'] );
	        $("#art_det_cant").val( det_data['art_det_cant'] );
	        $("#art_det_pretEuro").val( det_data['art_det_pretEuro'] );
			//detaliiArticol( $("#articolid").val() );
	    });

	}
	
	
	$('#DetArticol_add').click(function(){
		if ($('#articolid').val() != '') {
				$("#art_det_id").val('');
		        $("#art_det_child").val('');
		        $("#art_det_ext_articolid").val('');
		        $("#art_det_denumire").val('');
		        $("#art_det_pretEuro").val('');	
		}
        else{
        	alert('Nu ati selectat articolul principal!');
        }
	})
	
	$('#DetArticol_save').click(function(){
		var Form = $("#ArticoleForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveArticol',
	        data: Form.serialize(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#articolid").val(obj.articolid);
	        		$("#art_det_id").val(obj.art_det_id);
	        		$('#gridDetArticole').DataTable().ajax.reload();	        		
	        	}
	        }
	    }); 		
	})
	
	$('#DetArticol_delete').click(function(){
		if (!$(this).hasClass('cancel')) {
			if ($('#art_det_id').val()){				
				$("#confirm-delete").on("show.bs.modal", function(e) {
					 $('#confirm-body').html('Doriti stergerea acestei inregistrari?');
		        });
				$('#btn-confirm-delete').on('click', function(e) {
					$.ajax({
						type: "POST",
						url: req + 'DeleteDetArticol',
						dataType: "json",
						context: this,
						data: {art_det_id: $('#art_det_id').val()},
						success: function(responseText){
				        	if(responseText.err != true) {
				        		//$('#gridDetArticole').DataTable().ajax.reload();
				        		$('#gridDetArticole').DataTable().ajax.reload();
				        	}
				        	else {
				        		alert(responseText.msg);
				        	}
				        }
					});	
				    $('#confirm-delete').modal('hide');
				});				
				$('#confirm-delete').modal();
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
			return false;
		}
	})
	
	
	function SearchArticol(){				
		$( "#denumire" ).autocomplete({	
			source: function( request, response ) {	
				$.ajax({
					type: "POST",
					url: req + 'searchArticol',//CuCod',
					dataType: "json",
					data: {search: request.term, tip_det: $('#cat').val()},
					context: this,
					success: function(data) {
						if (data != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.denumire,
									value: item.denumire,
									articolid: item.articolid,
									ext_articolid: item.ext_articolid,
									pretEuro: item.pretEuro,
									um: item.um
								}
							}))
						};
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {	
				$("#articolid").val( ui.item.articolid );
				$("#ext_articolid").val( ui.item.ext_articolid );
				$.ajax({  
			        type: "POST",  
			        url: req + 'getArticolCuSaga',
			        context: this,
			        data: {articolid: $("#articolid").val(), ext_articolid: $('#ext_articolid').val()},
			        success: function (responseText){	
			        	resetareForm('ArticoleForm');
			        	var obj = jQuery.parseJSON(responseText);
			        	if(obj.err != true) {        		
				            $.each(obj.rows, function (field, value) {		            	
				            	$('#' + field).val( value );		            	
				            });
				            //$('#gridDetArticole').dataTable().fnClearTable();
				            //if (obj.data.length > 0) $('#gridDetArticole').dataTable().fnAddData(obj.data);
				            //$('#gridDetArticole').DataTable().ajax.reload();
			        	}
			        }
			    }); 
				//$("#pretEuro").val( ui.item.pretEuro );
				//$("#um").val( ui.item.um );

			},
			change: function(event,ui)	{
		        if (ui.item==null)	{
		            //$(this).val('');
		            $("#articolid").val('');
		            //$(this).focus();
		        }	        
		    }		 
		});	
	}
	
	function SearchDetArticol(){				
		$( "#art_det_denumire" ).autocomplete({	
			source: function( request, response ) {	
				$.ajax({
					type: "POST",
					url: req + 'searchArticol',
					dataType: "json",
					data: {search: request.term, tip_det: $('#cat').val()},
					context: this,
					success: function(data) {
						if (data != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.denumire,
									value: item.denumire,
									articolid: item.articolid,
									ext_articolid: item.ext_articolid,
									pretEuro: item.pretEuro,
									um: item.um
								}
							}))
						};
					}
				});	
			},	
			minLength: 3,
			select: function( event, ui ) {	
				$("#art_det_child").val( ui.item.articolid );
				$("#art_det_ext_articolid").val( ui.item.ext_articolid );
				$("#art_det_pretEuro").val( ui.item.pretEuro );
				$("#art_det_um").val( ui.item.um );
				$("#art_det_cant").val('1');

			},
			change: function(event,ui)	{
		        if (ui.item==null)	{
		            //$(this).val('');
		            //$("#art_det_id").val('');
			        $("#art_det_child").val('');
			        $("#art_det_ext_articolid").val('');
			        //$("#art_det_denumire").val('');
			        //$("#art_det_pretEuro").val('');	
			        //_log('ceva');
		        }        
		    }		 
		});	
	}
	
	function loadGridArtSn(){
		//datatable
		var dataDetTable = $('#gridArtSn').DataTable({       
			"processing": true,
	        "serverSide": true,     
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        //"data": [],      
	        "ajax":{
	        	url : req + 'loadGridArtSnUnit',
	            type: "POST",
		        data: function(d) {
		            d.art_sn_articolid = $("#articolid").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(80),
	        "scrollX": true,
	        "dom": 'ZBrtiS',
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": false,
	        "columns": [
	        	{title: "nr", data:"no", sortable:false, bSearchable: false},
	            {title: "serie", data: "art_sn_serie"},
	            {title: "rezervari", data: "rezervari", className:"col-wrap", width:"50%"},
	            {title: "cant", data: "cant"},
	            {title: "depozit", data: "depozit", sortable:true},
	            {title: "furtune", data: "furtune", sortable:false},
	            {title: "aspiratie", data: "aspiratie", sortable:false},
	            {title: "culoare", data: "culoare", sortable:false},
	            {title: "explicatii", data: "art_sn_explicatii"},   
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [4,5,6,7] },
				//{ "bSearchable": false, "aTargets": [4,5,6,7] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2,3]},
				//{ "className": "dt-body-right", "targets": [0,1,4,5]},,
				//{"bVisible": false, "aTargets": [0,1,3,7]}, 
			],
	        "order": [
	            [1, "desc"]
	        ],	       
	        "buttons": []
	    });
		
		dataDetTable.on( 'order.dt search.dt', function () {
			dataDetTable.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
	            cell.innerHTML = i+1;
	        } );
	    } ).draw();
	}
	
	$( "#furnizor" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: web_path + lang + '/articole/ajax/searchFurnizor', //url: req + 'searchMatMan',
				dataType: "json",
				data: {search_key: request.term},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.furnizor,
								value: item.furnizor,
								id: item.furnizorid								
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
			$('#gridArticole').DataTable().ajax.reload();
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#furnizorid").val('');
	        }	        
	    }		 
	});	
	
	$('#furnizor').bind('keyup', function(e) {
		$("#furnizorid").val('');
    }); 
	
	
	function loadGridRezervari(){
		//datatable
		var dataDetTable = $('#gridRezervari').DataTable({       
			"processing": true,
	        "serverSide": true,     
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        //"data": [],      
	        "ajax":{
	        	url : req + 'loadGridRezervari',
	            type: "POST",
		        data: function(d) {
		            d.articolid = $("#articolid").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(80),
	        "scrollX": true,
	        "dom": 'ZBrtiS',
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": false,
	        "columns": [
	            {title: "Comanda", data: "comandaid", visible:true},
	            {title: "Instalare", data: "instalare", visible:true},
	            {title: "Cant", data: "cant",className: "dt-body-right"},
	            {title: "Serie", data: "serie"},
	            {title: "Detalii", data: "unit"},
	            {title: "Observatii", data: "observatii", visible:false},
	            {title: "Angajat", data: "angajat", sortable:true}
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [4,5,6,7] },
				//{ "bSearchable": false, "aTargets": [4,5,6,7] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2,3]},
				//{ "className": "dt-body-right", "targets": [0,1,4,5]},,
				//{"bVisible": false, "aTargets": [0,1,3,7]}, 
			],
	        "order": [
	            [0, "desc"]
	        ],	       
	        "buttons": []
	    });

	
	}