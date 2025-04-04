$(document).ready(function(){
	
	
});

$('#import_articole').click(function(){
	$('#import_articole_text').text('');
	$('#import_articole_load').toggleClass('hidden');
	$.ajax({  
        type: "POST",  
        url: req + 'importArticoleSaga',
        success: function (responseText){
        	var obj = jQuery.parseJSON(responseText);
        	if(obj.err != true) {
        		$('#import_articole_load').toggleClass('hidden');
        		$('#import_articole_text').text('Au fost importate '+obj.import_count+' elemente.');
        	}
        }
    }); 
})

$('#sync_articole').click(function(){
	$('#sync_articole_load').toggleClass('hidden');
	$('#sync_articole_text').text('');
	$.ajax({  
        type: "POST",  
        url: req + 'syncArticoleSaga',
        success: function (responseText){
        	var obj = jQuery.parseJSON(responseText);
        	if(obj.err != true) {
        		$('#sync_articole_load').toggleClass('hidden');
        		$('#sync_articole_text').text('Au fost importate '+obj.import_count+' elemente.');
        	}
        }
    }); 
})


$('#sync_furnizori').click(function(){
	$('#sync_furnizori_load').toggleClass('hidden');
	$('#sync_furnizori_text').text('');
	$.ajax({  
        type: "POST",  
        url: req + 'importIntrariSaga',
        success: function (responseText){
        	var obj = jQuery.parseJSON(responseText);
        	if(obj.err != true) {
        		$('#sync_furnizori_load').toggleClass('hidden');
        		$('#sync_furnizori_text').text('Au fost importate '+obj.import_count+' elemente.');
        	}
        }
    });  
})

$('#sync_furnizori_articole').click(function(){
	$('#sync_furnizori_articole_load').toggleClass('hidden');
	$('#sync_furnizori_articole_text').text('');
	$.ajax({  
        type: "POST",  
        url: req + 'syncFurnizoriArticole',
        success: function (responseText){
        	var obj = jQuery.parseJSON(responseText);
        	if(obj.err != true) {
        		$('#sync_furnizori_articole_load').toggleClass('hidden');
        		$('#sync_furnizori_articole_text').text('Au fost importate '+obj.import_count+' elemente.');
        	}
        }
    });  
})
