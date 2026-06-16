$(document).ready(function(){
		
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#data_contract, #end_contract, #data_garantie, #garantie").datepicker({dateFormat: 'dd.mm.yy'});
	$("#data_contract").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );

		
	$( "#obiect" ).bind( "keyup", function() {
		$("#obiectid").val('');
	});
	
	$( "#recall_value").on('keyup', function()	{
		$("#end_contract").datepicker('setDate', '');
		var newdate = ComputeInterval( $("#data_contract").datepicker('getDate'), $("#recall_value").val(), $("#recall_unit").val() );
		if(newdate != false) $("#end_contract").datepicker('setDate', newdate);
	});
	
	$( "#recall_unit" ).on('change', function()	{
		$("#end_contract").datepicker('setDate', '');
		var newdate = ComputeInterval( $("#data_contract").datepicker('getDate'), $("#recall_value").val(), $(this).val() );
		if(newdate != false) $("#end_contract").datepicker('setDate', newdate);
	})
	
	$( "#recall_value_g").on('keyup', function()	{
		$("#data_garantie").datepicker('setDate', '');
		var newdate = ComputeInterval( $("#data_contract").datepicker('getDate'), $("#recall_value_g").val(), $("#recall_unit_g").val() );
		if(newdate != false) $("#data_garantie").datepicker('setDate', newdate);
	});
	
	$( "#recall_unit_g" ).on('change', function()	{
		$("#data_garantie").datepicker('setDate', '');
		var newdate = ComputeInterval( $("#data_contract").datepicker('getDate'), $("#recall_value_g").val(), $(this).val() );
		if(newdate != false) $("#data_garantie").datepicker('setDate', newdate);
	})
	
	
	loadGridContracte();
	loadGridDetContracte();
	SearchClient();
	loadGridFindProduct();
	//SearchContract();
	
	//GetContractSerial('contract');
	
	//var table = $('#gridContracte').DataTable();	 
	//table.columns( [ 0, 1, 2, 3 ] ).visible( false, false );
	//table.columns.adjust().draw( false ); 

});

	function calcDataTableHeight() {
		return $(window).height() * 30 / 100;
	}
	

	$("#data_contract").datepicker({
		dateFormat: 'dd.mm.yy',
		onClose : function() {
		$(this).trigger( 'change' );
			$("#data_garantie, #end_contract").datepicker('setDate', '');
			newdate = ComputeInterval( $(this).datepicker( "getDate" ), $("#recall_value").val(), $("#recall_unit").val() );
			if(newdate != false)  $("#end_contract").datepicker('setDate', newdate);
			newdate_g = ComputeInterval( $(this).datepicker( "getDate" ), $("#recall_value_g").val(), $("#recall_unit_g").val() );
			if(newdate_g != false)  $("#data_garantie").datepicker('setDate', newdate_g);
		}
	});


	function GetContractSerial(doc_type){
		var select = $('.nrcontract').empty();	
		$.ajax({
			type: "POST",
			url: req + 'SerieDocAjax',
			dataType: "json",
			data: {doc_type: doc_type},
			context: this,
			success: function(responseText) {
			    for (var i=0; i<responseText.data.length; i++) {
			        select.append('<option value="' + responseText.data[i] + '">' + responseText.data[i] + '</option>');
			    }
			    if (responseText.data.length == 1) $('#nrcontract').val(responseText.data[0]);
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
	
	
	
	function SearchContract(){				
		$( "#obiect" ).autocomplete({		
			source: function( request, response ) {			
				$.ajax({
					type: "POST",
					url: req + 'searchContract',
					dataType: "json",
					data: {search_key: request.term},
					context: this,
					success: function(data) {
						if (data != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.catName,
									value: item.catName,
									desc: item.obs //valoarea igp
								}
							}))
						};					
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {				
				$("#obiectid").val( ui.item.desc );
			},
			change: function(event,ui)	{
	        if (ui.item==null)	{
	            //$(this).val('');
	            $("#obiectid").val('');
	            //$(this).focus();
	            }
	        }						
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
        $("#pret").val('');
	});	

	function loadGridContracte(){
		//datatable
		var dataTable = $('#gridContracte').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},        
	        "ajax":{
	        	url : req + 'LoadGridContracte',
	            type: "POST",
	        },
	        "scrollY": 250,//calcDataTableHeight(),	           
            "dom": "ZBfrtiS",
            //"dom": "Zlfrtip",
            "deferRender": true,
	        //"responsive": true,
	        //"searching": true,
	        //"ordering": true,
	        //"bPaginate": true,
	        //"autoWidth": false,
            "colReorder": true,
            //"sScrollX": "100%",
	        "columns": [               
                {title:"contractid", data: "contractid",className: "dt-body-right"},
	            {title:"data_contract", data: "data_contract"}, 
	            {title:"Nr. contract", data: "nrcontract"},
	            {title:"Tip contract", data: "tipcontract", bSearchable: false},
	            {title:"Client", data: "client", bSearchable: false},
	            {title:"Adresaid", data: "adresaid", bSearchable: false, bVisible: false},
	            {title:"Adresa", data: "adresa", bSearchable: false},
	            {title:"Localitate", data: "localitate", bSearchable: false},
	            {title:"end_contract", data: "end_contract", bSearchable: false, "visible": true}
	        ],
	        "aoColumnDefs": [ 
			],
			"columnDefs": [
               //{"width": "10%", "targets": [0,1,2] },
               {"visible": false, "searchable": false, "targets": [0,6]},
               { responsivePriority: 1, targets: 0 },
               { responsivePriority: 2, targets: 1 }
            ],        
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
	                    //alert('Custom Button');
	                }
	            }
	            ],	     
	    });
		
		var table = $('#gridContracte').DataTable();
		$('#gridContracte tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();	 
   	        resetareForm('ContractForm');
   	        resetareForm('DetContracteForm');
	        $("#contractid").val( data['contractid'] );	        
			detaliiContract( $("#contractid").val() );    
			$('#gridDetContracte').DataTable().ajax.reload(); 
	    });
		
	}
	
	function detaliiContract(id) {
		$.ajax({  
	        type: "POST",  
	        url: req + 'getContract',
	        context: this,
	        data: 'contractid=' + $("#contractid").val(),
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
	
	
	$('#ContractForm_add').click(function(){
		resetareForm("ContractForm");
		//resetareForm("ContractDetaliiForm");
		$('#adresaid').find('option').remove();
		$('#livrare_adresaid').find('option').remove();
		$('#gridContracte').find('.trSelected').removeClass('trSelected');
		$('#gridDetContracte').DataTable().ajax.reload();
		$('#ContractForm_lucrare').prop("disabled", false);
		//GetContractSerial('contract');
	})
	

	$('#ContractForm_save').click(function(){
		var Form = $("#ContractForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveContract',
	        data: Form.serialize(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridContracte').DataTable().ajax.reload();
	        		$("#contractid").val(obj.contractid);
	        	}	        	
	        }
	    });		
	})


	$('#ContractForm_delete').click(function(){
		if(!$(this).hasClass("cancel")) {
			if ($('#contractid').val()){
				if(confirm('Doriti stergerea acestui contract?')){
					$.ajax({
						type: "POST",
						url: req + 'DeleteContract',
						dataType: "json",
						context: this,
						data: "contractid=" + $('#contractid').val(),
						success: function(responseText){
				        	var obj = jQuery.parseJSON(responseText);
				        	if(responseText.err != true) {
				        		$("#ContractForm").get(0).reset();
				        		$('#gridContracte').DataTable().ajax.reload();
				        		$('#gridDetContracte').DataTable().ajax.reload();
				        	}
				        }
					});	
				}
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
		}
	})

	
	
	function loadGridDetContracte(){
		//datatable
		var dataTable = $('#gridDetContracte').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},       
	        "ajax":{
	        	url : req + 'loadGridDetContracte',
	            type: "POST",
	            data: function(d) {
	                d.contractid = $("#contractid").val()
	            }
	        },
			"scrollY": 400,
	        "scrollX": true,
	        "dom": 'ZBfrtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": true,
	        "columns": [
                {title:"Id", data: "contract_det_id",className: "dt-body-right"},
	            {title:"Articolid", data: "articolid", bSearchable: true, bSortable: false}, 
	            {title:"Denumire", data: "denumire", bSearchable: true},
	            {title:"Serie", data: "serie", bSearchable: true},
	            {title:"Observatii", data: "observatii", bSearchable: false},
	        ],
	        "aoColumnDefs": [
			],
			"columnDefs": [  
               
            ],     
	        "order": [
	            [1, "asc"]
	        ],
	        "buttons": [
				/*
				{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
					action: function ( e, dt, node, config ) {
						editDetContracte('add');
				    }
				},
				{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
					action: function ( e, dt, node, config ) {
				        editDetContracte('edit');
				    }				
				},		
				{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
					action: function ( e, dt, node, config ) {
						editDetContracte('delete');
				    }				
				}
				*/
	        ]

		});
	        
        var table = $('#gridDetContracte').DataTable();
		$('#gridDetContracte tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();
	        $("#contract_det_id").val( data['contract_det_id'] );
	        $("#articolid").val( data['articolid'] );
	        $("#denumire").val( data['denumire'] );
			$("#serie").val( data['serie'] );
			$("#observatii_det").val( data['observatii'] );
	        //$('#gridDetContracte').DataTable().ajax.reload();
	    });
    };
	
		
	
	$('#DetContracteForm_add').click(function(){
		if ($('#contractid').val() != '') {
			//$('#modal_DetContracte').modal('show');				
			resetareForm('DetContracteForm'); 				
            $('#gridDetContracte').find('.trSelected').removeClass('trSelected');
		}
		else {
			alert('Nu ati selectat nici un contract pentru adaugare');
			return false;
		}
	})
	

	$('#DetContracteForm_save').click(function(){
		var addArticol = false;
		//_log('ceva');
		if ($('#contractid').val() == '') {
			alert('Nu ati selectat nici un contract pentru adaugare');
			return false;
		}
		
		if (!$('#articolid').val() && $('#denumire').val() != ''){
			if(confirm('Acest articol nu exista.\n\Doriti adaugarea si comandarea lui ?')){
				var addArticol = true;
				$( "#comanda" ).prop( "checked", true );
			}
		}
		
		var Form = $("#DetContracteForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveDetContract',
	        context: this,
	        data: Form.serialize()+'&contractid=' + $('#contractid').val() + '&addArticol=' + addArticol + '&frecventa=' + $('#frecventa').val() + '&data_contract=' + $('#data_contract').val(),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#gridDetContracte").DataTable().ajax.reload();
	        		$("#contract_det_id").val(obj.comanda_det_id);
	        	}
	        }
	    });
	})


	$('#DetContracteForm_delete').click(function(){
		if(!$(this).hasClass("cancel")) {
			if ($('#contractid').val()){
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'deleteDetaliiContract',
						dataType: "json",
				        context: this,
						data: "contract_det_id=" + $('#contract_det_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$("#ContractDetaliiForm").get(0).reset();
				        		$('#gridDetContracte').DataTable().ajax.reload();
				        	}
				        }
					});
				}
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
		}
	})
	
	
	$('#findProduct').on('click', (function(event){	
    	if ( $('#clientid').val() != ''){	
    		$('#modal_findProduct').modal('show');
    		$('#gridFindProduct').DataTable().search('').draw();
			$('#gridFindProduct').DataTable().ajax.reload();						
		} else {
			alert('Nu ati selectat nici o inregistrare.');
		}
	}));
    
    
	function loadGridFindProduct(){
		var dataTable = $('#gridFindProduct').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridFindProduct',
	            type: "POST",
		         data: function(d) {
		            d.src_comanda = $("#src_comanda").val(),
		            d.clientid = $("#clientid").val()
		        }
	        },
	        "scrollY": "500px",//calcDataTableHeight(),
	        "scrollX": true,
	        //"dom": 'ZBf<"#toolbar">rtiS',
	        "dom": 'ZBrtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": true,
	        "searching": true,
	        "columns": [
				//{title: ' <input type="checkbox" style="width:30px">', data: "selectat", sortable: false, className:"dt-center"},
				{data:"selectat", "className": "comandaid", sortable: false, searchable: false, 'checkboxes': {
		               'selectRow': false
		            }
		        },
	            {title:"Comanda", data: "comanda"},
	            {title:"Data", data: "data"}, 
	            {title:"Factura", data: "factura"},
	            {title:"Data fact.", data: "data_factura"},
	            {title:"Denumire", data: "denumire"},
	            {title:"Cant", data: "cant", className:"dt-body-right"},
	            {title:"Serie", data: "serie"},
	            {title:"Garantie", data: "garantie", className:"dt-body-right"},
	            {title:"Articolid", data: "articolid", className:"dt-body-right"},
	            {title:"Locatie", data: "adresa"},
	            {title:"Comanda_det_id", data: "comanda_det_id", visible: true}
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
	            [1, "desc"]
	        ],
	        "buttons": [		
	           
	        ],
	        initComplete: function(){  
        	$('#selector').appendTo( $('#toolbar') );
        	
        	$('#gridFindProduct_filter input').unbind();
            $('#gridFindProduct_filter input').bind('keyup', function(e) {
                if(e.keyCode == 13) {
                	dataTable.search( this.value ).draw();
                }
            });        
        }      
	        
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
	
	$('#src_comanda').bind('keyup', function(e) {
        if(e.keyCode == 13) {
        	$('#gridFindProduct').DataTable().ajax.reload(); 
        }
    });    
    
    $('#send_in_contract').click(function(){
		var ids = [];
				
			var dataTable = $('#gridFindProduct').DataTable();
			var rows = $( dataTable.$('input:checked').map(function () {
				var rw = $(this).closest('tr');
				ids.push(dataTable.row(rw).data()['comanda']);	
				//$('#comanda_det_ids').val(ids);
				//return false;				
			}));
			
			 
		     if (ids.length > 0){
		    	  $.ajax({
			  		type : "POST",
			  		url: req +'saveDetContractBulk',
			  		dataType: "json",
			  		data: {
						comanda_det_ids: ids, 
						contractid: $('#contractid').val(),
						data_contract: $('#data_contract').val(),
					},
			  		success : function(data) {
			  			//var obj = jQuery.parseJSON(data);	
			  			//fac refresh pe grid detalii
			  			$('#gridDetContracte').DataTable().ajax.reload();
			  			$('#modal_findProduct').modal('hide');
			  		}
			  	});
		      }
		      else {
				alert('Nu ati selectat nici un produs pentru adaugare.');
				return false;
			  }
			  	     
		
		});
	
	
	