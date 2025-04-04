var Schedule = (function(){

  //private attributes
  var privateVar = 5;

  //private methods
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
	    			 + '<td><a class="btnDel with-tip icon16 stop no-margin" title="Sterge" href="#" class="" onclick="" style="float:right;">'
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

	return {
		init: function(){
			setColors();
			ScheduleContent();
		}
	}
})(); 
        


	