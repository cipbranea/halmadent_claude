$(document).ready(function(){	
	
	$("#recallStart").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );
	
	loadGridRecall();		

});

	function calcDataTableHeight() {
		return $(window).height() * 55 / 100;
	}

	function loadGridRecall(){
		//datatable
		var dataTable = $('#gridRecall').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},
	        //"language": {"processing": "<span class='glyphicon glyphicon-refresh glyphicon-refresh-animate'></span>"},	        
	        "ajax":{
	        	url : req + 'loadGridRecall',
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
	            {"data": "recallId"},
                {"data": "recallStart"},
                {"data": "client"},
                {"data": "recallObs"}
	        ],
	        "aoColumnDefs": [
				{ "bSortable": false, "aTargets": [] },
				{ "bSearchable": false, "aTargets": [0] },
				{ "bVisible": false, "aTargets": [0] },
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
	            { extend: 'print', 
	          	  customize: function ( win ) {
	                  $(win.document.body).find('table').addClass('compact')
	                  $(win.document.body).addClass('print');
	              },
	              className: 'btn btn-outline-dark', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
			  },
	            { extend: 'pdf', className: 'btn btn-outline-success', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf'},
	            { extend: 'excel', className: 'btn btn-outline-secondary-secondary', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'}

	          ],
	          initComplete: function() {
	              $('#gridRecall_filter input').unbind();
	              $('#gridRecall_filter input').bind('keyup', function(e) {
	                  if(e.keyCode == 13) {
	                	  dataTable.search(this.value).draw();
	                  }
	              });
	          },
	    });
		
		//$("#gridRecall_filter input[type='search']").unbind();
		
		var table = $('#gridRecall').DataTable();
		$('#gridRecall tbody').on('click', 'tr', function () {
			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();
	        resetareForm('RecallForm');
	        $("#recallid").val( data['recallid'] );
	        detaliiRecall( $("#recallid").val() );
	    });
	}
	
	
	function detaliiClient(recallid) {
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
	
	$('#RecallForm_add').click(function(){
		resetareForm("RecallForm");
	})

	$('#RecallForm_delete').click(function(){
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
								$("#RecallForm").get(0).reset();
								$('#gridRecall').flexReload();		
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
				$('.ui-dialog-buttonpane').find('button:contains("Sterge")').addClass('btn-primary');
				$('.ui-dialog-buttonpane').find('button:contains("Renunta")').addClass('btn-danger');
	        }
		});
	}
	

	