var data, det_data;

$(document).ready(function(){
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#data").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );
	
	$('.selectpicker').selectpicker({
		style: "btn-light btn-sm",
        //iconBase: 'fa',
        //tickIcon: 'fa-check'
    });
	$('.selectpicker').attr('readonly',true);
	
	$('#denumire').codeScanner();
	
	loadGridMiscari();	
	loadGridDetService();
	//loadGridDetArticole();
	//SearchArticol();
	//SearchDetArticol();
	
	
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
	            d.finalizate = $("#finalizate").is(':checked')
	        },
	        "deferRender": true
        },
        "scrollY": calcDataTableHeight(60),
        "scrollX": true,
        "dom": 'ZBf<"#toolbar">rtiS',
        "deferRender": true,
        "responsive": false,
        "autoWidth": true,
        "colReorder": false,
        "columns": [
            {"data": "id"},
            {"data": "data"}, 
            {"data": "angajatid_out"},
            {"data": "angajatid_in"},
            {"data": "angajat_out"},
            {"data": "angajat_in"},
            {"data": "tip"},
            {"data": "tip_id"},
            {"data": "articolid"},
            {"data": "denumire"},
            {"data": "iesit"},
            {"data": "intrat"},
            {"data": "garantial"},
            {"data": "observatii"},                        
        ],
        "aoColumnDefs": [
			//{ "bSortable": false, "aTargets": [9] },
			{ "bSearchable": false, "aTargets": [0,1,2,3,4,5,6,9,10] },
			{ "bAutoWidth": false, "aTargets": [1]},
			//{ "className": "dt-body-center", "targets": [2,3]},
			{ "className": "dt-body-right", "targets": [8,9,10]},
			//{"width": "50px", "targets": [0]},
			{"bVisible": false, "aTargets": [2,3]}, 
			//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
		],
		"columnDefs": [
           //{"width": "10%", "targets": [0,1,2] },
           //{"visible": false, "searchable": false, "targets": [0,3,4]},
           //{ responsivePriority: 1, targets: 0 },
           //{ responsivePriority: 2, targets: 1 }
        ],
        "order": [
            [0, "asc"]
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
			
        ]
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
        
        $("#id").val( data['id'] );
        $("#data").val( data['data'] );
        $("#tip").val( data['tip'] );
        $("#tip_id").val( data['tip_id'] );
        $("#articolid").val( data['articolid'] );        
        $("#denumire").val( data['denumire'] );
        $("#iesit").val( data['iesit'] ); 
        $("#intrat").val( data['intrat'] );
        $("#garantial").val( data['garantial'] );
        $("#observatii").val( br2nl(data['observatii']) );	
        $("#angajat_in").selectpicker('val', data['angajatid_in'] );
        $("#angajat_out").selectpicker('val', data['angajatid_out'] );
		//detaliiArticol( $("#articolid").val() );		
    });

}

function editMiscari(mode){
	$('#result_table').html('');
	
	if (mode == 'add'){
		if ($("#serviceid").val() != ''){
			$('#modal_Miscari').modal('show');	
			$('#result_tab').show();
			resetareForm('MiscariForm');
			$('#gridDetService').DataTable().ajax.reload();
			$("#data").datepicker('setDate', (new Date())).datepicker({dateFormat: 'dd.mm.yy'});
			$("#angajatid").selectpicker('val', angajatid );
			$('#gridMiscari').find('.selectat').removeClass('selectat');
		} 
		else {
			alert('Nu ati selectat nici o fisa pentru modificare');
			return false;
		}			
	}		
	if (mode == 'edit') {			
		var id = $("#id").val();		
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
		if ($('#id').val()){				
			$("#confirm-delete").on("show.bs.modal", function(e) {
				 $('#confirm-body').html('Doriti stergerea acestei inregistrari?');
	        });
			$('#btn-confirm-delete').on('click', function(e) {
				$.ajax({
					type: "POST",
					url: req + 'deleteMiscari',
					dataType: "json",
					context: this,
					data: "id=" + $('#id').val(),
					success: function(responseText){
			        	if(responseText.err != true) {
			        		resetareForm('MiscariForm');
			        		$('#gridMiscari').DataTable().ajax.reload();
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

	$('#MiscariForm_save').click(function(){
		var Form = $("#MiscariForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveMiscari',
	        data: Form.serialize() + '&man_serviceid=' + $("#serviceid").val(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridMiscari').DataTable().ajax.reload();
	        		//$("#service_man_id").val(obj.service_man_id);
	        		$('#modal_Miscari').modal('hide');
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
								label: item.value,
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
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#articolid").val('');
	        }	        
	    },
	    /*
	    response: function (event, ui) {
            var len = ui.content.length;
            _log(len);
            _log(size);
            //$('#count').html('Founded ' + len + ' results');
        },
        */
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
	
	$( "#denumire" ).bind( "keyup", function() {
		$("#articolid").val('');
	});	
	
	$('#searchTip').click(function(){
		
		$('#gridDetService').DataTable().ajax.reload();
		/*
		$('#result_table').html('');
		var trHTML = '';
		$.ajax({  
	        type: "POST",  
	        url: req + 'searchTip',
	        data: {tip_id: $('#tip_id').val()},
	        context: this,
	        success: function (response){
	        	var obj = jQuery.parseJSON(response);
	        	if(obj.err != true) {
	        		$.each(obj.data, function(i, item) {
	        			//trHTML += '<tr><td>' + item.det_denumire + '</td><td>' + item.det_cant + ' buc.</td><td>' + item.det_pret + '</td></tr>';
	        			
	        			trHTML += '<li><div class="col1"><div class="cont"><div class="cont-col1"><div class="label label-sm label-info" id=""><i class="fa fa-check"></i></div></div>';
	        			trHTML += '<div class="cont-col2"><div class="desc">' + item.det_denumire + ' - ' + item.det_cant + ' buc.</div>';
	        			trHTML += '</div></div></div></li>';
	        	    });
	        		
	        	    $('#result_table').append(trHTML);
	        	}
	        }
	    }); 
	    */
	})
	
	
	function loadGridDetService(){
		var dataTable = $('#gridDetService').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridDetService',
	            type: "POST",
		        data: function(d) {
		            d.tip_id = $("#tip_id").val()
		        }
	        },
	        "scrollY": 100,
	        "scrollX": true,
	        "dom": 'Zrti',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": false,
	        "columns": [
	            {"data": "det_serviceid"},
	            {"data": "det_articolid"},
	            {"data": "det_denumire"},            
	            {"data": "det_cant"},
	            {"data": "det_pret"},
	            {"data": "det_pretEuro"},
	            {"data": "det_garantial"},
	            //{"data": "det_serie"},	
	            //{"data": "det_articolid"},
	            //{"data": "det_comanda"},
	            //{"data": "det_denumire"},
	        ],
	        "aoColumnDefs": [
				{ "bSearchable": false, "aTargets": [0,1,2,3,4,5] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				{ "className": "dt-body-center", "targets": [3,4,5]},
				//{ "className": "dt-body-right", "targets": [3,4]},
				{"bVisible": false, "aTargets": [0,1]}, 
			],
	        "order": [
	            [0, "asc"]
	        ]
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
	        //resetareForm("FisaDetServiceForm");
	        //editFisaDetService('edit');
	        $("#det_serviceid").val( data['det_serviceid'] );
	        $("#articolid").val( data['det_articolid'] );
	        $("#denumire").val( data['det_denumire'] );
	        $("#iesit").val( data['det_cant'] );
	        $("#pret").val( data['det_pret'] );
	        $("#pretEuro").val( data['det_pretEuro'] );
	        if (data['det_garantial'] == '1') $("#garantial" ).prop('checked', 'checked');
	        if (data['det_garantial'] == '0') $("#garantial" ).prop('checked', false);
	        //if (data['comanda'] == '1') $("#det_comanda" ).prop('checked', 'checked');
	        /*
	        $.ajax({
				type: "POST",
				url: req + 'getStoc',
				dataType: "json",
				data: {
					articolid: $("#det_articolid").val(), 
					comp: 2
				},
				context: this,
				success: function(data) {
		        	if(data.err != true) {
		        		$("#stoc").text(data.stoc);
		        	}
				}
			});	
			*/
	    });		
	}