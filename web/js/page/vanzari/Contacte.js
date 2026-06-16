$(document).ready(function(){
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#data_contact").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );

	SearchClient();
	loadGridContacte();	
});

function calcDataTableHeight() {
	return $(window).height() * 30 / 100;
}

function loadGridContacte(){
	//datatable
	var dataTable = $('#gridContacte').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadGridContacte',
            type: "POST"	        
        },
        "scrollY": calcDataTableHeight(),
        "scrollX": true,
        "dom": 'ZBf<"#toolbar">rtiS',
        "deferRender": true,
        "responsive": false,
        "autoWidth": true,
        "colReorder": true,
        "columns": [
        	{"data": "contactid"},
            {"data": "data_contact"},  
            {"data": "init"},
            {"data": "stat"},
            {"data": "client"},
            {"data": "localitate"},
            {"data": "adresa"},   
            {"data": "detalii"},
            {"data": "solutionare"},
            {"data": "data_solutionare"}
        ],
        "aoColumnDefs": [
			{"bVisible": false, "aTargets": []}, 
			{ "bSearchable": false, "aTargets": [2,3] },
			{ "className": "dt-body-center", "targets": [2,3]},
		],
		"columnDefs": [
           //{"visible": false, "searchable": false, "targets": [2]},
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
            { text: 'Reload', className: 'btn default',
                action: function ( e, dt, node, config ) {
                    dt.ajax.reload();
                }
            }
        ]
    });
	
	
	var table = $('#gridContacte').DataTable();
	$('#gridContacte tbody').on('click', 'tr', function () {	
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
            table.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }			
        var data = table.row(this).data();
        $("#contactid").val( data['contactid'] );
        detaliiContact( $("#contactid").val());
    });	

}


function detaliiContact(id) {
	$.ajax({  
        type: "POST",  
        url: req + 'getContact',
        context: this,
        data: 'contactid=' + id,
        success: function (responseText){  

        	var obj = jQuery.parseJSON(responseText);

        	if(obj.err != true) {
        		//select adrese
        		$('#adresaid').find('option').remove();
        		if (obj.date != null) {
					$.each(obj.date, function(i, value) {
						var sediu = (value.sediu == 1) ? 'sediu - ' : ''; 
			            $('#adresaid').append($('<option>').text(sediu + value.adresa).attr('value', value.adresaid));	
			        });
				};	 

	            $.each(obj.rows, function (field, value) {
	            	//if (field == 'urgent') $('#star').rateit('value', value);
	            	$('#' + field).val( br2nl(value) );		                
	            });

	            var key_status = $('#status').val();
                if (key_status) {
                    var valoare = $('#status option[value=' + key_status + ']').text();
                    $('#status_edit').text(valoare);
                } else {
                    $('#status_edit').text(valoare);
                }

                var icon = '';
                switch (key_status) {
                    case '1':
                        icon = 'fa-bar-chart-o';
                        break;
                    case '2':
                        icon = 'fa-check';
                        break;
                    case '3':
                        icon = 'fa fa-shopping-cart';
                        break;
                    default:
                        icon = 'fa-user';
                        break;
                }

                $('#stat').html('<i class="fa ' + icon +'"></i>');
                // $('#status_edit').empty();

        	}
        }
    }); 
}	


$('#ContacteForm_add').click(function(){
	editContacte('add');
})

$('#ContacteForm_save').click(function(){
	editContacte('save');
})

$('#ContacteForm_delete').click(function(){
	editContacte('delete');
})

	
function editContacte(mode){		
	if (mode == 'save') {			
		var Form = $("#ContacteForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveContacte',
	        context: this,
	        data: Form.serialize(),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#gridContacte").DataTable().ajax.reload();
	        		$("#contactid").val(obj.contactid);
	        	}
	        }
	    }); 
	}
	
	if (mode == 'delete') {
		if ($('#contactid').val()){
			if(confirm('Doriti stergerea acestei inregistrari?')){
				$.ajax({
					type: "POST",
					url: req + 'deleteContacte',
					dataType: "json",
					context: $('#ContacteForm'),
					data: "contactid=" + $('#contactid').val(),
					success: function(responseText){
			        	if(responseText.err != true) {
			        		resetareForm('ContacteForm');
			        		$('#gridContacte').DataTable().ajax.reload();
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
		resetareForm('ContacteForm');
		$("#data_contact").datepicker('setDate', (new Date()) );
		$('#adresaid').find('option').remove();
		$('#gridContacte').find('.trSelected').removeClass('trSelected');		
	}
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
			$('#adresaid').find('option').remove();
			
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