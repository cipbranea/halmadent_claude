var Rapoarte = (function(){

  //private methods
	return {
		init: function(){
			
		}
	}
})(); 


$(function() {
    if (CKEDITOR.instances['editor']) {
        delete CKEDITOR.instances['editor'];
    }
    CKEDITOR.config.height = $('.page-container').height() * 0.75;//'400px';
    //CKEDITOR.config.width = '500px';
    CKEDITOR.config.enterMode = CKEDITOR.ENTER_BR;
    CKEDITOR.config.shiftEnterMode = CKEDITOR.ENTER_P;
    CKEDITOR.config.startupFocus = true;
    CKEDITOR.config.baseFloatZIndex = 9000;
    CKEDITOR.config.language = 'ro';

    CKEDITOR.replace('editor',
	{
	    toolbar:
		[
		 	{ name: 'document', groups: [ 'mode', 'document', 'doctools' ], items: ['Source', 'Save', 'NewPage', 'Preview', 'Print', '-', 'Templates' ] },
	    	{ name: 'clipboard', groups: [ 'clipboard', 'undo' ], items: [ 'Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo' ] },
	    	{ name: 'editing', groups: [ 'find', 'selection'], items: [ 'Find', 'Replace', '-', 'SelectAll'] },	        	
	    	{ name: 'links', items: [ 'Link', 'Unlink', 'Anchor' ] },
	    	{ name: 'insert', items: [ 'Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak'] },
	    	{ name: 'tools', items: [ 'Maximize', 'ShowBlocks' ] },
	    	'/',
	    	{ name: 'styles', items: [ 'Font', 'FontSize' ] },
	    	{ name: 'colors', items: [ 'TextColor', 'BGColor' ] },
	    	{ name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ], items: [ 'Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat' ] },
	    	{ name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi' ], items: [ 'NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl'] },
	    ]
	});

    
    CKEDITOR.on('instanceReady', function (ev) {

        // Create a new command with the desired exec function
        var editor = ev.editor;
        var overridecmd = new CKEDITOR.command(editor, {
            exec: function(editor){
                //showPreview(editor.document.getBody().getHtml());
            	if (editor.document.getBody().getHtml() != ''){
            		showPreview();
            	}
            },
	        save: function(editor){
	        	$('#EditDocumentForm_save').trigger('click');
	        }
        });

        // Replace the old save's exec function with the new one
        ev.editor.commands.preview.exec = overridecmd.exec;
        ev.editor.commands.save.exec = overridecmd.save;
    });

    //CKEDITOR.replace('editor');
});


$(document).ready(function(){			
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
    	        	var obj = jQuery.parseJSON(responseText);
    	        	if(obj.err != true) {
    	        		varContent = $('<div />').html(obj.continut).text();
    	        		CKEDITOR.instances.editor.setData(varContent);
    	        		/*
    	        		CKEDITOR.instances.editor.setData(varContent, function() {
    	        		    this.checkDirty(); // true
    	        		});
    	        		*/
    	        	}    	        	
    	        	//CKEDITOR.instances.editor.setData(responseText);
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
		var editor_data = CKEDITOR.instances.editor.getData();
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
	
	
	