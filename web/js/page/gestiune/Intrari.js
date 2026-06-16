var data, det_data;
var editor;

$(document).ready(function(){
	
	$('#catid_search, #prod_search').change(function(){
		$('#gridIntrari').DataTable().ajax.reload();
	});
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#data_intrare").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );
	$("#date_from_mag, #date_to_mag").datepicker({dateFormat: 'dd.mm.yy'});
	
	$(".tab.disabled>a").on("click", function(e) {
        e.preventDefault();
        return false;
    })
		
	loadGridIntrari();
	loadGridIntrariDet();
	loadGridMagazie();
	SearchArticol();
	//SearchDetArticol();
	FilterArticol();
	
	$('#art_det_denumire').on('keyup', function(e){
	    if (e.which == 27) {
	        e.preventDefault();
			$("#art_det_id").val('');
	        $("#art_det_child").val('');
	        $("#art_det_ext_articolid").val('');
	        $("#art_det_denumire").val('');
	        $("#art_det_pretEuro").val('');	
	    }
	});
	
	$('#tab_magazie').click(function(){
		$('#gridMagazie').DataTable().ajax.reload();      
	});
	
	$('#date_from_mag, #date_to_mag, #column_search, #transferuri').change(function(){
		$('#gridMagazie').DataTable().ajax.reload();
	});
	
});

function calcDataTableHeight(val) {
	return $(window).height() * val / 100;
}

function loadGridIntrari(){
	//datatable
	var dataTable = $('#gridIntrari').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadgridIntrari',
            type: "POST",
	        data: function(d) {
	        	d.date_from = $("#date_from").val(),
	        	d.date_to = $("#date_to").val()
	        },
	        "deferRender": true
        },
        "scrollY": calcDataTableHeight(70),
        "scrollX": true,
        "dom": 'ZBf<"#toolbar_intrari">rtiS',
        "deferRender": true,
        "responsive": false,
        "autoWidth": true,
        "colReorder": false,
        "columns": [
            {title:"Intrareid", data: "intrareid"},
            {title:"Data", data: "data_intrare"},
            {title:"Receptie", data: "data_receptie"},
            {title:"Nir", data: "nir"},
            {title:"Factura", data: "factura"},
            {title:"Gest", data: "gestiune"}, 
            {title:"Furnizor", data: "furnizor"},
            {title:"Furnizorid", data: "furnizorid","bVisible": false}
        ],
        "aoColumnDefs": [
			//{ "bSortable": false, "aTargets": [9] },
			//{ "bSearchable": false, "aTargets": [] },
			//{ "bAutoWidth": false, "aTargets": [1]},
			//{ "className": "dt-body-center", "targets": [2,3]},
			//{ "className": "dt-body-right", "targets": []},
			//{"width": "50px", "targets": [0]},
			//{"bVisible": false, "aTargets": [3,5,6,7]}, 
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
        	/*
			{ className: 'btn btn-primary btn-success btn-sm', text:'Import din SAGA', titleAttr: 'Import SAGA',
				action: function ( e, dt, node, config ) {
			        importIntrariSaga();
			    }
			},
			{ className: 'btn btn-primary btn-success btn-sm', text:'Import Nir', titleAttr: 'Import Nir',
				action: function ( e, dt, node, config ) {
			        importNirSaga();
			    }
			},
			*/
			{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
				action: function ( e, dt, node, config ) {
			        editIntrari('add');
			    }
			},
			{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
				action: function ( e, dt, node, config ) {
					editIntrari('edit');
			    }				
			},
			{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
				action: function ( e, dt, node, config ) {
					editIntrari('delete');
			    }				
			},
        ],
        initComplete: function(){ 
        	$('#gridIntrari_filter input').unbind();
            $('#gridIntrari_filter input').bind('keyup', function(e) {
                if(e.keyCode == 13) {
                    dataTable.search( this.value ).draw();
                }
            }); 
        	$('#selector_intrari').appendTo( $('#toolbar_intrari') );
        }      
    });

	$('#gridIntrari tbody').on('click', 'tr', function () {			
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
        	dataTable.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }			
        data = dataTable.row(this).data();

        $("#intrareid").val( data['intrareid'] );
        $("#furnizor").val( data['furnizor'] );
        $("#furnizorid").val( data['furnizorid'] );
        $("#data_intrare").val( data['data_intrare'] );
        $("#factura").val( data['factura'] );
        $("#tip").val( data['tip'] );

        
        $('#gridIntrariDet').DataTable().ajax.reload();        
        //detaliiArticol( $("#articolid").val() );		
    });
}

$('#importIntrariSaga').on('click', function () {	
	importIntrariSaga();
});

$('#importNirSaga').on('click', function () {	
	importNirSaga();
});

$('#importArticole').on('click', function () {	
	importArticole();
});

	function getIntrare(id) {		
		$.ajax({  
	        type: "POST",  
	        url: req + 'getIntrare',
	        context: this,
	        data: {
	        	intrare_id: id, 
	        },
	        success: function (responseText){	        	
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {        		
		            $.each(obj.rows, function (field, value) {		            	
		            	$('#' + field).val( value );		            	
		            	if (field == 'art_sn_explicatii' && value != ''){
		            		$("#furtune").val( value['furtune'] );
		    	        	$("#aspiratie").val( value['aspiratie'] );
		    	        	$("#culoare").val( value['culoare'] );
		    	        	$("#explicatii").val( value['explicatii'] );
			            }
		            });
		            $('#depozit').selectpicker('refresh').selectpicker('render');
		            $('#modal_intrare').modal('show');
	        	}
	        }
	    }); 
	}	
	
	
	function editIntrari(mode){
		if (mode == 'add'){
			resetareInput('IntrariForm');
			$('#gridIntrari').find('.trSelected').removeClass('trSelected');
			$('#modal_intrare').modal('show');
			resetareForm('IntrariForm');
			$("#tip").val('2');
		}		
		if (mode == 'edit') {		
			if ($('#intrareid').val() != '') {
				if ($('#tip').val() == '2' ) {
					$('#modal_intrare').modal('show');			
				}
				else {
					alert('Nu puteti modifica aceasta inregistrare.');
					return false;
				} 
				//$('#modal_intrare').modal('show');			
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
			
		}		
		if (mode == 'delete') {
			if ($('#intrareid').val()){
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'deleteIntrari',
						dataType: "json",
						context: $('#IntrariForm'),
						data: "intrareid=" + $('#intrareid').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$('#gridIntrari').DataTable().ajax.reload();
				        		$('#gridIntrariDet').DataTable().ajax.reload();
				        		$('#intrareid').val('');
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
		if (mode == 'copy') {
			getIntrareDet( $("#intrare_id").val() );
			//$('#intrare_det_id').val('caca');
			//$('#modal_intrare_det').modal('show');
		
		}
	}
	
	$('#IntrariForm_save').click(function(){
		var Form = $("#IntrariForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveIntrari',
	        //context: this,
	        context: $('#IntrariForm'),
	        data: Form.serialize()+'&intrareid=' + $('#intrareid').val(),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#gridIntrari").DataTable().ajax.reload();
	        		$("#intrareid").val(obj.intrareid);
	        		$('#modal_intrare').modal('hide');
	        	}
	        }
	    });
	})



	function loadGridIntrariDet(){		
		//datatable
		var dataTableDet = $('#gridIntrariDet').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridIntrariDet',
	            type: "POST",
		        data: function(d) {
		        	d.intrareid = $("#intrareid").val(),
		            d.catid_search = $("#catid_search").val(),
		            d.prod_search = $("#prod_search").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(65),
	        "scrollX": true,
	        "dom": 'ZBf<"#toolbar_intrari_det">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": true,
	        "colReorder": false,
	        "columns": [
	        	{title:"Id", "data":"intrare_det_id", 'checkboxes': {
		               'selectRow': false
		            }
		        },
	            {title:"Det_id", "data": "intrare_det_id", "visible":false, "bSearchable": false, "width":"50px", "className": "dt-body-right"},
	            {title:"Articolid","data": "articolid", "visible":true, "width":"50px", "className": "dt-body-right"}, 
	            {title:"Cod SAGA", "data": "ext_articolid", "visible":true, "width":"50px", "className": "dt-body-right"},
	            {title:"Denumire", "data": "denumire", "visible":true, "width":"200px"},
	            {title:"Cant.", "data": "cant", "width":"50px", "className": "dt-body-right"}, 
	            {title:"NIR", "data": "cant_nir", "width":"50px", "className": "dt-body-right"}, 
	            {title:"Depozit", "data": "depozitName", "width":"50px", "bSearchable": false, "className": "dt-body-center"},
	            {title:"depozitid", "data": "depozit", visible:false, "bSearchable": false},
	            {title:"Serie","data": "serie", "className": "dt-body-right"}
	            /*
	            {
	                "data": "intrare_det_id",
	                "targets": -1,
	                "bSortable": false,
	                //"mRender": function (o) {return '<i class="ui-tooltip fa fa-pencil" style="font-size: 22px;" data-original-title="Edit"></i><i class="ui-tooltip fa fa-trash-o" style="font-size: 22px;" data-original-title="Delete"></i>'; }
	                "mRender": function (o) {
	                	var buttons = '';
	                	buttons += '<button class="btn btn-danger btn-sm copy" type="button"><i class="fa fa-copy copy"></i></button>';
	                	//buttons += '<div class="dt-buttons">';
	                	//buttons += '<a class="dt-button btn btn-success btn-outlines btn-sm" tabindex="0" aria-controls="gridIntrariDet" href="#" title="Adauga"><span><i class="fa fa-copy"></i></span></a>';
	                	//buttons += '<a class="dt-button btn btn-primary btn-outlines btn-sm" tabindex="0" aria-controls="gridIntrariDet" href="#" title="Salveaza"><span><i class="fa fa-save fa-lg"></i></span></a>';
	                	//buttons += '<a class="dt-button btn btn-danger btn-outlines btn-sm" tabindex="0" aria-controls="gridIntrariDet" href="#" title="Sterge"><span><i class="fa fa-times fa-lg"></i></span></a>';
	                	//buttons += '</div>';

	                	//return buttons;
	                }
	            }
	            */
            ],	
            /*
            "drawCallback": function (settings) {
                var api = this.api(), data;
                var rows = api.rows({page: 'current'}).nodes();
                var last = null;
                api.column(1, {
                    page: 'current'
                }).data().each(function (group, i) {
                    if (last !== group) {
                        $(rows).eq(i).before(
                        $("<tr></tr>", {
                            "class": "group_head",
                            "data-id": group
                        }).append($("<td></td>", {
                            //"colspan": 2,
                       	 "id": "denumire" + group,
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
                    $("#denumire" + val.articolid).text(val.denumire);
                    $("#cant" + val.articolid).text(parseFloat($("#cant" + val.articolid).text()) + parseFloat(val.cant));
                    $("#comis" + val.articolid).text((parseFloat($("#comis" + val.articolid).text()) + parseFloat(val.comision)).toFixed(2));
                    $("#val" + val.articolid).text((parseFloat($("#val" + val.articolid).text()) + parseFloat(val.valoare)).toFixed(2));
                });
            },
            */
            /*
            "select": {
                "style": "multi"
             },
             */
	        "aoColumnDefs": [
				{ "bSortable": false, "aTargets": [0,1,2,3,4,5,6,7] },
				//{ "bSearchable": false, "aTargets": [] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [5]},
				//{ "className": "dt-body-right", "targets": [1,2,4]},
				//{"width": "50px", "targets": [0]},
				//{"bVisible": false, "aTargets": [0,6]}, 
			],
	        "order": [
	        	[2, "asc"], [1, "asc"]
	        ],
	        "buttons": [
	        	{className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>Multiple', titleAttr: 'trimite',
	        		action: function ( e, dt, node, config ) {
						var ids = [];
	
						var dataTableCD = $('#gridIntrariDet').DataTable();
						var rows = $( dataTableDet.$('input:checked').map(function () {
							var rw = $(this).closest('tr');
							ids.push(dataTableDet.row(rw).data()['intrare_det_id']);
							$('#ids').val(ids);
						}));
						//_log(ids);
						
						if (ids.length > 1){
							//resetareForm('BatchProcessForm');
							$('#modal_BatchProcess').modal('show');
						}
						else{
							alert('Selectati mai mult de o inregistrare.');
							return false;
						}						
				    }	
				},
				{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
					action: function ( e, dt, node, config ) {
				        editIntrariDet('add');
				    }
				},
				{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
					action: function ( e, dt, node, config ) {
						editIntrariDet('edit');
				    }				
				},
				{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
					action: function ( e, dt, node, config ) {
						editIntrariDet('delete');
				    }				
				},
				{ extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
		    	  filename: 'Detalii NIR',
		    	  title: '*',
		    	  action: newExportAction
		        }
	        ],	        
			initComplete: function(){
				$('#gridIntrariDet_filter input').unbind();
	            $('#gridIntrariDet_filter input').bind('keyup', function(e) {
	                if(e.keyCode == 13) {
	                    dataTableDet.search( this.value ).draw();
	                }
	            }); 
				//$('#selector_intrari_det').appendTo( $('#toolbar_intrari_det') );
			}      
	    });
	
		$('#gridIntrariDet tbody').on('click', 'tr', function () {	
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	dataTableDet.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        data = dataTableDet.row(this).data();
	        
	        resetareForm('IntrariDetForm');
	        
	        $("#intrare_det_id").val( data['intrare_det_id'] );
	        $("#articolid").val( data['articolid'] );
	        
	        //getIntrareDet( $("#intrare_det_id").val() );	        	
	        /*
	        if ($(event.target).hasClass('copy')){
	        	//alert('copy');
	        	_log('copy');
	        	//editIntrariDet('edit');
	        	//$('#modal_intrare_det').modal('show');
	            //$("#intrare_det_id").val('cacat');
	            //$("#art_sn_id").val('cacat');
	        	editIntrariDet('copy');
	        }
	        */
	    });
		
		
	}
	
	$('#BatchProcessForm_save').click(function(){
		var Form = $("#BatchProcessForm");
		$(this).prop('disabled', true);
		$.ajax({  
	        type: "POST",  
	        url: req + 'BatchProcessIntrari',
	        context: this,
	        //data: {intrari_ids: ids},
	        data: Form.serialize(),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		var table = $('#gridIntrariDet').DataTable();
	                //table.$("input[type=checkbox]").prop("checked", false);
	                //$('input', table.cells().nodes()).prop('checked',false); 
	        		//table.rows('.selected').deselect();
	        		//$('.dt-checkboxes').prop('checked', false);
	        		$("#gridIntrariDet").DataTable().ajax.reload();
	        		$('.dt-checkboxes-select-all').click();
	        		$('#modal_BatchProcess').modal('hide');
	        		resetareForm('BatchProcessForm');
	        	}
	        }
	    });
	})
	
	/*
	$('#gridIntrariDet tbody').on( 'click', 'button', function () {
	//function DuplicateRow(){
		_log('button');
		var dataTableDet = $('#gridIntrariDet').DataTable();
        var data = dataTableDet.row( $(this).parents('tr') ).data();
        _log(dataTableDet);
        alert( data['articolid'] +"'s salary is: "+ data['denumire'] );
        //resetareForm('IntrariDetForm');
        //getIntrareDet( data['intrare_det_id'] );
		editIntrariDet('edit');
        $("#intrare_det_id").val('');
    });
    */
	
	
	
	function getIntrareDet(id) {	
		if(id > 0){
			var depozit_val = '';
			
			$.ajax({  
		        type: "POST",  
		        url: req + 'getIntrareDet',
		        context: this,
		        data: {
		        	intrare_det_id: id, 
		        },
		        success: function (responseText){	        	
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {        		
			            $.each(obj.rows, function (field, value) {		            	
			            	$('#' + field).val( value );	
			            	if (field == 'art_sn_serie') $('#serie').text( value );
			            	if (field == 'depozit') depozit_val = value;
			            	if (field == 'art_sn_explicatii' && value != ''){
			            		$("#furtune").val( value['furtune'] );
			    	        	$("#aspiratie").val( value['aspiratie'] );
			    	        	$("#culoare").val( value['culoare'] );
			    	        	$("#explicatii").val( value['explicatii'] );
				            }
			            });	
		        	}
		        }
		    }); 
			
			$.ajax({
				type: "POST",
				url: req + 'searchDepozit',
				dataType: "json",
				data: {articolid: $('#articolid').val()},
				context: this,
				success: function(response) {
					$('#existente').empty();
					$('#depozite').remove( "#existente" );
					if (response.err != true) {					
						var len = Object.keys(response.data).length;
						if (len > 0){
							var text_depozite = "<optgroup id='existente' class='existente' label='Depozite' >";							
							$.each(response.data, function(key, value) {
								var selected = (key == depozit_val) ? 'selected' : '';
								text_depozite += '<option value = "'+key+'" '+ selected +'>'+value+'</option>';
							});
							text_depozite += '</optgroup>';
							$('#depozit').prepend(text_depozite);
						}						
						$('#depozit').selectpicker('refresh');
					};
				}
			});	

            //visibleTabs();
            $('#modal_intrare_det').modal('show');
			loadReclamatii();
			//loadDezmembrari();
            //$('#depozit').selectpicker('refresh').selectpicker('render');
		}
	}	
		
	function visibleTabs(){
		$('.tab').removeClass('hidden');
		$('.tab_pane').removeClass('active');
		if($("#tip").val() == 2){
			$('.tab_det_0').addClass('hidden');
			$('#tab_det_1, .tab_det_1').addClass('active');
			loadReclamatii();
			//loadDezmembrari();
		}
		else{
			$('.tab_det_1, .tab_det_2').addClass('hidden');
			$('#tab_det_0, .tab_det_0').addClass('active');
		}
	}
	
	function editIntrariDet(mode){
		if (mode == 'add'){
			if ($('#intrareid').val() != '') {
				resetareInput('IntrariDetForm');
				$('#gridIntrariDet').find('.trSelected').removeClass('trSelected');				
				resetareForm('IntrariDetForm');
				//visibleTabs();
				$('#modal_intrare_det').modal('show');
				loadReclamatii();
				//loadDezmembrari();
				
				$("#cod_ext").text('');
	            $("#stoc").text('');
	            $("#serie").text('');
	            $('#existente').empty();
				$('#depozite').remove( "#existente" );
				$('#depozit').selectpicker('refresh').selectpicker('render');
			}
			else {
				alert('Nu ati selectat nici o intrare pentru adaugare');
				return false;
			}
		}		
		if (mode == 'edit') {	
			
			getIntrareDet( $("#intrare_det_id").val() );
			
			if ($('#intrareid').val() != '' && $('#intrare_det_id').val() != '' ) {
				//$('#modal_intrare_det').modal('show');			
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}		
		if (mode == 'delete') {
			if ($('#intrare_det_id').val()){
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'deleteDetIntrari',
						dataType: "json",
						context: $('#IntrariDetForm'),
						data: "intrare_det_id=" + $('#intrare_det_id').val() + "&art_sn_id=" + $('#art_sn_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$('#gridIntrariDet').DataTable().ajax.reload();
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
		if (mode == 'copy') {
			getIntrareDet( $("#intrare_det_id").val() );
			$('#intrare_det_id').val('caca');
			//$('#modal_intrare_det').modal('show');
			//_log('log2');			
		}
	}
	
	$('#IntrariDetForm_save').click(function(){
		var Form = $("#IntrariDetForm");		
		var addArticol = false;
		
		if ($('#articolid').val() == '' && $('#denumire').val() != ''){
			if(confirm('Acest articol nu exista.\n\Doriti adaugarea lui ?')){
				var addArticol = true;
			}
			else{
				return false;
			}
		}
		
		if ( $('#det_furnizorid').val() != $('#furnizorid').val() ){			
			if(!confirm('Articolul nu apartine furnizorului '+$('#furnizor').val()+'.\n\Doriti continuarea operatiunii ?')){
				return false;
			}
		}
		
		
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveDetIntrari',
	        //context: this,
	        context: $('#IntrariDetForm'),
			data: Form.serialize()+'&intrareid=' + $('#intrareid').val() + '&furnizorid=' + $('#furnizorid').val() + '&addArticol=' + addArticol,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#gridIntrariDet").DataTable().ajax.reload();
	        		$("#comanda_det_id").val(obj.comanda_det_id);
	        		$('#modal_intrare_det').modal('hide');
	        		resetareForm('IntrariDetForm');
	        	}
	        }
	    });
		
		
	})

	
	
	
	function loadGridMagazie(){
		//datatable
		var dataTableMag = $('#gridMagazie').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridMagazie',
	            type: "POST",
		        data: function(d) {
		        	d.column_search = $("#column_search").val(),
		        	d.date_from = $("#date_from_mag").val(),
		        	d.date_to = $("#date_to_mag").val(),
		        	//d.transfer = $("#transfer").is(':checked')
		        	d.transfer = $("#transferuri").val()
		        },
		        dataSrc: function (json){
		            $('.totalOut').text(json.total_out);
		            $('.totalIn').text(json.total_in);
		        	return json.data;
		        },		
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(65),
	        "scrollX": true,
	        "dom": 'ZBf<"#toolbar_magazie">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": false,
	        "columns": [
	        	{title: "Articolid", "data": "articolid", className: "dt-body-right"},
	        	{title: "Saga", "data": "ext_articolid", className: "dt-body-right"},
	        	{title: "Denumire", "data": "denumire", bSearchable: false},
	            {title: "Data", "data": "data", "width":"50px", bSearchable: false},
	            {title: "Document", "data": "document", "width":"50px", bSearchable: false}, 
	            {title: "Tip", "data": "tip", "width":"20px", bSearchable: false}, 
	            {title: "Factura", "data": "factura", "width":"50px", bSearchable: false}, 
	            {title: "Partener", "data": "partener", className:"col-wrap", bSearchable: false}, 
	            {title: "Intrat", "data": "intrat", "width":"50px", className: "dt-body-right", bSearchable: false},
	            {title: "Iesit", "data": "iesit", "width":"50px", className: "dt-body-right", bSearchable: false},
	            {title: "Depozit", "data": "depozitName", "width":"50px", className: "dt-body-center", bSearchable: false},
	            //{title: "Serie", "data": "serie"},
	        ],
			"columnDefs": [
	           //{"width": "10%", "targets": [0,1,2] },
	           //{"visible": false, "searchable": false, "targets": [0,3,4]},
	           //{ responsivePriority: 1, targets: 0 },
	           //{ responsivePriority: 2, targets: 1 }
	        ],
	        "order": [
	            [3, "asc"]
	        ],
	        "buttons": [
	            { extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
	          	  filename: 'Fisa produs',
	          	  title: '*',
	          	  action: newExportAction
	            }
	        ],
	        initComplete: function(){	    		
	        	$('#gridMagazie_filter input').unbind();
	            $('#gridMagazie_filter input').bind('keyup', function(e) {
	                if(e.keyCode == 13) {
	                    dataTableMag.search( this.value ).draw();
	                }
	                if(this.value.length == 0) dataTableMag.search('');
	            });	            
	            $('#selector_magazie').appendTo( $('#toolbar_magazie') );
	        }
	    });
	
		$('#gridMagazie tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	dataTableMag.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        data = dataTableMag.row(this).data();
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
        	return;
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
					url: web_path + lang + '/articole/ajax/searchArticol',
					dataType: "json",
					data: {search_key: request.term, tip_det: $('#cat').val()},
					context: this,
					success: function(data) {
						if (data != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.ext_articolid + ' - ' + item.value + ' - ' + item.stoc + ' buc.',
									value: item.value,
									id: item.id,
									saga: item.ext_articolid,
									stoc: item.stoc,
									pret: item.pret,
									um: item.um,
									garantie: item.garantie,//(item.garantie == 0 || item.garantie == '') ? '' : item.garantie
									furnizorid: item.furnizorid,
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
				$("#cod_ext").text(ui.item.saga);
				$("#ext_articolid").val(ui.item.saga);
				$("#um").text(ui.item.um);
				$("#garantie").val(ui.item.garantie);
				$("#det_furnizorid").val(ui.item.furnizorid);
				
				//searchDepozit($("#articolid").val(), 'depozit');
				
				$.ajax({
					type: "POST",
					url: req + 'searchDepozit',
					dataType: "json",
					data: {articolid: $('#articolid').val()},
					context: this,
					success: function(response) {
						if (response.err != true) {
							$('#existente').empty();
							$('#depozite').remove( "#existente" );

							var len = Object.keys(response.data).length;
							if (len > 0){
								var text_depozite = "<optgroup id='existente' class='existente' label='Depozite' >";							
								$.each(response.data, function(key, value) {
									text_depozite += '<option value = "'+key+'">'+value+'</option>")';
								});
								text_depozite += "</optgroup>";
								$('#depozit').prepend(text_depozite);
							}
							
							$('#depozit').selectpicker('refresh');
						};
					}
				});	
			},
			change: function(event,ui)	{
		        if (ui.item==null)	{
		            $("#articolid").val('');
		            $("#ext_articolid").val('');
		            $("#cod_ext").text('');
		            $("#stoc").text('');
		        }	        
		    }		 
		});		
		
		$( "#denumire" ).bind( "keyup", function() {
			$("#articolid").val('');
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
	
	function importIntrariSaga(){
		$('#gridIntrari_processing').css({display:'block'});
		$.ajax({  
	        type: "POST",  
	        url: req + 'importIntrariSaga',
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridIntrari').DataTable().ajax.reload();
	        		alert('Au fost importate '+obj.import_count+' articole.');
	        		//alert(obj.import_count);
	        	}
	        }
	    }); 
	}
	
	function importArticole(){
		$('#gridIntrari_processing').css({display:'block'});
		$.ajax({  
	        type: "POST",  
	        url: req + 'syncArticoleSaga',
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridIntrari').DataTable().ajax.reload();
	        		alert('Au fost importate '+obj.import_count+' articole.');
	        		//alert(obj.import_count);
	        	}
	        }
	    }); 
	}
	
	function importNirSaga(){
		$('#modal_ImportNir').modal('show');
	}
	
	$('#ImportNirForm_save').click(function(){
		//if($('#nr_nir').val()){
			$.ajax({  
		        type: "POST",  
		        url: req + 'importNirSaga',
		        context: this,
		        data: "nr_nir=" + $('#nr_nir').val() + "&gestiune_import=" + $('#gestiune_import').val(),
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$('#gridIntrari').DataTable().ajax.reload();
		        		alert('Au fost importate '+obj.import_count+' articole.');
		        		//alert(obj.import_count);
		        		$('#modal_ImportNir').modal('hide');
		        	}
		        }
		    }); 
		//};
	})
	
	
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
		        	//d.status_search = "trimis",
		            d.furnizorid = $("#furnizorid").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(60),
	        "scrollX": true,
	        "dom": 'ZB<"#toolbar">rtiS',
	        "deferRender": false,
	        "responsive": false,
	        "autoWidth": true,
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
	
	
	$('#producator').change(function(){
		$('#gridReclamatii').DataTable().ajax.reload();
		//$('#gridDezmembrari').DataTable().ajax.reload();
	})
	
	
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
	
	
	function FilterArticol(){				
		$( "#filter_articolid" ).autocomplete({	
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
				/*
				$("#art_det_child").val( ui.item.articolid );
				$("#art_det_ext_articolid").val( ui.item.ext_articolid );
				$("#art_det_pretEuro").val( ui.item.pretEuro );
				$("#art_det_um").val( ui.item.um );
				$("#art_det_cant").val('1');
				*/
				$('#gridMagazie').DataTable().ajax.reload();

			},
			change: function(event,ui)	{
		        if (ui.item==null)	{
		            //$(this).val('');
		            //$("#art_det_id").val('');
			        //$("#art_det_child").val('');
			        //$("#art_det_ext_articolid").val('');
			        //$("#art_det_denumire").val('');
			        //$("#art_det_pretEuro").val('');	
			        //_log('ceva');
		        }        
		    }		 
		});	
	}
	
	
	$('#PrintCodBare').click(function(){
		if ( $('#inv_id').val() != ''){
			PrintSetup({'type':'cod_bare', 'data':{intrare_det_id : $('#intrare_det_id').val()} });
			return false;
		} else {
			alert('Nu ati selectat nici un produs pentru tiparire cod bare.');
		}
	})
	
	$('#PrintCodBare1').click(function(){
		if ( $('#articolid').val() != ''){
			PrintSetup({'type':'cod_bare', 'data':{articolid : $('#articolid').val()} });
			return false;
		} else {
			alert('Nu ati selectat nici fisa pentru tiparire.');
		}
	})
	
	$('#PrintCeva').click(function(){
		var content = document.getElementById('gridDetArticole_wrapper').innerHTML;
	    var mywindow = window.open('', 'Print', 'height=600,width=800');

	    mywindow.document.write('<html><head><title>Print</title>');
	    mywindow.document.write('</head><body >');
	    mywindow.document.write(content);
	    mywindow.document.write('</body></html>');

	    mywindow.document.close();
	    mywindow.focus()
	    mywindow.print();
	    mywindow.close();
	    return true;
	})
	
	$('#exportDiferenteSagaOnservice').click(function(){			
		$.ajax({
	  		type : "POST",
	  		url: req + 'stocSagaOnservice',
	        success: function (data){
	        	var obj = jQuery.parseJSON(data);
	  			if(obj.err){
	  				alert(obj.msg);
	  			}
	  			else{		  						  			
		  			var $a = $("<a>");
		  		    $a.attr("href",obj.file);
		  		    $("body").append($a);
		  		    $a.attr("download","diferente_Onservice_Saga.xlsx");
		  		    $a[0].click();
		  		    $a.remove();
	  			}
	        }
	  	});			
	})