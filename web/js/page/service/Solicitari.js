$(document).ready(function(){	
	
	$('#search_status, #search_angajat, #finalizate').change(function(){
		$('#gridSolicitari').DataTable().ajax.reload();
	})	

	$("#solData").datetimepicker({
		dateFormat: 'dd.mm.yy',
		minuteGrid: 15,
		showOn: 'focus',
		//dateFormat: 'dd.mm.yy',
		beforeShow: function(inputElem, inst) {
		    var zi = Number($(inputElem).closest('.modal').css('z-index'));
		    $(inputElem).css('z-index',zi+1);
		}
	}).datepicker();
	$("#data_programare").datepicker({dateFormat: 'dd.mm.yy'});	
	$.datepicker.setDefaults($.datepicker.regional["ro"]);
	
	$('.selectpicker').selectpicker({
		style: "btn-light btn-sm",
        //iconBase: 'fa',
        //tickIcon: 'fa-check'
    });
    
    $('#imagini').click(function(){
		LoadGallery();
	})

	$('#star').rateit({ max: 3, step: 1, backingfld: '#urgenta', resetable:false });
	$(function () { $('div.rateit, span.rateit').rateit(); });
	
	loadGridSolicitari();
	SearchClient();
	

});

	function calcDataTableHeight() {
		return $(window).height() * 70 / 100;
	}

	function loadGridSolicitari(){
		//datatable
		var dataTable = $('#gridSolicitari').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'LoadgridSolicitari',
	            type: "POST",
		        data: function(d) {
		        	d.finalizate = $("#finalizate").is(':checked'),
		        	d.search_status = $("#search_status").val(),
		        	d.search_angajat = $("#search_angajat").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(),
	        "scrollX": true,
	        "dom": 'ZBf<"#toolbar">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        //"searching": true,
	        //"ordering": true,
	        //"bPaginate": true,
	        "autoWidth": false,
	        "colReorder": false,
	        //"fnDrawCallback": tableDrawn(),
	        //"sScrollX": "100%",
	        "columns": [
	            {title:"Id", data: "solicitareid", width : 150},
	            {title:"Status", data: "status"},
	            {title:"Directionat", data: "angajatOut", bSearchable: false},
	            {title:"Data", data: "solData", width : "50px"},
	            {title:"Urgent", data: "urgenta"},
	            {title:"Client", data: "client", width : "250px"},
	            {title:"Localitate", data: "localitate"},
	            {title:"Adresa", data: "adresa", width : "250px"},
	            {title:"Deranjament", data: "deranjament", width : "250px"},
	            {title:"Solicitant", data: "solicitant", width : "250px"},
	            {title:"Telefon", data: "tel_solicitant", width : "250px"},	            
	            {title:"Solutie", data: "remediere", width : "250px"},
	            {title:"Observatii", data: "observatii", width : "250px"}
	        ],
	        "aoColumnDefs": [
				{ "bAutoWidth": false, "aTargets": [8]},
				{ "className": "dt-body-center", "targets": [0,1,2,3]},
				{ "className": "dt-body-wrap", "targets": [8]},
			],
	        /*
	        "colResize": {
	        	"handleWidth": 10,
	            "resizeCallback": function(column) {
	                alert("Column Resized");
	            }
	        },
	        */
	        /*
	        responsive: {
	            details: {                   
	            }
	        },    
	        */        
	        "order": [
	            [0, "desc"]
	        ],
	        "buttons": [
	            { className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga solicitare',
	            	action: function ( e, dt, node, config ) {
	                    editSolicitare('add');
	                }
	            },
	            { className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge solicitare',
	            	action: function ( e, dt, node, config ) {
	                    editSolicitare('delete');
	                }

	            },
	            { extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
		    	  filename: 'Solicitari OnService',
		    	  title: '*',
		    	  action: newExportAction
		        }
	        ],	
	        "drawCallback": function( settings ) {
	        	$(function () { $('div.rateit, span.rateit').rateit(); });
	        },
	        initComplete: function(){  
	        	$('#selector').appendTo( $('#toolbar') );
	        }      
	    });
		
		
		
		
		var table = $('#gridSolicitari').DataTable();		
		$('#gridSolicitari tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();
			resetareForm("SolicitareForm");
			$('.selectpicker').selectpicker('deselectAll');
	        $("#solicitareid").val( data['solicitareid'] );
	        $("#lucrareid").val( data['lucrareid'] );
	        editSolicitare('edit');
	        LoadGallery();

    		if($('#lucrareid').val()) $('#SolicitareForm_lucrare').prop("disabled", true); //show/hide buton transforma in lucrare
    		//loadGridDetaliiLucrare();
	    });
		/*
		App.alert({
            type: 'danger',
            icon: 'warning',
            message: 'Please select an action',
            //container: grid.getTableWrapper(),
            place: 'prepend'
        });
        */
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
						//var data = jQuery.parseJSON(responseText);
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
				
				$.ajax({
					type: "POST",
					url: web_path + lang + '/info-clienti/ajax/getClientDetails',
					dataType: "json",
					data: {clientid: $("#clientid").val()},
					context: this,
					success: function(data) {
						if (data != null) {
							$('#solicitant').val(data.rows.reprezentant);
							$('#tel_solicitant').val(data.rows.telefonM);							
						};					
					}
				});
			},
			change: function(event,ui)	{
	        if (ui.item==null)	{
	            $(this).val('');
	            $("#clientid").val('');
	            $(this).focus();
	            }
	        }						
		});		
	}
	
	function saveSolicitare(){
		var Form = $("#SolicitareForm");
		var nou = ($("#solicitareid").val()) ? false : true;
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveSolicitare',
	        data: Form.serialize(),
	        context: Form,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridSolicitari').DataTable().ajax.reload();
	        		$("#solicitareid").val(obj.solicitareid);	        		
	        		/*
	        		if (nou){
		        		if(confirm('Doriti trimitere SMS tehnician ?')){
		        			sendSMS();
		        		}
	        		}
	        		*/
	        		$('#editSolicitare').modal('hide');
	        	}
	        }
	    }); 
	}
	
	$('#SolicitareForm_save').click(function(){
		
		saveSolicitare();
		
	})
	
	function sendSMS(){
		var Form = $("#SolicitareForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'sendSolicitariSMS',
	        data: Form.serialize(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#editSolicitare').modal('hide');
	        	}
	        }
	    }); 
	}
	
	$('#sendSMS').click(function(){		
		sendSMS();		
	})
	
	
	function editSolicitare(mode){
		if (mode == 'add'){
			$('#editSolicitare').modal('show');
			resetareForm('SolicitareForm');
            //$("#SolicitareForm").get(0).reset(); //reset form
			$('#angajatIn').selectpicker('val', angajatid);
            $('#adresaid').find('option').remove();
            $('#star').rateit('value', 0);   
            $("#solData, #progData").datetimepicker({
    			dateFormat: 'dd.mm.yy',
    			minuteGrid: 15,
    			showOn: 'focus',
            });
            $("#solData").datetimepicker().datepicker('setDate', (new Date()) ).blur();
		}
		
		if (mode == 'edit') {			
			var solicitareid = $("#solicitareid").val();
			if (solicitareid) {
				$('#editSolicitare').modal('show');
				$.ajax({  
			        type: "POST",  
			        url: req + 'getSolicitareDetails',
			        context: this,
			        data: 'solicitareid=' + solicitareid,
			        success: function (responseText){	        	
			        	var obj = jQuery.parseJSON(responseText);
			        	if(responseText.err != true) {			        		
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
				            	if ( value ){
									value = br2nl(value);
									value = '' + value.replace(/\\n|\\r\\n/g, '\n')
								};
				            	$('#' + field).val( value );
				                if (field == 'urgenta') $('#star').rateit('value', value);
				                //if (field == 'solData') $("#solData").datetimepicker('setDate', (new Date(value)) );
				                if (field == 'angajatOut') $('#angajatOut').selectpicker('val', value.split(','));
				                if (field == 'angajatIn') $('#angajatIn').selectpicker('val', value);
				            });
			        	}
			        }
			    });
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}
		
		if (mode == 'delete') {
			if ($('#solicitareid').val()){				
				$("#confirm-delete").on("show.bs.modal", function(e) {
					 $('#confirm-body').html('Doriti stergerea acestei inregistrari?');
		        });
				$('#btn-confirm-delete').on('click', function(e) {
					$.ajax({
						type: "POST",
						url: req + 'DeleteSolicitare',
						dataType: "json",
						context: this,
						data: "solicitareid=" + $('#solicitareid').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$('#gridSolicitari').DataTable().ajax.reload();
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

	
	$('#SolicitareForm_lucrare').click(function(){
		if ($('#solicitareid').val()){
			$.ajax({
				type: "POST",
				url: req + 'SolicitareToLucrare',
				dataType: "json",
		        context: this,
				data: "solicitareid=" + $('#solicitareid').val(),
				success: function(responseText){
		        	if(responseText.err != true) {
		        		$('#gridSolicitari').flexReload();
		        		$('#SolicitareForm_lucrare').prop("disabled", true);
		        	}
		        }
			});
		}
		else {
			alert('Selectati o inregistrare din lista.');
		}		
	})
	
	
	function printReport(com, grid) {
		var h = web_path + lang + '/rapoarte/preview/print_grid';
		//$('body').append('<div id="print_dialog"></div>');
		$('body').append('<div id="print_dialog"><iframe id="print_preview" src="about:blank" name="print_preview"></iframe><iframe id="print_download" style="display:none;"></iframe></div>');
		$print_menu = "<button id='button_print'>Tipareste</button>";
		
		var wWidth = $(window).width();
        var dWidth = wWidth * 0.9;
        var wHeight = $(window).height();
        var dHeight = wHeight * 0.9;
		
		//if (com=='Print') {
			//Removing css to print
			
			
			$("#print_dialog").dialog({
    			width: dWidth,
				height: dHeight,
	            modal: true,
	            autoOpen: false,
	            dialogClass: 'print_menu',
	            close: function () {
	                //$("#print_preview").contents().find('body').html('');
	            	$("#print_preview").attr('src', "about:blank");
					$('#print_dialog').remove();        					
	            },
        		open: function(event, ui) {
        			$('.print_menu .ui-dialog-titlebar').removeClass('ui-corner-all').addClass('ui-corner-top').css({'padding':'0.5em'}); 
        			$('.print_menu .ui-dialog-title').css({'margin':'0.5em'});
        			$('.print_menu').children(".ui-dialog-titlebar").append($print_menu);
        			$('#print_preview').width($(this).width()).height($(this).height());//.attr({'src':'about:blank'}); 	
     	        },
     	        resize: function( event, ui ) {
     	    	  $("#print_preview").width($(this).width()).height($(this).height()); 
     	        }
	        });//.show();
    		$("#print_dialog").dialog('open');
    		//$('#print_preview').attr({'src':h}); 
    		
    		setTimeout(function() {    			
    			var grid = $('#print_preview').contents().find('body');
    			grid.addClass('landscape').html($('.flexigrid').html());
    			
    			grid.find("div.cDrag").remove();
    			grid.find("div.fbutton").remove();
    			grid.find("div.pDiv").remove();
    			grid.find("div.sDiv").remove();
    			grid.find("div.tDiv").remove();
    			grid.find("div.mDiv").css({'font-family' : 'Arial,Helvetica,sans-serif', 'font-size': '11px','font-weight': 'bold','margin-bottom':'16px'});
    			//grid.find("div.hDivBox table").css({'border': '1px solid #000000','font-family':'Arial,Helvetica,sans-serif','font-size': '11px'});
    			grid.find("div.hDivBox table, div.bDiv table, div.bDiv td").css({'background-color' : 'ffffff', 'border': '1px solid #000000', 'border-collapse':'collapse', 'border-spacing': '0', 'font-family':'Arial,Helvetica,sans-serif','font-size': '11px'});
    			//$('#print_preview').contents().find('#preview_grid');
    		}, 1000);

    		//$("#print_dialog").dialog( "option", "zIndex", 3999 );    		
    		
    		$('#button_print').click(function(){	
    			window.frames["print_preview"].print();
    			return false;
    		});
	        		
	        return false;
		//}
	}
