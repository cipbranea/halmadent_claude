$(document).ready(function(){	
	
	loadGridConfigClient();
	
});	

function loadGridConfigClient(){
	//datatable
	var dataTable = $('#gridConfigClient').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"},        
        "ajax":{
        	url : req + 'LoadGridConfigClient',
            type: "POST",
            data: function(d) {
                d.clientid = $("#cli_clientid").val()
            }
        },
        "scrollY": calcDataTableHeight(),	           
        //"dom": "BfrtiS",
        "deferRender": true,
        "responsive": true,
        "searching": true,
        "ordering": true,
        "bPaginate": true,
        "columns": [
            {"data": "setclient_id",},
            {"data": "localitate"},
            {"data": "adresa"},            
            {"data": "tip"},
            {"data": "model"},
            {"data": "sn"},
            {"data": "ip"},
            {"data": "gateway"},
            {"data": "port"},
            {"data": "user"},
            {"data": "user_pass"},
            {"data": "master_pass"},
            {"data": "config_observatii"}
        ],
        "aoColumnDefs": [
			{ "bSortable": false, "aTargets": [9] },
			{ "bSearchable": false, "aTargets": [9] },
			//{ "bAutoWidth": false, "aTargets": [1]},
			//{ "className": "dt-body-center", "targets": [2, 3]},
			{ "className": "dt-body-right", "targets": [7,8,9]},
			//{ "width": "50px", "targets": [0]},
		],
		/*
		"columnDefs": [
           { "width": "10%", "targets": [0,1,2] },
           { responsivePriority: 1, targets: 0 },
           { responsivePriority: 2, targets: -1 }
        ],
        */
        "responsive": {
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
              className: 'btn btn-outline-dark',  text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste'
          },
          { extend: 'pdf', className: 'btn btn-outline-success', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf'},
          { extend: 'excel', className: 'btn btn-outline-secondary-secondary', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'}
          
           /*
          { extend: 'print', className: 'btn btn-outline-dark',  text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste'},
          { extend: 'pdf', className: 'btn btn-outline-success', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf'},
          { extend: 'excel', className: 'btn btn-outline-secondary-secondary', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'}
          */
        ],
        "dom": "<'row'<'col-md-6 col-sm-12'f><'col-md-6 col-sm-12'B>r><'table-scrollables't><'row'<'col-md-5 col-sm-12'i>>",
    });
	
	var table = $('#gridConfigClient').DataTable();
	$('#gridConfigClient tbody').on('click', 'tr', function () {		
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
            table.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }		
        var data = table.row(this).data();
        $("#setclient_id").val( data['setclient_id'] );
		$("#tip").val( data['tip'] );
		$("#model").val( data['model'] );
		$("#sn").val( data['sn'] );	
		$("#ip").val( data['ip'] );
		$("#gateway").val( data['gateway'] );	
		$("#port").val( data['port'] );
		$("#user").val( data['user'] );
		$("#user_pass").val( data['user_pass'] );
		$("#master_pass").val( data['master_pass'] );
		$("#config_observatii").val( data['config_observatii'] );
		//$("#config_observatii").val().replace("\r\n", "\n");
    } );
}



$('#ConfigClientForm_add').click(function(){
	//resetFormConfig();
})


$('#ConfigClientForm_save').click(function(){	
	if ($('#cli_clientid').val())	{				
		var Form = $("#ConfigClientForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveConfigClient',
	        data: Form.serialize()+"&clientid="+$('#cli_clientid').val()+"&adresaid="+$('#cli_adresaid').val(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridConfigClient').DataTable().ajax.reload();
	        		$("#setclient_id").val(obj.eventId);
	        	}
	        }
	    }); 
	}
	else {
		alert('Nu aveti nici un client selectat.');
	}
})

$('#ConfigClientForm_delete').click(function(){
	if ($('#setclient_id').val())	{
		if(confirm('Doriti stergerea acestei inregistrari?')){
			var Form = $("#ConfigClientForm");
			$.ajax({  
		        type: "POST",  
		        url: req + 'deleteConfigClient',
		        data: Form.serialize(),
		        context: this,
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$('#gridConfigClient').DataTable().ajax.reload();
		        		//resetFormConfig();
		        	}
		        }
		    }); 
		}
	}
	else {
		alert('Nu aveti nici o inregistrare selectata.');
	}
})
/*
function resetFormConfig(){
	resetareForm("ConfigClientForm");
	//$("#ConfigClientForm").get(0).reset();
	//$("#ConfigClientForm").find('.check-error').removeClass('check-error');
	//$("#ConfigClientForm").find('.error').removeClass('error');
}
*/
	