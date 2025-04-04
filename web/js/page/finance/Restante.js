var post_data = null;

$(document).ready(function(){
	//loadTotalRestante();
	loadGridRestante();
	
	$("#zero").change(function(e){
		$('#gridRestante').flexOptions({zero: $('#zero').is(':checked')}).flexReload();
	})
	
	//parametrii flexigrid pt. print
	$(document).ajaxSuccess(
	    function(ev, xhr, options) {
	        post_data = options.data;
	    }
	);
});

	
	function loadTotalRestante() {			
		$.ajax({
			type: "POST",
			url: req + 'loadTotalRestante',
			dataType: "json",
			success: function( responseText ) {
				if (responseText.err != true) {
					$('#sold').val(responseText.sold);
					$('#avans').val(responseText.avans);
					$('#restanta').val(responseText.restanta);
				}
			}
		});			
	}


	function loadGridRestante() {	
		$("#gridRestante").flexigrid({
			url: req + 'LoadRestanteGrid',
			dataType: 'json',
			colModel : [
				//{display: 'Fisa', name : 'clientid', width : 40, sortable : false, align: 'center', hide: false},
				{display: 'Nume client', name : 'nume', width : 250, sortable : true, align: 'left'},
				{display: 'Total lucrari', name : 'deplata', width : 150, sortable : true, align: 'right'},
				{display: 'Total achitat', name : 'achitat', width : 150, sortable : true, align: 'right', hidden: true},
				{display: 'Sold', name : 'diferenta', width : 150, sortable : true, align: 'right'},
				//{display: 'Ultima prezentare', name : 'data_exec', width : 150, sortable : true, align: 'right'},
				],
			sortname: "nume",
			sortorder: "asc",
			//autoload: false,
			usepager: true,
			useRp: true,
			rp: 10,
			//showTableToggleBtn: true,
			//width: 700,			
			singleSelect: true,
			showTableToggleBtn: true,
			showToggleBtn: false,
			height: 300,
			//height: 'auto',
			onSuccess: function (g, data, p) {
	        	$('#sold').val(data.sold);
	        	$('#avans').val(data.avans);
		    	$('#restanta').val(data.restanta);
		    }
		})   
	}
	
	