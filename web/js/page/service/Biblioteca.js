var data, det_data;

$(document).ready(function(){
	
	$('#catid_search, #prod_search, #tag_search').change(function(){
		$('#gridImage').DataTable().ajax.reload();
	})	
	
	loadGridImage();	
	
	$(function(){

	    var ul = $('#UploadImageForm ul');
	    /*
	    $('#drop a').click(function(){
	    	if($('#comandaid').val()) {
		        // Simulate a click on the file input button to show the file browser dialog
		        $(this).parent().find('input').click();
	    	}
	    	else {
	    		ErrorShow('Nici o fisa selectata!');
	    	}
	    });
	    */
	    
	    $('#UploadImageForm').bind('fileuploadsubmit', function (e, data) {
    		data.formData = {
				image_id: $('#image_id').val(), 
				docs_id: $('#docs_id').val(), 
				furnizorid: $('#furnizorid').val(), 
				observatii: $('#observatii').val(),
				type: $('#type').val(),
				url: $('#url').val(),
			};
	    });
	    
	    $('#UploadImageForm').bind('fileuploadprogressall', function (e, data) {
	    	var total_upload = parseInt(data.loaded / data.total * 100, 50);
	    	if (total_upload == 100) LoadGallery();
	    })

	    // Initialize the jQuery File Upload plugin
	    $('#UploadImageForm').fileupload({

	    	maxFileSize: 50000,
            acceptFileTypes: /(\.|\/)(gif|jpe?g|png|pdf|doc|docx|rar|zip|mp4|avi)$/i,
            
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
	        	  var li = $('#' + fileInfo['name']);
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
	        	  		$('#modal_image').modal('hide');
	        	  		$('#gridImage').DataTable().ajax.reload();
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

function loadGridImage(){
	var dataTableImg = $('#gridImage').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/dataTableImages/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadGridDocs',
            type: "POST",
	        data: function(d) {
	            d.catid_search = $("#catid_search").val(),
	            d.prod_search = $("#prod_search").val(),
	            d.tag_search = $("#tag_search").val()
	        },
	        "deferRender": true
        },
        "scrollY": calcDataTableHeight(70),
        "scrollX": false,
        "dom": 'ZBf<"#toolbar">rtiS',
        "deferRender": true,
        "responsive": false,
        "autoWidth": true,
        "colReorder": false,
        "columns": [
        	{title: "No", data: "no", "bSearchable": false, visible: true, render: 
        		function (data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            }},
            {title: "", data: "image_id", visible: false},
            {title: "Furnizor", data: "furnizor"},
            {title: "Observatii", data: "observatii"},
            {title: "Tip", data: "type", width: "100px"},
            {title: "Documentatie", data: "image_pic", className: "dt-body-center", width: "100px", searchable: false},
            {title: "", data: "docs_id", visible: false, "bSearchable": false},
            {title: "", data: "furnizorid", visible: false, "bSearchable": false},
            {title: "", data: "url", searchable: false, visible: false, "bSearchable": false},
        ],
        "aoColumnDefs": [
			//{ "bSortable": false, "aTargets": [9] },
			//{ "bSearchable": false, "aTargets": [3] },
			//{ "bAutoWidth": false, "aTargets": [1]},
			//{ "className": "dt-body-center", "targets": [2,3]},
			//{ "className": "dt-body-right", "targets": []},
			//{"width": "50px", "targets": [0]},
			//{"bVisible": false, "aTargets": [0]}, 
			//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
		],
		"columnDefs": [
           //{"width": "10%", "targets": [0,1,2] },
           //{"visible": false, "searchable": false, "targets": [0,3,4]},
           //{ responsivePriority: 1, targets: 0 },
           //{ responsivePriority: 2, targets: 1 }
        ],
        "order": [
            [1, "asc"]
        ],
        "buttons": [
        	{ className: 'btn btn-success btn-outlines btn-sm', text:'<i class="fa fa-plus fa-lg"></i>', titleAttr: 'Adauga',
				action: function ( e, dt, node, config ) {
			        editImage('add');
			    }
			},
			{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
				action: function ( e, dt, node, config ) {
					editImage('edit');
			    }				
			},
			{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge',
				action: function ( e, dt, node, config ) {
					editImage('delete');
			    }				
			},
        ],
        initComplete: function(){  
        	$('#selector').appendTo( $('#toolbar') );
        	
        	$('#gridImage_filter input').unbind();
            $('#gridImage_filter input').bind('keyup', function(e) {
                if(e.keyCode == 13) {
                    dataTableImg.search( this.value ).draw();
                }
            }); 
            
        },

    });

	$('#gridImage tbody').on('click', 'tr', function () {			
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
        	dataTableImg.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }			
        data = dataTableImg.row(this).data();
        
        $("#image_id").val( data['image_id'] );
        $("#docs_id").val( data['docs_id'] );
        $("#furnizorid").val( data['furnizorid'] );
        $("#furnizor").val( data['furnizor'] );
        $("#observatii").val( br2nl(data['observatii']) );
        $("#url").val( data['url'] );
        $("#type").val( data['type'] );
        //detaliiArticol( $("#articolid").val() );		
    });

}
	function editImage(mode){
		if (mode == 'add'){
			resetareInput('UploadImageForm');
			$('#gridImage').find('.trSelected').removeClass('trSelected');				
			resetareForm('UploadImageForm');
			$('#modal_image').modal('show');
		}		
		if (mode == 'edit') {		
			//getIntrareDet( $("#intrare_det_id").val() );
			if ($('#docs_id').val() != '') {
				$('#modal_image').modal('show');			
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}		
		if (mode == 'delete') {
			if ($('#docs_id').val()){
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'deleteBiblioteca',
						dataType: "json",
						context: $('#UploadImageForm'),
						data: "docs_id=" + $('#docs_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$('#gridImage').DataTable().ajax.reload();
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
	
	$('#ImageForm_save').click(function(){
		var Form = $("#UploadImageForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveBiblioteca',
	        //context: this,
	        context: $('#UploadImageForm'),
	        data: Form.serialize(),//+'&intrareid=' + $('#intrareid').val(),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#gridImage").DataTable().ajax.reload();
	        		$("#image_id").val(obj.image_id);
	        		$("#docs_id").val(obj.docs_id);
	        		$('#modal_image').modal('hide');
	        		resetareForm('UploadImageForm');
	        	}
	        }
	    });
	})
	
	
	$( "#furnizor" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: web_path + lang + '/articole/ajax/searchFurnizor',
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
			$("#furnizorid").val( ui.item.id );//.data("furnizorid", ui.item.id);			
			$("#furnizor").data("old", ui.item.value);
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            //$("#furnizorid").val('');
	        }	        
	    }		 
	});		
	
	$( "#furnizor" ).bind( "keyup", function() {
		$("#furnizorid").val('');
	});	