var data, det_data;

$(document).ready(function(){
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#data").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );
	$('.selectpicker').selectpicker('refresh');
	$('.selectpicker').selectpicker('setStyle', 'btn-sm', 'add');

	/*
	$('.selectpicker').selectpicker({
		style: "btn-light btn-sm",
        //iconBase: 'fa',
        //tickIcon: 'fa-check'
    });
	$('.selectpicker').attr('readonly',true);
	*/
	$('#grid_status').change(function(){
		$('#gridMiscari').DataTable().ajax.reload();
	})	
	
	$('#denumire').codeScanner();
	
	loadGridMiscari();	
	loadGridMiscariDet();	
	loadGridMiscariSolduri();
	
	loadGridDez();
	loadGridDezDet();
	//loadGridTransfer();
	//loadGridMiscariProdus();
	
	$('#tab_dezmembrari').click(function(){
		$('#gridDez').DataTable().ajax.reload();   
		$('#gridDezDet').DataTable().ajax.reload();   
	});
	
	$('#tab_miscari').click(function(){
		$('#gridMiscari').DataTable().ajax.reload();   
		$('#gridMiscariDet').DataTable().ajax.reload();   
	});
	
	$('#tab_miscari_gestiuni').click(function(){
		$('#gridMiscariSolduri').DataTable().ajax.reload();      
	});
	
	$('#src_angajat_in, #src_angajat_out, #src_depozit').change(function(){
		$('#gridMiscariSolduri').DataTable().ajax.reload();
	})	
	

	//dezactivez campul depozit daca articolul provine din dezmembrari
	$('#dezmembrare').change(function() {
        if(this.checked) {
            $('#depozit').attr('disabled',true);
        }
        else{
        	$('#depozit').attr('disabled',false);
       	}      
    });
	
	var pressed = false; 
    var chars = []; 
    $(window).keypress(function(e) {
        if (e.which >= 48 && e.which <= 57) {
            chars.push(String.fromCharCode(e.which));
            //_log('a');
        }
        //console.log(e.which + ":" + chars.join("|"));
        if (pressed == false) {
        	pressed = true;
            t = setTimeout(function(){
                if (chars.length >= 10) {
                    var barcode = chars.join("");
                    $("#denumire").val('');
                    //console.log("Barcode Scanned: " + barcode);
                    $("#denumire").val(barcode);
                    $("#denumire").trigger("keydown");
                }
                else {
                	//$("#denumire").val('');                	
                }
                clearTimeout(t);
                chars = [];
                pressed = false;
            },500);
        }
        pressed = true;
    });

    $('#gridMiscariDet').DataTable().ajax.reload();
   	
	/*
	$("#barcode").keypress(function(e){
		if ( e.which === 13 ) {
			console.log("Prevent form submit.");
			e.preventDefault();
		}
	})
	*/
	
});

function calcDataTableHeight(val) {
	return $(window).height() * val / 100;
}

function loadGridMiscari(){
	//datatable
	var dataTable = $('#gridMiscari').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadGridMiscari',
            type: "POST",
	        data: function(d) {
	            //d.finalizate = $("#finalizate").is(':checked')
	            d.status = $("#grid_status").val()
	        },
	        "deferRender": true
        },
        "scrollY": calcDataTableHeight(70),
        "scrollX": true,
        "dom": 'ZBf<"#toolbar_left">rtiS',
        "deferRender": true,
        "responsive": false,
        "autoWidth": true,
        "colReorder": false,
        "fixedColumns": false,
        "columns": [
            {title:"ID", data: "miscari_id"},
            {title:"", data: "stat"},
            {title:"Livrare", data: "data_livrare", "width":"50px"},
            {title:"Data", data: "data", "width":"50px"}, 
            {title:"Nr", data: "nr_doc"},            
            {title:"Preda", data: "nume_out"},
            {title:"Primeste", data: "nume_in"},
            {title:"Partener", data: "nume_partener", "width":"25%"},
            {title:"angajat_out", data: "angajat_out","bVisible": false},
            {title:"angajat_in", data: "angajat_in","bVisible": false},
            {title:"Observatii", data: "observatii"},		
            {title:"tip", data: "tip","bVisible": false},
            {title:"tip_id",data: "tip_id","bVisible": false},
        ],
        "aoColumnDefs": [
			//{ "bSortable": false, "aTargets": [9] },
			//{ "bSearchable": false, "aTargets": [0,1,2,7,8] },
			{ "bAutoWidth": false, "aTargets": [1]},
			{ "className": "dt-body-center", "targets": [1]},
			//{ "className": "dt-body-right", "targets": [7,8]},
			//{"width": "50px", "targets": [0]},
			{"bVisible": false, "aTargets": [7,8]}, 
			//{"sWidth": "100px", "aTargets": [ 3 ]}, 
		],
		"columnDefs": [
           //{"width": "20%", "targets": [3] },
           //{"visible": false, "searchable": false, "targets": [0,3,4]},
           //{ responsivePriority: 1, targets: 0 },
           //{ responsivePriority: 2, targets: 1 }
        ],
        "order": [
            [0, "desc"]
        ],
        "buttons": [        	
			{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
				action: function ( e, dt, node, config ) {
					editMiscari('add');
			    }
			},
			{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
				action: function ( e, dt, node, config ) {
			        editMiscari('edit');
			    }				
			},		
			{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
				action: function ( e, dt, node, config ) {
					editMiscari('delete');
			    }				
			}
        ],
        initComplete: function(){
            //$("#toolbar_left").html('<button type="button" id="any_button">Click Me!</button>');   
        	$('#selector').appendTo( $('#toolbar_left') );
        }       
    });

	$('#gridMiscari tbody').on('click', 'tr', function () {			
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
        	dataTable.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }			
        data = dataTable.row(this).data();
		
		$("#angajat_in").find(".added").remove();
        $("#angajat_out").find(".added").remove();
        
        $("#miscari_id").val( data['miscari_id'] );
        $("#data").val( data['data'] );
        $("#tip").val( data['tip'] );
        $("#tip_id").val( data['tip_id'] );
        $("#partener").val( data['partener'] );
        $("#nume_partener").val( data['nume_partener'] );
        $("#angajat_in").val( data['angajat_in'] );
        $("#angajat_out").val( data['angajat_out'] );        
        $("#observatii").val( data['observatii'] );
        $("#status").val( data['status'] );
        if( data['angajat_out'] == 0 ) $("#angajat_out").val( $("#angajat_out").data( "user" ) );
        if( data['data'] == '' ) $("#data").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );
        //_log(data['angajat_out']);
		
		if ($("#angajat_out").prop('selectedIndex') == -1){
        	angajat = '<option value = "'+data['angajat_out']+'" class="added" selected>'+data['nume_out']+'</option>';
        	$('#angajat_out').prepend(angajat);
		};
		
		if ($("#angajat_in").prop('selectedIndex') == -1){
			if(data['angajat_in'] != 0){
	        	angajat =  '<option value = "'+data['angajat_in']+'" class="added" selected>'+data['nume_in']+'</option>';
	        	$('#angajat_in').prepend(angajat);
			}
			else{
				$("#angajat_in").prop('selectedIndex',0);
			}
		};
		if(data['tip'] == 'TR') {
			$('.det_add').hide();
		}
		else{
			$('.det_add').show();
		}

        /*
        $("#angajat_out").prop("disabled", function( i, val ) {
        	  return !val;
        });  
        */ 
        $('#gridMiscariDet').DataTable().ajax.reload();
        //$('#gridTransfer').DataTable().ajax.reload();
        resetareForm('MiscariDetForm');
    });

}

	function editMiscari(mode){
		//$('#result_table').html('');
		
		if (mode == 'add'){			
			$('#modal_Miscari').modal('show');	
			$("#angajat_out").prop("disabled", false);
			$('#result_tab').show();
			resetareForm('MiscariForm');
			//$('#gridDetService').DataTable().ajax.reload();
			$("#data").datepicker('setDate', (new Date())).datepicker({dateFormat: 'dd.mm.yy'});
			//$("#angajatid").val( angajatid );
			$('#gridMiscari').find('.selectat').removeClass('selectat');			
		}		
		if (mode == 'edit') {			
			var id = $("#miscari_id").val();		
			if (id) {
				$('#result_tab').hide();
				$('#modal_Miscari').modal('show');			
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}		
		if (mode == 'delete') {
			if ($('#miscari_id').val()){				
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'deleteMiscari',
						dataType: "json",
						context: this,
						data: "miscari_id=" + $('#miscari_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		resetareForm('MiscariForm');
				        		$('#gridMiscari').DataTable().ajax.reload();
				        		$('#gridMiscariDet').DataTable().ajax.reload();
				        	}
				        	else {
				        		alert(responseText.msg);
				        	}
				        }
					});	
				};
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
			return false;
		}		
	}

	$('#MiscariForm_save').click(function(){
		var Form = $("#MiscariForm");
		//$('input[name=split_comenzi]').prop('checked', false);
		//$('#modal_split_comenzi').modal('show');
		
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveMiscari',
	        data: Form.serialize(),// + '&man_serviceid=' + $("#serviceid").val(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {					
		
	        		$('#gridMiscari').DataTable().ajax.reload();	        		
	        		$('#modal_Miscari').modal('hide');
	        		
	        		if(obj.new_comanda != 0){
	        			alert('Comanda a fost inchisa partial.\r\nA fost generata comanda ' + obj.new_comanda + ' pentru diferente.');
	        		}
	        		/*
	        		if(obj.alert){
	        			// se trateaza split comenzi
	        			//alert(obj.alert);
	        			$('input[name=split_comenzi]').prop('checked', false);
	        			$('#modal_split_comenzi').modal('show');
	        		}
	        		*/	        		
	        	}
	        	else{
					if(obj.status === 1) $('#status').val(obj.status); 
				}
	        }
	    });
	     
	})
	
	
	$('#searchTip').click(function(){		
		$.ajax({  
	        type: "POST",  
	        url: req + 'searchPartener',
	        data: {tip_id: $('#tip_id').val()},
	        context: this,
	        success: function (response){
	        	var obj = jQuery.parseJSON(response);
	        	if(obj.err != true) {
	        		$('#partener').val(obj.data.partener);
	        		$('#nume_partener').val(obj.data.nume_partener);	        		
	        	}
	        }
	    }); 
	})
	
	
	function loadGridMiscariDet(){
		//datatable
		var dataTable = $('#gridMiscariDet').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridMiscariDet',
	            type: "POST",
		        data: function(d) {
		        	d.miscari_id = $("#miscari_id").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(65),
	        "scrollX": true,
	        "dom": 'ZBf<"#toolbar">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": true,
	        "colReorder": false,
	        "columns": [
	            {title:"Id", data: "miscari_det_id", "visible":true},
	            {title:"articolid", data: "articolid", className: "dt-body-right"}, 
	            {title:"SAGA", data: "ext_articolid"},
	            {title:"Denumire", data: "denumire"},
	            {title:"Serie", data: "serie"},	            
	            {title:"Iesit", data: "iesit", className: "dt-body-right"},
	            {title:"Intrat", data: "intrat", className: "dt-body-right"},
	            {title:"Pret", data: "pret", className: "dt-body-right", "visible":false},
	            {title:"Pret &euro;", data: "pretEuro", className: "dt-body-right", "visible":false},
	            {title:"Garantial", data: "garantial"},
	            {title:"Observatii", data: "observatii"},
	            {title:"Depozit", data: "den_depozit", sortable:true, searchable:false},
	            {title:"Angajatid", data: "angajatid", sortable:true, searchable:false, "visible":false},
	            {title:"Angajat", data: "angajat", sortable:true, searchable:false},
	            {title:"dez_id", data: "dez_id","bVisible": false},
	            {title:"dez_articolid", data: "dez_articolid","bVisible": false},
	            {title:"dez_denumire", data: "dez_denumire","bVisible": false},
	            {title:"dez_serie", data: "dez_serie","bVisible": false},
	            {title:"dez_dep_out", data: "dez_dep_out","bVisible": false, searchable:false},
	            {title:"dez_dep_in", data: "dez_dep_in","bVisible": false, searchable:false},
	            {title:"cod_ext", data: "cod_ext","bVisible": false},
	            {title:"dez_miscari_id", data: "dez_miscari_id","bVisible": false},
	            {title:"claimid", data: "claimid","bVisible": false}	            
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				//{ "bSearchable": false, "aTargets": [1,2,3,4,5,6,7,8] },
				{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2,3]},
				//{ "className": "dt-body-right", "targets": [5,6,7,8]},
				//{"width": "50px", "targets": [0]},
				//{"bVisible": false, "aTargets": [0,1,11]}, 
				//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
			],
			"columnDefs": [
	           //{"width": "10%", "targets": [0,1,2] },
	           //{"visible": false, "searchable": false, "targets": [0,3,4]},
	           //{ responsivePriority: 1, targets: 0 },
	           //{ responsivePriority: 2, targets: 1 }
	        ],
	        "order": [
	            [0, "desc"]
	        ],
	        "createdRow": function ( row, data, index ) {
	            if ( data['dif'] != '0' ) {
	            	$(row).addClass('inactive');
	            }
	        },
	        "buttons": [	        	
				{ className: 'btn btn-success btn-outlines btn-sm det_add', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
					action: function ( e, dt, node, config ) {
						editMiscariDet('add');
				    }
				},
				{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
					action: function ( e, dt, node, config ) {
				        editMiscariDet('edit');
				    }				
				},		
				{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
					action: function ( e, dt, node, config ) {
						editMiscariDet('delete');
				    }				
				},
				{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-exchange fa-lg"></i>', titleAttr: 'Transfer depozite',
					action: function ( e, dt, node, config ) {
						editMiscariDet('transfer');
				    }
				},
				{
		        	extend: 'print',
		        	className: 'btn btn-outline-dark btn-sm', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
		        	title: 'Bon transfer',
		        	action: function ( e, dt, node, config ) {
					if($('#miscari_id').val() != ''){
						PrintSetup({'type':'PV_predare_primire_miscare', 'data':{miscari_id : $('#miscari_id').val()} });	   
				    }    
				    else {
					alert('Nu ati selectat nici o inregistrare pentru tiparie.');
					return false;
					}
				}			 	   
	        },
				
	        ]
	    });

		$('#gridMiscariDet tbody').on('click', 'tr', function () {	
			/*
			if($('#status').val() > 0){
				alert('Nu puteti modifica o miscare finalizata.\r\n Repuneti miscarea in lucru pentru a efectua modificarile.');
				return false;
			}
			*/
		
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	dataTable.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        data = dataTable.row(this).data();	
	        resetareForm('MiscariDetForm');
	        
	        $("#stoc").text('');
	        $("#miscari_det_id").val( data['miscari_det_id'] ); 
	        $("#articolid").val( data['articolid'] );        
	        $("#denumire").val( data['denumire'] );
	        $("#iesit").val( data['iesit'] ); 
	        $("#intrat").val( data['intrat'] );
	        //$("#garantial").prop('checked', (data['garantial'] == '1'));
	        $("#observatii").val( br2nl(data['observatii']) );			
	        $("#garantial").val( data['garantial'] );
	        $("#serie").val( data['serie'] );
	        $("#old_serie").val( data['serie'] );
	        $("#serie_pv").val( data['serie_pv'] );
	        $("#pret").val( data['pret'] );
	        $("#pretEuro").val( data['pretEuro'] );	
	        $("#claimid").val( data['claimid'] );	
	        
	        $("#cod_ext1").text(data['cod_ext']);
	        $("#cod_ext").val(data['cod_ext']);
	        $("#ext_articolid").val(data['ext_articolid']);
	        $("#comandat").val(data['comandat']);
	        $("#det_id").val(data['det_id']);
	        $("#intern" ).prop('checked', (data['intern'] == '1'));	  
	        
	        $('#depozit').data( "depozit", data['depozit'] );
	        
	        /*
	        $('#dez_id').val( data['dez_id'] );
	        $('#dez_articolid').val( data['dez_articolid'] );
	        $('#dez_denumire').val( data['dez_denumire'] );
	        $('#dez_serie').val( data['dez_serie'] );
	        $('#old_dez_serie').val( data['dez_serie'] );
	        $("#dezmembrare").prop('checked', (data['dez_id'] > 0));
	        $('#dezmembrare').change(function() {
		        if(data['dez_id'] > 0) {
		            $('#depozit').attr('disabled',true);
		        }
		        else{
		        	$('#depozit').attr('disabled',false);
		       	}      
		    });
	        
	        $('#dez_dep_out').data( "dez_dep_out", data['dez_dep_out'] );
	        $('#dez_dep_in').data( "dez_dep_in", data['dez_dep_in'] );
	        */
	        //searchDepozit($("#articolid").val(), 'depozit');
	        
	        $.ajax({
				type: "POST",
				url: req + 'searchDepozit',
				dataType: "json",
				data: {articolid: $('#articolid').val(), stoc: true},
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
			
			$.ajax({
				type: "POST",
				url: web_path + lang + '/solicitari/ajax/getStoc',
				dataType: "json",
				data: {
					articolid: $("#articolid").val(), 
					comp: 2,
					net: 1
				},
				context: this,
				success: function(data) {
		        	if(data.err != true) {
		        		$("#stoc").text(data.stoc);
		        	}
				}
			});		
			$('#depozit').selectpicker('val', data['depozit']).selectpicker('refresh');			
			
	        //editMiscariDet('edit');
	    });

	}

	function editMiscariDet(mode){
		//$('#result_table').html('');
		
		/*
		if($('#status').val() > 0){
			alert('Nu puteti modifica o miscare finalizata.\r\n Repuneti miscarea in lucru pentru a efectua modificarile.');
			return false;
		}
		*/
		
		if (mode == 'add'){
			/*
			if($("#tip").val() == 'CO' ){
				alert('Nu puteti adauga o pozitie intr-o comanda.');
				return false;
			}
			*/
			if ($("#miscari_id").val() != ''){
				$('#modal_MiscariDet').modal('show');	
				resetareForm('MiscariDetForm');
				$("#cod_ext").text('');
				//$('#gridDetService').DataTable().ajax.reload();
				$('#gridMiscariDet').find('.selectat').removeClass('selectat');
				searchDepozitcuStoc('', 'depozit');
			} 
			else {
				alert('Nu ati selectat nici o fisa pentru adaugare');
				return false;
			}			
		}		
		if (mode == 'edit') {			
			//var id = $("#miscari_det_id").val();		
			if ($("#miscari_det_id").val() != '' && $("#miscari_id").val() != '') {
				
				//validez daca am claimid generat
				if($("#garantial").val() == 1 && $("#claimid").val() == 0){
					alert('Nu puteti procesa aceasta inregistrare.\r\nNu a fost generata reclamatie catre furnizor.');
					return false;
				}
				
				$('#result_tab').hide();
				$('#modal_MiscariDet').modal('show');
				$('#depozit').selectpicker('val', $('#depozit').data( "depozit") ).selectpicker('refresh');
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}		
		if (mode == 'delete') {
			if($("#status").val() > 0 ){
				alert('Nu puteti sterge o pozitie dintr-o miscare inchisa.');
				return false;
			}
			if ($('#miscari_det_id').val() != ''){				
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'deleteMiscariDet',
						dataType: "json",
						context: this,
						data: "miscari_det_id=" + $('#miscari_det_id').val() + '&status=' + $("#status").val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		resetareForm('MiscariDetForm');
				        		$('#gridMiscariDet').DataTable().ajax.reload();
				        	}
				        	else {
				        		alert(responseText.msg);
				        	}
				        }
					});	
				};
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
			return false;
		}	
		if (mode == 'transfer'){
			if ($("#miscari_id").val() != ''){
				$('#modal_Transfer').modal('show');	
				resetareForm('TransferForm');
				$("#cod_ext").text('');
				//$('#gridDetService').DataTable().ajax.reload();
				$('#gridMiscariDet').find('.selectat').removeClass('selectat');
				searchDepozit('', 'depozit');
			} 
			else {
				alert('Nu ati selectat nici o fisa pentru adaugare');
				return false;
			}			
		}		
	}

	$('#MiscariDetForm_save').click(function(){
		var addArticol = false;
		
		if (!$('#articolid').val() && $('#denumire').val() != ''){
			if(confirm('Acest articol nu exista.\n\Doriti adaugarea si comandarea lui ?')){
				var addArticol = true;
				$( "#comanda" ).prop( "checked", true );
			}
		}
		
		var Form = $("#MiscariDetForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveMiscariDet',
	        data: Form.serialize() + '&miscari_id=' + $("#miscari_id").val() + '&addArticol=' + addArticol + '&status=' + $("#status").val() + '&tip=' + $("#tip").val() + '&tip_id=' + $("#tip_id").val(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridMiscariDet').DataTable().ajax.reload();
	        		//$("#service_man_id").val(obj.service_man_id);
	        		$('#modal_MiscariDet').modal('hide');
	        	}
	        }
	    }); 
	})
	
	$( "#denumire" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchArticol',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val()},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.id + ' - ' + item.ext_articolid + ' - ' + item.value + ' - ' + item.stoc + ' buc.',
								value: item.value,
								id: item.id,
								saga: item.ext_articolid,
								stoc: item.stoc,
								pretEuro: item.pretEuro,
								pret: item.pret,
								um: item.um,
								cod_ext: item.cod_ext,
								garantie: item.garantie
							}
						}));
					};
				}
			});	
		},		
		minLength: 2,
		select: function( event, ui ) {	
			$("#articolid").val( ui.item.id ).data("saga", ui.item.saga);
			$("#denumire").data("old", ui.item.value);
			$("#stoc").text(ui.item.stoc);
			$("#cod_ext1").text(ui.item.cod_ext);
			$("#cod_ext").val(ui.item.cod_ext);
			$("#ext_articolid").val(ui.item.saga);
			$("#pret").val(ui.item.pret);
			$("#pretEuro").val(ui.item.pretEuro);
			
			$('#existente').empty();
			$('#depozite').remove( "#existente" );

			//searchDepozit($("#articolid").val(), 'depozit');
			searchDepozitcuStoc($("#articolid").val(), 'depozit');
			
			/*
			$.ajax({
				type: "POST",
				url: req + 'searchDepozit',
				dataType: "json",
				data: {articolid: $('#articolid').val(), stoc: true},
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
			*/
			
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#articolid").val('');
	            $("#stoc").text('');
				$("#cod_ext").text('');
				$("#ext_articolid").val('');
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
	});
	
	
	
	$( "#cod_ext" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchArticol',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val()},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.ext_articolid + ' - ' + item.value,
								value: item.value,
								id: item.id,
								saga: item.ext_articolid,
								stoc: item.stoc,
								pretEuro: item.pretEuro,
								pret: item.pret,
								um: item.um
							}
						}));
					};
				}
			});	
		},		
		minLength: 2,
		select: function( event, ui ) {	
			$("#articolid").val( ui.item.id ).data("saga", ui.item.saga);
			$("#denumire").data("old", ui.item.value);
			$("#stoc").text(ui.item.stoc);
			$("#cod_ext").text(ui.item.saga);
			$("#ext_articolid").val(ui.item.saga);
			$("#pret").val(ui.item.pret);
			$("#pretEuro").val(ui.item.pretEuro);
			
			searchDepozitcuStoc($("#articolid").val(), 'depozite');
			/*
			$.ajax({
				type: "POST",
				url: req + 'searchDepozit',
				dataType: "json",
				data: {articolid: $('#articolid').val(), stoc: true},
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
			*/
			
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#articolid").val('');
	            $("#stoc").text('');
				$("#cod_ext").text('');
				$("#ext_articolid").val('');
	        }	        
	    },
	    open: function(event, ui){
	      //_log(ui.content.length);
	    	//var len = ui.content.length;
	    	//$(this).data('count',$('.ui-autocomplete > li').length);
	    	if ($('.ui-autocomplete > li').length == 1) {
	    		$(".ui-menu-item:eq(0)").trigger("click");
	    		return false;
	    	}
	    }
	});
	
	$( "#cod_ext" ).bind( "keyup", function() {
		$("#articolid").val('');
	});
	
	/*
	$( "#dez_denumire" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchArticol',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val()},
				context: this,
				success: function(data) {
					if (data != null) {
						if (data != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.id + ' - ' + item.ext_articolid + ' - ' + item.value + ' - ' + item.stoc + ' buc.',
									value: item.value,
									id: item.id,
									saga: item.ext_articolid,
									stoc: item.stoc,
									pretEuro: item.pretEuro,
									pret: item.pret,
									um: item.um,
									cod_ext: item.cod_ext,
									garantie: item.garantie
								}
							}));
						}
					};
				}
			});	
		},		
		minLength: 2,
		select: function( event, ui ) {	
			$("#dez_articolid").val( ui.item.id ).data("saga", ui.item.saga);
			$("#dez_denumire").data("old", ui.item.value);
		
			//searchDepozit($("#dez_articolid").val(), 'depozit');
			
			$.ajax({
				type: "POST",
				url: req + 'searchDepozit',
				dataType: "json",
				data: {articolid: $('#dez_articolid').val(), stoc: true},
				context: this,
				success: function(response) {
					if (response.err != true) {
						$('#existente').empty();
						$('#dez_dep_out').remove( "#existente" );

						var len = Object.keys(response.data).length;
						if (len > 0){
							var text_depozite = "<optgroup id='existente' class='existente' label='Depozite' >";							
							$.each(response.data, function(key, value) {
								text_depozite += '<option value = "'+key+'">'+value+'</option>")';
							});
							text_depozite += "</optgroup>";
							$('#dez_dep_out').prepend(text_depozite);
						}
						
						$('#dez_dep_out').selectpicker('refresh');
					};
				}
			});	
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#dez_articolid").val('');
	            //$("#stoc").text('');
				//$("#cod_ext").text('');
				//$("#ext_articolid").val('');
	        }	        
	    },
	    open: function(event, ui){
	      //_log(ui.content.length);
	    	//var len = ui.content.length;
	    	//$(this).data('count',$('.ui-autocomplete > li').length);
	    	if ($('.ui-autocomplete > li').length == 1) {
	    		$(".ui-menu-item:eq(0)").trigger("click");
	    		return false;
	    	}
	    }
	});
	
	$( "#dez_denumire" ).bind( "keyup", function() {
		$("#dez_articolid").val('');
	});
	*/
	

	$( "#den_transf" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchArticol',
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
								pretEuro: item.pretEuro,
								pret: item.pret,
								um: item.um,
								cod_ext: item.cod_ext,
								garantie: item.garantie
							}
						}));
					};
				}
			});	
		},		
		minLength: 2,
		select: function( event, ui ) {	
			$("#articolid_transf").val( ui.item.id ).data("saga", ui.item.saga);
			$("#den_transf").data("old", ui.item.value);			
	
			$.ajax({
				type: "POST",
				url: req + 'searchDepozit',
				dataType: "json",
				data: {articolid: $('#articolid_transf').val(), stoc: true},
				context: this,
				success: function(response) {
					if (response.err != true) {
						$('#existente').empty();
						$('#depozit_out').remove( "#existente" );

						var len = Object.keys(response.data).length;
						if (len > 0){
							var text_depozite = "<optgroup id='existente' class='existente' label='Depozite' >";							
							$.each(response.data, function(key, value) {
								text_depozite += '<option value = "'+key+'">'+value+'</option>")';
							});
							text_depozite += "</optgroup>";
							$('#depozit_out').prepend(text_depozite);
						}
						
						$('#depozit_out').selectpicker('refresh');
					};
				}
			});	
			
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#articolid_transf").val('');	            
	        }	        
	    },
	    open: function(event, ui){
	    	if ($('.ui-autocomplete > li').length == 1) {
	    		$(".ui-menu-item:eq(0)").trigger("click");
	    		return false;
	    	}
	    }
	});
	
	$( "#den_transf" ).bind( "keyup", function() {
		$("#articolid_transf").val('');
	});
	
	$('#TransferForm_save').click(function(){		
		var Form = $("#TransferForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveTransfer',
	        data: Form.serialize() + '&miscari_id=' + $("#miscari_id").val(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridMiscariDet').DataTable().ajax.reload();
	        		//$("#service_man_id").val(obj.service_man_id);
	        		$('#modal_Transfer').modal('hide');
	        		$('#existente').empty();
					$('#depozit_out').remove( "#existente" );
					$('#depozit_out').selectpicker('refresh');
	        	}
	        }
	    }); 
	})
	
	
	function loadGridTransfer(){
		//datatable
		var dataTable_tr = $('#gridTransfer').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridTransfer',
	            type: "POST",
		        data: function(d) {
		        	d.miscari_id = $("#miscari_id").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(65),
	        "scrollX": true,
	        "dom": 'ZBf<"#toolbar">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": true,
	        "colReorder": false,
	        "columns": [
	            {title:"Id", data: "miscari_det_id", "visible":true},
	            {title:"articolid", data: "articolid", className: "dt-body-right"}, 
	            {title:"SAGA", data: "ext_articolid"},
	            {title:"Denumire", data: "denumire"},
	            {title:"Serie", data: "serie"},	            
	            {title:"Iesit", data: "iesit", className: "dt-body-right"},
	            {title:"Intrat", data: "intrat", className: "dt-body-right"},
	            {title:"Pret", data: "pret", className: "dt-body-right", "visible":false},
	            {title:"Pret &euro;", data: "pretEuro", className: "dt-body-right", "visible":false}	              
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				//{ "bSearchable": false, "aTargets": [1,2,3,4,5,6,7,8] },
				{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2,3]},
				//{ "className": "dt-body-right", "targets": [5,6,7,8]},
				//{"width": "50px", "targets": [0]},
				//{"bVisible": false, "aTargets": [0,1,11]}, 
				//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
			],
	        "order": [
	            [0, "desc"]
	        ],
	        "buttons": [	        	
				{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
					action: function ( e, dt, node, config ) {
						editTransfer('add');
				    }
				},
				{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
					action: function ( e, dt, node, config ) {
				        editTransfer('edit');
				    }				
				},		
				{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
					action: function ( e, dt, node, config ) {
						editTransfer('delete');
				    }				
				},
				{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-exchange fa-lg"></i>', titleAttr: 'Transfer depozite',
					action: function ( e, dt, node, config ) {
						editTransfer('transfer');
				    }
				}
				
	        ]
	    });

		$('#gridTransfer tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	dataTable.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        data = dataTable.row(this).data();	
	        resetareForm('TransferForm');
	        $("#miscari_det_id").val( data['miscari_det_id'] ); 
	        $("#articolid_trans").val( data['articolid_trans'] );        
	        $("#denumire").val( data['denumire'] );
	        $("#iesit").val( data['iesit'] ); 
	        $("#intrat").val( data['intrat'] );
	        //$("#garantial").prop('checked', (data['garantial'] == '1'));
	        $("#observatii").val( br2nl(data['observatii']) );			
	        $("#garantial").val( data['garantial'] );
	          
	        
	        $('#depozit').data( "depozit", data['depozit'] );
	        $('#dez_id').val( data['dez_id'] );
	        $('#dez_articolid').val( data['dez_articolid'] );
	        $('#dez_denumire').val( data['dez_denumire'] );
	        $('#dez_serie').val( data['dez_serie'] );
	        $("#dezmembrare").prop('checked', (data['dez_id'] > 0));
	        
	        $.ajax({
				type: "POST",
				url: req + 'searchDepozit',
				dataType: "json",
				data: {articolid: $('#articolid').val(), stoc: true},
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
			
			$.ajax({
				type: "POST",
				url: web_path + lang + '/solicitari/ajax/getStoc',
				dataType: "json",
				data: {
					articolid: $("#articolid").val(), 
					comp: 2,
					net: 1
				},
				context: this,
				success: function(data) {
		        	if(data.err != true) {
		        		$("#stoc").text(data.stoc);
		        	}
				}
			});		
			$('#depozit').selectpicker('val', data['depozit']).selectpicker('refresh');			
			
	        //editMiscariDet('edit');
	    });

	}
	
	
	
	
	function loadGridMiscariSolduri(){
		//datatable
		var dataTable_solduri = $('#gridMiscariSolduri').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridMiscariSolduri',
	            type: "POST",
		        data: function(d) {
		        	d.src_angajat_in = $("#src_angajat_in").val(),
		        	d.src_angajat_out = $("#src_angajat_out").val(),
		        	d.src_depozit = $("#src_depozit").val()
		        },
		        "deferRender": true
	        },
	        drawCallback: function () {
	            var sumOut = $('#gridMiscariSolduri').DataTable().column(8).data().sum();
	            var sumIn = $('#gridMiscariSolduri').DataTable().column(9).data().sum();
	            $('.totalOut').html(sumOut.toFixed(2));
	            $('.totalIn').html(sumIn.toFixed(2));
	        },
	        "scrollY": calcDataTableHeight(70),
	        "scrollX": true,
	        "dom": 'ZBf<"#toolbar_solduri">rtiS',
	        "deferRender": false,//true,
	        "responsive": false,
	        "autoWidth": true,
	        "colReorder": false,
	        "columns": [
	            {title:"id", data: "miscari_det_id", "bVisible": false},
	            {title:"Data", data: "data"},
	            {title:"Doc", data: "doc"},
	            {title:"Preda", data: "preda"},
	            {title:"Primeste", data: "primeste"},
	            {title:"Articolid", data: "articolid","className": "dt-body-right"}, 
	            {title:"Saga", data: "ext_articolid"},
	            {title:"Denumire", data: "denumire", className:"col-wrap"},	                       
	            {title:"Iesit", data: "iesit", "className": "dt-body-right"},
	            {title:"Intrat", data: "intrat", "className": "dt-body-right"},
	            {title:"Depozit", data: "depozit_name", "className": "dt-body-right","bSearchable": false},
	            {title:"Serie", data: "serie", "className": "dt-body-right" },	 
	            {title:"Pret", data: "pret", "className": "dt-body-right", "bVisible": false,},
	            {title:"Euro", data: "pretEuro", "className": "dt-body-right", "bVisible": false,},
	            {title:"Gar.", data: "garantial"},
	            {title:"Obs.", data: "observatii", className:"col-wrap"},
	            {title:"Partener", data: "partener", className:"col-wrap"}
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				//{ "bSearchable": false, "aTargets": [1,2,3,4,5,6,7,8] },
				//{ "bAutoWidth": false, "aTargets": []},
				//{ "className": "dt-body-center", "targets": [2,3]},
				//{ "className": "dt-body-right", "targets": []},
				//{"width": "50px", "targets": [0]},
				//{"bVisible": false, "aTargets": []}, 
				//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
			],
			"columnDefs": [
	           //{"width": "10%", "targets": [0,1,2] },
	           //{"visible": false, "searchable": false, "targets": [0,3,4]},
	           //{ responsivePriority: 1, targets: 0 },
	           //{ responsivePriority: 2, targets: 1 }
	        ],
	        "order": [
	            [0, "desc"]
	        ],
	        
	        "buttons": [{
	        	extend: 'print',
	        	className: 'btn btn-outline-dark btn-sm', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
	        	title: 'Articole OnService',
	        	action: newExportAction,        	
	        	customize: function ( win ) {    
	                $(win.document.body).find('table').addClass('compact print');
	                $(win.document.body).addClass('print');
	            },            
	            autoprint: false            
	        },
	        { extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
	    	  filename: 'Miscari produs',
	    	  title: '*',
	    	  action: newExportAction
	        }],
	        initComplete: function(){
	        	$('#gridMiscariSolduri_filter input').unbind();
	            $('#gridMiscariSolduri_filter input').bind('keyup', function(e) {
	                if(e.keyCode == 13) {
	                    dataTable_solduri.search( this.value ).draw();
	                }
	            });  
	        	$('#selector_solduri').appendTo( $('#toolbar_solduri') );
	        }  
	    });
	}
	
	

	
	function loadGridMiscariProdus(){
		//datatable
		var dataTable_produs = $('#gridMiscariProdus').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridMiscariProdus',
	            type: "POST",
	            /*
		        data: function(d) {
		        	d.src_angajat = $("#src_angajat").val()
		        },
		        */
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(60),
	        "scrollX": true,
	        "dom": 'ZBf<"#toolbar_produs">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": true,
	        "colReorder": false,
	        "columns": [
	            {title:"id", data: "miscari_det_id"},
	            {title:"Data", data: "data"},
	            {title:"Doc", data: "doc"},
	            {title:"Articolid", data: "articolid"}, 
	            {title:"Cod", data: "ext_articolid"},
	            {title:"Denumire", data: "denumire"},
	            {title:"Serie", data: "serie", "bVisible": false},	
	            {title:"Serie", data: "serie_pv"},
	            {title:"Iesit", data: "iesit"},
	            {title:"Intrat", data: "intrat"},
	            {title:"Pret", data: "pret"},
	            {title:"Pret &euro;", data: "pretEuro"},
	            {title:"Garantial", data: "garantial"},
	            {title:"Observatii", data: "observatii"}
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				//{ "bSearchable": false, "aTargets": [1,2,3,4,5,6,7,8] },
				{ "bAutoWidth": false, "aTargets": []},
				//{ "className": "dt-body-center", "targets": [2,3]},
				{ "className": "dt-body-right", "targets": []},
				//{"width": "50px", "targets": [0]},
				{"bVisible": false, "aTargets": []}, 
				//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
			],
			"columnDefs": [
	           //{"width": "10%", "targets": [0,1,2] },
	           //{"visible": false, "searchable": false, "targets": [0,3,4]},
	           //{ responsivePriority: 1, targets: 0 },
	           //{ responsivePriority: 2, targets: 1 }
	        ],
	        "order": [
	            [0, "desc"]
	        ],
	        "buttons": [				
				
	        ],
	        initComplete: function(){
	        	$('#gridMiscariProdus_filter input').unbind();
	            $('#gridMiscariProdus_filter input').bind('keyup', function(e) {
	                if(e.keyCode == 13) {
	                    dataTable_produs.search( this.value ).draw();
	                }
	            }); 
	        	$('#selector_produs').appendTo( $('#toolbar_produs') );
	        }  
	    });
		/*
		$('#gridMiscariProdus tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	dataTable_produs.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        data = dataTable_produs.row(this).data();
	    });
	    */
	}
	
	
	//dezmembrari
	function loadGridDez(){
	//datatable
	var dataTable = $('#gridDez').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadGridDez',
            type: "POST",
	        data: function(d) {
	            //d.finalizate = $("#finalizate").is(':checked')
	            //d.status = $("#grid_status").val()
	        },
	        "deferRender": true
        },
        "scrollY": calcDataTableHeight(70),
        "scrollX": true,
        "dom": 'ZBf<"#toolbar_left">rtiS',
        "deferRender": true,
        "responsive": false,
        "autoWidth": true,
        "colReorder": false,
        "fixedColumns": false,
        "columns": [
            {title:"Id", data: "dez_id", "className": "dt-body-right"},            
            {title:"Articolid", data: "from_articolid", "className": "dt-body-right"},
            {title:"Denumire", data: "from_denumire", "width":"50px"}, 
            {title:"Serie", data: "from_serie", "className": "dt-body-right"},
            {title:"Depozit", data: "dez_dep_in_name","searchable": false, "className": "dt-body-right"},
            {title:"Depozit", data: "dez_dep_in", "bVisible": false,"searchable": false},  
            {title:"Depozit", data: "dez_dep_out", "bVisible": false,"searchable": false},
            //{title:"Dez_denumire", data: "dez_denumire", "bVisible": false},
            //{title:"Dez_articolid", data: "dez_articolid", "bVisible": false},
            //{title:"Dez_serie", data: "dez_serie", "bVisible": false},
            //{title:"Dez_iesit", data: "dez_iesit", "bVisible": false},
            {title:"Miscari_id", data: "miscari_id", "bVisible": false},
        ],
        "aoColumnDefs": [
		],
		"columnDefs": [
           //{"width": "20%", "targets": [3] },
           //{"visible": false, "searchable": false, "targets": [0,3,4]},
           //{ responsivePriority: 1, targets: 0 },
           //{ responsivePriority: 2, targets: 1 }
        ],
        "order": [
            [0, "desc"]
        ],
        "buttons": [ 
			       	
			{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
				action: function ( e, dt, node, config ) {
					editDezmembrari('add');
			    }
			},
			{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
				action: function ( e, dt, node, config ) {
			        editDezmembrari('edit');
			    }				
			},		
			{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
				action: function ( e, dt, node, config ) {
					editDezmembrari('delete');
			    }				
			},
			{ className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
				action: function ( e, dt, node, config ) {
					ExportDezmembrari();
			    }				
			}
			
        ],
        initComplete: function(){
        	$('#selector').appendTo( $('#toolbar_left') );
        }       
    });

	$('#gridDez tbody').on('click', 'tr', function () {			
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
        	dataTable.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }			
        data = dataTable.row(this).data();
        
        $("#dez_id").val( data['dez_id'] );
        $("#miscari_id").val( data['miscari_id'] );
        $("#data").val( data['data'] );
        $("#from_articolid").val( data['from_articolid'] );
        $("#from_denumire").val( data['from_denumire'] );    
        $("#from_serie").val( data['from_serie'] );    
        $("#old_from_serie").val( data['old_from_serie'] );    
        $("#dez_dep_out").data("depozit", data['dez_dep_out'] );
        $("#dez_dep_in").data("depozit", data['dez_dep_in'] );
        
        $('#dez_dep_out').selectpicker('val', $('#dez_dep_out').data( "depozit") ).selectpicker('refresh');
		$('#dez_dep_in').selectpicker('val', $('#dez_dep_in').data( "depozit") ).selectpicker('refresh');
				
        /*
        $("#dez_articolid").val( data['dez_articolid'] );
        $("#dez_denumire").val( data['dez_denumire'] );    
        $("#dez_serie").val( data['dez_serie'] ); 
        $("#dez_iesit").val( data['dez_iesit'] );
        */
        $('#gridDezDet').DataTable().ajax.reload();
        //resetareForm('MiscariDetForm');
    });

}

	function ExportDezmembrari(){
		$.ajax({
	  		type : "POST",
	  		url: req +'exportDezmembrari',
	  		data: {
	  			//inv_m_id : $("#inv_m_id").val()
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
		  		    $a.attr("download","export_dezmembrari.xlsx");
		  		    $a[0].click();
		  		    $a.remove();
	  			}
	  		}
	  	});
	}


	 
 function editDezmembrari(mode){

		if (mode == 'add'){
			$('#modal_Dezmembrari').modal('show');	
			resetareForm('DezmembrariForm');
			$('#gridDez').find('.selectat').removeClass('selectat');
			searchDepozit('', 'dez_dep_out');			
		}		
		if (mode == 'edit') {		
			if ($("#dez_id").val() != '') {				
				//validez daca am claimid generat
				/*
				if($("#garantial").val() == 1 && $("#claimid").val() == 0){
					alert('Nu puteti procesa aceasta inregistrare.\r\nNu a fost generata reclamatie catre furnizor.');
					return false;
				}	
				*/			
				$('#modal_Dezmembrari').modal('show');
				$('#dez_dep_out').selectpicker('val', $('#dez_dep_out').data( "depozit") ).selectpicker('refresh');
				$('#dez_dep_in').selectpicker('val', $('#dez_dep_in').data( "depozit") ).selectpicker('refresh');
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}		
		if (mode == 'delete') {
			if ($('#dez_id').val() != ''){				
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'deleteDezmembrari',
						dataType: "json",
						context: this,
						data: "dez_id=" + $('#dez_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		resetareForm('DezmembrariForm');
				        		$('#gridDez').DataTable().ajax.reload();
				        		$('#gridDezDet').DataTable().ajax.reload();
				        	}
				        	else {
				        		alert(responseText.msg);
				        	}
				        }
					});	
				};
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
			return false;
		}
	}

	$('#DezmembrariForm_save').click(function(){
		var addArticol = false;		
		
		/*
		if (!$('#out_articolid').val() && $('#out_denumire').val() != ''){
			if(confirm('Acest articol nu exista.\n\Doriti adaugarea si comandarea lui ?')){
				var addArticol = true;
				$( "#comanda" ).prop( "checked", true );
			}
		}
		*/		
		
		var Form = $("#DezmembrariForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveDezmembrari',
	        data: Form.serialize() +  '&addArticol=' + addArticol,// + '&miscari_id=' + $("#miscari_id").val() +,
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridDez').DataTable().ajax.reload();
	        		$('#gridDezDet').DataTable().ajax.reload();
	        		$('#modal_Dezmembrari').modal('hide');
	        	}
	        }
	    }); 
	});
	
	$('#DezmembrariForm_rezolvat').click(function(){
		var addArticol = false;		
		var Form = $("#DezmembrariForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'rezolvatDezmembrari',
	        data: Form.serialize() +  '&addArticol=' + addArticol,
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridDez').DataTable().ajax.reload();
	        		$('#gridDezDet').DataTable().ajax.reload();
	        		$('#modal_Dezmembrari').modal('hide');
	        	}
	        }
	    }); 
	})
	
	$( "#from_denumire" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchArticol',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val()},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.id + ' - ' + item.ext_articolid + ' - ' + item.value + ' - ' + item.stoc + ' buc.',
								value: item.value,
								id: item.id,
								saga: item.ext_articolid,
								stoc: item.stoc,
								pretEuro: item.pretEuro,
								pret: item.pret,
								um: item.um,
								cod_ext: item.cod_ext,
								garantie: item.garantie
							}
						}));
					};
				}
			});	
		},		
		minLength: 2,
		select: function( event, ui ) {	
			$("#from_articolid").val( ui.item.id ).data("saga", ui.item.saga);
			$("#from_denumire").data("old", ui.item.value);
			$("#from_stoc").text(ui.item.stoc);
			searchDepozitcuStoc($("#from_articolid").val(), 'dez_dep_out');			
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#from_articolid").val('');
	            $("#from_stoc").text('');
				//$("#cod_ext").text('');
				//$("#ext_articolid").val('');
	        }	        
	    },
	    open: function(event, ui){
	    	if ($('.ui-autocomplete > li').length == 1) {
	    		$(".ui-menu-item:eq(0)").trigger("click");
	    		return false;
	    	}
	    }
	});
	
	$( "#from_denumire" ).bind( "keyup", function() {
		$("#from_articolid").val('');
	});
	
		
	
	//dezmembrari
function loadGridDezDet(){
	//datatable
	var dataTable = $('#gridDezDet').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadGridDezDet',
            type: "POST",
	        data: function(d) {
	            //d.finalizate = $("#finalizate").is(':checked')
	            d.dez_id = $("#dez_id").val()
	        },
	        "deferRender": true
        },
        "scrollY": calcDataTableHeight(70),
        "scrollX": true,
        "dom": 'ZBf<"#toolbar_left">rtiS',
        "deferRender": true,
        "responsive": false,
        "autoWidth": true,
        "colReorder": false,
        "fixedColumns": false,
        "columns": [
            {title:"Id", data: "dez_id", "bVisible": false},  
            //{title:"Id", data: "miscari_det_id", "bVisible": false},     
            {title:"Id", data: "dez_det_id"},                 
            {title:"Articolid", data: "articolid", "className": "dt-body-right"},
            {title:"Denumire", data: "denumire", "width":"50px"}, 
            {title:"Serie", data: "serie", "className": "dt-body-right"},  
            {title:"Iesit", data: "iesit", "className": "dt-body-right"}, 
            {title:"Intrat", data: "intrat", "className": "dt-body-right"}, 
            {title:"Depozit", data: "depozit_name", "className": "dt-body-right","searchable": false},
            {title:"Depozit", data: "depozit", "bVisible": false}, 
        ],
        "aoColumnDefs": [
		],
		"columnDefs": [
           //{"width": "20%", "targets": [3] },
           //{"visible": false, "searchable": false, "targets": [0,3,4]},
           //{ responsivePriority: 1, targets: 0 },
           //{ responsivePriority: 2, targets: 1 }
        ],
        "order": [
            [0, "desc"]
        ],
        "buttons": [
		/*
			{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
				action: function ( e, dt, node, config ) {
					editDezmembrariDet('add');
			    }
			},
		*/	{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg">  Dezasamblare</i>', titleAttr: 'Dezasamblare',
				action: function ( e, dt, node, config ) {
					editDezmembrariDet('dezmembrare');
			    }
			},
			{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg">  Asamblare</i>', titleAttr: 'Asamblare',
				action: function ( e, dt, node, config ) {
					editDezmembrariDet('asamblare');
			    }
			},
			{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
				action: function ( e, dt, node, config ) {
			        editDezmembrariDet('edit');
			    }				
			},		
			{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
				action: function ( e, dt, node, config ) {
					editDezmembrariDet('delete');
			    }				
			}
        ],
        initComplete: function(){
            //$("#toolbar_left").html('<button type="button" id="any_button">Click Me!</button>');   
        	$('#selector').appendTo( $('#toolbar_left') );
        }       
    });

	$('#gridDezDet tbody').on('click', 'tr', function () {			
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
        	dataTable.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }			
        data = dataTable.row(this).data();
		
		$("#dez_id").val( data['dez_id'] );
		$("#dez_det_id").val( data['dez_det_id'] );        
        $("#dez_articolid").val( data['articolid'] );
        $("#dez_denumire").val( data['denumire'] );    
        $("#dez_serie").val( data['serie'] ); 
        $("#dez_iesit").val( data['iesit'] );
        $("#dez_intrat").val( data['intrat'] );
    });
 }
	
	
	
	
	function editDezmembrariDet(mode){

		if (mode == 'add'){			
			if ($("#dez_id").val() != '') {						
				$('#modal_DezmembrariDet').modal('show');	
				resetareForm('DezmembrariDetForm');
				$('#gridDezDet').find('.selectat').removeClass('selectat');		
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}	
		if (mode == 'dezmembrare'){
			$('.dezasamblare').removeClass('hidden');	
			$('.asamblare').addClass('hidden');	
			if ($("#dez_id").val() != '') {						
				$('#modal_DezmembrariDet').modal('show');	
				resetareForm('DezmembrariDetForm');
				$('#dez_tip').val('dezmembrare');
				$('#gridDezDet').find('.selectat').removeClass('selectat');		
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}	
		if (mode == 'asamblare'){	
			$('.dezasamblare').addClass('hidden');	
			$('.asamblare').removeClass('hidden');	
			if ($("#dez_id").val() != '') {						
				$('#modal_DezmembrariDet').modal('show');	
				resetareForm('DezmembrariDetForm');
				$('#dez_tip').val('asamblare');
				$('#gridDezDet').find('.selectat').removeClass('selectat');		
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}
		if (mode == 'edit') {	
			
			if($('#intrat').val() > 0){
				$('.dezasamblare').addClass('hidden');	
				$('.asamblare').removeClass('hidden');
				$('#dez_tip').val('asamblare');
			}
			else{
				$('.dezasamblare').removeClass('hidden');	
				$('.asamblare').addClass('hidden');
				$('#dez_tip').val('dezmembrare');
			}
			
				
			if ($("#dez_id").val() != '' && $("#dez_det_id").val() != '') {						
				$('#modal_DezmembrariDet').modal('show');
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}		
		if (mode == 'delete') {
			if ($('#dez_det_id').val() != ''){				
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'deleteDezmembrari_det',
						dataType: "json",
						context: this,
						data: "dez_id=" + $('#dez_id').val() + "&dez_det_id=" + $('#dez_det_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		resetareForm('DezmembrariDetForm');
				        		$('#gridDez').DataTable().ajax.reload();
				        		$('#gridDezDet').DataTable().ajax.reload();
				        	}
				        	else {
				        		alert(responseText.msg);
				        	}
				        }
					});	
				};
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
			return false;
		}
	}

	$('#DezmembrariDetForm_save').click(function(){
		var addArticol = false;		
		
		/*
		if (!$('#out_articolid').val() && $('#out_denumire').val() != ''){
			if(confirm('Acest articol nu exista.\n\Doriti adaugarea si comandarea lui ?')){
				var addArticol = true;
				$( "#comanda" ).prop( "checked", true );
			}
		}
		*/		
		
		var Form = $("#DezmembrariDetForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveDezmembrariDet',
	        data: Form.serialize() +  '&addArticol=' + addArticol + '&dez_id=' + $("#dez_id").val() + '&miscari_id=' + $("#miscari_id").val() + '&dez_dep_in=' + $("#dez_dep_in").val(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		//$('#gridDez').DataTable().ajax.reload();
	        		$('#gridDezDet').DataTable().ajax.reload();
	        		$('#modal_DezmembrariDet').modal('hide');
	        		$('#dez_det_id').val(obj.dez_det_id);
	        	}
	        }
	    }); 
	})
	
	
		
	$( "#dez_cod_ext" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchArticol',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val()},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.ext_articolid + ' - ' + item.value,
								value: item.value,
								id: item.id,
								saga: item.ext_articolid,
								stoc: item.stoc,
								pretEuro: item.pretEuro,
								pret: item.pret,
								um: item.um
							}
						}));
					};
				}
			});	
		},		
		minLength: 2,
		select: function( event, ui ) {	
			$("#dez_articolid").val( ui.item.id ).data("saga", ui.item.saga);
			$("#dez_denumire").val(ui.item.value);
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#dez_articolid").val('');
				$("#dez_cod_ext").text('');
				$("#dez_denumire").text('');
	        }	        
	    },
	    open: function(event, ui){
	    	if ($('.ui-autocomplete > li').length == 1) {
	    		$(".ui-menu-item:eq(0)").trigger("click");
	    		return false;
	    	}
	    }
	});	
	
	
	$( "#dez_denumire" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchArticol',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val()},
				context: this,
				success: function(data) {
					if (data != null) {
						if (data != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.id + ' - ' + item.ext_articolid + ' - ' + item.value + ' - ' + item.stoc + ' buc.',
									value: item.value,
									id: item.id,
									saga: item.ext_articolid,
									stoc: item.stoc,
									pretEuro: item.pretEuro,
									pret: item.pret,
									um: item.um,
									cod_ext: item.cod_ext,
									garantie: item.garantie
								}
							}));
						}
					};
				}
			});	
		},		
		minLength: 2,
		select: function( event, ui ) {	
			$("#dez_articolid").val( ui.item.id ).data("saga", ui.item.saga);
			$("#dez_denumire").data("old", ui.item.value);	
			$.ajax({
				type: "POST",
				url: req + 'searchDepozit',
				dataType: "json",
				data: {articolid: $('#dez_articolid').val(), stoc: true},
				context: this,
				success: function(response) {
					if (response.err != true) {
						$('#existente').empty();
						$('#depozit_asamb').remove( "#existente" );

						var len = Object.keys(response.data).length;
						if (len > 0){
							var text_depozite = "<optgroup id='existente' class='existente' label='Depozite' >";							
							$.each(response.data, function(key, value) {
								text_depozite += '<option value = "'+key+'">'+value+'</option>")';
							});
							text_depozite += "</optgroup>";
							$('#depozit_asamb').prepend(text_depozite);
						}
						
						$('#depozit_asamb').selectpicker('refresh');
					};
				}
			});	
			
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#dez_articolid").val('');
	        }	        
	    },
	    open: function(event, ui){
	    	if ($('.ui-autocomplete > li').length == 1) {
	    		$(".ui-menu-item:eq(0)").trigger("click");
	    		return false;
	    	}
	    }
	});
	
	$( "#dez_denumire" ).bind( "keyup", function() {
		$("#dez_articolid").val('');
	});