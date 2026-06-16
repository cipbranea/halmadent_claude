$(document).ready(function(){
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	//$("#data_service, #data_receive_service, #data_send_client, #end_garantie, #det_data, #man_data, #data_in, #data_out").datepicker({dateFormat: 'dd.mm.yy'});//.datepicker('setDate', (new Date()) );
	//$("#data_service").datepicker({dateFormat: 'dd.mm.yy'});
	$("#data_service, #data_factura").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );//.datepicker('disable');
	$('.selectpicker').selectpicker({
		style: "btn-light btn-sm",
        //iconBase: 'fa',
        //tickIcon: 'fa-check'
    });
	
	$('#imagini').click(function(){
		LoadGallery();
	})
	
	$('#finalizate').change(function(){
		$('#gridMentenanta').DataTable().ajax.reload();
	})
	
	$('#searchTip').click(function(){
		$('#gridMentenanta').DataTable().ajax.reload();
	})
	
	
	SearchClient();
	SearchFurnizor();
	loadGridMentenanta();
	loadGridDetService();
	loadGridEchipament();
	loadGridServiceSchimb();
	loadgridResultTehnician();
	loadgridFindProduct();
	
	
	var sign_angajat = new Sketchpad({
	  element: '#sign_angajat',
	  width: 500,
	  height: 300,
	});
	
	var sign_client = new Sketchpad({
	  element: '#sign_client',
	  width: 500,
	  height: 300,
	});
	
	$('#clear_sign_angajat').click(function(){
		sign_angajat.undo();
	});
	
	$('#clear_sign_client').click(function(){
		sign_client.undo();
	});
	
	$('#save_sign_client').click(function(){
		var canvas_c = document.getElementById('sign_client');
		if(!isCanvasEmpty( canvas_c )){			
			sign = canvas_c.toDataURL();
			saveSign('client', $('#mentenanta_id').val(), sign);
		}
	});
	
	$('#save_sign_angajat').click(function(){
		var canvas_a = document.getElementById('sign_angajat');
		if(!isCanvasEmpty( canvas_a )){			
			sign = canvas_a.toDataURL();
			saveSign('angajat', $('#mentenanta_id').val(), sign);
		}
	});
	
	
	
	function saveSign(type, document, sign){
		
		var img_data = sign.replace(/^data:image\/(png|jpg);base64,/, "");
		
		if(document > 0){
			$.ajax({
				type: "POST",
				url: req + 'saveSign',
				dataType: "json",
				data: {type: type, document: document, sign: img_data},
				context: this,
				success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		//$("#gridService").DataTable().ajax.reload();
		        		//$("#serviceid").val(obj.serviceid);
		        	}
		        }
			});	
		}
		else{
			alert('Nu ati selectat nici un document pentru semnare.');
		}
	};
	
	
	function isCanvasEmpty(canvas) {
	    const blankCanvas = document.createElement('canvas');
	    blankCanvas.width = canvas.width;
	    blankCanvas.height = canvas.height;
	    return canvas.toDataURL() === blankCanvas.toDataURL();
	}	
	
});

$( "#time_start, #time_end" ).bind( "keyup", function() {
	timeSpent();
});	

function timeSpent(){
	// start time and end time
	var startTime = moment($('#time_start').val(), 'HH:mm');
	var endTime = moment($('#time_end').val(), 'HH:mm');	
	// calculate total duration
	var duration = moment.duration(endTime.diff(startTime));	
	// duration in hours
	var hours = parseInt(duration.asHours());	
	// duration in minutes
	var minutes = parseInt(duration.asMinutes()) % 60;
	
	$('#time').val(hours + ':' + minutes);

}


function reset(sign){
    canvas = document.getElementById(sign);
    context = canvas.getContext("2d");
    context.clearRect(0,0, canvas.width, canvas.height);
};

function drawSign(type, sign){
	var canvas = document.getElementById(type);
	var ctx = canvas.getContext("2d");

	var image = new Image();
	image.onload = function() {
	  ctx.drawImage(image, 0, 0);
	};
	image.src = sign;
}


function calcDataTableHeight() {
	return $(window).height() * 30 / 100;
}

function loadGridMentenanta(){
	var serviceTable = $('#gridMentenanta').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'LoadGridMentenanta',
            type: "POST",
	        data: function(d) {
	            //d.finalizate = $("#finalizate").is(':checked'),
	            d.tipul_search = $("#tipul_search").val(),
	            d.status = $("#grid_status").val()
	        }
        },
        "scrollY": calcDataTableHeight(),
        "scrollX": true,
        //"dom": 'ZBf<"#toolbar">rtiS',
        "dom": 'ZB<"#gridMentenanta_toolbar">rtiS',
        "deferRender": true,
        "responsive": false,
        "autoWidth": true,
        "colReorder": true,
        "columns": [
            {title:"Nr", data: "mentenanta_id"},
            {title:"Nr ctr", data: "contractid"},
            //{title:"Tehnician", data: "angajat","className": "dt-body-center",bSearchable: false},
            //{title:"Intrat", data: "data_intrare"},            
            {title:"Status", data: "status","className": "dt-body-center",bSearchable: false},
            //{title:"Comanda", data: "comandaid", className: "dt-body-right"},
            //{title:"Claim", data: "claimid", className: "dt-body-right"},
            //{title:"Serie", data: "serie"},            
            {title:"Clientid", data: "clientid", bVisible: false, bSearchable: false},
            {title:"Client", data: "nume", "width":"250px"},
            {title:"Adresaid", data: "adresaid", bVisible: false, bSearchable: false},            
            {title:"Localitate", data: "localitate",bSearchable: false},
            {title:"Adresa", data: "adresa", bVisible: true},
            //{title:"Echipament", data: "denumire"},
            //{title:"Defect", data: "defect"},
            //{title:"Mod rezolvare", data: "mod_rezolvare"},           
            //{title:"Trimis service", data: "data_service", bSearchable: false},
            //{title:"Sosit client", title:"Client", "data": "data_receive_service", bSearchable: false},
            //{title:"Trimis client", data: "data_send_client", bSearchable: false},
            //{title:"Rezolvare", data: "rezolvare", bSearchable: false}

        ],
        "aoColumnDefs": [
			//{ "bSortable": false, "aTargets": [9] },
			//{ "bSearchable": false, "aTargets": [9] },
			//{ "bAutoWidth": false, "aTargets": [1]},
			//{ "className": "dt-body-center", "targets": [2]},
			//{ "className": "dt-body-right", "targets": [7,8,9]},
			//{"width": "50px", "targets": [0]},
			//{"bVisible": false, "aTargets": [5,7,8]}, 
			//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
		],
		"columnDefs": [
           //{"width": "10%", "targets": [0,1,2] },
           //{"visible": false, "searchable": false, "targets": [0,7]},
           //{ responsivePriority: 1, targets: 0 },
           //{ responsivePriority: 2, targets: 1 }
        ],
        "order": [
            [0, "desc"]
        ],
        /*
        "buttons": [	                    
			{ className: 'btn btn-success btn-outlines btn-sm1', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
				action: function ( e, dt, node, config ) {
					editMain('add');
			    }
			},
			{ className: 'btn btn-primary btn-outlines btn-sm1', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
				action: function ( e, dt, node, config ) {
			        editMain('edit');
			    }				
			},
			{ className: 'btn btn-danger btn-outlines btn-sm1', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
				action: function ( e, dt, node, config ) {
			        editMain('delete');
			    }				
			}				
        ], 
        */ 
        "buttons": [],  
        "initComplete": function(settings, json) {
        	/*
            $('#gridMentenanta_filter input').unbind();
            $('#gridMentenanta_filter input').bind('keyup', function(e) {
                if(e.keyCode == 13) {
                    serviceTable.search( this.value ).draw();
                }
            }); 
            */
            $('#gridMentenanta_search').on( 'keyup', function(e) {
            	if(e.keyCode == 13) {
                    serviceTable.search( this.value ).draw();
                }
            });
            
            $('#selector').appendTo( $('#gridMentenanta_toolbar') );
            //$('#gridMentenanta_toolbar').addClass('cust_toolbar').append('<button id="search_tehnician" class="btn btn-primary btn-sm">cauta tehnician</button>');
            //$('#srv_toolbar').append('<button id="search_serie" class="btn btn-primary btn-sm">cauta serie</button>');
        }
    });
	
	$('#gridMentenanta tbody').on('click', 'tr', function () {			
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
            serviceTable.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }			
        var data = serviceTable.row(this).data();
        //$("#clientid").val( data['clientid'] );
        //$('span#client_name').text(data['nume']);
        resetareForm('FisaServiceForm');
        reset('sign_angajat');
        reset('sign_client');
        $("#mentenanta_id").val( data['mentenanta_id'] );
        $("#contractid").val( data['contractid'] );
		detaliiMentenanta( $("#mentenanta_id").val(),  $("#contractid").val());    
		$('#gridEchipament').DataTable().ajax.reload();
		$('#gridDetService').DataTable().ajax.reload();   
		$('#GridServiceSchimb').DataTable().ajax.reload();
		//disable exportFactura option
		//$('#expFact').hide();
		//LoadGallery();
    });
	
}

$('#FisaServiceForm_add').click(function(){
	editMain('add');
})

$('#FisaServiceForm_saves').click(function(){
	editMain('edit');
})

$('#FisaServiceForm_deletes').not(".cancel").click(function(){
	editMain('delete');
})

$("#modal_Main" ).on('shown.bs.modal', function (e) {
    //$("#modal_Main" ).find(".active").removeClass("active");
    //$(".gen_tab_0").addClass("active");
    //$("#gen_tab_0").tab('show');
    //$('a[href="gen_tab_0"]').trigger('click');
});

function editMain(mode){
		if ($("#factura_serv").val() != ''){
			alert('Aceasta fisa a fost facturata, nu o puteti modifica');
			return false;
		}
		
		if (mode == 'add'){		
			$('#modal_Main').modal('show');
		}
		
		if (mode == 'edit') {
			if ($("#mentenanta_id").val() != ''){
				$('#modal_Main').modal('show');
			}
			else{
				alert('Nu ati selectat nici o inregistrare.');
				return false;
			}
				
		}			
		
		if (mode == 'delete') {
			if ($('#det_serviceid').val()){	
				if ($("#manopera" ).prop("checked") == true){
					$("#confirm-delete").on("show.bs.modal", function(e) {
						 $('#confirm-body').html('Doriti stergerea acestei inregistrari?');
			        });
					$('#btn-confirm-delete').on('click', function(e) {
						$.ajax({
							type: "POST",
							url: req + 'deleteDetService',
							dataType: "json",
							context: this,
							data: "det_serviceid=" + $('#det_serviceid').val(),
							success: function(responseText){
					        	if(responseText.err != true) {
					        		$('#gridDetService').DataTable().ajax.reload();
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
					alert('Nu puteti modifica aceasta pozitie.');
					return false;
				}			
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
			return false;
		}
		
	}


	
	function detaliiMentenanta(mentenanta_id, contractid) {
		$.ajax({  
	        type: "POST",  
	        url: req + 'getMentenanta',
	        context: this,
	        data: 'mentenanta_id=' + mentenanta_id + '&contractid=' + contractid,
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
		            	//$('#data_intrare').prop('disabled', true);
		            	if (field == 'status' && value == '1') $('#expFact').show();
		            	if (field == 'sign_client' || field == 'sign_angajat') drawSign(field, "data:image/png;base64, " + value);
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
	            $('#adresaid').find('option').remove();
	            $(this).focus();
	            }
	        }						
		});		
	}
	
	function SearchFurnizor(){				
		$( "#numefurnizor" ).autocomplete({		
			source: function( request, response ) {			
				$.ajax({
					type: "POST",
					url: web_path + lang + '/info-furnizori/ajax/searchFurnizor',
					dataType: "json",
					data: {search_key: request.term},
					context: this,
					success: function(data) {
						if (data != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.nume,
									value: item.nume,
									desc: item.furnizorid
								}
							}))
						};					
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {				
				$("#furnizorid").val( ui.item.desc );
				$('#fur_adresaid').find('option').remove();
				
				$.ajax({
					type: "POST",
					url: web_path + lang + '/info-furnizori/ajax/searchAdresa',
					dataType: "json",
					data: {furnizorid: $("#furnizorid").val()},
					context: this,
					success: function(data) {
						if (data != null) {
							$.each(data.date, function(i, value) {
								//var sediu = (value.sediu == 1) ? 'sediu - ' : ''; 
					            $('#fur_adresaid').append($('<option>').text(value.adresa1).attr('value', value.adresaid));
					        });
						};					
					}
				});
			},

			change: function(event,ui)	{
	        if (ui.item==null)	{
	            $(this).val('');
	            $("#furnizorid").val('');
	            $('#adresaid').find('option').remove();
	            $(this).focus();
	            }
	        }						
		});		
	}
	
	
	$( "#denumire" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchMatMan',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val(), all:true},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.ext_articolid + ' - ' + item.value + ' - ' + item.furnizor,//label: item.value,
								value: item.value,
								id: item.id
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#articolid").val( ui.item.id );
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#articolid").val('');
	        }	        
	    }		 
	});		
	
	$( "#denumire" ).bind( "keyup", function() {
		$("#articolid").val('');
	});	
	
	$('#FisaServiceForm_add').click(function(){
		editFisaService('add');
	})
	
	$('#FisaServiceForm_save').click(function(){
		editFisaService('save');
	})
	
	$('#FisaServiceForm_delete').click(function(){
		editFisaService('delete');
	})
	
		
	function editFisaService(mode){	
		
		if (mode == 'save') {	
			if($('#claimid').val()){	
				alert('Aceasta fisa are reclamatie generata. \r\n Nu puteti modifica echipamentul sau clientul.');
				//return false;
			}
			var Form = $("#FisaServiceForm");
			$.ajax({  
		        type: "POST",  
		        url: req + 'saveFisaMentenanta',
		        context: Form,
		        data: Form.serialize() + '&constatare = ' + $("#constatare").val() + '&data_service = ' + $('#data_service').val(),
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$("#gridMentenanta").DataTable().ajax.reload();
		        		$("#mentenanta_id").val(obj.mentenanta_id);
		        	}
		        }
		    }); 
		}
		
	
		if (mode == 'delete' && !$("#FisaServiceForm_delete").hasClass("cancel")) {
			if ($('#mentenanta_id').val()){				
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'DeleteMentenanta',
						dataType: "json",
						context: $('#FisaServiceForm'),
						data: "mentenanta_id=" + $('#mentenanta_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$('#gridMentenanta').DataTable().ajax.reload();
				        		$('#mentenanta_id').val('');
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
			resetareForm('FisaServiceForm');
			//$("#FisaServiceForm").get(0).reset();
			$('#adresaid').find('option').remove();
			//$('#sel_factura').find('option').remove();
			$('#gridManService').DataTable().ajax.reload();
			$('#gridDetService').DataTable().ajax.reload();
			//$('#gridMentenanta').find('.trSelected').removeClass('trSelected');
			//$('#gridDetService').find('.trSelected').removeClass('trSelected');
    		LoadGallery();
		}
	}
	
	
	$('#FisaServiceRezolvareForm_add').click(function(){
		editFisaServiceRezolvare('add');
	})
	
	$('#FisaServiceRezolvareForm_save').click(function(){
		editFisaServiceRezolvare('save');
	})
	
	$('#FisaServiceRezolvareForm_delete').click(function(){
		editFisaServiceRezolvare('delete');
	})
	
	
	function editFisaServiceRezolvare(mode){	
		
		if (mode == 'save') {	
			if($('#claimid').val()){	
				alert('Aceasta fisa are reclamatie generata. \r\n Nu puteti modifica echipamentul sau clientul.');
				//return false;
			}
			var Form = $("#FisaServiceRezolvareForm");
			$.ajax({  
		        type: "POST",  
		        url: req + 'saveFisaMentenantaRezolvare',
		        context: Form,
		        data: Form.serialize() + '&constatare = ' + $("#constatare").val() + '&data_intrare = ' + $('#data_intrare').val(),
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$("#gridMentenanta").DataTable().ajax.reload();
		        		$("#serviceid").val(obj.serviceid);
		        	}
		        }
		    }); 
		}
		
	
		if (mode == 'delete' && !$("#FisaServiceFormRezolvare_delete").hasClass("cancel")) {
			if(!$('#claimid').val()){	
			
				if ($('#serviceid').val()){				
					if(confirm('Doriti stergerea acestei inregistrari?')){
						$.ajax({
							type: "POST",
							url: req + 'DeleteService',
							dataType: "json",
							context: $('#FisaServiceFormRezolvare'),
							data: "serviceid=" + $('#serviceid').val(),
							success: function(responseText){
					        	if(responseText.err != true) {
					        		$('#gridMentenanta').DataTable().ajax.reload();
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
			else{
				alert('Nu puteti modifica o fisa care are reclamatie generata.');
			}
		}
		
		
		if (mode == 'add') {
			resetareForm('FisaServiceFormRezolvare');
			//$("#FisaServiceForm").get(0).reset();
			//$('#adresaid').find('option').remove();
			//$('#sel_factura').find('option').remove();
			$('#gridManService').DataTable().ajax.reload();
			$('#gridDetService').DataTable().ajax.reload();
			//$('#gridMentenanta').find('.trSelected').removeClass('trSelected');
			//$('#gridDetService').find('.trSelected').removeClass('trSelected');
    		LoadGallery();
		}
	}
	
	
	function loadGridEchipament(){
		var echipTable = $('#gridEchipament').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridEchipament',
	            type: "POST",
		        data: function(d) {
		            d.contractid = $("#contractid").val(),
		            d.mentenanta_id = $("#mentenanta_id").val()
		        }
	        },
	        "scrollY": 250,
	        "scrollX": true,
	        "dom": '<"#echip_toolbar">BrtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": false,
	        "columns": [
                {title:"Id", data: "contract_det_id",className: "dt-body-right", bVisible: false},
                {title:"DetId", data: "mentenanta_det_id",className: "dt-body-right", bVisible: false},
	            {title:"Articolid", data: "articolid", bSearchable: true}, 
	            {title:"Denumire", data: "denumire", bSearchable: true},
	            {title:"Serie", data: "serie", bSearchable: true},
	            {title:"Observatii", data: "observatii", bSearchable: false},
	        ],
	        "aoColumnDefs": [
			],
			"columnDefs": [
	        ],
	        "order": [
	            [0, "asc"]
	        ],
	        "buttons": [                    
				
	        ],
	        "initComplete": function(settings, json) {
	            //$("#man_toolbar").html('<label class="form-label table_title">Interventii</label>');
	        },
	        "buttons": [
				{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga echipament',
					action: function ( e, dt, node, config ) {
				        editEchipamente('add');
				    }
				},
				{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza echipament',
					action: function ( e, dt, node, config ) {
				        editEchipamente('edit');
				    }				
				},
				{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge echipament',
					action: function ( e, dt, node, config ) {
				        editEchipamente('delete');
				    }				
				}
			]
	    });	
		
		
		$('#gridEchipament tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            echipTable.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = echipTable.row(this).data();
	        
	        $("#mentenanta_det_id").val( data['mentenanta_det_id'] );	     
	        $("#denumire").val( data['denumire'] );
	        $("#articolid").val( data['articolid'] );
	        $("#serie").val( data['serie'] );
	        $("#factura").val( data['factura'] );
	        $("#data_factura").val( data['data_factura'] );
	        $("#alt_furnizor").val( data['alt_furnizor'] );
	        $("#observatii").val( br2nl(data['cobservatii']) );		        
	        //$('#gridDetService').DataTable().ajax.reload();
	        LoadGallery();
	    });		
	}
	
	
	function editEchipamente(mode){
		/*
		if ($("#factura_serv").val() != ''){
			alert('Aceasta fisa a fost facturata, nu o puteti modifica');
			return false;
		}
		
		if($('#claimid').val() != ''){
			alert('Nu puteti modifica o fisa cu reclamatie generata.');
			return false;
		}
		*/
		
		if (mode == 'add'){
			if ($("#mentenanta_id").val() != ''){
				$('#modal_Echipamente').modal('show');				
				resetareForm('EchipamenteForm');	
				$("#mentenanta_det_id").val('');			
				$('#gridManService').find('.selectat').removeClass('selectat');
			} 
			else {
				alert('Nu ati selectat nici o fisa pentru modificare');
				return false;
			}			
		}		
		if (mode == 'edit') {			
			var mentenanta_det_id = $("#mentenanta_det_id").val();
			if (mentenanta_det_id > 0) {
				$('#modal_Echipamente').modal('show');				
			}
			else {
				alert('Nu ati selectat nici un echipament pentru modificare');
				return false;
			}
		}		
		if (mode == 'delete') {
			/*
			if ($('#service_man_id').val()){				
				$("#confirm-delete").on("show.bs.modal", function(e) {
					 $('#confirm-body').html('Doriti stergerea acestei inregistrari?<br/>ATENTIE! Operatiunea va sterge si lucrarile aferente ei.');
		        });
				$('#btn-confirm-delete').on('click', function(e) {
					$.ajax({
						type: "POST",
						url: req + 'deleteManService',
						dataType: "json",
						context: this,
						data: "service_man_id=" + $('#service_man_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		resetareForm('FisaManServiceForm');
								resetareForm('FisaDetServiceForm');
				        		$('#gridManService').DataTable().ajax.reload();
				        		$('#gridDetService').DataTable().ajax.reload();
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
			*/
		}		
	}
	
	$('#EchipamenteForm_save').click(function(){
		var Form = $("#EchipamenteForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveEchipamente',
	        data: Form.serialize() + '&mentenanta_id=' + $("#mentenanta_id").val(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		//$('#gridManService').DataTable().ajax.reload();
	        		$("#mentenanta_det_id").val(obj.mentenanta_det_id);
	        		$('#gridEchipament').DataTable().ajax.reload();
	        		$('#modal_Echipamente').modal('hide');
	        	}
	        }
	    }); 
	})
	
	
	function editFisaManService(mode){
		
		if ($("#factura_serv").val() != ''){
			alert('Aceasta fisa a fost facturata, nu o puteti modifica');
			return false;
		}
		
		if($('#claimid').val() != ''){
			alert('Nu puteti modifica o fisa cu reclamatie generata.');
			return false;
		}
		
		if (mode == 'add'){
			if ($("#serviceid").val() != ''){
				$('#modal_FisaMan').modal('show');				
				resetareForm('FisaManServiceForm');
				resetareForm('FisaDetServiceForm');
				$("#man_data").datepicker('setDate', (new Date())).datepicker({dateFormat: 'dd.mm.yy'});
				$("#man_timp").val(30);
				$('#gridManService').find('.selectat').removeClass('selectat');
			} 
			else {
				alert('Nu ati selectat nici o fisa pentru modificare');
				return false;
			}			
		}		
		if (mode == 'edit') {			
			var serviceid = $("#serviceid").val();
			if (serviceid) {
				$('#modal_FisaMan').modal('show');				
			}
			else {
				alert('Nu ati selectat nici o fisa pentru modificare');
				return false;
			}
		}		
		if (mode == 'delete') {
			if ($('#service_man_id').val()){				
				$("#confirm-delete").on("show.bs.modal", function(e) {
					 $('#confirm-body').html('Doriti stergerea acestei inregistrari?<br/>ATENTIE! Operatiunea va sterge si lucrarile aferente ei.');
		        });
				$('#btn-confirm-delete').on('click', function(e) {
					$.ajax({
						type: "POST",
						url: req + 'deleteManService',
						dataType: "json",
						context: this,
						data: "service_man_id=" + $('#service_man_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		resetareForm('FisaManServiceForm');
								resetareForm('FisaDetServiceForm');
				        		$('#gridManService').DataTable().ajax.reload();
				        		$('#gridDetService').DataTable().ajax.reload();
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
	
	$('#FisaManServiceForm_save').click(function(){
		var Form = $("#FisaManServiceForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveManService',
	        data: Form.serialize() + '&man_serviceid=' + $("#serviceid").val(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridManService').DataTable().ajax.reload();
	        		$("#service_man_id").val(obj.service_man_id);
	        		$('#modal_FisaMan').modal('hide');
	        	}
	        }
	    }); 
	})
	
	
	
	
	
	
	/**** detalii fisa service  *****/
	function loadGridDetService(){
		var dataTable = $('#gridDetService').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridDetMentenanta',
	            type: "POST",
		        data: function(d) {
		            d.mentenanta_id = $("#mentenanta_id").val()
		            //d.service_man_id = $("#service_man_id").val()
		        },		        
		        dataSrc: function (json){
		        	//_log(json.totalRON);
		            var total = json.totalRON + json.totalEuro * cursEuro;
		            $('.totalFact').text(parseFloat(total).toFixed(2));
		            $('.totalEuro').text(json.totalEuro);
		            $('.totalRon').text(json.totalRON);
		        	return json.data;
		        },		        
	        },
	        "scrollY": 200,
	        "scrollX": true,
	        "dom": 'ZB<"#det_toolbar">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": false,
	        "columns": [
	     		{title:"Id", data: "det_serviceid", bSortable: false},
	     		{title:"mentenanta_det_id", data: "mentenanta_det_id", bVisible: false, bSortable: false},
	            {title:"Echipament", data: "echipament", "width":"100px", bSortable: false},
	            {title:"Denumire", data: "det_denumire", "width":"100px", bSortable: false},            
	            {title:"Cant", data: "det_cant", "width":"30px", "className": "dt-body-center", bSearchable: false, bSortable: false},
	            {title:"Pret", data: "det_pret", "width":"30px", "className": "dt-body-right", bSearchable: false, bSortable: false},
	            {title:"Pret &euro;", data: "det_pretEuro", "width":"30px", "className": "dt-body-right", bSearchable: false, bSortable: false},
	            {title:"Serie", data: "det_serie", "width":"100px", bSearchable: false, bSortable: false},
	            {title:"Observatii", data: "det_observatii", bSearchable: false, bSortable: false},
	            {data: "det_angajat", "width":"100px", bSearchable: false, bVisible: false, bSortable: false},	
	            {data: "det_articolid", bSearchable: false, bSortable: false, bVisible: false},
	            {data: "comanda", bSearchable: false, bSortable: false},
	            {data: "denumire", bSearchable: false, bSortable: false, bVisible: false},
	            {data: "den_garantial", "width":"50px", bSearchable: false, bSortable: false, bVisible: false},
	            {data: "garantial", "width":"50px", bSearchable: false, bSortable: false},
	            
	        ],
	        "aoColumnDefs": [
		/*
				{ "bSortable": false, "aTargets": [0,1,2,3,4,5,6,7,8,9,10] },
				{ "bSearchable": false, "aTargets": [0,1,2,3,4,5,6,7,8,9,10] },
				{ "bAutoWidth": false, "aTargets": [1]},
				{ "className": "dt-body-center", "targets": [2]},
				{ "className": "dt-body-right", "targets": [3,4]},
				{ "width": "50px", "targets": [0]},
				{ "bVisible": false, "aTargets": [7,8,9,10]}, 
				//{ "sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
		*/
			],
			"columnDefs": [
	           //{"width": "10%", "targets": [0,1,2] },
	           //{"visible": false, "searchable": false, "targets": []},
	           //{ responsivePriority: 1, targets: 0 },
	           //{ responsivePriority: 2, targets: 1 }
	        ],
	        "order": [
	            [1, "asc"]
	        ],
	        "buttons": [	                    
				{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
					action: function ( e, dt, node, config ) {
						editFisaDetService('add');
				    }
				},
				{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
					action: function ( e, dt, node, config ) {
				        editFisaDetService('edit');
				    }				
				},
				{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
					action: function ( e, dt, node, config ) {
				        editFisaDetService('delete');
				    }				
				}				
	        ],
	        "initComplete": function(settings, json) {
	            /* $("#det_toolbar").html('<label class="form-label table_title">Piese/manopere</label>'); */
	        },
	        /*
	        "footerCallback": function ( row, data, start, end, display ) {
	            var api = this.api(), data;
	            //_log(data);
	            // Remove the formatting to get integer data for summation
	            var intVal = function ( i ) {
	                return typeof i === 'string' ? i.replace(/[\$,]/g, '')*1 : typeof i === 'number' ? i : 0;
	            };
	 
	            // Total over all pages
	            totLei = api.column( 3 ).data().reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
	            totEur = api.column( 4 ).data().reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
	            total = totLei + (totEur * intVal(cursEuro));
	 
	            // Total over this page
	            pageTotal = api.column( 4, { page: 'current'} ).data().reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
	            
	            // Update footer
	            $( api.column( 1 ).footer() ).html('TOTAL RON: ' + total.toFixed(2)).css({"text-align":"right"});
	            $( api.column( 3 ).footer() ).html(totLei.toFixed(2));
	            $( api.column( 4 ).footer() ).html(totEur.toFixed(2));
	        }
	        */
	    });		
		
		var table = $('#gridDetService').DataTable();
		$('#gridDetService tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();	
	        resetareForm("FisaDetServiceForm");
	        //editFisaDetService('edit');
	        $("#det_serviceid").val( data['det_serviceid'] );
	        $("#mentenanta_det_id").val( data['mentenanta_det_id'] );
	        $("#det_articolid").val( data['det_articolid'] );
	        $("#det_denumire").val( data['denumire'] );
	        $("#det_cant").val( data['det_cant'] );
	        $("#det_pret").val( data['det_pret'] );
	        $("#det_pretEuro").val( data['det_pretEuro'] );
	        $("#det_serie").val( data['det_serie'] );
	        $("#det_data").val( data['det_data'] );
	        $("#det_observatii").val( br2nl(data['det_observatii']) );
	        //$('#det_angajatid').selectpicker('val', data['det_angajatid'].split(','));
	        if (data['comanda'] == '1') $("#det_comanda" ).prop('checked', 'checked');
	        $("#garantial").val( data['garantial'] );
	        //if (data['garantial'] == '1') $("#garantial" ).prop('checked', 'checked');
	        //_log(data['det_articolid']);
	        
	        if(data['det_articolid'] == '999999') {
	        	$("#manopera" ).prop('checked', true);
	        	$('.no_man').hide();
	        	$("#det_denumire").val('');
	        	$("#det_articolid").val('');
	        }
	        else{
	        	//_log('nu este');
	        	$("#manopera" ).prop('checked', false);
	        	$('.no_man').show();
	        }
	    });		
	}
	
	$( "#det_denumire" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchMatMan',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val(), angajatid: $('#angajatid').val() },
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.ext_articolid + ' - ' + item.value + ' - ' + item.furnizor,//item.value,
								value: item.value,
								id: item.id,
								saga: item.ext_articolid,
								stoc: item.stoc,
								pret: item.pret,
								pretEuro: item.pretEuro,
								cod_ext: item.cod_ext,
								listaid: item.listaid
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#det_articolid").val( ui.item.id ).data("saga", ui.item.saga);
			$("#det_denumire").data("old", ui.item.value);
			$("#stoc").text(ui.item.stoc);
			$("#det_pret").val(ui.item.pret);
			$("#det_pretEuro").val(ui.item.pretEuro);
			$("#det_cod_ext").val(ui.item.cod_ext);
			$("#det_listaid").val(ui.item.listaid);
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#det_articolid").val('');
	            $("#det_cod_ext").val('');
	            $("#det_listaid").val('');
	        }	        
	    }		 
	});		
	
	$( "#det_denumire" ).bind( "keyup", function() {
		$("#det_articolid").val('');
	});	
	
	$("#manopera").click(function(){
		//$('.no_man').toggle();
	});
	
	function editFisaDetService(mode){
		if ($("#factura_serv").val() != ''){
			alert('Aceasta fisa a fost facturata, nu o puteti modifica');
			return false;
		}
		
		if (mode == 'add'){		
			if ($("#mentenanta_det_id").val() < 1){
				alert('Nu ati selectat nici un echipament.');
				return false;
			}
			if ($("#mentenanta_id").val() > 0){	
				$("#cod_ext").text('');
				$('#modal_FisaDet').modal('show');				
				resetareForm('FisaDetServiceForm');
				$('#gridDetService').find('.trSelected').removeClass('trSelected');
			} 
			else {
				alert('Nu ati selectat nici o fisa service.');
				return false;
			}			
		}
		
		if (mode == 'edit') {
			if ($("#det_serviceid").val() != ''){
					$('#modal_FisaDet').modal('show');
				/*	
				if ($("#manopera" ).prop("checked") == true){
					$('#modal_FisaDet').modal('show');
				}
				else{
					alert('Nu puteti modifica aceasta pozitie.');
					return false;
				}
				*/
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}			
		}	
		
		
			if (mode == 'delete') {
				if ($('#det_serviceid').val()){	
					if ($("#manopera" ).prop("checked") == true){
						$("#confirm-delete").on("show.bs.modal", function(e) {
							 $('#confirm-body').html('Doriti stergerea acestei inregistrari?');
				        });
						$('#btn-confirm-delete').on('click', function(e) {
							$.ajax({
								type: "POST",
								url: req + 'deleteDetService',
								dataType: "json",
								context: this,
								data: "det_serviceid=" + $('#det_serviceid').val(),
								success: function(responseText){
						        	if(responseText.err != true) {
						        		$('#gridDetService').DataTable().ajax.reload();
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
						alert('Nu puteti modifica aceasta pozitie.');
						return false;
					}			
				}
				else {
					alert('Nu ati selectat nici o inregistrare pentru stergere');
				}
				return false;
			}
		
	}
	
	$('#FisaDetServiceForm_save').click(function(){
		var addArticol = false;
		
		if ($('#det_articolid').val() == '' && $('#det_denumire').val() != ''){
			if(confirm('Acest articol nu exista.\n\Doriti adaugarea si comandarea lui ?')){
				var addArticol = true;
				$( "#det_comanda" ).prop( "checked", true );
			}
		}
		
		var Form = $("#FisaDetServiceForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveDetMentenanta',
	        data: Form.serialize() + '&serviceid='+$('#serviceid').val()+'&service_man_id='+$('#service_man_id').val()
	        						+'&det_data='+$('#data_service').val()+'&det_angajatid='+$('#angajatid').val()
	        						+'&mentenanta_det_id='+$('#mentenanta_det_id').val() + '&addArticol=' + addArticol,
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridDetService').DataTable().ajax.reload();
	        		$("#det_serviceid").val(obj.det_serviceid);
	        		$('#modal_FisaDet').modal('hide');
	        		if($('#garantial').val() == 1 ){
						//deschid fisa de preluare garantii
						openClaim();
					}
	        	}
	        }
	    }); 
	})
	
	
	
	function loadGridServiceSchimb(){
		var schimbTable = $('#GridServiceSchimb').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridServiceSchimb',
	            type: "POST",
		        data: function(d) {
		            d.serviceid = $("#serviceid").val()
		        }
	        },
	        "scrollY": 200,
	        "scrollX": true,
	        "dom": 'ZB<"#toolbar">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": false,	 
	        "sortable": false,
	        "columns": [
	            {title: "Nr.", data: "schimb_id", bVisible: false},	                        
	            {title: "Denumire", data: "denumire", "width":"250px"},
	            {title: "Serie", data: "serie", className: "dt-body-center"},	                    
	            {title: "Trimis la", data: "data_out"},
	            {title: "Trimis de", data: "angajat_out"},
	            {title: "AWB", data: "awb"},
	            {title: "Angajatid_out", data: "angajatid_out", bVisible: false},
	            {title: "Sosit la", data: "data_in"},
	            {title: "Primit de", data: "angajat_in"},
	            {title: "Angajatid_in", data: "angajatid_in", bVisible: false},
	            {title: "Articolid", data: "articolid", bVisible: false},
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [1,2,3,4,5,6,7,8] },
				//{ "bSearchable": false, "aTargets": [9] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2]},
				//{ "className": "dt-body-right", "targets": [7,8,9]},
				//{"width": "50px", "targets": [0]},
				//{"bVisible": false, "aTargets": [0,5,8,9]}, 
				//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
			],
			"columnDefs": [
	           //{"width": "10%", "targets": [0,1,2] },
	           {"visible": false, "searchable": false, "targets": [0,7]},
	           //{ responsivePriority: 1, targets: 0 },
	           //{ responsivePriority: 2, targets: 1 }
	        ],
	        "order": [
	            [0, "asc"]
	        ],
	        "buttons": [
				{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga fisa',
					action: function ( e, dt, node, config ) {
				        editFisaServiceSchimb('add');
				    }
				},
				{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
					action: function ( e, dt, node, config ) {
				        editFisaServiceSchimb('edit');
				    }				
				},
				{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge fisa',
					action: function ( e, dt, node, config ) {
				        editFisaServiceSchimb('delete');
				    }				
				},
				{ className: 'btn btn-primary btn-outlines btn-sm exportAWB', text:'<i class="fa fa-truck fa-lg"></i>', titleAttr: 'Genereaza AWB',
					action: function ( e, dt, node, config ) {
						$('#exportAWB').trigger('click');
						
				    }				
				},
				/*
	            { extend: 'print', 
	          	  customize: function ( win ) {
	                  $(win.document.body).find('table').addClass('compact')
	                  $(win.document.body).addClass('print');
	              },
	              className: 'btn btn-outline-dark', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
			    },
	            { extend: 'pdf', className: 'btn btn-outline-success', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf'},
	            { extend: 'excel', className: 'btn btn-outline-secondary-secondary', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'},
	            //{ extend: 'colvis', className: 'btn btn-outline-dark', text: 'Columns'},
	            { text: 'Reload', className: 'btn default',
	                action: function ( e, dt, node, config ) {
	                    dt.ajax.reload();
	                }
	            }
	            */
	        ]
	    });
		
		var tableSchimb = $('#GridServiceSchimb').DataTable();
		$('#GridServiceSchimb tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	tableSchimb.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = tableSchimb.row(this).data();
	        $("#schimb_id").val( data['schimb_id'] );
	        $("#schimb_denumire").val( data['denumire'] );
	        $("#schimb_serie").val( data['schimb_serie'] );
	        $("#data_out").val( data['data_out'] );	  
	        $("#data_in").val( data['data_in'] );	
	        $("#schimb_serie").val( data['serie'] );
	        $('#angajatid_in').selectpicker('val', data['angajatid_in'].split(','));
	        $('#angajatid_out').selectpicker('val', data['angajatid_out'].split(','));

            
            $("#schimb_articolid").val( data['articolid'] );	
	        //$('span#client_name').text(data['nume']); 		   		
	    });
	}
	
	$( "#schimb_denumire" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchMatMan',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val()},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.value,
								value: item.value,
								id: item.id,
								saga: item.ext_articolid,
								stoc: item.stoc
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#schimb_articolid").val( ui.item.id ).data("saga", ui.item.saga);
			$("#schimb_denumire").data("old", ui.item.value);
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#schimb_articolid").val('');
	        }	        
	    }		 
	});		
	
	$( "#schimb_denumire" ).bind( "keyup", function() {
		$("#schimb_articolid").val('');
	});	
	
	
	function editFisaServiceSchimb(mode){
		if (mode == 'add'){
			if ($('#serviceid').val() != '') {
				$('#modal_schimb').modal('show');
				resetareForm('FisaServiceSchimbForm');  
	            //$("#data_in, #data_out").datetimepicker().datepicker('setDate', (new Date()) ).blur();
			}
			else {
				alert('Nu ati selectat nici o fisa pentru adaugare');
				return false;
			}
		}		
		if (mode == 'edit') {			
			if ($('#schimb_id').val() != '') {
				$('#modal_schimb').modal('show');				
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}		
		if (mode == 'delete') {
			if ($('#schimb_id').val() != ''){				
				$("#confirm-delete").on("show.bs.modal", function(e) {
					 $('#confirm-body').html('Doriti stergerea acestei inregistrari?');
		        });
				$('#btn-confirm-delete').on('click', function(e) {
					$.ajax({
						type: "POST",
						url: req + 'DeleteSchimbService',
						dataType: "json",
						context: this,
						data: "schimb_id=" + $('#schimb_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$('#GridServiceSchimb').DataTable().ajax.reload();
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
	
	$('#FisaServiceSchimbForm_save').click(function(){
		var Form = $("#FisaServiceSchimbForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveSchimbService',
	        data: Form.serialize() + '&serviceid='+$('#serviceid').val(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#GridServiceSchimb').DataTable().ajax.reload();
	        		$("#schimb_id").val(obj.schimb_id);
	        		$('#modal_schimb').modal('hide');
	        	}
	        }
	    }); 
	})
	
	
	$('#service_print').click(function(){
		
		if ($('#serviceid').val()){
			if ( $('#print_select').val() == '0'){
				PrintSetup({'type':'fisa_service', 'data':{serviceid : $('#serviceid').val()} });
			}
			else if ( $('#print_select').val() == '1'){
				PrintSetup({'type':'pv_ridicare_produs', 'data':{serviceid : $('#serviceid').val()} });
			}
			else if ( $('#print_select').val() == '2'){
				PrintSetup({'type':'fisa_service_furnizor', 'data':{serviceid : $('#serviceid').val()} });
			}
			else if ( $('#print_select').val() == '3'){
				PrintSetup({'type':'fisa_service_client', 'data':{serviceid : $('#serviceid').val()} });
			}
			else if ($('#print_select').val() == '') {
				alert('Nu ati selectat nici un tip document pentru tiparire.');
			}
		}
		else {
			alert('Salvati prima data datele, sau selectati o inregistrare din lista.');
		}
		
	})
	
	$('#PrintPV').click(function(){
		if ( $('#serviceid').val() != ''){
			PrintSetup({'type':'pv_ridicare_produs', 'data':{serviceid : $('#serviceid').val()} }); 
			return false;
		} else {
			alert('Nu ati selectat nici fisa pentru tiparire.');
		}
	});
	
	$('#PrintFisa').click(function(){
		if ( $('#serviceid').val() != ''){
			PrintSetup({'type':'fisa_service_client', 'data':{serviceid : $('#serviceid').val()} });
			return false;
		} else {
			alert('Nu ati selectat nici fisa pentru tiparire.');
		}
	});
	
	$('#Printfisa_mentenanta').click(function(){
		if ( $('#mentenanta_id').val() != ''){
			PrintSetup({'type':'fisa_mentenanta', 'data':{mentenanta_id : $('#mentenanta_id').val()} });
			return false;
		} else {
			alert('Nu ati selectat nici fisa pentru tiparire.');
		}
	});
	

	$('#exportFactura').click(function(){
		if ( $('#serviceid').val() != ''){
			$.ajax({  
		        type: "POST",  
		        url: req + 'exportFactura',
		        //url: req + 'exportFisaXML',
		        data: 'serviceid='+$('#serviceid').val(),
		        context: this,
		        success: function (responseText){		        	
		        	if(responseText.err != true) {
		        		alert('Factura a fost exportata.');
		        	}
		        	else{
		        		alert('Eroare la generarea facturii.');
		        	}
		        	//window.location = req + 'exportFactura';		        	
		        }
		    }); 
		} else {
			alert('Nu ati selectat nici fisa pentru export.');
		}
	});
	
	
	$('#search_tehnician').on('click', (function(event){	
		$('#src_tehnician').val('');
		$('#gridResultTehnician').DataTable().ajax.reload();
		$('#modal_cauta_tehnician').modal('show');
	}));

	
    $('#src_tehnician_action').on('click', function(e) {
        $('#gridResultTehnician').DataTable().ajax.reload();
    }); 
	
	function loadgridResultTehnician(){
		var dataTable = $('#gridResultTehnician').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridResultTehnician',
	            type: "POST",
		        data: function(d) {
		            d.src_tehnician = $("#src_tehnician").val();
		        }
	        },
	        "scrollY": calcDataTableHeight(),
	        "scrollX": true,
	        "dom": 'ZBf<"#toolbar">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": true,
	        "colReorder": true,
	        "searching": false,
	        "columns": [
	            {"data": "serviceid"},
	            {"data": "data_intrare"},  
	            {"data": "status"},
	            {"data": "denumire"},
	            {"data": "serie"},
	            {"data": "nume"},
	            {"data": "localitate"},           
	            {"data": "rezolvare"},
	            {"data": "data_send_client"}
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				{ "bSearchable": false, "aTargets": [] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				{ "className": "dt-body-center", "targets": [2]},
				//{ "className": "dt-body-right", "targets": [7,8,9]},
				//{"width": "50px", "targets": [0]},
				{"bVisible": false, "aTargets": []}, 
			],
			"columnDefs": [
	        ],
	        "order": [
	            [0, "desc"]
	        ],
	        "buttons": [		
	           
	        ]
	    });
		
		var table = $('#gridResultTehnician').DataTable();
		$('#gridResultTehnician tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();
	        resetareForm('FisaServiceForm');
	        $("#serviceid").val( data['serviceid'] );
			detaliiMentenanta( $("#mentenanta_id").val() );    
			$('#gridManService').DataTable().ajax.reload();
			$('#gridDetService').DataTable().ajax.reload();   
			$('#GridServiceSchimb').DataTable().ajax.reload();
			//disable exportFactura option
			$('#expFact').hide();
			LoadGallery(); 
	    });		

	}
	
	$('#findProduct').on('click', (function(event){	
    	if ( $('#clientid').val() != ''){	
    		$('#modal_findProduct').modal('show');
    		$('#gridFindProduct').DataTable().search('').draw();
			//$('#gridFindProduct').DataTable().ajax.reload();						
		} else {
			alert('Nu ati selectat nici o inregistrare.');
		}
	}));
    
    
	function loadgridFindProduct(){
		var dataTable = $('#gridFindProduct').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridFindProduct',
	            type: "POST",
		        data: function(d) {
		            d.clientid = $("#clientid").val();
		        }
	        },
	        "scrollY": "500px",//calcDataTableHeight(),
	        "scrollX": true,
	        //"dom": 'ZBf<"#toolbar">rtiS',
	        "dom": 'BfrtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": true,
	        "colReorder": true,
	        "searching": true,
	        "columns": [
	            {title:"Comanda", data: "comanda"},
	            {title:"Data", data: "data"}, 
	            {title:"Factura", data: "factura"},
	            {title:"Data fact.", data: "data_factura"},
	            {title:"Denumire", data: "denumire"},
	            {title:"Cant", data: "cant", className:"dt-body-right"},
	            {title:"Serie", data: "serie"},
	            {title:"Garantie", data: "garantie", className:"dt-body-right"},
	            {title:"Articolid", data: "articolid", className:"dt-body-right"},
	            {title:"Saga", data: "ext_articolid", className:"dt-body-right"}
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
	            [0, "desc"]
	        ],
	        "buttons": [		
	           
	        ]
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
	
	
