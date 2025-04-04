$(document).ready(function(){

	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#image_date").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );	
	
	$(function(){

	    var ul = $('#upload ul');
	    
	    $('#drop a').click(function(){
	    	if(sub_name == 'fisa_service' && $('#serviceid').val()) {
		        $(this).parent().find('input').click();
	    	}
	    	else if(sub_name == 'solicitari' && $('#solicitareid').val()) {
		        $(this).parent().find('input').click();
	    	}
	    	else {
	    		ErrorShow('Nici o fisa selectata!!!');
	    	}
	    });
	    
	    $('#upload').bind('fileuploadsubmit', function (e, data) {
    		data.formData = {
				serviceid: $('#serviceid').val(), 	
				solicitareid: $('#solicitareid').val(), 				
				clientid: $('#clientid').val(), 
				image_date: $('#image_date').val(),
				image_tags: $('#etapa').val(),
			};
	    });
	    
	    $('#upload').bind('fileuploadprogressall', function (e, data) {
	    	var total_upload = parseInt(data.loaded / data.total * 100, 10);
	    	if (total_upload == 100) LoadGallery();
	    })

	    // Initialize the jQuery File Upload plugin
	    $('#upload').fileupload({

	    	maxFileSize: 25000,
            acceptFileTypes: /(\.|\/)(gif|jpe?g|png|pdf|doc|docx|rar|zip|mp4|mov|avi|json)$/i,
            
	        // This element will accept file drag/drop uploading
	        dropZone: $('#drop, #imagine'),

	        // This function is called when a file is added to the queue; either via the browse button, or via drag/drop:
	        add: function (e, data) {

	        	if (sub_name == 'fisa_service' && !$('#serviceid').val()) {
	        		ErrorShow('Nici o fisa selectata!');
	        		return false;
	        	}
	        	else if (sub_name == 'solicitari' && !$('#solicitareid').val()) {
	        		ErrorShow('Nici o fisa selectata!');
	        		return false;
	        	}
	        	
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
	        	  var li = $('#' + fileInfo['name']);
	        	  var error = fileInfo['error'];
	        	  
	        	  if (error) {
	        		  data.context.addClass('error');
	        		  data.context.find('p.error_text').text(error);
	        	  } else { 
	        		  //$('#' + fileInfo['name']).animate({display: "none"}, 2500).css("display","none");
	        		  //data.context.addClass('error').animate({display: "none"}, 2500);//.css("display","none");//.animate({display: "none"}, 2500);
	        	  		data.context.find('span').trigger("click");	
	        	  		if (/image\/.*/.test(fileInfo['type'])) {
	        	  		var thumb = $('<img>').attr('src', fileInfo['url']);
	        	  		li.prepend(thumb); 
	        	  	}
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
	
	
	$('#ShowCamera').click(function(){
		if (sub_name == 'fisa_service' && $('#serviceid').val() != '') {
			$('#modal_camera').modal('show');	
			ShowCamera();
		}
		else if (sub_name == 'solicitari' && $('#solicitareid').val() != '') {
			$('#modal_camera').modal('show');	
			ShowCamera();
		}
		else {
			alert('Nu ati selectat nici o fisa.');
		}
	});

})


	function LoadGallery() {
		$('#imagine_load').css("visibility","visible");
		$("#imagine").html('');			
		$.ajax({
			type: "POST",
			url: req + 'outputAlbumFeed',
			dataType: "html",
			data: "serviceid=" + $('#serviceid').val() + "&solicitareid=" + $('#solicitareid').val(),			
			success: function(data){
				$('<div>' + data + '</div>').appendTo('#imagine');
				$("a.fancy").fancybox({
					'transitionIn'	: 'elastic',
					'transitionOut'	: 'elastic'
				});
				$('#imagine_load').css("visibility","hidden");
			}
		});
	};
		
	function DeletePic(image) {		
		//$('#imagine_load').css("visibility","visible");	
		
		if (image){
			if(confirm('Doriti stergerea acestei inregistrari ?')){
				$.ajax({
					type: "POST",
					url: req + 'DeleteImage',
					dataType: "json",
					context: $('#upload'),
					data: "image_id=" + image,
					success: function(data){
						if (data.err != true){
							$('#' + image).css("display","none");
							//$('#imagine_load').css("visibility","hidden");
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
	
	function ErrorShow(message){
		$('#msgupload').html(message).addClass('error').animate({display: "toggle"}, 2500);
	}
	
	
	function ShowCamera(){
		
		var localstream;
		// Grab elements, create settings, etc.
		var canvas = document.getElementById("canvas"),
		context = canvas.getContext("2d"),
		video = document.getElementById("video"),
		videoObj = { "video": true },
		image_format= "jpeg",
		jpeg_quality= 100,
		errBack = function(error) {
			console.log("Video capture error: ", error.code); 
		};
		
		if (navigator.mediaDevices.getUserMedia) {       
		    navigator.mediaDevices.getUserMedia({video: true, audio:false})
		  .then(function(stream) {
		    video.srcObject = stream;
	        video.play();
	        $("#snap").show();
		  })
		  .catch(function(error) {
		    console.log("Something went wrong!");
		  });
		}
		
		
		// Get-Save Snapshot - image 
		$("#snap").on("click", function() {
			context.drawImage(video, 0, 0, 640, 480);
			//$("#video").toggle();//("slow");
			//$("#canvas").toggle();//fadeIn("slow");
			//$("#snap").hide();
			//$("#reset").show();
			//$("#upload").show();
			
			var dataUrl = canvas.toDataURL("image/jpeg", 1);
			$("#uploading").show();
			$.ajax({
				type: "POST",
				url: req + 'uploadCamFile',
				dataType : "json",
				data: { 
					imgBase64: dataUrl,
					serviceid: $('#serviceid').val(),
					clientid: $('#clientid').val(),
					status: $('#status').val()
				},
				success: function(data){
					if(!data.err){
						$("#uploading").hide();
						$("#uploaded").show();
						LoadGallery();
					}
				}
			})/*.done(function(msg) {
				console.log("saved");
				$("#uploading").hide();
				$("#uploaded").show();
				//$("#cam_panel").modal('toggle');
			});
			*/

		});
		
		// reset - clear - to Capture New Photo
		$("#reset").on("click", function() {
			$("#video").toggle();//.fadeIn("slow");
			$("#canvas").toggle();//.fadeOut("slow");
			$("#snap").show();
			$("#reset").hide();
			$("#upload").hide();
		});
		
	}
	
	