$(document).ready(function(){		
	
	loadGridFurnizori();
		
});

	function calcDataTableHeight(val) {
		return $(window).height() * val / 100;
	}

	function loadGridFurnizori(){
		//datatable
		var dataTable = $('#gridFurnizori').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},
	        //"language": {"processing": "<span class='glyphicon glyphicon-refresh glyphicon-refresh-animate'></span>"},	        
	        "ajax":{
	        	url : req + 'loadgridFurnizori',
	            type: "POST",
	        },
	        "scrollY": calcDataTableHeight(60),	           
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
	            {"data": "furnizorid"},
                {"data": "nume"},
                {"data": "cif"},
                {"data": "adresa"},
                {"data": "localitate"},
                {"data": "reprezentant"},
                {"data": "telefon"}
	        ],
	        "aoColumnDefs": [
				{ "bSortable": false, "aTargets": [] },
				//{ "bSearchable": false, "aTargets": [0] },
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
				{ className: 'btn btn-primary btn-success btn-sm', text:'Import SAGA', titleAttr: 'Import SAGA',
					action: function ( e, dt, node, config ) {
				        importFurnizoriSaga();
				    }
				}
	            /*
	            { extend: 'print', 
	          	  customize: function ( win ) {
	                  $(win.document.body).find('table').addClass('compact')
	                  $(win.document.body).addClass('print');
	              },
	              className: 'btn btn-outline-dark', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
			  },
	            { extend: 'pdf', className: 'btn btn-outline-success', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf'},
	            { extend: 'excel', className: 'btn btn-outline-secondary-secondary', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'}
	          */
	          ],
	          initComplete: function() {
	              $('#gridFurnizori_filter input').unbind();
	              $('#gridFurnizori_filter input').bind('keyup', function(e) {
	                  if(e.keyCode == 13) {
	                	  dataTable.search(this.value).draw();
	                  }
	              });
	          },
	    });
		
		//$("#gridFurnizori_filter input[type='search']").unbind();
		
		var table = $('#gridFurnizori').DataTable();
		$('#gridFurnizori tbody').on('click', 'tr', function () {
			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();
	        
	        resetareForm('FurnizoriForm');
	        detaliiFurnizor( data['furnizorid'] );
	        /*
	        $.each(data, function(key, value) {
	        	$("#" + key).val( data[key] );
			});	
			*/
	    });
	}
	
	function detaliiFurnizor(furnizorid) {
		$.ajax({  
	        type: "POST",  
	        url: req + 'getFurnizorDetails',
	        context: this,
	        data: 'furnizorid=' + furnizorid,

	        success: function (responseText){	        	
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
		            $.each(obj.rows, function (name, val) {
		            
		            	var $el = $('[name="'+name+'"]'),
					        type = $el.attr('type');
		                
					    switch(type){
					        case 'checkbox':
					        	var $ele = $('[name="'+name+'"][value="'+val+'"]');
					        	$ele.prop('checked', true);
					        	//$.uniform.update($ele);
					            break;
					        case 'radio':
					            $el.filter('[value="'+val+'"]').attr('checked', 'checked');
					            break;
					        default:
					            $el.val(val);
					    }

		            });

	        	}
	        }
	        
	    }); 
	}
	
	function editFurnizori(mode){
		if (mode == 'add'){
			resetareInput('FurnizoriForm');
			$('#gridFurnizori').find('.trSelected').removeClass('trSelected');
			resetareForm('FurnizoriForm'); 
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
			if ($('#furnizorid').val()){
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'deleteFurnizori',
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
	}
	
	$('#FurnizoriForm_save').click(function(){
		var Form = $("#FurnizoriForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveFurnizori',
	        //context: this,
	        context: $('#FurnizoriForm'),
	        data: Form.serialize(),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#gridFurnizori").DataTable().ajax.reload();
	        		$("#furnizorid").val(obj.furnizorid);
	        	}
	        }
	    });
	})
		
	
	$('#FurnizoriForm_add').click(function(){
		//resetareForm("FurnizoriForm");
		editFurnizori("add");
	})

	$('#FurnizoriForm_delete').click(function(){
		/*
		if(!$(this).hasClass("cancel")) {
			if ($('#cli_clientid').val()){
				$('#mesaj_stergere').html('');
					DeleteFurnizor();	
				$( this ).dialog( "close" );			
			}
			else {
				alert('Nu ati selectat nici un furnizor pentru stergere');
			}
		}
		*/
		editFurnizori('delete');
	})
	
	
	function importFurnizoriSaga(){
		$.ajax({  
	        type: "POST",  
	        url: req + 'importFurnizoriSaga',
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		alert('Import finalizat.');	
	        	}
	        }
	    }); 
	}
	