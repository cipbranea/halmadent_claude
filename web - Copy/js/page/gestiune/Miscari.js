var data, det_data;

$(document).ready(function(){
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#data").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );
	$('.selectpicker').selectpicker('refresh');
	$('.selectpicker').selectpicker('setStyle', 'btn-sm', 'add');

	/*
	$('.selectpicker').selectpicker({
		style: "btn-default btn-sm",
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
	//loadGridTransfer();
	//loadGridMiscariProdus();
	
	$('#src_angajat_in, #src_angajat_out').change(function(){
		$('#gridMiscariSolduri').DataTable().ajax.reload();
	})	
	

	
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
            {title:"Iesit", data: "data", "width":"50px"}, 
            {title:"Nr", data: "nr_doc"},            
            {title:"Preda", data: "nume_out"},
            {title:"Primeste", data: "nume_in"},
            {title:"Partener", data: "nume_partener", "width":"25%"},
            {title:"angajat_out", data: "angajat_out","bVisible": false},
            {title:"angajat_in", data: "angajat_in","bVisible": false},
            {title:"Observatii", data: "observatii"},		
            {title:"tip",data: "tip","bVisible": false},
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
			{ className: 'btn green btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
				action: function ( e, dt, node, config ) {
					editMiscari('add');
			    }
			},
			{ className: 'btn blue btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
				action: function ( e, dt, node, config ) {
			        editMiscari('edit');
			    }				
			},		
			{ className: 'btn red btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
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
        	angajat = '<option value = "'+data['angajat_in']+'" class="added" selected>'+data['nume_in']+'</option>';
        	$('#angajat_in').prepend(angajat);
		};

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
	        		
	        		if(obj.alert){
	        			//alert(obj.alert);
	        			$('input[name=split_comenzi]').prop('checked', false);
	        			$('#modal_split_comenzi').modal('show');
	        		}
	        		
	        	}
	        }
	    });
	     
	})
	
	$('#split_comenzi_save').click(function(){
		_log($("#miscari_id").val());
		//var Form = $("#MiscariForm");
		//$('#modal_split_comenzi').modal('show');
		if($("input[name=split_comenzi]:checked").val()){
			$.ajax({  
		        type: "POST",  
		        url: req + 'splitComenzi',
		        data: 'miscari_id=' + $("#miscari_id").val() + '&split_comenzi=' + $("input[name=split_comenzi]:checked").val(),
		        context: this,
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$('#modal_split_comenzi').modal('hide');
		        		//$('#modal_Miscari').modal('hide');
		        	}
		        }
		    });
		}
		else{
			alert("Selectati o optiune.");
		}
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
	            {title:"dez_id", data: "dez_id","bVisible": false},
	            {title:"dez_articolid", data: "dez_articolid","bVisible": false},
	            {title:"dez_denumire", data: "dez_denumire","bVisible": false},
	            {title:"dez_serie", data: "dez_serie","bVisible": false},
	            {title:"cod_ext", data: "cod_ext","bVisible": false},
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
	        "buttons": [	        	
				{ className: 'btn green btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
					action: function ( e, dt, node, config ) {
						editMiscariDet('add');
				    }
				},
				{ className: 'btn blue btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
					action: function ( e, dt, node, config ) {
				        editMiscariDet('edit');
				    }				
				},		
				{ className: 'btn red btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
					action: function ( e, dt, node, config ) {
						editMiscariDet('delete');
				    }				
				},
				{ className: 'btn green btn-outlines btn-sm', text:'<i class="fa fa-exchange fa-lg"></i>', titleAttr: 'Transfer depozite',
					action: function ( e, dt, node, config ) {
						editMiscariDet('transfer');
				    }
				}
				
	        ]
	    });

		$('#gridMiscariDet tbody').on('click', 'tr', function () {	

			if($('#status').val() > 0){
				alert('Nu puteti modifica o miscare finalizata.\r\n Repuneti miscarea in lucru pentru a efectua modificarile.');
				return false;
			}
		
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
	        $('#dez_id').val( data['dez_id'] );
	        $('#dez_articolid').val( data['dez_articolid'] );
	        $('#dez_denumire').val( data['dez_denumire'] );
	        $('#dez_serie').val( data['dez_serie'] );
	        $("#dezmembrare").prop('checked', (data['dez_id'] > 0));
	        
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
			if ($("#miscari_id").val() != ''){
				$('#modal_MiscariDet').modal('show');	
				resetareForm('MiscariDetForm');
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
			if ($('#miscari_det_id').val() != ''){				
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'deleteMiscariDet',
						dataType: "json",
						context: this,
						data: "miscari_det_id=" + $('#miscari_det_id').val(),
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
	        data: Form.serialize() + '&miscari_id=' + $("#miscari_id").val() + '&addArticol=' + addArticol,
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
			$("#articolid").val( ui.item.id ).data("saga", ui.item.saga);
			$("#denumire").data("old", ui.item.value);
			$("#stoc").text(ui.item.stoc);
			$("#cod_ext1").text(ui.item.cod_ext);
			$("#cod_ext").val(ui.item.cod_ext);
			$("#ext_articolid").val(ui.item.saga);
			$("#pret").val(ui.item.pret);
			$("#pretEuro").val(ui.item.pretEuro);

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
			$("#dez_denumire").data("old", ui.item.value);
			//$("#stoc").text(ui.item.stoc);
			//$("#cod_ext").text(ui.item.saga);
			//$("#ext_articolid").val(ui.item.saga);
			//$("#pret").val(ui.item.pret);
			//$("#pretEuro").val(ui.item.pretEuro);
			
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
			
			/*
			$.ajax({
				type: "POST",
				url: req + 'searchDepozit',
				dataType: "json",
				data: {articolid: $('#dez_articolid').val()},
				context: this,
				success: function(response) {
					if (response.err != true) {
						$.each(response.data, function(key, value) {
						     //$('#depozit').append($("<option></option>").attr("value",key).text(value));
						     //$('#depozit').append($('<option>').text( value ).attr('value', key))
						});
						//$('#dez_depozit').selectpicker('refresh');
					};
				}
			});	
			*/
			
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
	        	}
	        }
	    }); 
	})
	
	/*
	$( "#serie" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchSerie',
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
								um: item.um,
								depozit: item.depozit,
								depozitName: item.depozitName,
								art_sn_id: item.art_sn_id,
								denumire: item.denumire
							}
						}));
					};
				}
			});	
		},		
		minLength: 2,
		select: function( event, ui ) {	
			$("#articolid").val( ui.item.id ).data("saga", ui.item.saga);
			$("#denumire").val(ui.item.denumire);
			$("#stoc").text(ui.item.stoc);
			$("#cod_ext").text(ui.item.cod_ext);
			$("#ext_articolid").val(ui.item.saga);
			$("#pret").val(ui.item.pret);
			$("#pretEuro").val(ui.item.pretEuro);
			$("#art_sn_id").val(ui.item.art_sn_id);
			//$("#serie").val(ui.item.value);

			$('#depozit').empty();//.append($("<option></option>").attr("value",'').text('-selectati-'));
			$('#depozit').append($("<option></option>").attr("value",ui.item.depozit).text(ui.item.depozitName));
			$('#depozit').selectpicker('refresh');
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#articolid").val('');
	            $("#stoc").text('');
				$("#cod_ext").text('');
				$("#ext_articolid").val('');
				$("#art_sn_id").val('');
				$("#denumire").val('');
				$('#depozit').empty();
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
	
	$( "#serie" ).bind( "keyup", function() {
		$("#articolid").val('');
	});
	*/
	
	
	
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
				{ className: 'btn green btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
					action: function ( e, dt, node, config ) {
						editTransfer('add');
				    }
				},
				{ className: 'btn blue btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
					action: function ( e, dt, node, config ) {
				        editTransfer('edit');
				    }				
				},		
				{ className: 'btn red btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
					action: function ( e, dt, node, config ) {
						editTransfer('delete');
				    }				
				},
				{ className: 'btn green btn-outlines btn-sm', text:'<i class="fa fa-exchange fa-lg"></i>', titleAttr: 'Transfer depozite',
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
		        	d.src_angajat_out = $("#src_angajat_out").val()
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
	        	className: 'btn dark btn-outline btn-sm', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
	        	title: 'Articole OnService',
	        	action: newExportAction,        	
	        	customize: function ( win ) {    
	                $(win.document.body).find('table').addClass('compact print');
	                $(win.document.body).addClass('print');
	            },            
	            autoprint: false            
	        },
	        { extend: 'excel', className: 'btn purple btn-outline btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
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
	
		
		