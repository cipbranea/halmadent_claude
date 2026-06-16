$(document).ready(function() {
	
	//$.fn.dataTable.ext.errMode = 'none';
	$('.draggable-modal').draggable();
	if (typeof bootstrap !== 'undefined') { bootstrap.Modal.Default.backdrop = 'static'; }
	
	if (document.querySelector('.selectpicker') !== null) {
		$('.selectpicker').selectpicker('refresh');
		$('.selectpicker').selectpicker('setStyle', 'btn-sm', 'add');
	}
	
	if (pname != "login") {
		$searchinput = $("#mainpacientname"), searchvalue = $searchinput.val();

		$searchinput.focus(function() {
					if (jQuery(this).val() === searchvalue)
						jQuery(this).val("");
				}).blur(function() {
					if (jQuery(this).val() === "" || jQuery(this).val() != "0")
						jQuery(this).val(searchvalue);
				});

		et_search_bar();
	}
	
	
	//changeCab();
	$('#newCab').change(function() {
		window.location.href = $('#chCompany').attr('href') + $('#newCab').val();
	})
	
	$('#newLocation').change(function() {
		//alert('x');
		$.ajax({
			type : "POST",
			url : req + 'changeLocation',
			dataType : "json",
			data : {
				location : $('#newLocation').val()
			},
			success : function(data) {
				if (data != null) {
					
				};
			}
		});
	})
	
	function et_search_bar() {
		$searchinput = $("#mainpacientname"), searchvalue = $searchinput.val();

		$("#mainpacientname").autocomplete({
			source : function(request, response) {
				$.ajax({
							type : "POST",
							url : req + 'searchPatient',
							dataType : "json",
							data : {
								patname : request.term
							},
							success : function(data) {
								if (data != null) {
									response($.map(data.date, function(item) {
										return {
											label : item.nume,
											value : item.nume,
											desc : item.pacientid
										}
									}))
								};
							}
						});
			},
			minLength : 2,
			select : function(event, ui) {
				$("#mainpacientid").val('0');
				$.ajax({
					type : "POST",
					//url : web_path + lang + '/info-pacienti/ajax/setPatient',
					url : req + 'setPatient',
					dataType : "json",
					data : {
						pacientid : ui.item.desc,
						url : $(location).attr('href'),
						session : true
					},
					success : function(data) {
						if (data != null) {
							window.location.reload(true);
						};
					}
				});
			},
		})
	};
	/* editable select */
	$('.select-editable input[type=text]').width( $('.select-editable select').width() - 20 );	
	$('.select-editable input[type=text]').height( $('.select-editable select').height() - 2 );	
	
	
	
	// Call datatables, and return the API to the variable for use in our code
	// Binds datatables to all elements with a class of datatable
	var dtable = $(".datatable").dataTable().api();
	
	
	// Grab the datatables input box and alter how it is bound to events
	/*
	$(".dataTables_filter input")
		.unbind() // Unbind previous default bindings
		.bind("input", function(e) { // Bind our desired behavior
		    // If the length is 3 or more characters, or the user pressed ENTER, search
		    if(this.value.length >= 3 || e.keyCode == 13) {
		        // Call the API search function
		        dtable.search(this.value).draw();
		    }
		    // Ensure we clear the search if they backspace far enough
		    if(this.value == "") {
		        dtable.search("").draw();
		    }
		    return;
	});
	*/
	
	
	$('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
		$.fn.dataTable.tables( {visible: true, api: true} ).columns.adjust();
	});
	
	
	
	/* clean all forms and reload all tables on page on datatables filter */
	$("form").each(function() {
	   //names.push(this.name);
		//resetareForm(this.name);
		//dtable.draw();
	});
});



function PrintOptions(type) {

	$("body").append("<div id='print_option'></div>");

	var print_option = web_path + lang + '/print-options/' + type;

	$("#print_option").load(print_option).dialog({
		modal : true,
		showTitle : true,
		resizable : false,
		title : "Optiuni tiparire",
		open : function(event, ui) {
			// $('.ui-dialog-titlebar').removeClass('ui-corner-all').addClass('ui-corner-top');
		},
		close : function(event, ui) {
			$('#print_option').dialog('destroy');
			$("#print_option").remove();
		},
	}).show();

}

	
	function PrintSetup(options){
		/*
		 * type - tipul de raport
		 * options - optiuni pentru printare
		 * data - alti parametrii (clientid, etc)
		 * 
		 */

		print_options = (typeof options['print_options'] === "undefined") ? [] : options['print_options'];

		$.ajax({  
	        type: "POST",  
	        url: web_path + lang + '/rapoarte/ajax/PrintSetup',
	        data: {options: options},
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		if (obj.show_options === true || print_options.length > 0) {
	        			PrintOptions();
	        		}
	        		else {
	        			PrintPreview(options);
	        		}
	        	}
	        }
	    });		
	}

	function PrintOptions(){		
		$("body").append("<div id='print_option'></div>");
		var print_options_form = web_path + lang + '/print-options/';
		
		$("#print_option").load(print_options_form).dialog({
	        modal: true,
	        showTitle:true,
	        resizable: false,
	        title: "Optiuni tiparire",	        
	        open: function(event, ui) {            
	            $('.ui-dialog-titlebar').removeClass('ui-corner-all').addClass('ui-corner-top');	        	
	        } ,
	        close: function(event, ui) {
	        	$('#print_option').dialog('destroy');
	        	$("#print_option").remove();
	        },
	    }).show();
	}
	
	
	function PrintPreview(options) {
		var h = web_path + lang + '/rapoarte/preview/' + options['type'];
		$( "#print_dialog" ).remove();
		var editLink = "javascript:document.body.contentEditable='true'; document.designMode='on';void 0";
		var editLink1 = "javascript:window.frames['print_preview'].body.contentEditable='true'; window.frames['print_preview'].designMode='on';void 0";

		var modal_print = '<div class="modal fade bs-modal-lg1 modal-cached" id="print_dialog" role="dialog1" tabindex="-1" aria-hidden="true">';
		    modal_print += '<div class="modal-dialog modal-lg modal-fulls"><div class="modal-content">';
		    modal_print += '<div class="modal-header">';
		    //modal_print += '<i class="icon-settings font-red-sunglo"></i><span class="caption-subject bold uppercase"> Informatii firma</span>';
		    modal_print += '<button type="button" class="close" data-dismiss="modal"></button></div>';
		    //modal_print += '<h4 class="modal-title">Modal Title</h4>';
		    modal_print += '<div class="modal-body" ><div class="row"><iframe class="col-md-12" id="print_preview" src="' + h + '" name="print_preview" style="border:none;"></iframe></div>';
		    modal_print += '</div></div></div></div>';
		    
		$('body').append(modal_print);
		
		$print_menu = '<div class="btn-group btn-group-solid">';
        $print_menu += '<button type="button" id="button_print" class="btn blue btn-sm" onClick="print();"><i class="fa fa-print fa-lg"></i> Tipareste</button>';
        $print_menu += '<button type="button" id="button_print_save" class="btn green btn-sm" style="margin-left:10px;" onClick="print_save();"><i class="fa fa-save fa-lg"></i> Salveaza</button>';
        $print_menu += '<button type="button" id="button_print_save" class="btn red btn-sm" style="margin-left:10px;" onClick="print_delete();"><i class="fa fa-refresh fa-lg"></i> Initializare</button>';
        //$print_menu += '<a href="'+editLink+'">Edit this Website</a>';
        //$print_menu += '<a href="'+editLink1+'">Edit this frame</a>';
        //$print_menu += '<button type="button" id="button_download" class="btn green"><i class="fa fa-file-pdf-o fa-lg"></i>Descarca</button>';
        $print_menu += '</div>';        
        	
        $('#print_dialog .modal-header').append($print_menu);		
        $('#print_dialog').modal({ show: false});

        $("#print_dialog").on("show.bs.modal", function(e) {
        	$('#print_preview').height( $(window).height() * 0.7 );//.width( $(window).width() * 0.8 );
        	//$('.modal-body',this).css({width:'auto',height:'auto', 'max-height':'100%'});
            $(window).trigger('resize');
        });

		$.ajax({  
	        type: "POST",  
	        url: web_path + lang + '/rapoarte/ajax/setPrintParam',
	        data: options['data'],
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#print_dialog').modal('show');
	        		/*
	        		$('#button_print').click(function(){	
	        			window.frames["print_preview"].print();
	        			return false;
	        		});	
	        		*/        		
	        		//ButtonDownload(options);	        		
        	        //return false;
	        	}
	        }
	    });		
	};
	
	function print(){
		window.frames["print_preview"].print();
		return false;
	}
	
	function print_save(){
		var content = $('#print_preview').contents().find('body').html();
		$.ajax({  
	        type: "POST",  
	        url: web_path + lang + '/rapoarte/ajax/savePrint',
	        data: { 
	        	content: content, 
	        	docsave_id: $('#print_preview').contents().find('#docsave_id').val()
	        },
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#print_preview').contents().find('#docsave_id').val(obj.docsave_id);
	        	}
	        }
	    });
	}
	
	function print_delete(){		
		$.ajax({  
	        type: "POST",  
	        url: web_path + lang + '/rapoarte/ajax/deletePrint',
	        data: { 
	        	docsave_id: $('#print_preview').contents().find('#docsave_id').val()
	        },
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#print_preview').contents().find('#docsave_id').val('');
	        		$('#print_dialog').modal('hide');
	        	}
	        }
	    });
	}
	
	function ButtonDownload(options){
		var download_type = '';
		if ( in_array(options['type'], ['proces_verbal','contract','doc_preview','listaclienti','lucrare']) ){
			return false;
		}
		if ( in_array(options['type'], ['proces_verbal','contract']) ){
			download_type = 'doc';
		}
		if ( in_array(options['type'], ['comisioane','fisafinanciara','restante','raport_activitate','comanda_piese','evenimente','statistica_semestriala','evidenta_contracte','jurnal_service','lucrari_client']) ){
			download_type = 'xls';
		} 
		//alert(download_type);
		if (download_type != ''){
			$('.print_menu').children(".ui-dialog-titlebar").append('<button id="button_download">Descarca .' + download_type + '</button>');
		}
		$('#button_download').click(function(){
			var d = web_path + lang + '/rapoarte/preview/download';
			//var d = web_path + 'download.php';
			//_log(download_type);
			$.ajax({  
		        type: "POST",  
		        url: web_path + lang + '/rapoarte/ajax/setPrintParam',
		        data: {'content' : $('#print_preview').contents().find("#download_content").html(), 'download_type' : download_type},
		        success: function (responseText){
		        	$("#print_download").attr('src', d);
		        }
			})
		})
	}
	
	function searchDepozit(articolid, element){
		//$('#' + element).empty().append($("<option></option>").attr("value",'').text('-selectati-'));//.selectpicker('refresh');
		$.ajax({
			type: "POST",
			url: req + 'searchDepozit',
			dataType: "json",
			data: {articolid: articolid},
			context: this,
			success: function(response) {
				if (response.err != true) {
					var count = Object.keys(response.data).length;
					$.each(response.data, function(key, value) {						
					    $('#' + element).append($("<option></option>").attr("value",key).text(value));		
					    if(count == 1) $('#' + element).val(key);
					});					
					//_log(count);
					$('#' + element).selectpicker('refresh');
				};
			}
		});	
	}
	
	function searchDepozitcuStoc(articolid, element){
		//$('#' + element).empty().append($("<option></option>").attr("value",'').text('-selectati-'));//.selectpicker('refresh');
		//if(articolid = ''){
			$('#' + element + '_existente').empty();
			$('#' + element).remove( "#" + element + "_existente" );
			_log('golesc');
		//} 
		$.ajax({
			type: "POST",
			url: req + 'searchDepozit',
			dataType: "json",
			data: {articolid: articolid, stoc: true},
			context: this,
			success: function(response) {
				if (response.err != true) {
					$('#' + element + '_existente').empty();
					$('#' + element).remove( "#" + element + "_existente" );

					var len = Object.keys(response.data).length;
					if (len > 0){
						var text_depozite = "<optgroup id = '" + element + "_existente' class='existente' label='Depozite' >";	
						//_log(text_depozite);						
						$.each(response.data, function(key, value) {
							text_depozite += '<option value = "'+key+'">'+value+'</option>';
						});
						text_depozite += "</optgroup>";
						$('#' + element).prepend(text_depozite);
					}					
					$('#' + element).selectpicker('refresh');
				};
			}
		});	
	}

		
	function isNumber(n) {
		return !isNaN(parseFloat(n)) && isFinite(n);
	}
	

	function ComputeInterval (start, interval, unit){		
		if ( (!isNaN(parseInt(interval)) && isFinite(interval)) && (start != null) ) {
			//_log(start + "," + interval + "," + unit);
			var date = new Date(start);			
			var d = date.getDate();
			var m = date.getMonth();
			var y = date.getFullYear();
			var edate = false;
			var interv = parseInt(interval);
			/*	*/
			switch (unit)
			{
			  case 'year': edate = new Date(y + interv, m, d);
			            break;
			  case 'month': edate = new Date(y, m + interv, d);
			            break;
			  case 'week':edate = new Date(y, m, d + 7 * interv);
			            break;
			  case 'day': edate = new Date(y, m, d + interv);
			            break;
			  //default: edate = new Date(y, m, d);
			}			
			return edate;
		}		
		else {
			return false;
		}
	}
	
	function loadTopRecall(){
		//alert('top');
		$.ajax({
			type: "POST",
			url: web_path + lang +'/dashboard/ajax/loadTopRecall',			
			dataType: "json",
			success: function (responseText) {					
				$(".count_topRecall").html(responseText.count_topRecall);
				$("#topRecall").html(responseText.topRecall);
				$(".count_topOrder").html(responseText.count_topOrder);			
				$("#topOrder").html(responseText.topOrder);
				$(".count_topService").html(responseText.count_topService);			
				$("#topService").html(responseText.topService);
			}					
		});
	}	
	
	function br2nl1(str) {
	    return str.replace(/<br\s*\/?>/mg,"\n");
	}
	
	function br2nl(str) {
		if(str){
			return str.replace(/<br\s*\/?>/mg,"\n");
		}
		else{
			return str;
		}
	}
	
	function nl2br(str){
		return str.replace(new RegExp('\r?\n','g'), '<br />');
	}
	

	function clickStopper(event) {
	      event.stopPropagation();
	      return;
	};
	
	/*
	$(".dataTables_filter input").keyup( function (e) {
		_log('ceva');
	    if (e.keyCode == 13) {
	        oTable.fnFilter( this.value );
	    }
	});
	*/
	
	function htmlDecode(input) {
		var doc = new DOMParser().parseFromString(input, "text/html");
		return doc.documentElement.textContent;
	}
	
	$('#update_curs').click(function(){		
		$('#editCurs').modal('show');
	})
	
	$('#updateCursForm_save').click(function(){
		var Form = $('#updateCursForm');		
		$.ajax({
			type : "POST",
			url : req + 'updateCurs',
			context: this,
			dataType : "json",
			data: Form.serialize(),
			success : function(data) {
				if(!data.err){
					$('#val_curs_euro').html('&euro; '+ $('#curs_euro').val());
					$('#val_curs_dolar').html('$ '+ $('#curs_dolar').val());
					$('#editCurs').modal('hide');
				}
			}
		});
	})
	
	
	
	