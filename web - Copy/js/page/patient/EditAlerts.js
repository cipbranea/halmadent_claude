

//pentru multiplicarea alertelor
$('.btnAddAlert').click( function() {
    var num     = $('.clonedInput').length-1;
    var newNum  = new Number(num + 1);
    var newElem = $(':first.clonedInput').clone().attr('id', 'input' + newNum);
    newElem.children(':first').attr('id', 'name' + newNum);//.attr('name', 'name' + newNum);
    newElem.find('.alert_type').val("");
    newElem.find('.alert_value').val("");
    newElem.find('.alert_interval').val("");
    newElem.find('.alertid').val("");

    $(':last.clonedInput').after(newElem);
    $('.btnDelAlert').css('display','inline-block');
    if (newNum == 4) {
    	$('.btnAddAlert').css('display','none');
    }
       
});


$('.btnDelAlert').live('click', function() {
    var num = $('.clonedInput').length;
    //$('#input' + num).remove();
    $(this).parents('.clonedInput').remove();
    $('.btnAddAlert').css('display','inline-block');
    if (num-1 == 1) {
    	$('.btnDelAlert').css('display','none');
    }        
});




	function ShowAlerts(alerts) {
		var scntDiv = $('#alert_input');
		$('#alert_input').html("");
		
		if (alerts != null) {
   			var count = alerts.length;
   			 
   	        for (var i = 0; i < count; i++) {	
   	        	var alertid = alerts[i].pacient_alertid;
   	        	var alert_type = alerts[i].alert_type;
   	        	var alert_interval = alerts[i].alert_interval;
   	        	var alert_value = alerts[i].alert_value;

   	        	var cont = 		        	
   	        		'<div class="clonedInput columns" id="input' + i + '">'
   	        		+ '<p class="colx4-left">'
   	        		+ '<input type="hidden" name="pacient_alertid[]" value="' + alertid + '" id="' + alertid + '" class="alertid">'
   	        		+ '<select name="alert_type[]" id="alert_type_' + alertid + '" class="full-width alert_type">'
   	        	 	+ 	'<option value="email">Email</option>'		        	 	
   	        	 	+ 	'<option value="SMS">SMS</option>'
   	        	 	+ '</select>'
   	        	 + 	'</p>'
   				 + 	'<p class="colx4-center"><span class="relative"><input type="text" name="alert_value[]" id="alert_value_' + alertid + '" class="full-width alert_value"><span id="erralert_value_' + alertid + '" title=""></span></span></p>'
   				 + 	'<p class="colx4-center">'
   				 +  '<select name="alert_interval[]" id="alert_interval_' + alertid + '" class="full-width alert_interval">'
   				 +  	'<option value="minute">Minute</option>'
   				 +  	'<option value="hour">Ore</option>'
   				 +  	'<option value="day">Zile</option>'
   				 +  	'<option value="week">Saptamani</option>'
   				 +  	'<option value="month">Luni</option>'
   				 +  '</select>'
   				 +	'</p>'
   				 + '<div class="colx4-right"><div class="btnDelAlert with-tip with-text icon16 stop no-margin" title="Sterge" style="float:left;">Sterge</div></div>'
   				 + '</div>'; 	
   	        	
   	        	$('' + cont + '').appendTo(scntDiv);
   	        	$('#input' + i).find('.alert_type').val(alert_type);
   	        	$('#input' + i).find('.alert_interval').val(alert_interval);
   	        	$('#input' + i).find('.alert_value').val(alert_value);
   	        }
   		 }
   		 else {
   			 var cont = 		        	
   	        		'<div class="clonedInput columns" id="input0">'
   	        		+ '<p class="colx4-left">'
   	        		+ '<input type="hidden" name="pacient_alertid[]" value="" id="" class="alertid">'
   	        		+ '<select name="alert_type[]" id="alert_type_" class="full-width alert_type">'
   	        	 	+ 	'<option value="email">Email</option>'		        	 	
   	        	 	+ 	'<option value="SMS">SMS</option>'
   	        	 	+ '</select>'
   	        	 + 	'</p>'
   				 + 	'<p class="colx4-center"><span class="relative"><input type="text" name="alert_value[]" id="alert_value_" class="full-width alert_value"><span id="erralert_value_" title=""></span></span></p>'
   				 + 	'<p class="colx4-center">'
   				 +  '<select name="alert_interval[]" id="alert_interval_" class="full-width alert_interval">'
   				 +  	'<option value="minute">Minute</option>'
   				 +  	'<option value="hour">Ore</option>'
   				 +  	'<option value="day">Zile</option>'
   				 +  	'<option value="week">Saptamani</option>'
   				 +  	'<option value="month">Luni</option>'
   				 +  '</select>'
   				 +	'</p>'
   				 + '<div class="colx4-right"><div class="btnDelAlert with-tip with-text icon16 stop no-margin" title="Sterge" style="float:left;">Sterge</div></div>'
   				 + '</div>'; 	
   			 $('' + cont + '').appendTo(scntDiv);
   		 }
	}