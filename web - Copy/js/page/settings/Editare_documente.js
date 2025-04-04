var Rapoarte = (function(){

  //private methods
	return {
		init: function(){
			
		}
	}
})(); 


$(document).ready(function(){			
	
	
	tinymce.init({
		  selector: '#editor',
		  auto_focus: 'editor',
		  height: 500,
		  //content_css: 'css/content.css',
		  plugins: [
		            'advlist autolink lists link image charmap print preview anchor',
		            'searchreplace visualblocks code fullscreen',
		            'insertdatetime media table contextmenu paste code save'
		          ],
		  toolbar: 'save undo redo | insert | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image',
		  save_onsavecallback: function () { 
			  var Form = $("#EditDocumentForm");
				var editor_data = tinymce.get('editor').getContent();
				$('#continut').val(editor_data);
				$.ajax({  
			        type: "POST",  
			        url: req + 'saveDocument',
			        data: Form.serialize(),
			        context: this,
			        success: function (responseText){
			        	var obj = jQuery.parseJSON(responseText);
			        	if(obj.err != true) {
			        		$("#docid").val(obj.docid);
			        		$('#gridDocumente').DataTable().ajax.reload();
			        	}
			        }
			    }); 		  
		  },
		  paste_data_images : true,
		  content_css: '//www.tinymce.com/css/codepen.min.css'
		  /*
		  content_css: [
		    '//fast.fonts.net/cssapi/e6dc9b99-64fe-4292-ad98-6974f93cd2a2.css',
		    '//www.tinymce.com/css/codepen.min.css'
		  ]
		  */
		});
	
	loadGridDocumente();
});


	function loadGridDocumente(){
		var dataTable = $('#gridDocumente').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},        
	        "ajax":{
	        	url : req + 'LoadGridDocumente',
	            type: "POST",
	        },
	        "scrollY": "auto",	           
	        "dom": "ZrtiS",
	        "deferRender": true,
	        "responsive": false,
	        "searching": true,
	        "ordering": true,
	        "bPaginate": true,
	        "columns": [
	            {"data": "docid"},
	            {"data": "tip"},
	            {"data": "denumire"}	           
	        ],
	        "aoColumnDefs": [
				{"sWidth": "200px", "aTargets": [ 1 ]}, 
				{"bVisible": false, "aTargets": [ 0 ]}, 
			],      
	        "order": [
	            [0, "desc"]
	        ],
	    });
		
		dataTable.on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	dataTable.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = dataTable.row(this).data();
	        $("#docid").val( data['docid'] );
    		$("#denumire").val( data['denumire'] );
    		$("#tip").val( data['tip'] );
    		$("#format").val( data['format'] );
	        //showUserData();
	        
	        $.ajax({  
    	        type: "POST",  
    	        url: req + 'getDocument',
    	        data: {'docid' : $('#docid').val()},
    	        context: this,
    	        success: function (responseText){
    	        	var obj = JSON.parse(responseText);
    	        	if(obj.err != true) {
    	        		$('#editor1').html(obj.continut);
    	        		//tinymce.get("editor").execCommand('mceInsertContent', true, obj.continut);
    	        		tinymce.get('editor').setContent($('#editor1').val(), {format : 'raw'});
    	        		//tinymce.get("editor").getBody().innerHTML = JSON.stringify(obj.continut);
    	        	}    	        	
    	        	
    	        }
    	    }); 
	    });
		
	}
	
	function showPreview() {
		PrintSetup({'type':'doc_preview', 'data':{'print_docid':$('#docid').val()} });
	};	
		
	$('#EditDocumentForm_add').click(function(){
		$("#EditDocumentForm").get(0).reset();
	})	

	$('#EditDocumentForm_save').click(function(){
		var Form = $("#EditDocumentForm");
		var editor_data = tinymce.get('editor').getContent();
		$('#continut').val(editor_data);
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveDocument',
	        data: Form.serialize(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#docid").val(obj.docid);
	        		$('#gridDocumente').DataTable().ajax.reload();
	        	}
	        }
	    }); 
	})

	$('#EditDocumentForm_delete').click(function(){
		if(!$(this).hasClass("cancel")) {
			if ($('#docid').val()){
				$.ajax({
					type: "POST",
					url: req + 'deleteDocument',
					dataType: "json",
					data: "docid=" + $('#docid').val(),
					success: function(responseText){
			        	var obj = jQuery.parseJSON(responseText);
			        	if(responseText.err != true) {
			        		$("#EditDocumentForm").get(0).reset();
			        		$('#gridDocumente').flexReload();
			        	}
			        }
				});		
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
		}
	})
	
	
	