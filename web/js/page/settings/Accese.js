$(document).ready(function(){
    $('#test').flexigrid();
});

var Accese = (function(){

  //private attributes
  var privateVar = 5;

  function loadGridAcces() {	
		//alert('ceva');
		$("#grid_acces").flexigrid({			
			height:600,
			width: 'auto'
		})   
	}
  
  

	return {
		init: function(){
			loadGridAcces();
		}
	}
})(); 

        
$("#grid_acces").flexigrid();
//$("#grids").flexigrid();
//$('#test').flexReload();

	function test() {
		$('#grid_acces').remove();
		$('.flexigrid').remove();
		$.ajax({
			type: "POST",
			url: req + 'test',
			dataType: "json",
			success: function( responseText ) {
				if (responseText.err != true) {
					$('#grid').append(responseText.grid.replace('\/','/'));
					$('#grid_acces').flexigrid();
					$('#grid_acces').flexReload();
				}
			}
		});			
	}
	
	function showUsers() {
		$('#grid_acces').remove();
		$('.flexigrid').remove();
		$.ajax({
			type: "POST",
			url: req + 'GetUsers',
			dataType: "json",
			success: function( responseText ) {
				if (responseText.err != true) {
					$('#grid').append(responseText.grid.replace('\/','/'));
					$('#grid_acces').flexigrid();
					$('#grid_acces').flexReload();
				}
			}
		});			
	}
	
	function showGrid(tip) {
		
		$('#grid_acces').remove();
		$('.flexigrid').remove();
		$.ajax({
			type: "POST",
			url: req + tip,
			dataType: "json",
			success: function( responseText ) {
				if (responseText.err != true) {
					$('#grid').append(responseText.grid.replace('\/','/'));
					$('#grid_acces').flexigrid();
					$('#grid_acces').flexReload();
				}
			}
		});			
	}
	
	function test1() {
		//alert($(this).parent.next(':last').text() );
		alert($(this).closest('tr').children('a').text());
		
		var currentAnchor = $(this);
		alert(currentAnchor.text());
		alert(currentAnchor.attr('href'));

	}
	
	
	$(".user").click(function(){
	    //alert( $(this).parent().next(':last').text() );
	    //return false;
	});

		
		/*$('#grid_acces').click(function(event){
		    $('.tr', this).each( function(){
		    	//var recallId = $('td[abbr="recallId"] >div', this).html();
		    	alert($(this).text());
		    });
		});*/
	