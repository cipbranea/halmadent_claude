$(document).ready(function(){	

	//schedule
	//setColors();
	//ScheduleContent();
	//loadMeserii();
	//loadContracte();
});
	
//setari categorii pacienti
function loadMeserii(){	
	$("#Meserii").flexigrid({
		url: req + 'loadMeserii',
		dataType: 'json',
		colModel : [
			{display: '', name : 'catID', width : 40, sortable : true, align: 'center', hide: true},
			{display: '', name : 'catName', unit:'proc', width: 100, sortable : true, align: 'left'},
			],
		usepager: false,
		useRp: false,
		header: false,
		rp: 50,
		width: 'auto',			
		singleSelect: true,
		height: 'auto',			
	})	
 }

$('#Meserii').click(function(event){
    $('.trSelected', this).each( function(){
    	$('#catName').val($('td[abbr="catName"] >div', this).html());
	    $('#catID').val($('td[abbr="catID"] >div', this).html());
    });
});

	
$('#EditMeseriiForm_add').click(function(){
	var $Form = $("#EditMeseriiForm");		
		$Form.find("input[type=text]").val("");
		$("#catID").val("");
})

$('#EditMeseriiForm_save').click(function(){
	var Form = $("#EditMeseriiForm");
	$.ajax({  
        type: "POST",  
        url: req + 'editMeserii',
        context: this,
        data: Form.serialize(),
        success: function (responseText){
        	var obj = jQuery.parseJSON(responseText);
        	if(obj.err != true) {
    		    $('#Meserii').flexReload();
        		$("#catID").val(obj.catID);
        	}	        	
        }
    }); 
})

$('#EditMeseriiForm_delete').click(function(){ 		
		if ($(this).text() == "Sterge" && $("#catID").val())	{
		$.ajax({  
	        type: "POST",  
	        url: req + 'deleteMeserii',
	        data: 'catID=' + $("#catID").val(),
	        context: this,
	        success: function(responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		var $Form = $("#EditMeseriiForm");
	        		$("#catName").val("");			        		
	         		$("#catID").val("");
	         		$('#Meserii').flexReload();
	        	}
	        }
	    });
	};
})


	//schedule
	function setColors(){	  
	  $(".colors").miniColors({
	    	change: function(hex, rgb) {
	    		$(this).parents('tr').find("input[type='text']").css('background-color', hex);
	    	}
	    });
		
		$(".colors_font").miniColors({
	    	change: function(hex, rgb) {
	    		$(this).parents('tr').find("input[type='text']").css('color', hex);
	    	}
	    });
	};
  
	  function ScheduleContent(){
		  //_log('doi');
		  var scntDiv = $('#input');
		    var i = $('#input tr').size();// + 1;   
		  	//var i = parseInt($('#input tr:last').attr('id')) + 1;
		    $('.btnAdd').live('click', function() {
		    	 	var cont = '<tr id="' + i +'"><td><input type="text" name="denumire[]" id="denumire' + i +'" class="" /></td>'
		    			 + '<td><input type="hidden" id="color' + i +'" name="color[]" class="colors" /></td>'
		    			 + '<td><input type="hidden" id="color_font' + i +'" name="color_font[]" class="colors_font" /></td>'
		    			 + '<td><a class="btnDel with-tip icon16 stop no-margin" title="Sterge" href="#" class="" onclick="" style="float:right;"></a>'
						 + '</td></tr>'; 	
		            
		    		$('' + cont + '').appendTo(scntDiv);
		            i++;            
		            setColors();
		            return false;
		    });
		    
		    $('.btnDel').live('click', function() {
		            if( i > 2 ) {
		                    $(this).parents('tr').remove();
		                    i--;
		            }
		            return false;
		    });
	  }
	  
	  
	//setari contracte
	  function loadContracte(){
	  	
	  	$("#Contracte").flexigrid({
	  		url: req + 'loadContracte',
	  		dataType: 'json',
	  		colModel : [
	  			{display: '', name : 'catID', width : 40, sortable : true, align: 'center', hide: true},
	  			{display: '', name : 'catName', unit:'proc', width: 100, sortable : true, align: 'left'},
	  			{display: '', name : 'igp', unit:'proc', width: 100, sortable : true, align: 'left', hide:true},
	  			],
	  		usepager: false,
	  		useRp: false,
	  		header: false,
	  		rp: 50,
	  		width: 'auto',			
	  		singleSelect: true,
	  		height: 'auto',			
	  	})
	  	
	   }

	  $('#Contracte').click(function(event){
		  $('#igp').attr('checked', false);
	      $('.trSelected', this).each( function(){
	    	  $('#cont_catName').val($('td[abbr="catName"] >div', this).html());
	    	  $('#cont_catID').val($('td[abbr="catID"] >div', this).html());	    	  
	    	  var igp = $('td[abbr="igp"] >div', this).html();
	    	  if (igp == 1) $('#igp').attr('checked',true);
	      });
	  });

	  	
	  $('#EditContracteForm_add').click(function(){
		  $("#EditContracteForm").get(0).reset();
		  $('#igp').attr('checked', false);
	  })

	  $('#EditContracteForm_save').click(function(){
	  	var Form = $("#EditContracteForm");
	  	$.ajax({  
	          type: "POST",  
	          url: req + 'editContracte',
	          context: this,
	          data: Form.serialize(),
	          success: function (responseText){
	          	var obj = jQuery.parseJSON(responseText);
	          	if(obj.err != true) {
	      		    $('#Contracte').flexReload();
	          		$("#cont_catID").val(obj.catID);
	          	}	        	
	          }
	      }); 
	  })

	  $('#EditContracteForm_delete').click(function(){ 		
	  		if ($(this).text() == "Sterge" && $("#cont_catID").val())	{
	  			if(confirm('Doriti stergerea acestei inregistrari?')){
			  		$.ajax({  
			  	        type: "POST",  
			  	        url: req + 'deleteContracte',
			  	        data: 'catID=' + $("#cont_catID").val(),
			  	        context: this,
			  	        success: function(responseText){
			  	        	var obj = jQuery.parseJSON(responseText);
			  	        	if(obj.err != true) {
			  	        		$('#EditContracteForm_add').trigger('click');
			  	         		$('#Contracte').flexReload();
			  	        	}
			  	        }
			  	    });
	  			}
	  		}
	  		else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
			return false;
	  })
	