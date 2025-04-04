$(document).ready(function(){		
	
	loadGridClienti();
	loadGridAdrese();
	//loadGridLucrari();	
	//loadGridSolicitari();	

	
	//$('#gridClienti').find('tbody').addClass('loading');

	/*
	var dtable = $("#gridClienti").dataTable().api();
_log(dtable);
	// Grab the datatables input box and alter how it is bound to events
	$('#gridClienti').find(".dataTables_filter input")
	    .unbind() // Unbind previous default bindings
	    .bind("keyup", function(e) { // Bind our desired behavior
	    	_log('binf');
	        // If the length is 3 or more characters, or the user pressed ENTER, search
	        if(this.value.length >= 3 || e.keyCode == 13) {
	            // Call the API search function
	        	_log('3');
	            dtable.search(this.value).draw();
	        }
	        // Ensure we clear the search if they backspace far enough
	        if(this.value == "") {
	            dtable.search("").draw();
	        }
	        return;
	    });
	 	
	
	var oTable = $("#gridClienti").dataTable().api();
	
	$(document).on('keyup', "input[type='search']", function(){
	    //var oTable = $('#gridClienti').dataTable();
	    //oTable.fnFilter($(this).val());
	    $(this).unbind()
	    .bind("keyup", function(e) { // Bind our desired behavior
	        // If the length is 3 or more characters, or the user pressed ENTER, search
	    	_log($(this).val());
	        if($(this).val().length >= 3 || e.keyCode == 13) {
	        	_log('binf');
	            // Call the API search function
	            oTable.search(this.value).draw();
	        	//oTable.fnFilter($(this).val());
	        }
	        // Ensure we clear the search if they backspace far enough
	        if(this.value == "") {
	            oTable.search("").draw();
	        }
	        return;
	    });
	    
	    //_log($(this).val());
	});
*/
	/*
	// Grab the datatables input box and alter how it is bound to events
	$("#gridClienti_filter").find('input').val('test');
	
	$("#gridClienti .dataTables_filter input")
	    .unbind() // Unbind previous default bindings
	    .bind("input", function(e) { // Bind our desired behavior
	        // If the length is 3 or more characters, or the user pressed ENTER, search
	        if(this.value.length >= 3 || e.keyCode == 13) {
	            // Call the API search function
	            dtable.search(this.value).draw();
	        }
	        // Ensure we clear the search if they backspace far enough
	        if(this.value == "") {
	            dtable.search("").draw();
	        }
	        return;
	    });
	    */
	
});

	function calcDataTableHeight() {
		return $(window).height() * 55 / 100;
	}

	function loadGridClienti(){
		//datatable
		var dataTable = $('#gridClienti').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},
	        //"language": {"processing": "<span class='glyphicon glyphicon-refresh glyphicon-refresh-animate'></span>"},	        
	        "ajax":{
	        	url : req + 'loadGridClienti',
	            type: "POST",
	        },
	        "scrollY": 500,//calcDataTableHeight(),	           
            "dom": "BfrtiS",
            "deferRender": true,
            "scroller": true, 
            /*
            "scroller": {
                serverWait: 500
            },
            */
	        "responsive": true,
	        "searching": true,
	        "ordering": true,
	        //"paginate": true,
	        "bPaginate": true,
	        "columns": [
	              /*       
                {"data": "clientid", "name": "clientid"},
                {"data": "nume", "name": "nume"},
                {"data": "cif", "name": "cif"},
                {"data": "adresa", "name": "adresa"},
                {"data": "localitate", "name": "localitate"},
                {"data": "reprezentant", "name": "reprezentant"},
                {"data": "telefon", "name": "reprezentant"}
              */
	            {"data": "clientid"},
                {"data": "nume"},
                {"data": "cif"},
                {"data": "adresa"},
                {"data": "localitate"},
                {"data": "reprezentant"},
                {"data": "telefon"} 
	        ],
	        "aoColumnDefs": [
				{ "bSortable": false, "aTargets": [] },
				{ "bSearchable": false, "aTargets": [0] },
				{ "bVisible": false, "aTargets": [] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2, 3]},
				{ "className": "dt-body-right", "targets": []},
				//{ "width": "50px", "targets": [0]},
			],
			/*
			"columnDefs": [
               { "width": "10%", "targets": [0,1,2] },
               { responsivePriority: 1, targets: 0 },
               { responsivePriority: 2, targets: -1 }
            ],
            */
            responsive: {
                details: {                   
                }
            },
	        "order": [
	            [0, "asc"]
	        ],
	        "buttons": [
				{ className: 'btn btn-primary green btn-sm', text:'Import SAGA', titleAttr: 'Import SAGA',
					action: function ( e, dt, node, config ) {
				        importClientiSaga();
				    }
				}
	            /*
	            { extend: 'print', 
	          	  customize: function ( win ) {
	                  $(win.document.body).find('table').addClass('compact')
	                  $(win.document.body).addClass('print');
	              },
	              className: 'btn dark btn-outline', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
			  },
	            { extend: 'pdf', className: 'btn green btn-outline', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf'},
	            { extend: 'excel', className: 'btn purple btn-outline', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'}
	          */
	          ],
	          initComplete: function() {
	              $('#gridClienti_filter input').unbind();
	              $('#gridClienti_filter input').bind('keyup', function(e) {
	                  if(e.keyCode == 13) {
	                	  dataTable.search(this.value).draw();
	                  }
	              });
	          },
	    });
		
		//$("#gridClienti_filter input[type='search']").unbind();
		
		var table = $('#gridClienti').DataTable();
		$('#gridClienti tbody').on('click', 'tr', function () {
			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();
	        resetareForm('ClientForm');
	        $("#clientid").val( data['clientid'] );
	        $("#cli_clientid").val( data['clientid'] );
	        $("#client_name").text( data['nume'] );
	        detaliiClient( $("#cli_clientid").val() );   
			$('#gridAdrese').DataTable().ajax.reload();
	        $("#adresaid").val('');
	        //getClient();

	    });
	}
	
	function loadGridAdrese(){
		//datatable
		var dataTableAdrese = $('#gridAdrese').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},
	        //"language": {"processing": "<span class='glyphicon glyphicon-refresh glyphicon-refresh-animate'></span>"},	        
	        "ajax":{
	        	url : req + 'loadGridAdrese',
	            type: "POST",
	            data: function(d) {
		            d.clientid = $("#cli_clientid").val()
		        }
	        },
	        "scrollY": 200,//calcDataTableHeight(),	           
            "dom": "BfrtiS",
            "deferRender": true,
            "scroller": true, 
	        "responsive": false,
	        "searching": false,
	        "ordering": true,
	        //"paginate": true,
	        "bPaginate": true,
	        "columns": [
	            {"data": "adresaid"},
                {"data": "adresa1", "width": 200, className: "col-wraps"},
                {"data": "adresa2", className: "col-wraps"},
                {"data": "strada", className: "col-wraps"},
                {"data": "nr"},
                {"data": "bl"},
                {"data": "sc"},
                {"data": "ap"},
                {"data": "localitate"},
                {"data": "judet"},
                {"data": "codpost"},
                {"data": "telefon"},
                {"data": "gps"}
	        ],
	        "aoColumnDefs": [
	        	/*
				{ "bSortable": false, "aTargets": [] },
				{ "bSearchable": false, "aTargets": [0] },
				{ "bVisible": false, "aTargets": [0] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2, 3]},
				{ "className": "dt-body-right", "targets": []},
				{ "width": "250", "targets": [1,2]},
				*/
			],
            responsive: {
                details: {                   
                }
            },
	        "order": [
	            [0, "asc"]
	        ],
	        "buttons": [
				{ className: 'btn blue btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
					action: function ( e, dt, node, config ) {
				        //importClientiSaga();
						if( $("#adresaid").val() != "" ) {
							$('#editAdresa').modal('show');
						} else{
							alert("Nu ati selectat nici o adresa pentru modificare.");
						}
				    }
				},
				{ className: 'btn red btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge adresa',
					action: function ( e, dt, node, config ) {
						if( $("#adresaid").val() != "" ) {
							if(confirm('Doriti stergerea acestei inregistrari?')){
								$.ajax({  
							        type: "POST",  
							        url : web_path + lang + '/info-clienti/ajax/deleteAdresa',
							        data: 'adresaid=' + $('#adresaid').val(),
							        success: function (responseText){	        	
							        	var obj = jQuery.parseJSON(responseText);
							        	if(obj.err != true) {
							        		$('#gridAdrese').DataTable().ajax.reload();
							        	}
							        }        
							    }); 
							}
						} else{
							alert("Nu ati selectat nici o adresa pentru stergere.");
						}
				    }				
				}
	          ]
	    });
		
		var table = $('#gridAdrese').DataTable();
		$('#gridAdrese tbody').on('click', 'tr', function () {
			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();
	        $("#ad_clientid").val( $("#cli_clientid").val() );
	        $("#adresaid").val(data['adresaid']);
	    });
	}
		
	function detaliiClient(clientid) {
		$.ajax({  
	        type: "POST",  
	        url: req + 'getClientDetails',
	        context: this,
	        data: 'clientid=' + clientid,

	        success: function (responseText){	        	
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
		            $.each(obj.rows, function (name, val) {
		            
		            	var $el = $('[name="cli_'+name+'"]'),
					        type = $el.attr('type');
		            	
		            	if (name == 'pj') $('#cli_pj-' + val).prop('checked', true);
		                if (name == 'urban') $('#cli_urban-' + val).prop('checked', true);
		                if (name == 'rate') $('#cli_star').rateit('value', val);
		                //$.uniform.update();
		                
					    switch(type){
					        case 'checkbox':
					        	var $ele = $('[name="cli_'+name+'"][value="'+val+'"]');
					        	$ele.prop('checked', true);
					        	//$.uniform.update($ele);
					            break;
					        case 'radio':
					            $el.filter('[value="'+val+'"]').attr('checked', 'checked');
					            break;
					        default:
					            $el.val(val);
					    }
		            
		                //$('#cli_' + field).val( value );
		                //if (field == 'pj') $('#cli_pj-' + value).attr('checked',true);
		                //if (field == 'urban') $('#cli_urban-' + value).attr('checked',true);
		            });
		            
		            //$('#gridLucrari').DataTable().ajax.reload();
		            //$('#gridSolicitari').DataTable().ajax.reload();
		            //$('#gridPlati').DataTable().ajax.reload();
		           // $('#gridConfigClient').DataTable().ajax.reload();
	        	}
	        }
	        
	    }); 
	}
	
	$('#ClientForm_add').click(function(){
		resetareForm("ClientForm");
	})

	$('#ClientForm_delete').click(function(){
		if(!$(this).hasClass("cancel")) {
			if ($('#cli_clientid').val()){
				$('#mesaj_stergere').html('');
					DeleteClient();	
				$( this ).dialog( "close" );			
			}
			else {
				alert('Nu ati selectat nici un client pentru stergere');
			}
		}
	})
	

	function DeleteClient() {	
		var content = $('#msgDelete');
		$(content).dialog({
			resizable: false,
			//height:140,
			modal: true,
			buttons: {
				"Sterge": function() {
					$.ajax({
						type: "POST",
						url: req + 'DeleteClient',
						dataType: "json",
						context: this,
						data: "clientid=" + $('#cli_clientid').val(),
						success: function(obj){
							//var obj = jQuery.parseJSON(responseText);
				        	if(obj.err != true) {
								$("#ClientForm").get(0).reset();
								$('#gridClienti').flexReload();		
				        	}
						}
					});
					$( this ).dialog( "close" );			
				},
				"Renunta": function() {
					$( this ).dialog( "close" );
				}
			},
			open:	function(event, ui) { 
				$('.ui-dialog-buttonpane').find('button:contains("Sterge")').addClass('blue');
				$('.ui-dialog-buttonpane').find('button:contains("Renunta")').addClass('red');
	        }
		});
	}
	

	function loadGridLucrari(){
		var lucrari_dataTable = $('#gridLucrari').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},	               
	        "ajax":{
	        	url : req + 'LoadGridLucrari',
	            type: "POST",
	            data: function(d) {
	                d.clientid = $("#cli_clientid").val()
	            }
	        },
	        "scrollY": calcDataTableHeight(),	 
	        //"scrollX": true,
            "deferRender": true,
	        "responsive": true,
	        "searching": true,
	        "ordering": true,
	        "bPaginate": true,
	        "autoWidth": true,
	        //"select": false,
	        "columns": [
                {"data": "detaliuid", "width": "50px", "className": "dt-body-center", responsivePriority: 1},
                {"data": "contract", "width": "50px", responsivePriority: 2},
                {"data": "data", "width": "50px", responsivePriority: 3},
                {"data": "nrlucrare", "width": "50px", "className": "dt-body-center"},
                {"data": "denumire"},
                {"data": "cant", "width": "50px"},
                {"data": "pret", "width": "50px"},
                {"data": "valoare_det", "width": "50px"},
                {"data": "tehnicieni"}                
	        ],
	        "aoColumnDefs": [
				{ "bSortable": false, "aTargets": [8] },
				{ "bSearchable": false, "aTargets": [1,8] },
				{ "className": "dt-body-right", "targets": [5,6,7]},
			],
	        "order": [
	            [0, "asc"]
	        ],
	        "buttons": [
              { extend: 'print', 
            	  customize: function ( win ) {
	                  $(win.document.body).find('table').addClass('compact')
	                  $(win.document.body).addClass('print');
	              },
	              className: 'btn dark btn-outline', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
			  },
              { extend: 'pdf', className: 'btn green btn-outline', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf'},
              { extend: 'excel', className: 'btn purple btn-outline', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'}
            ],	        
            "dom": "<'row'<'col-md-6 col-sm-12'f><'col-md-6 col-sm-12'B>r><'table-scrollables't><'row'<'col-md-5 col-sm-12'i>>",
	    });
	}
	
	function loadGridPlati(){
		var lucrari_dataTable = $('#gridPlati').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},	               
	        "ajax":{
	        	url: web_path + lang +'/fisa_client/ajax/LoadPlatiGrid',
	            type: "POST",
	            data: function(d) {
	                d.clientid = $("#cli_clientid").val()
	            }
	        },
	        "scrollY": calcDataTableHeight(),	           
            "deferRender": true,
	        "responsive": true,
	        "searching": true,
	        "ordering": true,
	        "bPaginate": true,
	        "columns": [
                {"data": "datachit", "width": "50px", "className": "dt-body-center", responsivePriority: 1},
                {"data": "tipchit", "width": "50px", responsivePriority: 2},
                {"data": "chitanta", "width": "50px", responsivePriority: 3},
                {"data": "incasat", "width": "50px"}                
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [8] },
				//{ "bSearchable": false, "aTargets": [1,8] },
				{ "className": "dt-body-right", "targets": [3]},
			],
	        "order": [
	            [0, "asc"]
	        ],
	        "buttons": [
	            { extend: 'print', 
	          	  customize: function ( win ) {
	                  $(win.document.body).find('table').addClass('compact')
	                  $(win.document.body).addClass('print');
	              },
	              className: 'btn dark btn-outline', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
			  },
	            { extend: 'pdf', className: 'btn green btn-outline', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf'},
	            { extend: 'excel', className: 'btn purple btn-outline', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'}
	          ],	           
            "dom": "<'row'<'col-md-6 col-sm-12'f><'col-md-6 col-sm-12'B>r><'table-scrollables't><'row'<'col-md-5 col-sm-12'i>>",
	    });
	}
	
	
	function loadGridSolicitari(){
		//_log('lucrari');
		var solicitari_dataTable = $('#gridSolicitari').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},	               
	        "ajax":{
	        	url : req + 'LoadGridSolicitari',
	            type: "POST",
	            data: function(d) {
	                d.clientid = $("#cli_clientid").val()
	            }
	        },
	        "scrollY": calcDataTableHeight(),	           
            //dom: "Bfrtip",//"BfrtiS",
            "deferRender": true,
	        "responsive": true,
	        "searching": true,
	        "ordering": true,
	        "bPaginate": true,
	        "columns": [
                {"data": "solicitareid", "width": "50px", "className": "dt-body-center", responsivePriority: 1},
                {"data": "status", "width": "50px", responsivePriority: 2, "className": "dt-body-center"},
                {"data": "solData", "width": "50px", responsivePriority: 3},
                {"data": "urgenta", "width": "50px", "className": "dt-body-center"},
                {"data": "adresa"},
                {"data": "deranjament", "width": "50px"},
                {"data": "solicitant", "width": "50px"},
                {"data": "tel_solicitant", "width": "50px"},
                {"data": "remediere"},
                {"data": "observatii"}                
	        ],
	        "aoColumnDefs": [
				{ "bSortable": false, "aTargets": [1,3] },
				{ "bSearchable": false, "aTargets": [1,3] },
				//{ "className": "dt-body-right", "targets": [5,6,7]},
			],
	        "order": [
	            [0, "asc"]
	        ],
	        "buttons": [
                { extend: 'print', 
              	  customize: function ( win ) {
  	                  $(win.document.body).find('table').addClass('compact')
  	                  $(win.document.body).addClass('print');
  	              },
  	              className: 'btn dark btn-outline', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
  			  },
                { extend: 'pdf', className: 'btn green btn-outline', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf'},
                { extend: 'excel', className: 'btn purple btn-outline', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'}
              ],	     
            "dom": "<'row'<'col-md-6 col-sm-12'f><'col-md-6 col-sm-12'B>r><'table-scrollables't><'row'<'col-md-5 col-sm-12'i>>",
	    });
	}
	
	function importClientiSaga(){
		$.ajax({  
	        type: "POST",  
	        url: req + 'importClientiSaga',
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		alert('Import finalizat.');	
	        	}
	        }
	    }); 
	}
	