var data, det_data, tableInventar;
var table_row;

$(document).ready(function(){

	$('.selectpicker').selectpicker('refresh');
	$('.selectpicker').selectpicker('setStyle', 'btn-sm', 'add');
	$('#depozit').on('change', function(){
		$("#art_sn_depozit").val( $('#depozit').val() ).selectpicker('render');
	})
	
	loadGridInventar();	
	loadGridArtSn();
	loadGridDetArtSn();
	SearchArticol();
	SearchDetArticol();	
	
	$('#art_det_denumire').on('keyup', function(e){
	    if (e.which == 27) {
	        e.preventDefault();
	        resetareForm("InventarForm");
	        /*
			$("#art_det_id").val('');
	        $("#art_det_child").val('');
	        $("#art_det_ext_articolid").val('');
	        $("#art_det_denumire").val('');
	        $("#art_det_pretEuro").val('');	
	        //$(this).val('');
	        */
	    }
	});
	
	$('#depozit_search, #search_furnizor, #inv_m_id').change(function(){
		$('#gridInventar').DataTable().ajax.reload();
	})	
	
});

function calcDataTableHeight(val) {
	return $(window).height() * val / 100;
}

function loadGridInventar(){
	//datatable
	var dataTable = $('#gridInventar').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadGridInventar',
            type: "POST",
	        data: function(d) {
	            d.finalizate = $("#finalizate").is(':checked')
	            d.depozit_search = $("#depozit_search").val()
	            d.furnizorid = $("#search_furnizorid").val()
	            d.inv_m_id = $("#inv_m_id").val()
	        },
	        "deferRender": true
        },
        "scrollY": calcDataTableHeight(80),
        "scrollX": true,
        "dom": 'ZBf<"#toolbar">rtiS',
        "deferRender": true,
        "responsive": false,
        "autoWidth": false,
        "colReorder": false,
        "columns": [
            {title:"articolid", data: "articolid", className: "dt-body-right"},
            {title:"inv_id", data: "inv_id"},
            {title: "Saga", data: "ext_articolid"}, 
            {title: "Denumire", data: "denumire", "width": "150px"},
            {title: "UM", data: "um", "width": "30px","bSortable": false},
            {title: "Total", data: "inv", className: "dt-body-right", "bSortable": false, visible: false},
            {title: "Cant", data: "cant", className: "dt-body-right", "bSortable": false},
            {title: "Stoc", data: "stoc", className: "dt-body-right"},
            {title: "Dep", data: "depozit", className: "dt-body-right", "bVisible": false},
            {title: "Depozit", data: "depozitName"},
            {title: "Cod fur.", data: "cod_ext"},
            {title: "furnizorid", data: "furnizorid","bVisible": false,"bSortable": false},
            {title: "Furnizor", data: "furnizor"},
            {title: "Observatii", data: "observatii","bVisible": true},
        ],
        "aoColumnDefs": [
		],
		"columnDefs": [
           //{"width": "10%", "targets": [0,1,2] },
           //{"visible": false, "searchable": false, "targets": [0,3,4]},
           //{ responsivePriority: 1, targets: 0 },
           //{ responsivePriority: 2, targets: 1 }
        ],
        "createdRow": function ( row, data, index ) {
            if ( data['inv_id'] == null ) {
            	$(row).addClass('inactive');
            }
        },
        "order": [
            [1, "desc"]
        ],
        /*
        "drawCallback": function (settings) {
            var api = this.api(), data;
            var rows = api.rows({page: 'current'}).nodes();
            var last = null;
            api.column(0, {
                page: 'current'
            }).data().each(function (group, i) {
                if (last !== group) {
                    $(rows).eq(i).before(
                    $("<tr></tr>", {
                        "class": "group_head",
                        "data-id": group
                    }).append($("<td></td>", {
                        //"colspan": 2,
                   	 "id": "nume" + group,
                        "class": "pocell",
                        "text": ""//"PO # " + group
                    })).append($("<td></td>", {
                        "id": "cant" + group,
                        "class": "noCount dt-body-center",
                        "text": "0.00"
                    })).append($("<td></td>", {
                        "id": "comis" + group,
                        "class": "noCount dt-body-right",
                        "text": "0.00"
                    })).append($("<td></td>", {
                        "id": "val" + group,
                        "class": "noCount dt-body-right",
                        "text": "0.00"
                    })).prop('outerHTML'));
                    last = group;
                }
                val = api.row(api.row($(rows).eq(i)).index()).data();
                $("#nume" + val.articolid).text(val.nume);
                //$("#cant" + val.articolid).text(parseFloat($("#cant" + val.userid).text()) + parseFloat(val.cant));
                //$("#comis" + val.userid).text((parseFloat($("#comis" + val.userid).text()) + parseFloat(val.comision)).toFixed(2));
                //$("#val" + val.userid).text((parseFloat($("#val" + val.userid).text()) + parseFloat(val.valoare)).toFixed(2));
            });
        },
        */
        "buttons": [
        	/*
			{ className: 'btn btn-primary btn-success btn-sm', text:'Import SAGA', titleAttr: 'Import SAGA',
				action: function ( e, dt, node, config ) {
			        importArticoleSaga();
			    }
			},
			
			{ className: 'btn btn-primary btn-success btn-sm', text:'Export inventar', titleAttr: 'Export inv.',
				action: function ( e, dt, node, config ) {
			        exportInventar();
			    }
			},
			{ className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
				action: function ( e, dt, node, config ) {
			        exportInventar();
			    }
			},
			{ extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
	    	  filename: 'Articole OnService',
	    	  title: '*',
	    	  action: newExportAction
	    	  exportInventar
	        }
	        */
        ],
        initComplete: function(){
        	$('#gridInventar_filter input').unbind();
            $('#gridInventar_filter input').bind('keyup', function(e) {
                if(e.keyCode == 13) {
                    dataTable.search( this.value ).draw();
                }
            });
            $('#selector').appendTo( $('#toolbar') );
        } 
    });

	$('#gridInventar tbody').on('click', 'tr', function () {			
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
        	dataTable.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
            table_row = this;
        }			
        data = dataTable.row(this).data();
        
        resetareForm('InventarForm');
		resetareForm('ArtSnForm');
        
        $("#articolid").val( data['articolid'] );
        $("#inv_id").val( data['inv_id'] );
        $("#ext_articolid").val( data['ext_articolid'] );
        $("#denumire").val( data['denumire'] );
        $("#cant").val( data['cant'] ); 
        $("#um").val( data['um'] ); 
        $("#depozit").val( data['depozit'] ).selectpicker('render');
        $("#cod_ext").val( data['cod_ext'] );
        $("#pret").val( data['pret'] );
        $("#pretEuro").val( data['pretEuro'] );
        $("#furnizorid").val( data['furnizorid'] );
        $("#furnizor").val( data['furnizor'] );
        $("#observatii").val( data['observatii'] );
		//detaliiArticol( $("#articolid").val() );	
        
        $("#art_sn_denumire").val( data['denumire'] );
        $("#art_sn_articolid").val( data['articolid'] );
        $("#art_sn_depozit").val( data['depozit'] ).selectpicker('render');;
        
        $('#gridArtSn').DataTable().ajax.reload();
        $('#gridDetArtSn').DataTable().ajax.reload();
    });

}

	//actiuni 
	$('#importArticoleSaga').click(function(){
		$.ajax({  
	        type: "POST",  
	        url: req + 'importArticoleSaga',
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		//alert('Import finalizat \r Au fost importate '+obj.import_count+' articole.');
	        		alert(obj.import_count);
	        	}
	        }
	    }); 
	})
	
	$('#exportListeInventar').click(function(){
		$.ajax({
	  		type : "POST",
	  		url: req +'exportListaInventar',
	  		data: {
	  				inv_m_id : $("#inv_m_id").val()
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
		  		    $a.attr("download","export_lista_inventar.xlsx");
		  		    $a[0].click();
		  		    $a.remove();
	  			}
	  		}
	  	});
	})
	
	$('#exportInventar').click(function(){
		$.ajax({
	  		type : "POST",
	  		url: req +'exportInventar',
	  		data: {
	  				inv_m_id : $("#inv_m_id").val()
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
		  		    $a.attr("download","export_inventar.xlsx");
		  		    $a[0].click();
		  		    $a.remove();
	  			}
	  		}
	  	});
	})
	
	$('#inventarNou').click(function(){		
		$('#modal_deschidere').modal('show');
	})
	
	$('#newInventar').click(function(){		
		$('.global-overlay').css({"visibility" : "visible"});	
		$.ajax({
	  		type : "POST",
	  		data: {
	  			inv_m_id : $("#inv_m_id").val(),
	  			depozit : $("#depozit_new").val(),
	  			},
	  		url: req + 'NewInventar',
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('.global-overlay').css({"visibility" : "hidden"});
	        		alert(obj.msg);
	        		$('#gridInventar').DataTable().ajax.reload();
	        		$('#inv_m_id').append($('<option value="'+obj.inv_id+'" selected>' + obj.inv_data + '</option>'));
	        	}
	        	else{
	        		alert(obj.msg);
	        		$('.global-overlay').css({"visibility" : "hidden"});
	        	}
	        }
	  	});	
	})	
		
	
	$('#repunereStoc').click(function(){		
		$('#modal_inchidere').modal('show');
	})
	
	$('#inchidereInventar').click(function(){		
		
		if(confirm('Doriti recalcularea stocurilor pentru '+ $('#depozit_inventar :selected').text() +' pe baza inventarului?\r\nVa recomandam ca in prealabil sa exportati datele acestuia.')){
			
			$('.global-overlay').css({"visibility" : "visible"});	
			$.ajax({
		  		type : "POST",
		  		url: req + 'actualizareStocdinInventar',
		  		data: "depozit_inventar= " + $('#depozit_inventar').val() + "&inv_m_id=" + $('#inv_m_id').val(),
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$('.global-overlay').css({"visibility" : "hidden"});
		        		$('#depozit_inventar').val('');
		        		alert(obj.msg);
		        		$('#gridInventar').DataTable().ajax.reload();
		        		$('#modal_inchidere').modal('hide');
		        	}
		        }
		  	});
		}
		else{
			return false;
			
		}			
	})
	
	
	$('#diferenteInventar1').click(function(){		
		$('#modal_diferente').modal('show');
	})
	
	$('#diferenteInventar').click(function(){
			
		$.ajax({
	  		type : "POST",
	  		data: {
	  			inv_m_id : $("#inv_m_id").val(),
	  			depozit : $("#depozit_new").val(),
	  			},
	  		url: req + 'diferenteInventar_general',
	        success: function (data){
	        	var obj = jQuery.parseJSON(data);
	  			if(obj.err){
	  				alert(obj.msg);
	  			}
	  			else{		  						  			
		  			var $a = $("<a>");
		  		    $a.attr("href",obj.file);
		  		    $("body").append($a);
		  		    $a.attr("download","diferente_inventar.xlsx");
		  		    $a[0].click();
		  		    $a.remove();
	  			}
	        }
	  	});	
		
	})


	$('#InventarForm_add').click(function(){
		resetareForm('InventarForm');
		resetareForm('ArtSnForm');
		$('#gridArtSn').DataTable().ajax.reload();
		//$('#gridDetArticole').dataTable().fnClearTable();
	})
	
	$('#InventarForm_save').click(function(){
		var Form = $("#InventarForm");
		
		if (!$('#articolid').val() && $('#denumire').val() != ''){
			if(confirm('Acest articol nu exista.\n\Doriti adaugarea lui ?')){
				var addArticol = true;
			}
			else{
				return;
			}
		}
		
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveArticolInventar',
	        data: Form.serialize() + '&inv_m_id='+$('#inv_m_id').val()+'&addArticol=' + addArticol,
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#articolid").val(obj.articolid);
	        		$("#inv_id").val(obj.inv_id);
	        		//$('#gridInventar').DataTable().ajax.reload();	  
	        		if (obj.add == true){
	        			$('#gridInventar').DataTable().ajax.reload();
	        		}
	        		else{	        		
		        		//working
		        		tableInventar = $('#gridInventar').DataTable();
		        		var idx = tableInventar.row(table_row, 0).index();
		        		tableInventar.$('tr.selectat').removeClass('inactive');
	     		
		                tableInventar.cell(idx,0).data( $('#articolid').val() );
		        		tableInventar.cell(idx,1).data( $('#inv_id').val() );
		        		tableInventar.cell(idx,2).data( $('#ext_articolid').val() );
		        		tableInventar.cell(idx,3).data( $('#denumire').val() );
		        		tableInventar.cell(idx,4).data( $('#um').val() );
		        		tableInventar.cell(idx,5).data( $('#inv').val() );
		        		tableInventar.cell(idx,6).data( parseFloat($('#cant').val()).toFixed(2) );
		        		//tableInventar.cell(idx,5).data( parseFloat(pretEuro).toFixed(2) );	        		
		        		tableInventar.cell(idx,8).data( $('#depozit').val() );
		        		tableInventar.cell(idx,9).data( $('#depozit :selected').text() );
		        		tableInventar.cell(idx,10).data( $('#cod_ext').val() );
		        		tableInventar.cell(idx,11).data( $('#furnizorid').val() );
		        		tableInventar.cell(idx,12).data( $('#furnizor').val() );
	        		}
	        		
	                
	                $('#gridArtSn').DataTable().ajax.reload();
	                $('#gridDetArtSn').DataTable().ajax.reload();

	        	}
	        }
	    });
	})
	
	$('#InventarForm_delete').click(function(){
		if (!$(this).hasClass('cancel')) {
			if ($('#inv_id').val()){				
				$("#confirm-delete").on("show.bs.modal", function(e) {
					 $('#confirm-body').html('Doriti stergerea acestei inregistrari?');
		        });
				$('#btn-confirm-delete').on('click', function(e) {
					$.ajax({
						type: "POST",
						url: req + 'DeleteArticolInventar',
						dataType: "json",
						context: this,
						data: {inv_id: $('#inv_id').val()},
						success: function(responseText){
							$('#gridInventar').DataTable().ajax.reload();		
							$('#gridArtSn').DataTable().ajax.reload();
							resetareForm('InventarForm');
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
	        	resetareForm('InventarForm');
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {        		
		            $.each(obj.rows, function (field, value) {		            	
		            	$('#' + field).val( value );		            	
		            });
		            //$('#gridDetArticole').dataTable().fnClearTable();
		            //if (obj.data.length > 0) $('#gridDetArticole').dataTable().fnAddData(obj.data);
		            $('#gridArtSn').DataTable().ajax.reload();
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
	        	url : req + 'loadGridArtSnInv',
	            type: "POST",
		        data: function(d) {
		            d.art_sn_articolid = $("#articolid").val(),
		            d.inv_id = $("#inv_id").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(30),
	        "scrollX": true,
	        "dom": 'ZBfrtiS',
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": false,
	        "columns": [
	        	/*
	        	{title:"Id", data:"inv_id", sortable:false, 'checkboxes': {
		               'selectRow': false
		            }
		        },
		        */
	        	{data: null,sortable: false, searchable:false, 
	        	       render: function (data, type, row, meta) {
        	                 return meta.row + meta.settings._iDisplayStart + 1;
        	                }  
        	    },
	            {title:"snid", data: "art_sn_id", visible:false},
	            {title:"articolid", data: "art_sn_articolid", visible:false},
	            {title:"serie", data: "art_sn_serie","width": "20%"},
	            {title:"cant", data: "art_sn_cant"},
	            {title:"depozitid", data: "art_sn_depozit", visible:false},
	            {title:"depozit", data: "art_sn_depozitName", sortable:false},
	            {title:"explicatii", data: "art_sn_explicatii","width": "20%"},   
	            {title:"unit", data: "art_sn_unit_text","bSearchable": false},
	            {title:"snid", data: "art_sn_unit", visible:false,"bSearchable": false},
	            {title:"inv_id", data: "inv_id", visible:false,"bSearchable": false},
	        ],
	        "aoColumnDefs": [
				{ "bSortable": false, "aTargets": [4,5,6,7] },
				{ "bSearchable": false, "aTargets": [4,5,6,7] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ className: "dt-body-center", "targets": [2,3]},
				//{ className: "dt-body-right", "targets": [0,1,4,5]},,
				//{"bVisible": false, "aTargets": [0,1,3,7]}, 
			],
	        "order": [
	            [2, "desc"]
	        ],	 
            "select": {
                "style": "multi"
             },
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
	        	{className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-plus fa-sm"></i>  Inventar', titleAttr: 'In inventar',
	        		action: function ( e, dt, node, config ) {
						var ids = [];
						var cant = 0;

						var dataTableDet = $('#gridArtSn').DataTable();
						var rows = $( dataTableDet.$('.selected').map(function () {
							var rw = $(this).closest('tr');
							ids.push(dataTableDet.row(rw).data()['art_sn_id']);
							$('#ids').val(ids);
							cant = cant + parseFloat(dataTableDet.row(rw).data()['art_sn_cant']);
							//_log( dataTableDet.row(rw).data()['art_sn_cant'] );
							$('#cant').val( cant );
						}));
						if (ids.length > 0){
							if($('#inv_id').val() != ''){
								//introduc in inventar seriile
								$.ajax({  
							        type: "POST",  
							        url: req + 'bulkSaveArtSn',
							        data: "inv_id=" + $('#inv_id').val() + "&ids=" + $('#ids').val() + "&depozit=" + $('#depozit').val(),
							        success: function (responseText){
							        	var obj = jQuery.parseJSON(responseText);
							        	if(obj.err != true) {
							        		$('#gridArtSn').DataTable().ajax.reload();	 
							        		
							        		//actualizez si stotalul din gridInventar
							        		tableInventar = $('#gridInventar').DataTable();
							        		var idx = tableInventar.row(table_row, 0).index();
							        		tableInventar.cell(idx,6).data( parseFloat(cant).toFixed(2) );							        		
							        	}
							        }
							    });
							     	
							}
							else{
								alert('Adaugati prima data produsul in inventar, ulterior seriile.');
							}
						}
						else{
							alert('Nu ati selectat nici o serie pentru introducere in inventar.');
							return false;
						}						
				    }	
				},
	        	{ extend: 'print', 
	            	  customize: function ( win ) {
	                    $(win.document.body).find('table').addClass('compact')
	                    $(win.document.body).addClass('print');
	                },
	                className: 'btn btn-outline-dark btn-sm', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
	  		    },
	  		    { extend: 'pdf', className: 'btn btn-outline-success btn-sm', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf'},
	  		    { extend: 'excel', 
	  		    	className: 'btn btn-outline-secondary-secondary btn-sm', 
	  		    	text:'<i class="fa fa-file-excel-o fa-lg"></i>', 
	  		    	titleAttr: 'Descarca Excel',
	  		    	//filename: 'Raport medici_' + $("#print_date_start").val() + '_' + $("#print_date_end").val(),
	  		    	//title: '*',
	  		    	action: newExportAction
	  		   },
	        ],
	        render: function (data, type, row, meta) {
	            return meta.row + meta.settings._iDisplayStart + 1;
	        },
	        /*
			rowCallback: function( row, data ) {
			    if ( data['inv_id'] != '0' ) {
			    	//_log($(this).find("input[type=checkbox]").prop("checked"));
			    	//$(this).find("input[type=checkbox]").prop("checked", true);
			    	$('td:eq(0)', row).find("input[type=checkbox]").prop("checked", true);
			    }
			    else{
			    	$('td:eq(0)', row).find("input[type=checkbox]").prop("checked", false);
			    }
			},
			*/
			createdRow: function (row, data, index) {
				$(row).removeClass('selected');
				//$('td:eq(0)', row).find("input[type=checkbox]").prop("checked", false);
				if ( data['inv_id'] != '0' ) {
			    	//$('td:eq(0)', row).find("input[type=checkbox]").prop("checked", true);
					$(row).addClass('selected');
			    }
				/*
			    else{
			    	//$('td:eq(0)', row).find("input[type=checkbox]").prop("checked", false);
			    	$(row).removeClass('selected');
			    }
			    */
	        }
	    });

		$('#gridArtSn tbody').on('click', 'tr', function () {	
			$(this).toggleClass( "selected" );
			/*
			if ( $(this).hasClass('selected') ) {
	            $(this).removeClass('selected');
	        }
	        else {
	        	//dataDetTable.$('tr.selected').removeClass('selected');
	            $(this).addClass('selected');
	        }	
	        */		
	        det_data = dataDetTable.row(this).data();
	        //resetareInput('DetInventarForm');
	        resetareForm('ArtSnForm');
	        $("#art_sn_id").val( det_data['art_sn_id'] );
	        $("#art_sn_depozit").val( det_data['art_sn_depozit'] ).selectpicker('render');
	        $("#art_sn_serie").val( det_data['art_sn_serie'] );
	        $("#art_sn_explicatii").val( br2nl(det_data['art_sn_explicatii']) );
	        $("#art_sn_articolid").val( det_data['art_sn_articolid'] );
	        $("#art_sn_cant").val( det_data['art_sn_cant'] );
	        $("#ids").val('');
	        
	        if(det_data['art_sn_unit']){
	        	$("#furtune").val( det_data['art_sn_unit']['furtune'] );
	        	$("#aspiratie").val( det_data['art_sn_unit']['aspiratie'] );
	        	$("#culoare").val( det_data['art_sn_unit']['culoare'] );
	        } 
	        
	        $('#gridDetArtSn').DataTable().ajax.reload();
	    });

	}
	
	
	$('#ArtSnForm_add').click(function(){
		if ($('#articolid').val() != '') {
			/*
				$("#art_det_id").val('');
		        $("#art_det_child").val('');
		        $("#art_det_ext_articolid").val('');
		        $("#art_det_denumire").val('');
		        $("#art_det_pretEuro").val('');	
		    */
		    resetareForm('ArtSnForm');
		    $("#art_sn_depozit").val( $('#depozit').val() ).selectpicker('render');
		}
        else{
        	alert('Nu ati selectat articolul principal!');
        }
	})
	
	$('#ArtSnForm_save').click(function(){
		var Form = $("#ArtSnForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveArtSn',
	        data: Form.serialize() + '&art_sn_denumire='+$('#denumire').val() + '&art_sn_articolid='+$('#articolid').val() + '&inv_id='+$('#inv_id').val() + '&art_sn_depozit= ' + $('#depozit').val(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#art_sn_id").val(obj.art_sn_id);
	        		$('#gridArtSn').DataTable().ajax.reload();	        		
	        	}
	        }
	    }); 		
	})
	
	$('#ArtSnForm_delete').click(function(){
		if (!$(this).hasClass('cancel')) {
			if ($('#art_sn_id').val()){				
				$("#confirm-delete").on("show.bs.modal", function(e) {
					 $('#confirm-body').html('Doriti stergerea acestei inregistrari?');
		        });
				$('#btn-confirm-delete').on('click', function(e) {
					$.ajax({
						type: "POST",
						url: req + 'DeleteArtSn',
						dataType: "json",
						context: this,
						data: {art_sn_id: $('#art_sn_id').val()},
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$('#gridArtSn').DataTable().ajax.reload();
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
	
	$('#ArtSnForm_iesit').click(function() {
		if(confirm('Doriti scaderea acestei serii din inventar?')){
			$.ajax({
				type: "POST",
				url: req + 'DeleteArtSn',
				dataType: "json",
				context: this,
				data: {art_sn_id: $('#art_sn_id').val()},
				success: function(responseText){
		        	if(responseText.err != true) {
		        		//$('#gridDetArticole').DataTable().ajax.reload();
		        		$('#gridArtSn').DataTable().ajax.reload();
		        	}
		        	else {
		        		alert(responseText.msg);
		        	}
		        }
			});	
		}
		else{
			return false;
		}
	})
	
	
	
	function loadGridDetArtSn(){
		//datatable
		var dataDetTable = $('#gridDetArtSn').DataTable({       
			"processing": true,
	        "serverSide": true,     
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        //"data": [],      
	        "ajax":{
	        	url : req + 'loadGridDetArtSn',
	            type: "POST",
		        data: function(d) {
		            d.art_sn_id = $("#art_sn_id").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(20),
	        "scrollX": true,
	        "dom": 'ZBrtiS',
	        "responsive": false,
	        "autoWidth": true,
	        "colReorder": false,
	        "columns": [
	            {"data": "art_sn_id","bVisible": false},
	            {"data": "art_sn_articolid","bVisible": false},
	            {"data": "art_sn_parent_articolid","bVisible": false},
	            {"data": "art_sn_denumire","width": "60%"},
	            {"data": "art_sn_serie", "width": "30%"},
	            {"data": "art_sn_cant", "width": "10%", className: "dt-body-right"}
	        ],
	        "aoColumnDefs": [
				{ "bSortable": false, "aTargets": [0,1,2,3] },
				{ "bSearchable": false, "aTargets": [0,1,2,3] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ className: "dt-body-center", "targets": [2,3]},
				//{ className: "dt-body-right", "targets": [0,1,4,5]},,
				{"bVisible": false, "aTargets": [0,1,2]}, 
			],
	        "order": [
	            [0, "asc"]
	        ],
	        "buttons": [
				{ className: 'btn btn-primary btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga fisa',
					action: function ( e, dt, node, config ) {
				        editDetArticol('add');
				    }
				},
				{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
					action: function ( e, dt, node, config ) {
						editDetArticol('edit');
				    }				
				},		
				{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge fisa',
					action: function ( e, dt, node, config ) {
				        editDetArticol('delete');
				    }
				}
	        ]
	    });

		$('#gridDetArtSn tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	dataDetTable.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        det_data = dataDetTable.row(this).data();
	        	        
	        resetareForm('ChildDetForm');
	        $("#child_art_sn_id").val( det_data['art_sn_id'] );	        
	        $("#det_denumire").val( det_data['art_sn_denumire'] );
	        $("#child_articolid").val( det_data['art_sn_articolid'] );
	        $("#child_art_sn_cant").val( det_data['art_sn_cant'] );
	        $("#child_art_sn_serie").val( det_data['art_sn_serie'] );
	        //$("#art_sn_depozit").val( det_data['art_sn_depozit'] );
	        
	    });

	}
	
	
	function editDetArticol(mode){
		if (mode == 'add'){
			if ($('#art_sn_id').val() != '') {
				$('#modal_component').modal('show');
				resetareForm('ChildDetForm');  	            
			}
			else {
				alert('Nu ati selectat nici un articol');
				return false;
			}
		}		
		if (mode == 'edit') {			
			if ($('#art_sn_id').val() != '') {
				$('#modal_component').modal('show');				
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}		
		if (mode == 'delete') {
			if ($('#art_sn_id').val() != ''){				
				$("#confirm-delete").off().on("show.bs.modal", function(e) {
					 $('#confirm-body').html('Doriti stergerea acestei inregistrari?');
		        });
				$('#btn-confirm-delete').on('click', function(e) {
					$.ajax({
						type: "POST",
						url: req + 'deleteDetArtSn',
						dataType: "json",
						context: this,
						data: "child_art_sn_id=" + $('#child_art_sn_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$('#gridDetArtSn').DataTable().ajax.reload();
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
	}
	
	$('#ChildDetForm_save').click(function(){
		var addArticol = false;
		
		if (!$('#child_articolid').val() && $('#det_denumire').val() != ''){
			if(confirm('Acest articol nu exista.\n\Doriti adaugarea lui ?')){
				var addArticol = true;
				//$( "#comanda" ).prop( "checked", true );
			}
			else{
				return;
			}
		}
		
		var Form = $("#ChildDetForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveDetArtSn',
	        data: Form.serialize() + '&art_sn_parent_articolid='+$('#art_sn_id').val()+'&addArticol=' + addArticol + '&inv_id='+$('#inv_id').val(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridDetArtSn').DataTable().ajax.reload();
	        		//$("#schimb_id").val(obj.schimb_id);
	        		$('#modal_component').modal('hide');
	        	}
	        }
	    }); 
	})
	
	
	
	function SearchArticol(){				
		$( "#denumire" ).autocomplete({	
			source: function( request, response ) {	
				$.ajax({
					type: "POST",
					url: req + 'searchArticol',//CuCod',
					dataType: "json",
					data: {search_key: request.term, tip_det: $('#cat').val()},
					context: this,
					success: function(data) {
						if (data != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.ext_articolid + ' - ' + item.value,
									value: item.value,
									articolid: item.id,
									ext_articolid: item.ext_articolid,
									pretEuro: item.pretEuro,
									um: item.um,
									cod_ext: item.cod_ext,
									furnizor: item.furnizor,
									furnizorid: item.furnizorid									
								}
							}))
						};
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {	
				//resetareForm('InventarForm');
				$("#articolid").val( ui.item.articolid );
				$("#denumire").data("old", ui.item.value);
				$("#pretEuro").val( ui.item.pretEuro );
				$("#pret").val( ui.item.pret);
				$("#um").val( ui.item.um );
				$("#ext_articolid").val( ui.item.ext_articolid );
				$("#furnizor").val( ui.item.furnizor );
				$("#furnizorid").val( ui.item.furnizorid );
				$("#listaid").val( ui.item.listaid );
				$("#cod_ext").val( ui.item.cod_ext );
			},
			change: function(event,ui)	{
		        if (ui.item==null)	{
		            //$(this).val('');
		            $("#articolid").val('');
		            //$(this).focus();
		        }	        
		    },
		    open: function(event, ui){
		    	if ($('.ui-autocomplete > li').length == 1) {
		    		$(".ui-menu-item:eq(0)").trigger("click");
		    		return false;
		    	}
		    }
		});	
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
	
	$( "#search_furnizor" ).autocomplete({	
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
			$("#search_furnizorid").val( ui.item.id );//.data("furnizorid", ui.item.id);			
			$("#search_furnizor").data("old", ui.item.value);
			$('#gridInventar').DataTable().ajax.reload();
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#search_furnizorid").val('');	            
	        }	        
	    }		 
	});	
	
	$('#search_furnizor').bind('keyup', function(e) {
		$("#search_furnizorid").val('');
    }); 
	
	
	function SearchDetArticol(){				
		$( "#det_denumire" ).autocomplete({	
			source: function( request, response ) {	
				$.ajax({
					type: "POST",
					url: req + 'searchArticol',//CuCod',
					dataType: "json",
					data: {search_key: request.term, tip_det: $('#cat').val()},
					context: this,
					success: function(data) {
						if (data != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.ext_articolid + ' - ' + item.value + ' - ' + item.furnizor,
									value: item.value,
									articolid: item.id,
									listaid: item.listaid
								}
							}))
						};
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {	
				//resetareForm('ChildDetForm');
				$("#child_articolid").val( ui.item.articolid );
			},
			change: function(event,ui)	{
		        if (ui.item==null)	{
		            $("#child_articolid").val('');
		        }	        
		    }		 
		});	
	}

	$('.PrintCodBare').click(function(){
		if ( $('#inv_id').val() != ''){
			PrintSetup({'type':'cod_bare', 'data':{inv_id : $('#inv_id').val(), serie : $('#art_sn_serie').val()} });
			return false;
		} else {
			alert('Nu ati selectat nici un produs pentru tiparire cod bare.');
		}
	})
	
	
	// String reverse
	String.prototype.reverse =
	function()
	{
	    splitext = this.split("");
	    revertext = splitext.reverse();
	    reversed = revertext.join("");
	    return reversed;
	}
	 
	// function to calculate EAN / UPC checkdigit
	function generateEAN(number)
	{
	    var result = 0;
	    var s = '5940' + number;
	    var rs = s.reverse();
	    for (counter = 0; counter < rs.length; counter++) {
	        result = result + parseInt(rs.charAt(counter)) * Math.pow(3, ((counter+1) % 2));
	    }
	    return s + (10 - (result % 10)) % 10;
	}
	
	$('#TransferDepozit').click(function(){
		if ($("#articolid").val() != '') {
			
			$('#depozit_out').empty();//.append($("<option></option>").attr("value",'').text('-selectati-'));//.selectpicker('refresh');
			$.ajax({
				type: "POST",
				url: req + 'searchDepozit',
				dataType: "json",
				data: {articolid: $('#articolid').val()},
				context: this,
				success: function(response) {
					if (response.err != true) {
						$('#depozit_out').append($("<option></option>").attr("value",'').text('-selectati-'));
						$.each(response.data, function(key, value) {
						     $('#depozit_out').append($("<option></option>").attr("value",key).text(value));
						});
						$('#depozit_out').selectpicker('refresh');
					};
				}
			});	
			
			$('#modal_Transfer').modal('show');			
		}
		else {
			alert('Nu ati selectat nici un articol pentru transfer.');
			return false;
		}
	})
	
	$('#TransferForm_save').click(function(){
		var Form = $("#TransferForm");
		if ($("#articolid").val() != '') {			
			$.ajax({
				type: "POST",
				url: req + 'transferDepozit',
				dataType: "json",
				data: Form.serialize() + '&articolid=' + $('#articolid').val() + '&denumire=' + $('#denumire').val(),
				context: this,
				success: function(response) {
					if (response.err != true) {
						//_log(response.err);
						$('#modal_Transfer').modal('hide');	
						$('#gridInventar').DataTable().ajax.reload();
					};
				}
			});	
		}
		else {
			alert('Nu ati selectat nici un articol pentru transfer.');
			return false;
		}
	})