$(document).ready(function() {
	
	$('#uploader').fineUploader({
        autoUpload: true,
		debug: true,	        
        text: {
            uploadButton: 'Selecteaza fisiere',
            cancelButton: '',
            retryButton: 'Retry',
            failUpload: 'Upload esuat',
            dragZone: 'Trage fisierele pentru upload aici',
            dropProcessing: 'Procesare fisiere...',
            formatProgress: "{percent}% din {total_size}",
            waitingForResponse: "Procesare..."
        },
        request: {
			endpoint: req + 'FileUpload',
			paramsInRequestBody: true,
			//params: {param1: 'valoare'},			
			forceMultipart: true,
			},
		validation: {
            allowedExtensions: ['jpeg', 'jpg', 'png', 'bmp', 'gif'],
            sizeLimit: 10 * 1024 * 1024 //bites
        },	        
	 })
	 .on('complete', function(event, id, filename, responseJSON){
		 setTimeout(function() {
			 $('.qq-upload-success').hide(500);
           }, 2000 );
		 var inProgress = $('#uploader').fineUploader("getInProgress");
		 
		 if (inProgress == 0){
			 LoadGallery();
			 $('#triggerUpload').css('display','none');
		 }
	  })
	  .on('cancel', function(id, fileName){
		  var inProgress = $('#uploader').fineUploader("getInProgress");
		  //_log($('#uploader').fineUploader("getInProgress"));
		  if (inProgress == 1) {
			  $('#triggerUpload').hide(500);
			  /*$('#triggerUpload').animate({
					opacity: 0,
				}, 1500, function() {
	    			  $(this).css({"display":"none"});
				});*/
		  }
	  })
	
	
	$('.qq-upload-button').click(function() {
		//$('#triggerUpload').css('display','block');
	})

	$('#triggerUpload').click(function() {
		$('#uploader').fineUploader("uploadStoredFiles");
	});

	
	LoadGallery();
	
	
	var template = $('#template').html();

	webcam.set_api_url(req + 'ShootCam');
	webcam.set_swf_url(web_path + 'web/js/framework/jquery.ux/webcam/webcam.swf');
	webcam.set_quality( 90 ); // JPEG quality (1 - 100)
	webcam.set_stealth( true ); // enable stealth mode
	webcam.set_shutter_sound( true, web_path + 'web/js/framework/jquery.ux/webcam/shutter.mp3'); // play shutter click sound


	webcam.set_hook('onComplete', function(msg){		
		// This response is returned by upload.php
		// and it holds the name of the image in a
		// JSON object format:
		msg = $.parseJSON(msg);
		
		if(msg.error){
			alert(msg.message);
		}
		else {
			// Adding it to the page;
			var filename = msg.filename;
			var clasa = filename.substr(0, filename.lastIndexOf('.'));
			$('#photos').prepend(templateReplace(template,{src:msg.filepath,name:filename,clasa:clasa}));
			$("a.fancy").fancybox({
				'transitionIn'	: 'elastic',
				'transitionOut'	: 'elastic'
			});
		}
	});
	
});


function LoadGallery() {
	
	if ($('#mainpacientid').val() != "") {
		$('#imagine_load').css("visibility","visible");
		$("#imagine").html('');			
		$.ajax({
			type: "POST",
			url: req + 'outputAlbumFeed',
			dataType: "html",
			data: "pacientid=" + $('#mainpacientid').val(),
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
};


function DeletePic(album, image) {
	
	var content = $('#msgDelete');
	$(content).dialog({
		resizable: false,
		//height:140,
		modal: true,
		buttons: {
			"Sterge": function() {
				$('#imagine_load').css("visibility","visible");
				$.ajax({
					type: "POST",
					url: req + 'DeleteImage',
					dataType: "json",
					data: {album: album, image: image},
					success: function(data){
						$('#' + image).closest('li').css("display","none");
						$('#imagine_load').css("visibility","hidden");
						//LoadGallery();
					}
				});
				$( this ).dialog( "close" );			
			},
			"Renunta": function() {
				$( this ).dialog( "close" );
			}
		},
		open:	function(event, ui) { 
			$('.ui-dialog-buttonpane').find('button:contains("Sterge")').addClass('btn-primary');
			$('.ui-dialog-buttonpane').find('button:contains("Renunta")').addClass('btn-danger');
        }
	});
}
