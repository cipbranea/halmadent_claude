$(document).ready(function(){
	
	$('#finalizate').change(function(){
		$('#gridLucrari').DataTable().ajax.reload();
	})
	
	loadGridLucrari();
	SearchClient();
	
})

	function calcDataTableHeight() {
		return $(window).height() * 30 / 100;
	}


	function loadGridLucrari(){
		
		var dataTable = $('#gridLucrari').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},	        
	        "ajax":{
	        	url : req + 'loadGridLucrari',
	            type: "POST",
	            data: function(d) {
		            d.finalizate = $("#finalizate").is(':checked')
		        }
	        },
	        "scrollY": calcDataTableHeight(),	           
            "dom": "BfrtiS",
            "deferRender": true,
	        "responsive": true,
	        "searching": true,
	        "ordering": true,
	        "bPaginate": true,
	        //"bAutoWidth": true,
	        "columns": [
                {"data": "lucrareid"},//0
                {"data": "nrlucrare"},//1
                {"data": "status"},//2
                {"data": "clientid"},//3
                {"data": "nrcontract"},//4
                {"data": "contract"},//5
                {"data": "nume"},//6
                {"data": "adresaid"},//7
                {"data": "adresa"},//8
                {"data": "localitate"},//9
                {"data": "valoare"},//10
                {"data": "sold"},//11
                {"data": "eventStart"},//12
	        ],	        
	        "aoColumnDefs": [
				{ "bSortable": false, "aTargets": [] },
				{ "bVisible": false, "aTargets": [1,3,5,7,11] },
				{ "bSearchable": false, "aTargets": [1,3,5,7,11] },
				{ "bAutoWidth": false, "aTargets": [1,10]},
				{ "className": "dt-body-center", "targets": [4]},
				{ "className": "dt-body-right", "targets": [10,12]},
				{ "sWidth": "50px", "aTargets": [0,1,2,4,10] },
				//{ "width": "50px", "targets": [0]},
			],
			/*
			"columnDefs": [
	           //{"width": "10%", "targets": [0,1,2] },
	           {"visible": false, "searchable": false, "targets": [2,4,6]},
	           //{ responsivePriority: 1, targets: 0 },
	           //{ responsivePriority: 2, targets: 1 }
	        ],
	        */
            responsive: {
                details: {                   
                }
            },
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
	            { extend: 'excel', className: 'btn btn-outline-secondary-secondary', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'}
	          ],	     
	    });
		
		var table = $('#gridLucrari').DataTable();		
		$('#gridLucrari tbody').on('click', 'tr', function () {
			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }
			
	        var data = table.row(this).data();
       
	        resetFormDetalii();
	        $("#lucrareid").val( data['lucrareid'] );
    		detaliiLucrare( $("#lucrareid").val() );  
    		$('#gridDetaliiLucrare').DataTable().ajax.reload();
    		//$('#gridEventLucrare').flexReload();
    		//$("#LucrareEventForm").get(0).reset();
    		
    		//LoadGallery();
    		//event
    		//resetFormEvent();

	    });
	}
	
	function detaliiLucrare(id) {
		$.ajax({  
	        type: "POST",  
	        url: req + 'getLucrare',
	        context: this,
	        data: 'lucrareid=' + id,
	        success: function (responseText){	        	
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		//select adrese
	        		$('#adresaid').find('option').remove();
	        		if (obj.date != null) {
						$.each(obj.date, function(i, value) {
							//_log(obj.date);
							var sediu = (value.sediu == 1) ? 'sediu - ' : ''; 
				            $('#adresaid').append($('<option>').text(sediu + value.adresa).attr('value', value.adresaid));
				        });
					};	        		
	        		
		            $.each(obj.rows, function (field, value) {
		            	if ( value ){value = '' + value.replace(/\\n|\\r\\n/g, '\n')};
		            	$('#' + field).val( value );
		                if(field == 'nrcontract') {
		                	if(!value) { $('#valoare').attr('disabled', false) }
		                	else { $('#valoare').attr('disabled', true) }
		                }
		            });
	        	}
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
					},
					select: function (event, ui) {
					    event.preventDefault();
					    this.value = $('<div />').html(ui.item.label).text();
					}
				});	
			},	
			minLength: 3,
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
				FindContract();
			},
			change: function(event,ui)	{
	        if (ui.item==null)	{
	            $(this).val('');
	            $("#clientid").val('');
	            $('#adresaid').find('option').remove();
	            $(this).focus();
	            }
	        }						
		});		
	}
	
	
	function FindContract(){		
		var select = $('.nrcontract').empty();
		select.append('<option value="">-selectati-</option>');		
		$.ajax({
			type: "POST",
			url: req + 'FindContract',
			dataType: "json",
			data: {clientid: $('#clientid').val()},
			context: this,
			success: function(responseText) {
				datecontract = responseText.data;
				if (datecontract != null) {
				    for (var i=0; i<responseText.data.length; i++) {
				        select.append('<option value="' + responseText.data[i].nrcontract + '">' + responseText.data[i].nrcontract + '</option>');
				    }					
				}
			}
		});	
	}
	
	function SelectContract(){
		$('#nrcontract').val($('#sel_contract').val());
		data = datecontract;
		for (var i=0; i<data.length; i++) {
			if (data[i].nrcontract == $('#nrcontract').val() ){
				$('#adresaid').val(data[i].adresaid);
				$('#contractid').val(data[i].contractid);
				//$('#locatie').val(data[i].adresa1);
			}
	    }		
	}