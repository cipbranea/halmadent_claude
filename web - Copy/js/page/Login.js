$(document).ready(function(){

	
});



Login = {
		
	success: function (info){
		rep[info[1]] = info[2];
		window.location = info[0];
	},

	company: function (info){
		var obj = jQuery.parseJSON(info[1]);
		$.each(obj, function(key, value) {   
		     $('#company')
		         .append($("<option></option>")
		         .attr("value",key)
		         .text(value)); 
		});

		$('#comp_sel').css('display','block');
		$('#auth').html('Selecteaza');
		$('#Username').attr('readonly', true);
		$('#Password').attr('readonly', true);
	}
		
}