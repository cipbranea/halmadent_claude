
$(document).ready(function(){
		loadGridDocumente();
});

	function loadGridDocumente(){
		$("#SeriiList").flexigrid({
			url: req + 'LoadSeriiGrid',
			dataType: 'json',
			colModel : [
				{display: 'serieid', name : 'serieid', unit:'px', width:1, sortable : true, align: 'center', hide: true},
				{display: 'an', name : 'an', unit:'px', width:50, sortable : true, align: 'right', hide: false},
				{display: 'tip', name : 'tip', unit:'px', width:100, sortable : true, align: 'left', hide: false},
				{display: 'serie', name : 'serie', unit:'px', width:50, sortable : true, align: 'left', hide: false},
				{display: 'start', name : 'start', unit:'px', width:50, sortable : true, align: 'left', hide: false},
				{display: 'end', name : 'end', unit:'proc', width:45, sortable : true, align: 'left', hide: false},
			],
			sortname: "serieid",
			sortorder: "asc",
			singleSelect: true,
			showTableToggleBtn: false,
			showToggleBtn: false,
			usepager: true,
			header: true,
			useRp: true,
			rp: 20,
			height: 300,
			width: 'auto',		
		    onSuccess: function (g, data, p) {		    	
		    	return true;
	        }
		})  
		$('#SeriiList').flexReload();
	}
	
	
	$('#SeriiList').click(function(event){
    	$('.trSelected', this).each( function(){
    		$("#serieid").val( $('td[abbr="serieid"] >div', this).text().trim() );
    		$("#an").val( $('td[abbr="an"] >div', this).text().trim() );
    		$("#tip").val( $('td[abbr="tip"] >div', this).text().trim() );
    		$("#serie").val( $('td[abbr="serie"] >div', this).text().trim() );
    		$("#start").val( $('td[abbr="start"] >div', this).text().trim() );		        		
    		$("#end").val( $('td[abbr="end"] >div', this).text().trim() );
    	})
	});
	
	
	$('#EditSeriiForm_add').click(function(){
		$("#EditSeriiForm").get(0).reset();
	})
	
	$('#EditSeriiForm_save').click(function(){
		var Form = $("#EditSeriiForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'EditSerii',
	        context: this,
	        data: Form.serialize(),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#SeriiList').flexReload();
	        		$("#serieid").val(obj.serieid);
	        	}
	        }
	    }); 
	})
	
	$('#EditSeriiForm_delete').click(function(){
		if ($(this).text() == "Sterge" && $("#serieid").val())	{
			$.ajax({  
		        type: "POST",  
		        url: req + 'DeleteSerii',
		        data: 'serieid=' + $("#serieid").val(),
		        context: this,
		        success: function(responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$("#EditSeriiForm").get(0).reset();
		        		$('#SeriiList').flexReload();
		        	}
		        }
		    });
		};
	})
	
	
	
	
	
	
	
	
		

 	
 	
	
	