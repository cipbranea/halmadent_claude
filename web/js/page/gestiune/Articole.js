var data, det_data;

$(document).ready(function(){
	
	$('#catid_search, #search_furnizorid, #src_depozit').change(function(){
		$('#gridArticole').DataTable().ajax.reload();
	});
	
	loadGridArticole();	
	loadGridDepozite();
	loadGridDetArticole();
	loadGridArtSn();
	loadGridRezervari();
	
	SearchArticol();
	//SearchDetArticol();
	
	/*
	$('#art_det_denumire').on('keyup', function(e){
	    if (e.which == 27) {
	        e.preventDefault();
			$("#art_det_id").val('');
	        $("#art_det_child").val('');
	        $("#art_det_ext_articolid").val('');
	        $("#art_det_denumire").val('');
	        $("#art_det_pretEuro").val('');	
	        //$(this).val('');
	    }
	});
	*/
	
	$(function(){

	    var ul = $('#ArticoleForm ul');
	    
	    $('#ArticoleForm').bind('fileuploadsubmit', function (e, data) {
    		data.formData = {
				articolid: $('#articolid').val(), 
			};
	    });
	    
	    $('#ArticoleForm').bind('fileuploadprogressall', function (e, data) {
	    	var total_upload = parseInt(data.loaded / data.total * 100, 50);
	    	//if (total_upload == 100) LoadGallery();
	    })

	    // Initialize the jQuery File Upload plugin
	    $('#ArticoleForm').fileupload({
	    	
	    	url: req + 'SaveImage',
	    	maxFileSize: 50000,
            acceptFileTypes: /(\.|\/)(gif|jpe?g|png)$/i,
            
	        // This element will accept file drag/drop uploading
	        dropZone: $('#drop_img, #imagine'),

	        // This function is called when a file is added to the queue; either via the browse button, or via drag/drop:
	        add: function (e, data) {
	        	
	        	var tpl = $('<li id="' + data.files[0].name + '" class="working"><input type="text" value="0" data-width="40" data-height="40"'+
	                ' data-fgColor="#0788a5" data-readOnly="1" data-bgColor="#3e4043" /><p class="file_name"></p><p class="error_text"></p><span></span></li>');

	            // Append the file name and file size
	            tpl.find('p.file_name').text(data.files[0].name).append('<i>' + formatFileSize(data.files[0].size) + '</i>');

	            // Add the HTML to the UL element
	            data.context = tpl.appendTo(ul);
	            //data.context = $('#UploadForm');

	            // Initialize the knob plugin
	            tpl.find('input').knob();

	            // Listen for clicks on the cancel icon
	            tpl.find('span').click(function(){
	                if(tpl.hasClass('working')){
	                    jqXHR.abort();
	                }

	                tpl.fadeOut(function(){
	                    tpl.remove();
	                });
	            });

	            // Automatically upload the file once it is added to the queue
	            var jqXHR = data.submit();
	        },

	        progress: function(e, data){
	            // Calculate the completion percentage of the upload
	            var progress = parseInt(data.loaded / data.total * 100, 10);
	            // Update the hidden input field and trigger a change so that the jQuery knob plugin knows to update the dial
	            data.context.find('input').val(progress).change();

	            if(progress == 100){
	                data.context.removeClass('working');
	            }
	        },

	        fail:function(e, data){
	            // Something has gone wrong!
	            data.context.addClass('error');
	        },
	        
	        done: function (e, data) { 
	        	  var results = jQuery.parseJSON(data.result);

	        	  // gestioneaza eroarea de permisiune
	        	  if(results.err == true) {
	        		  data.context.addClass('error');
	        		  data.context.find('p.error_text').text(results.msg);

	        		  return;
	        	  }
	        	  
	        	  var fileInfos = results['files'];
	        	  var fileInfo = fileInfos[0];
	        	  //var li = $('#' + fileInfo['name']);
	        	  var error = fileInfo['error'];
	        	  if (error) {
	        		  data.context.addClass('error');
	        		  data.context.find('p.error_text').text(error);
	        		  
	        	  } else { 
	       	  			data.context.find('span').trigger("click");	
	        	  		if (/image\/.*/.test(fileInfo['type'])) {
		        	  		var thumb = $('<img>').attr('src', fileInfo['url']);
		        	  		li.prepend(thumb);
	        	  		}
	        	  		$('#imagine').attr('src', web_path  + fileInfo['url'] );
	        	  		$('#img_src').val( fileInfo['url'] );
	        	  		$('#image').val( fileInfo['name'] );
	        	  }
	        }

	    });
	    
	    
	    $('#deleteImage').click(function(){	    	
	    	$('#image').val('');
	    	$('#imagine').attr("src","");
	    });
	    
	    // Prevent the default action when a file is dropped on the window
	    /**/
	    $(document).on('drop dragover', function (e) {
	        e.preventDefault();
	    });    

	    // Helper function that formats the file sizes
	    function formatFileSize(bytes) {
	        if (typeof bytes !== 'number') {
	            return '';
	        }
	        if (bytes >= 1000000000) {
	            return (bytes / 1000000000).toFixed(2) + ' GB';
	        }
	        if (bytes >= 1000000) {
	            return (bytes / 1000000).toFixed(2) + ' MB';
	        }
	        return (bytes / 1000).toFixed(2) + ' KB';
	    }

	});

		
});

function calcDataTableHeight(val) {
	return $(window).height() * val / 100;
}

function loadGridArticole(){
	//datatable
	var dataTable = $('#gridArticole').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadGridArticole',
            type: "POST",
	        data: function(d) {
	            d.catid_search = $("#catid_search").val(),
	            d.furnizorid = $("#search_furnizorid").val(),
	            d.src_depozit = $("#src_depozit").val()
	        },
	        "deferRender": true
        },
        "scrollY": calcDataTableHeight(70),
        "scrollX": true,
        "dom": 'ZBf<"#toolbar">rtiS',
        "deferRender": true,
        "responsive": false,
        "autoWidth": true,
        "colReorder": false,
        "columns": [
            {title:"articolid", data: "articolid",className: "dt-body-right"},
            {title:"SAGA", data: "ext_articolid", className: "dt-body-right"}, 
            {title:"Denumire", data: "denumire"},
            {title:"Stoc", data: "stoc_final", className: "dt-body-right bolded", bSearchable: false},
            {title:"Rezervat", data: "rezervat", className: "dt-body-right", bSearchable: false},
            {title:"Inv", data: "inv", className: "dt-body-right", bSearchable: false},
            {title:"Intrat", data: "intrat", className: "dt-body-right", bSearchable: false},
            {title:"Iesit", data: "iesit", className: "dt-body-right", bSearchable: false},
            {title:"dif", data: "dif", className: "dt-body-right", bSearchable: false, "visible": true},   
            {title:"UM", data: "um"},
            {title:"Recom.", data: "stoc_rec", className: "dt-body-right", bSearchable: false},
            {title:"Pret", data: "pret", className: "dt-body-right", bSearchable: false},
            {title:"PretEuro", data: "pretEuro", className: "dt-body-right", bSearchable: false},
            {title:"Garantie", data: "garantie", bSearchable: false},
            {title:"Furnizor", data: "furnizor", bSearchable: false},
            {title:"cod ext", data: "cod_ext"},
            {title:"cod int", data: "cod_int", bVisible: false},       
			{title:"Serii", data: "serii", bSearchable: false},		
			{title: "Imagine", "data": "image_pic", "className": "dt-body-center", bSearchable: false, "bSortable": true},     
			{title: "img_src", "data":"img_src", "visible": false, "bSearchable": false},
            {title: "image", "data":"image", "visible": false, "bSearchable": false},
        ],
        "rowId": 'articolid',
        "order": [
            [0, "asc"]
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
        /*
        {	extend: 'pdf', className: 'btn btn-outline-success btn-sm', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf',
    	  	//extend: 'pdfHtml5', 
			orientation: 'landscape',
			pageSize: 'A4', 
			title: 'Articole OnService',
			action: newExportAction
        },
        */
        { extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Export Articole cu depozite',
    	  filename: 'Export Articole cu depozite',
    	  title: '*',
    	  action: exportArticole //newExportAction
        },
        { extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Export Articole',
    	  filename: 'Export Articole',
    	  title: '*',
    	  action: newExportAction
        }],
    	initComplete: function(){
    		
        	$('#gridArticole_filter input').unbind();
            $('#gridArticole_filter input').bind('keyup', function(e) {
                if(e.keyCode == 13) {
                    dataTable.search( this.value ).draw();
                }
                if(this.value.length == 0) dataTable.search('');
            });
            
            $('#selector').appendTo( $('#toolbar') );
        },
        fnDrawCallback: function () {
        	$("a.fancy").fancybox({
				'transitionIn'	: 'elastic',
				'transitionOut'	: 'elastic'
			})
        }
    });

	$('#gridArticole tbody').on('click', 'tr', function () {			
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
        	dataTable.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }			
        data = dataTable.row(this).data();
        
        $("#articolid").val( data['articolid'] );
        $("#ext_articolid").val( data['ext_articolid'] );
        $("#cod_ext").val( data['cod_ext'] );
        $("#denumire").val( htmlDecode(data['denumire']) );
        $("#inv").val( data['inv'] );
        $("#dif").val( data['dif'] );
        //$("#stoc").val( data['stoc'] );
        //$("#stoc1").val( data['stoc1'] );
        $("#stoc_final").val( data['stoc_final'] );
        $("#um").val( data['um'] );
        $("#pret").val( data['pret'] ); 
        $("#pretEuro").val( data['pretEuro'] ); 
        $("#garantie").val( data['garantie'] );
		$("#serii" ).prop('checked', (data['serii'] == '1'));
        $("#observatii").val( data['observatii'] );
        $("#stoc_rec").val( data['stoc_rec'] );
        $("#catid").val( data['catid'] );
        $("#furnizorid").val( data['furnizorid'] );
        $("#furnizor").val( data['furnizor'] );
        
        $("#imagine").attr("src", data['img_src']);
        $("#img_src").val(data['img_src']);
        $("#image").val(data['image']);
        
        $('#gridDepozite').DataTable().ajax.reload();
        $('#gridDetArticole').DataTable().ajax.reload();
        $('#gridRezervari').DataTable().ajax.reload();
        $('#gridArtSn').DataTable().ajax.reload();
		$('#gridArtSn').dataTable().fnFilter('');
		
		resetareForm('ArtSnForm');
        //detaliiArticol( $("#articolid").val() );		
    });

}


	$('#ArticoleForm_add').click(function(){
		resetareForm('ArticoleForm');
		$('#gridDetArticole').dataTable().fnClearTable();
	})
	
	$('#ArticoleForm_save').click(function(){
		var Form = $("#ArticoleForm");
		var addArticol = false;
		
		if ($('#articolid').val() == '' && $('#denumire').val() != ''){
			if(confirm('Acest articol nu exista.\n\Doriti adaugarea lui ?')){
				var addArticol = true;
			}
		}
		
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveArticol',
	        data: Form.serialize() + '&addArticol=' + addArticol,
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#articolid").val(obj.articolid);
	        		$("#stoc_final").val( $("#dif").val()*1 + $("#stoc").val()*1 + $("#stoc1").val()*1 );
	        		$('#gridArticole').DataTable().ajax.reload();	        		
	        	}
	        }
	    }); 
		//_log(data['denumire']);
		if ( $('#denumire').val() != data['denumire'] ){
			//alert('difera');
		}
		else {
			
		}
	})
	
	$('#ArticoleForm_delete').click(function(){
		if (!$(this).hasClass('cancel')) {
			if ($('#articolid').val()){				
				$("#confirm-delete").on("show.bs.modal", function(e) {
					 $('#confirm-body').html('Doriti stergerea acestei inregistrari?');
		        });
				$('#btn-confirm-delete').unbind( "click" ).click(function(e) {
					$.ajax({
						type: "POST",
						url: req + 'DeleteArticol',
						dataType: "json",
						context: this,
						data: {articolid: $('#articolid').val()},
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$('#gridArticole').DataTable().ajax.reload();
				        	}
				        	else {
				        		alert(responseText.msg);
				        		return false;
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
		}
	})
	
	
	function detaliiArticol(id) {		
		$.ajax({  
	        type: "POST",  
	        url: req + 'getArticol',
	        context: this,
	        data: {articolid: id, ext_articolid: $('#ext_articolid').val()},
	        success: function (responseText){	
	        	resetareForm('ArticoleForm');
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {        		
		            $.each(obj.rows, function (field, value) {		            	
		            	$('#' + field).val( value );		            	
		            });
		            //$('#gridDetArticole').dataTable().fnClearTable();
		            //if (obj.data.length > 0) $('#gridDetArticole').dataTable().fnAddData(obj.data);
		            $('#gridDepozite').DataTable().ajax.reload();
		            $('#gridDetArticole').DataTable().ajax.reload();
		            //$('#gridDetArticole').DataTable().ajax.reload();
	        	}
	        }
	    }); 
	}	
	
	
	function loadGridDepozite(){
		//datatable
		var dataDetTable = $('#gridDepozite').DataTable({       
			"processing": true,
	        "serverSide": true,     
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        //"data": [],      
	        "ajax":{
	        	url : req + 'loadGridDepozite',
	            type: "POST",
		        data: function(d) {
		            d.articolid = $("#articolid").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(40),
	        "scrollX": false,
	        "dom": 'ZBrtiS',
	        "responsive": false,
	        "autoWidth": true,
	        "colReorder": true,
	        "columns": [
	            {"data": "depozit"},
	            {"data": "cant"}    
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				//{ "bSearchable": false, "aTargets": [] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2,3]},
				{ "className": "dt-body-right", "targets": [1]},
				//{"width": "50px", "targets": [0]},
				//{"bVisible": false, "aTargets": [0,1]}, 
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

	        ]
	    });
	}
	
	
	
	function loadGridDetArticole(){
		//datatable
		var dataDetTable = $('#gridDetArticole').DataTable({       
			"processing": true,
	        "serverSide": true,     
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        //"data": [],      
	        "ajax":{
	        	url : req + 'loadGridDetArticol',
	            type: "POST",
		        data: function(d) {
		            d.art_det_parent = $("#articolid").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(40),
	        "scrollX": false,
	        "dom": 'ZBrtiS',
	        "responsive": false,
	        "autoWidth": true,
	        "colReorder": true,
	        "columns": [
	            {title: "art_det_id", data: "art_det_id", bVisible: false},
	            {title: "art_det_child", data: "art_det_child", bVisible: false}, 
	            {title: "SAGA", data: "art_det_ext_articolid", bVisible: true},
	            {title: "Denumire", data: "art_det_denumire", width:""},
	            {title: "Cant", data: "art_det_cant", className: "dt-body-right", width: "50px"},
	            {title: "pretEuro", data: "art_det_pretEuro", className: "dt-body-right", bVisible: false},                        
	        ],
	        "order": [
	            [0, "asc"]
	        ],
	        "buttons": [
	        	{ className: 'btn btn-primary btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga fisa',
					action: function ( e, dt, node, config ) {
				        editDetArticol('add');
				    }
				},
				{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
					action: function ( e, dt, node, config ) {
						editDetArticol('edit');
				    }				
				},		
				{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge fisa',
					action: function ( e, dt, node, config ) {
				        editDetArticol('delete');
				    }
				}
	        ]
	    });

		$('#gridDetArticole tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	dataDetTable.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        det_data = dataDetTable.row(this).data();
	        resetareInput('DetArticoleForm');
	        $("#art_det_id").val( det_data['art_det_id'] );
	        $("#art_det_child").val( det_data['art_det_child'] );
	        $("#art_det_ext_articolid").val( det_data['art_det_ext_articolid'] );
	        $("#art_det_denumire").val( det_data['art_det_denumire'] );
	        $("#art_det_cant").val( det_data['art_det_cant'] );
	        $("#art_det_pretEuro").val( det_data['art_det_pretEuro'] );
			//detaliiArticol( $("#articolid").val() );
	    });

	}
	
	function editDetArticol(mode){
		if (mode == 'add'){
			if ($('#articolid').val() != '') {
				$('#modal_component').modal('show');
				resetareForm('ArtDetForm');  	            
			}
			else {
				alert('Nu ati selectat nici un articol');
				return false;
			}
		}		
		if (mode == 'edit') {			
			if ($('#art_det_id').val() != '') {
				$('#modal_component').modal('show');				
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}		
		if (mode == 'delete') {
			if ($('#art_det_id').val() != ''){				
				$("#confirm-delete").off().on("show.bs.modal", function(e) {
					 $('#confirm-body').html('Doriti stergerea acestei inregistrari?');
		        });
				$('#btn-confirm-delete').on('click', function(e) {
					$.ajax({
						type: "POST",
						url: req + 'deleteDetArticol',
						dataType: "json",
						context: this,
						data: "art_comp_id=" + $('#art_det_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$('#gridDetArticole').DataTable().ajax.reload();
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
	
	$('#ArtDetForm_save').click(function(){
		var addArticol = false;
		
		if (!$('#art_det_child').val() && $('#art_det_denumire').val() != ''){
			if(confirm('Acest articol nu exista.\n\Doriti adaugarea lui ?')){
				var addArticol = true;
			}
		}
		
		var Form = $("#ArtDetForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveDetArticol',
	        data: Form.serialize() + '&art_det_parent='+$('#articolid').val()+'&addArticol=' + addArticol,
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridDetArticole').DataTable().ajax.reload();
	        		$('#modal_component').modal('hide');
	        	}
	        }
	    }); 
	})
	
	
	$( "#art_det_denumire" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchArticol', //url: req + 'searchMatMan',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val()},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.ext_articolid + ' - ' + item.value + ' - ' + item.furnizor,//label: item.value,
								value: item.value,
								id: item.id,
								saga: item.ext_articolid,
								stoc: item.stoc,
								pret: item.pret,
								cod_ext: item.cod_ext,
								pretEuro: item.pretEuro,
								listaid: item.listaid
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#art_det_child").val( ui.item.id ).data("saga", ui.item.saga);
			$("#art_det_denumire").data("old", ui.item.value);
			$("#art_det_listaid").val(ui.item.listaid);
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#art_det_child").val('');
	            $("#art_det_listaid").val('');
	        }	        
	    }		 
	});	
	
	
	function loadGridArtSn(){
		//datatable
		var dataDetTable = $('#gridArtSn').DataTable({       
			"processing": true,
	        "serverSide": true,     
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        //"data": [],      
	        "ajax":{
	        	url : req + 'loadGridArtSnUnit',
	            type: "POST",
		        data: function(d) {
		            d.art_sn_articolid = $("#articolid").val()
		        },
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(50),
	        "scrollX": true,
	        "dom": 'ZBfrtiS',
	        //"dom": 'ZBf<"#toolbar">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": false,
	        "columns": [
	        	{ "data": null,sortable: false, searchable:false, 
        	       render: function (data, type, row, meta) {
        	                 return meta.row + meta.settings._iDisplayStart + 1;
        	                }  
        	    },
	            {title: "serie", data: "art_sn_serie","width": "20%"},
	            {title: "rezervari", data: "rezervari"},
	            {title: "cant", data: "cant"},
	            {title: "depozit", data: "depozit", sortable:true},
	            {title: "furtune", data: "furtune", sortable:false, searchable:false},
	            {title: "aspiratie", data: "aspiratie", sortable:false, searchable:false},
	            {title: "culoare", data: "culoare", sortable:false, searchable:false},
	            {title: "explicatii", data: "art_sn_explicatii", searchable:false}, 
				{title: "art_sn_id", data: "art_sn_id", searchable:false, visible:false},
				{title: "art_sn_depozit", data: "art_sn_depozit", searchable:false, visible:false}
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [4,5,6,7] },
				//{ "bSearchable": false, "aTargets": [4,5,6,7] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2,3]},
				//{ "className": "dt-body-right", "targets": [0,1,4,5]},,
				//{"bVisible": false, "aTargets": [0,1,3,7]}, 
			],
	        "order": [
	            [3, "asc"]
	        ],	       
	        "buttons": [
	            { extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
	          	  filename: 'Serii_echipament',
	          	  title: '*',
	          	  action: newExportAction
	            },
	            /*
	            { className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge serie',
					action: function ( e, dt, node, config ) {
						iesireSerie();
				    }				
				}
				*/
	        ],
	        render: function (data, type, row, meta) {
	            return meta.row + meta.settings._iDisplayStart + 1;
	        }
	    });
		
		$('#gridArtSn tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	dataDetTable.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        //data = dataDetTable.row(this).data();	        
	        //$("#grid_art_sn_id").val( data['art_sn_id'] );
			det_data = dataDetTable.row(this).data();

	        resetareForm('ArtSnForm');
	        $("#art_sn_id").val( det_data['art_sn_id'] );
	        $("#art_sn_articolid").val( $('#articolid').val() );
	        $("#art_sn_depozit").val( det_data['depozit'] ).selectpicker('render');
	        $("#art_sn_serie").val( det_data['art_sn_serie'] );
	        $("#art_sn_explicatii").val( br2nl(det_data['art_sn_explicatii']) );
	        $("#art_sn_cant").val( det_data['cant'] );
	        $("#art_sn_depozit").val( det_data['art_sn_depozit'] );
        	$("#furtune").val( det_data['furtune'] );
        	$("#aspiratie").val( det_data['aspiratie'] );
        	$("#culoare").val( det_data['culoare'] );
	    });
	}
	
	/*
	function iesireSerie(){
		if ($('#art_sn_id').val()){
			if(confirm('Doriti scaderea acestei serii din stoc?')){
				$.ajax({
					type: "POST",
					url: req + 'iesireSerie',
					dataType: "json",
					context: $('#ListeForm'),
					data: "art_sn_id=" + $('#art_sn_id').val(),
					success: function(responseText){
			        	if(responseText.err != true) {
			        		var row = $('#gridArtSn').DataTable().row('.selected').remove().draw(false);
			        		$("#art_sn_id").val( data['art_sn_id'] );				        		
			        	}
			        	else{
			        		alert(responseText.msg);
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
	*/
	
	$('#ArtSnForm_add').click(function(){
		if ($('#articolid').val() != '') {
		    resetareForm('ArtSnForm');
		    $("#art_sn_depozit").val( $('#depozit').val() ).selectpicker('render');
		}
        else{
        	alert('Nu ati selectat articolul principal!');
        }
	})
	
	$('#ArtSnForm_save').click(function(){
		var Form = $("#ArtSnForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveArtSn',
	        data: Form.serialize() + '&art_sn_denumire='+$('#denumire').val() + '&art_sn_articolid='+$('#articolid').val() + '&inv_id='+$('#inv_id').val(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#art_sn_id").val(obj.art_sn_id);
	        		$('#gridArtSn').DataTable().ajax.reload();	        		
	        	}
	        }
	    }); 		
	})
	
	$('#ArtSnForm_delete').click(function(){
		if (!$(this).hasClass('cancel')) {
			if ($('#art_sn_id').val()){				
				$("#confirm-delete").on("show.bs.modal", function(e) {
					 $('#confirm-body').html('Doriti stergerea acestei inregistrari?');
		        });
				$('#btn-confirm-delete').on('click', function(e) {
					$.ajax({
						type: "POST",
						url: req + 'DeleteArtSn',
						dataType: "json",
						context: this,
						data: {art_sn_id: $('#art_sn_id').val()},
						success: function(responseText){
				        	if(responseText.err != true) {
				        		//$('#gridDetArticole').DataTable().ajax.reload();
				        		$('#gridArtSn').DataTable().ajax.reload();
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
	})
	
	$('#ArtSnForm_iesit').click(function() {
		if ($('#art_sn_id').val()){
			if(confirm('Doriti scaderea acestei serii din stoc?')){
				$.ajax({
					type: "POST",
					url: req + 'iesireSerie',
					dataType: "json",
					context: $('#ListeForm'),
					data: "art_sn_id=" + $('#art_sn_id').val(),
					success: function(responseText){
			        	if(responseText.err != true) {
			        		var row = $('#gridArtSn').DataTable().row('.selected').remove().draw(false);
			        		$("#art_sn_id").val( data['art_sn_id'] );				        		
			        	}
			        	else{
			        		alert(responseText.msg);
			        	}
			        }
				});
			}
		}
		else {
			alert('Nu ati selectat nici o inregistrare pentru stergere');
			return false;
		}
		/*
		if(confirm('Doriti scaderea acestei serii din stoc?')){
			$.ajax({
				type: "POST",
				url: req + 'DeleteArtSn',
				dataType: "json",
				context: this,
				data: {art_sn_id: $('#art_sn_id').val()},
				success: function(responseText){
		        	if(responseText.err != true) {
		        		//$('#gridDetArticole').DataTable().ajax.reload();
		        		$('#gridArtSn').DataTable().ajax.reload();
		        	}
		        	else {
		        		alert(responseText.msg);
		        	}
		        }
			});	
		}
		else{
			return false;
		}
		*/
	})
	
	
	
	
	function loadGridRezervari(){
		//datatable
		var dataDetTable = $('#gridRezervari').DataTable({       
			"processing": true,
	        "serverSide": true,     
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        //"data": [],      
	        "ajax":{
	        	url : req + 'loadGridRezervari',
	            type: "POST",
		        data: function(d) {
		            d.articolid = $("#articolid").val()
		        },
		        "deferRender": true,		        
	        },
	        drawCallback: function () {
	            var sum = $('#gridRezervari').DataTable().column(2).data().sum();
	            $('.totalRezervari').html(sum.toFixed(2));
	        },
	        "scrollY": calcDataTableHeight(65),
	        "scrollX": true,
	        "dom": 'ZBrtiS',
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": false,
	        "columns": [
	            {title: "Comanda", data: "comandaid", visible:true},
	            {title: "Instalare", data: "instalare", visible:true},
	            {title: "Cant", data: "cant",className: "dt-body-right"},
	            {title: "Serie", data: "serie"},
	            {title: "Detalii", data: "unit"},
	            {title: "Observatii", data: "observatii", visible:false},
	            {title: "Angajat", data: "angajat", sortable:true}
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [4,5,6,7] },
				//{ "bSearchable": false, "aTargets": [4,5,6,7] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2,3]},
				//{ "className": "dt-body-right", "targets": [0,1,4,5]},,
				//{"bVisible": false, "aTargets": [0,1,3,7]}, 
			],
	        "order": [
	            [0, "desc"]
	        ],	       
	        "buttons": [
	            { extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
	          	  filename: 'Serii_' + $('#denumire').val(),
	          	  title: '*',
	          	  action: newExportAction
	            }
	        ]
	    });
	}
	
	
	$( "#denumire" ).bind( "keyup", function() {
		//$("#articolid").val('');
	});	
	
	function SearchArticol(){				
		$( "#denumire" ).autocomplete({	
			source: function( request, response ) {	
				$.ajax({
					type: "POST",
					url: req + 'searchArticol',//CuCod',
					dataType: "json",
					data: {search_key: request.term, tip_det: $('#cat').val()},
					context: this,
					success: function(data) {
						if (data != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.ext_articolid + ' - ' + item.value,
									value: item.value,
									articolid: item.id,
									ext_articolid: item.ext_articolid,
									pretEuro: item.pretEuro,
									um: item.um,
									furnizor: item.furnizor,
									furnizorid: item.furnizorid,
									cod_ext: item.cod_ext
								}
							}))
						};
					}
				});	
			},	
			minLength: 2,			
			select: function( event, ui ) {	
				resetareForm('ArticoleForm');
				$("#articolid").val( ui.item.articolid );
				$("#denumire").data("old", ui.item.value);
				$("#pretEuro").val( ui.item.pretEuro );
				$("#pret").val( ui.item.pret);
				$("#um").val( ui.item.um );
				$("#ext_articolid").val( ui.item.ext_articolid );
				$("#furnizor").val( ui.item.furnizor );
				$("#furnizorid").val( ui.item.furnizorid );
				$("#listaid").val( ui.item.listaid );
				$("#cod_ext").val( ui.item.cod_ext );
				
				searchDepozit($("#articolid").val(), 'depozit');
			},			
			change: function(event,ui)	{
		        if (ui.item==null)	{
		            //$("#articolid").val('');
		        }	        
		    },
		    /*
		    open: function(event, ui){
		    	if ($('.ui-autocomplete > li').length == 1) {
		    		$(".ui-menu-item:eq(0)").trigger("click");
		    		return false;
		    	}
		    }*/
		});	
	}
	
		
	function SearchDetArticol3(){				
		$( "#art_det_denumire" ).autocomplete({	
			source: function( request, response ) {	
				$.ajax({
					type: "POST",
					url: req + 'searchArticol',//CuCod',
					dataType: "json",
					data: {search_key: request.term, tip_det: $('#cat').val()},
					context: this,
					success: function(data) {
						if (data != null) { response($.map(data.date, function(item) {
								return {
									label: item.denumire,
									value: item.denumire,
									articolid: item.articolid,
									ext_articolid: item.ext_articolid,
									pretEuro: item.pretEuro,
									um: item.um
								}
							}))
						};
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {	
				$("#art_det_child").val( ui.item.articolid );
			},
			change: function(event,ui)	{
		        if (ui.item==null)	{
		            $("#art_det_child").val('');
		        }	        
		    }		 
		});	
	}
	
	
	function SearchDetArticol1(){				
		$( "#art_comp_denumire" ).autocomplete({	
			source: function( request, response ) {	
				$.ajax({
					type: "POST",
					//url: req + 'searchArticol',//CuCod',
					url: web_path + lang + '/articole/ajax/searchArticol',
					dataType: "json",
					data: {search_key: request.term, tip_det: $('#cat').val()},
					context: this,
					success: function(data) {
						if (data != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.denumire,
									value: item.denumire,
									articolid: item.articolid,
									ext_articolid: item.ext_articolid,
									pretEuro: item.pretEuro,
									um: item.um
								}
							}))
						};
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {	
				$("#art_comp_child").val( ui.item.articolid );
			},
			change: function(event,ui)	{
		        if (ui.item==null)	{
		            $("#art_comp_child").val('');
		        }	        
		    }		 
		});	
	}
	
	function SearchDetArticol2(){				
		$( "#art_comp_denumire" ).autocomplete({	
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
									articolid: item.id,
									ext_articolid: item.ext_articolid,
									pretEuro: item.pretEuro,
									um: item.um
								}
							}))
						};
					}
				});	
			},	
			minLength: 3,
			select: function( event, ui ) {	
				$("#art_comp_child").val( ui.item.articolid );
				/*
				$("#art_det_ext_articolid").val( ui.item.ext_articolid );
				$("#art_det_pretEuro").val( ui.item.pretEuro );
				$("#art_det_um").val( ui.item.um );
				$("#art_det_cant").val('1');
				*/
			},
			change: function(event,ui)	{
		        if (ui.item==null)	{
			        $("#art_comp_child").val('');
		        }        
		    }		 
		});	
	}
	
	function importArticoleSaga(){
		$.ajax({  
	        type: "POST",  
	        url: req + 'importArticoleSaga',
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		//alert('Import finalizat \r Au fost importate '+obj.import_count+' articole.');
	        		alert(obj.import_count);
	        	}
	        }
	    }); 
	}
	
	$('.PrintCodBare').click(function(){
		/*
		if ( $('#articolid').val() != ''){
			PrintSetup({'type':'cod_bare', 'data':{articolid : $('#articolid').val(), depozit : $('#depozit :selected').text()} });
			return false;
		} else {
			alert('Nu ati selectat nici un produs pentru tiparire eticheta.');
		}
		*/
		if ( $('#articolid').val() == ''){
			alert('Nu ati selectat nici un produs pentru tiparire eticheta.');
			return false;
		}
		if ( $('#depozit').val() == ''){
			alert('Nu ati selectat nici un depozit pentru tiparire eticheta.');
			return false;
		}
		PrintSetup({'type':'cod_bare', 'data':{articolid : $('#articolid').val(), depozit : $('#depozit :selected').text(), serie : $('#art_sn_serie').val()} });
		//PrintSetup({'type':'qr_code', 'data':{articolid : $('#articolid').val(), depozit : $('#depozit :selected').text()} });
		
	})
		
	$( "#furnizor" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: web_path + lang + '/articole/ajax/searchFurnizor', //url: req + 'searchMatMan',
				dataType: "json",
				data: {search_key: request.term},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.furnizor,
								value: item.furnizor,
								id: item.furnizorid								
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#furnizorid").val( ui.item.id );//.data("furnizorid", ui.item.id);			
			$("#furnizor").data("old", ui.item.value);
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#furnizorid").val('');
	        }	        
	    }		 
	});	
	
	$('#furnizor').bind('keyup', function(e) {
		$("#furnizorid").val('');
    }); 
	
	$( "#search_furnizor" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: web_path + lang + '/articole/ajax/searchFurnizor', //url: req + 'searchMatMan',
				dataType: "json",
				data: {search_key: request.term},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.furnizor,
								value: item.furnizor,
								id: item.furnizorid								
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#search_furnizorid").val( ui.item.id );//.data("furnizorid", ui.item.id);			
			$("#search_furnizor").data("old", ui.item.value);
			$('#gridArticole').DataTable().ajax.reload();
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#search_furnizorid").val('');	            
	        }	        
	    }		 
	});	
	
	$('#search_furnizor').bind('keyup', function(e) {
		$("#search_furnizorid").val('');
    }); 
	
	$("#importSaga").click(function(){
		importArticoleSaga();
	});
	
	function exportArticole(){
		$.ajax({
	  		type : "POST",
	  		url: req +'exportArticole',
	  		data: {
	  				furnizorid : $("#search_furnizorid").val()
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
		  		    $a.attr("download","export_articole.xlsx");
		  		    $a[0].click();
		  		    $a.remove();
	  			}
	  		}
	  	});
	};
	
	$('#exportArticole').click(function(){
		exportArticole();
	})
	
	
	$("#changeCode").click(function(){
		
		$('#modal_changeCode').modal('show');
		resetareForm('changeCodeForm'); 		
			
	})
	
	$("#changeCodeForm_save").click(function(){
		/*
		if (!$('#new_articolid').val() && !$('#old_articolid').val() != ''){
			if(confirm('Acest articol nu exista.\n\Doriti adaugarea lui ?')){
				var addArticol = true;
			}
		}
		*/
				
		var Form = $("#changeCodeForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'preChangeCode',
	        data: Form.serialize(),// + '&addArticol=' + addArticol,
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {	   
	        		var msg = "Doriti inlocuirea \r\n";
	        			msg += obj.message_old + "\r\n";
	        			msg += "cu \r\n";
	        			msg += obj.message_new + "\r\n";
        			if(confirm(msg)){
        				var addArticol = true;
        				$.ajax({  
        			        type: "POST",  
        			        url: req + 'changeCode',
        			        data: Form.serialize(),// + '&addArticol=' + addArticol,
        			        context: this,
        			        success: function (responseText){
        			        	var obj = jQuery.parseJSON(responseText);
        			        	if(obj.err != true) {	        		
        		        			
        			        	}
        			        }
        			    }); 
        			}

	        	}
	        }
	    }); 
	})
	
	
	
	$('#transferDepozit').click(function(){
		if ($("#articolid").val() != '') {
			
			$('#depozit_out').empty();//.append($("<option></option>").attr("value",'').text('-selectati-'));//.selectpicker('refresh');
			$.ajax({
				type: "POST",
				url: req + 'searchDepozit',
				dataType: "json",
				data: {articolid: $('#articolid').val()},
				context: this,
				success: function(response) {
					if (response.err != true) {
						$('#depozit_out').append($("<option></option>").attr("value",'').text('-selectati-'));
						$.each(response.data, function(key, value) {
						     $('#depozit_out').append($("<option></option>").attr("value",key).text(value));
						});
						$('#depozit_out').selectpicker('refresh');
					};
				}
			});	
			
			$('#modal_Transfer').modal('show');			
		}
		else {
			alert('Nu ati selectat nici un articol pentru transfer.');
			return false;
		}
	});
	
	$('#TransferForm_save').click(function(){
		var Form = $("#TransferForm");
		if ($("#articolid").val() != '') {			
			$.ajax({
				type: "POST",
				url: req + 'transferDepozit',
				dataType: "json",
				data: Form.serialize() + '&articolid=' + $('#articolid').val() + '&denumire=' + $('#denumire').val(),
				context: this,
				success: function(response) {
					if (response.err != true) {
						//_log(response.err);
						$('#modal_Transfer').modal('hide');	
						$('#gridArticole').DataTable().ajax.reload();
					};
				}
			});	
		}
		else {
			alert('Nu ati selectat nici un articol pentru transfer.');
			return false;
		}
	})