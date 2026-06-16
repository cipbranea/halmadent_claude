var data, det_data, tableListePret;
var table_row;

$(document).ready(function(){
	
	$('#catid_search, #furnizorid').change(function(){
		$('#gridListePret').DataTable().ajax.reload();
	})	
	
	loadGridListePret();
	
	$(function(){

	    var ul = $('#ListeForm ul');
	    
	    $('#ListeForm').bind('fileuploadsubmit', function (e, data) {
    		data.formData = {
				listaid: $('#listaid').val(), 
				furnizorid: $('#furnizorid').val(), 
				observatii: $('#observatii').val(),
				denumire: $('#denumire').val(),
				cod_ext: $('#cod_ext').val(),
				pretEuro: $('#pretEuro').val(),
			};
	    });
	    
	    $('#ListeForm').bind('fileuploadprogressall', function (e, data) {
	    	var total_upload = parseInt(data.loaded / data.total * 100, 50);
	    	//if (total_upload == 100) LoadGallery();
	    })

	    // Initialize the jQuery File Upload plugin
	    $('#ListeForm').fileupload({
	    	
	    	url: req + 'DocUploadListe',
	    	//url: req + 'SaveListe',
	    	maxFileSize: 50000,
            acceptFileTypes: /(\.|\/)(gif|jpe?g|png)$/i,
            
	        // This element will accept file drag/drop uploading
	        dropZone: $('#drop_img, #imagine'),

	        // This function is called when a file is added to the queue; either via the browse button, or via drag/drop:
	        add: function (e, data) {
	        	
	        	var tpl = $('<li id="' + data.files[0].name + '" class="working"><input type="text" value="0" data-width="40" data-height="40"'+
	                ' data-fgColor="#0788a5" data-readOnly="1" data-bgColor="#3e4043" /><p class="file_name"></p><p class="error_text"></p><span></span></li>');

	            // Append the file name and file size
	            tpl.find('p.file_name').text(data.files[0].name)
	                         .append('<i>' + formatFileSize(data.files[0].size) + '</i>');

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
	    
	    
	    // uploader xls
	    var ul_file = $('#ListeUploadForm ul');
	    
	    $('#drop a').click(function(){	    	
	    	$(this).parent().find('input').click();
	    });
	    
	    $('#ListeUploadForm').bind('fileuploadsubmit', function (e, data) {
    		
	    });
	    
	    $('#ListeUploadForm').bind('fileuploadprogressall', function (e, data) {
	    	var total_upload = parseInt(data.loaded / data.total * 100, 50);
	    	//if (total_upload == 100) LoadGallery();
	    	//alert('gata');
	    })

	    // Initialize the jQuery File Upload plugin
	    $('#ListeUploadForm').fileupload({
	    	
	    	url: req + 'uploadXls',
	    	//url: req + 'SaveListe',
	    	maxFileSize: 10000,
            acceptFileTypes: /(\.|\/)(xls)$/i,
            
	        // This element will accept file drag/drop uploading
	        //dropZone: $('#drop_img, #imagine'),

	        // This function is called when a file is added to the queue; either via the browse button, or via drag/drop:
	        add: function (e, data) {
	        	var tpl = $('<li id="' + data.files[0].name + '" class="working"><input type="text" value="0" data-width="40" data-height="40"'+
	                ' data-fgColor="#0788a5" data-readOnly="1" data-bgColor="#3e4043" /><p class="file_name"></p><p class="error_text"></p><span></span></li>');

	            // Append the file name and file size
	            tpl.find('p.file_name').text(data.files[0].name)
	                         .append('<i>' + formatFileSize(data.files[0].size) + '</i>');

	            // Add the HTML to the UL element
	            data.context = tpl.appendTo(ul_file);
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
	        	  $('#process_xls').prop("disabled", true);

	        	  // gestioneaza eroarea de permisiune
	        	  if(results.err == true) {
	        		  data.context.addClass('error');
	        		  data.context.find('p.error_text').text(results.msg);
	        		  return;
	        	  }
	        	  
	        	  var fileInfos = results['xls_file'];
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
	        	  		$('#process_xls').removeClass('hidden');
	        	  		//_log( web_path  + fileInfo['url'] );
	        	  		//_log( fileInfo['url'] );
	        	  		$('#uploaded_file').val( fileInfo['name'] );
	        	  }
	        }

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

function loadGridListePret(){
	//datatable
	tableListePret = $('#gridListePret').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadGridListePret',
            type: "POST",
	        data: function(d) {
	        	d.catid_search = $("#catid_search").val(),
	            d.furnizor = $("#furnizorid_search").val()
	        },
	        "deferRender": true
        },
        
        "scrollY": calcDataTableHeight(70),
        "scrollX": false,
        "dom": 'ZBf<"#toolbar">rtiS',
        "deferRender": true,
        "responsive": false,
        "autoWidth": true,
        "colReorder": true,
        //"selected": true,
        /*
        "scrollX": true,
        "dom": 'ZB<"#toolbar">rtiS',
        "deferRender": true,
        "responsive": false,
        "autoWidth": true,
        "colReorder": true,
        */
        "columns": [
            {title: "Id", "data": "listaid", "visible": true, bSearchable: false},
            {title: "Cod furnizor", "data": "cod_ext", "className": "col-wraps"}, 
            {title: "Cod vechi", "data": "cod_ext_old", "className": "col-wraps"}, 
            {title: "Denumire", "data": "denumire", "className": "col-wrap"},  
            {title: "Observatii", "data": "observatii", "className": "col-wrap"},                  
            {title: "Pret euro", "data": "pretEuro", "className": "dt-body-right", bSearchable: false},
            {title: "Pret ron", "data": "pretLei", "className": "dt-body-right", bSearchable: false},      
            {title: "Imagine", "data": "image_pic", "className": "dt-body-center", bSearchable: false},     
            {title: "Furnizor", "data": "furnizor", bSearchable: false},
            {title: "furnizorid", "data": "furnizorid", "visible": false, bSearchable: false},
            {title: "actualizat", "data": "actualizat", "visible": true,  "className": "dt-body-right", bSearchable: false},
            {title: "img_src", "data":"img_src", "visible": false, "bSearchable": false},
            {title: "image", "data":"image", "visible": false, "bSearchable": false},
        ],
        "aoColumnDefs": [
			//{ "bSortable": false, "aTargets": [9] },
			{ "bSearchable": false, "aTargets": [] },
			//{ "bAutoWidth": false, "aTargets": [1]},
			//{ "className": "dt-body-center", "targets": [2,3]},
			{ "className": "dt-body-right", "targets": []},
			//{"width": "50px", "targets": [0]},
			//{"bVisible": false, "aTargets": [3,5,6,7]}, 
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
			        editListeDet('add');
			    }
			},
			{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
				action: function ( e, dt, node, config ) {
					editListeDet('edit');
			    }				
			},
			{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
				action: function ( e, dt, node, config ) {
					editListeDet('delete');
			    }				
			},
			{ extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
	    	  filename: 'Liste pret',
	    	  title: '*',
	    	  action: function(){
	    		  $.ajax({
    		  		type : "POST",
    		        url: req + 'exportListe',
    		        data: {
    		        	furnizor : $("#furnizorid_search").val()
    		        },
    		  		success : function(data) {
    		  			var obj = jQuery.parseJSON(data);			  			
    		  			var $a = $("<a>");
    		  		    $a.attr("href",obj.file);
    		  		    $("body").append($a);
    		  		    $a.attr("download","export_liste_pret.xls");
    		  		    $a[0].click();
    		  		    $a.remove();				  		    
    		  		}
    			})
	    	  }
	        }
        ],	        
        initComplete: function(){  
        	$('#selector').appendTo( $('#toolbar') );
            $('#gridListePret_filter input').unbind();
            $('#gridListePret_filter input').bind('keyup', function(e) {
                if(e.keyCode == 13) {
                    tableListePret.search( this.value ).draw();
                }
                if(this.value.length == 0) tableListePret.search('');
            }); 
        	
        },
        fnDrawCallback: function () {
        	$("a.fancy").fancybox({
				'transitionIn'	: 'elastic',
				'transitionOut'	: 'elastic'
			})
        }
    });

	$('#gridListePret tbody').on('click', 'tr', function () {			
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
        	tableListePret.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
            table_row = this;
        }			
        data = tableListePret.row(this).data();
        resetareForm('ListeForm');
        $("#listaid").val( data['listaid'] );
        $("#furnizorid").val( data['furnizorid'] );
        $("#furnizor").val( data['furnizor'] );
        $("#cod_ext").val( data['cod_ext'] );
        $("#cod_ext_old").val( data['cod_ext_old'] );
        $("#denumire").val( data['denumire'] );
        $("#um").val( data['um'] );
        $("#pretLei").val( data['pretLei'] ); 
        $("#pretEuro").val( data['pretEuro'] ); 
        $("#actualizat").val( data['actualizat'] );
        $("#observatii").val( br2nl(data['observatii']) );
        $("#imagine").attr("src", data['img_src']);
        $("#img_src").val(data['img_src']);
        $("#image").val(data['image']);
        //detaliiArticol( $("#articolid").val() );		
    });

}

$('#ListeForm_save').click(function(){
	var Form = $("#ListeForm");		
			
	$.ajax({  
        type: "POST",  
        url: req + 'SaveListe',
        //context: this,
        context: $('#ListeForm'),
        data: Form.serialize(),//+'&listaid=' + $('#listaid').val() + '&addArticol=' + addArticol,
        success: function (responseText){
        	var obj = jQuery.parseJSON(responseText);
        	if(obj.err != true) {
        		
        		if ($('#listaid').val() != '') {
        			$("#gridListePret").DataTable().ajax.reload();
        		}
        		
        		//var img = tableListePret.row('.selected').cell(':eq(6)').data();
        		//_log($img);
        		var img1 = $('.selectat').find('.fancy').attr('href','http://google.com');
        		//tableListePret.row('.selected').cell(':eq(6)').data().attr('href','http://google.com');
        		
        		
        		
        		//working
        		var idx = tableListePret.row(table_row, 0).index();
        		var pretLei = $('#pretEuro').val() * cursEuro;
        		var pretEuro = $('#pretEuro').val();        		
        		
        		tableListePret.cell(idx,1).data( $('#cod_ext').val() );
        		tableListePret.cell(idx,2).data( $('#cod_ext_old').val() );
        		tableListePret.cell(idx,3).data( $('#denumire').val() );
        		tableListePret.cell(idx,4).data( $('#observatii').val() );
        		tableListePret.cell(idx,5).data( parseFloat(pretEuro).toFixed(2) );
        		tableListePret.cell(idx,6).data( parseFloat(pretLei).toFixed(2) );
        		//tableListePret.cell(idx,7).data( imagine );
        		tableListePret.cell(idx,8).data( $('#furnizor').val() );
        		tableListePret.cell(idx,9).data( $('#furnizorid').val() );
        		
        		
        		$("#listaid").val(obj.listaid);
        		$('#modal_liste').modal('hide');
        		//resetareForm('ListeForm');
        	}
        }
    });
})


	
	
	$( "#furnizor_search" ).autocomplete({	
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
								id: item.furnizorid,
								
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#furnizorid_search").val( ui.item.id );//.data("furnizorid", ui.item.id);			
			$("#furnizor_search").data("old", ui.item.value);
			$('#gridListePret').DataTable().ajax.reload();
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#furnizorid_search").val('');
	        }	        
	    }		 
	});		
	
	$( "#furnizor_search" ).bind( "keyup", function() {
			
	});
	
	$('#furnizor').bind('keyup', function(e) {
		$("#furnizorid").val('');	
        if(e.keyCode == 13) {
        	$('#gridListePret').DataTable().ajax.reload();
        }        
    }); 
	
	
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
								id: item.furnizorid,
								
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#furnizorid").val( ui.item.id );
			$("#furnizor").data("old", ui.item.value);
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#furnizorid").val('');
	        }	        
	    }		 
	});		

	
	
	function editListeDet(mode){
		if (mode == 'add'){
			resetareInput('ListeForm');
			$('#gridListePret').find('.trSelected').removeClass('trSelected');				
			resetareForm('ListeForm');
			$('#modal_liste').modal('show');			
		}		
		if (mode == 'edit') {	
			
			//getIntrareDet( $("#intrare_det_id").val() );
			
			if ($('#listaid').val() != '') {
				$('.upload_response li').remove();
				$('#modal_liste').modal('show');			
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}		
		if (mode == 'delete') {
			if ($('#listaid').val()){
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'DeleteListe',
						dataType: "json",
						context: $('#ListeForm'),
						data: "listaid=" + $('#listaid').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		//$('#gridListePret').DataTable().ajax.reload();
				        		var row = $('#gridListePret').DataTable().row('.selected').remove().draw(false);
				        	    //var rowNode = row.node();
				        	    //row.remove();				        		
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
	}
	
	
	$('#actualizare_pret').click(function(){
		if(confirm('Doriti actualizarea globala a preturilor in articole?')){
			$('.global-overlay').css({"visibility" : "visible"});
			
			$.ajax({
				type: "POST",
				url: req + 'BulkUpdate',
				dataType: "json",
				//context: $('#ListeForm'),
				//data: "listaid=" + $('#listaid').val(),
				success: function(responseText){
		        	if(responseText.err != true) {
		        		$('.global-overlay').css({"visibility" : "hidden"});
		        		alert('Actualizare finalizata !');
		        	}
		        }
			});
			
		}
	})
	
	
	$('#import_liste').click(function(){
		
		$('#modal_liste_upload').modal('show');
		$('#process_xls').addClass('hidden');
		$('.upload_response li').remove();
		
	})
	
	$('#download_model').click(function(){
		$.ajax({
	  		type : "POST",
	        url: req + 'downloadModelListe',
	  		success : function(data) {
	  			var obj = jQuery.parseJSON(data);			  			
	  			var $a = $("<a>");
	  		    $a.attr("href",obj.file);
	  		    $("body").append($a);
	  		    $a.attr("download","model_liste_pret.xls");
	  		    $a[0].click();
	  		    $a.remove();				  		    
	  		}
		})
	})
	
	$('#process_xls').click(function(){		
		if(confirm('Doriti procesarea listei incarcate?')){
			$('.global-overlay').css({"visibility" : "visible"});
			$('#modal_liste_upload').modal('hide');
			$.ajax({
		  		type : "POST",
		  		url: req +'importExcel',
		  		data: 'uploaded_file='+$('#uploaded_file').val(),
		  		success : function(data) {		  			
		  			var obj = jQuery.parseJSON(data);	
		  			if(obj.err != true){
		        		$('.global-overlay').css({"visibility" : "hidden"});
		        		alert('Procesare finalizata !\r\n' + obj.msg);
		  			}
		  		}
			})
		}
	})