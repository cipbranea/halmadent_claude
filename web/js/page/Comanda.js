
$(document).ready(function(){

	loadGridComenzi();
	loadGridDetaliiComanda();

});

function loadGridComenzi() {	
	$("#gridComenzi").flexigrid({
		url: req + 'LoadGridComenzi',
		dataType: 'json',
		colModel : [				
			{display: 'detaliuid', name : 'detaliuid', unit:'px', width : 50, sortable : true, align: 'left', hide:true},	
			{display: 'cat', name : 'cat', width : 30, sortable : true, align: 'left', hide:true},
			{display: 'comanda', name : 'comanda', width : 30, sortable : true, align: 'left', hide:true},
			{display: 'Denumire', name : 'denumire', width : 250, sortable : true, align: 'left'},
			{display: 'operatiuneid', name : 'operatiuneid', width : 300, sortable : true, align: 'left', hide:true},
			{display: 'UM', name : 'um', width : 50, sortable : true, align: 'center', },
			{display: 'Cant.', name : 'cant', width : 80, sortable : true, align: 'right', },
			{display: 'Pret', name : 'pret', width : 80, sortable : true, align: 'right', },
			{display: 'Valoare', name : 'valoare', width : 80, sortable : true, align: 'right', },
			],		
		sortname: "detaliuid",
		sortorder: "asc",
		usepager: true,
		useRp: true,
		rp: 20,		
		singleSelect: true,
		showTableToggleBtn: true,
		showToggleBtn: false,
		nowrap: false,
		//height: 300,		
		  onSuccess: function (g, data, p) {
			$('#gridComenzi .comanda').closest('tr').removeClass('erow').addClass('comanda');
		  }
	})
	$('#gridComenzi').flexReload();
}
	
	$('#gridComenzi').click(function(event){
    	$('.trSelected', this).each( function(){
    		$("#operatiuneid").val( $('td[abbr="operatiuneid"] >div', this).text().trim() );
    		$('#gridDetaliiComanda').flexReload();
    	})
	});
	
	
	function loadGridDetaliiComanda() {	
		$("#gridDetaliiComanda").flexigrid({
			url: req + 'LoadGridDetaliiComanda',
			dataType: 'json',
			colModel : [				
				{display: 'Comandat', name : 'check', unit:'px', width : 60, sortable : false, align:'center', process:ordered},
				{display: 'detaliuid', name : 'detaliuid', unit:'px', width : 50, sortable : true, align: 'left', hide:true},	
				{display: 'Lucrare', name : 'lucrareid', width : 80, sortable : true, align: 'right', hide:false},
				{display: 'Denumire', name : 'denumire', width : 250, sortable : true, align: 'left'},
				{display: 'operatiuneid', name : 'operatiuneid', width : 300, sortable : true, align: 'left', hide:true},
				{display: 'UM', name : 'um', width : 50, sortable : true, align: 'center', },
				{display: 'Cant.', name : 'cant', width : 80, sortable : true, align: 'right', },
				{display: 'Pret', name : 'pret', width : 80, sortable : true, align: 'right', },
				{display: 'Observatii', name : 'det_observatii', width : 200, sortable : true, align: 'left', },
				],		
			sortname: "lucrareid",
			sortorder: "asc",
			usepager: true,
			useRp: true,
			rp: 20,		
			singleSelect: true,
			showTableToggleBtn: true,
			showToggleBtn: false,
			nowrap: false,
			//height: 300,
			onSubmit: function(){ 
	        $('#gridDetaliiComanda').flexOptions({params: [ 
  	                  	{name:'operatiuneid', value: $("#operatiuneid").val()},
  			        ]}); 
  			        return true; 
  		    },
  		  onSuccess: function (g, data, p) {
  			$('#gridDetaliiComanda .comanda').closest('tr').removeClass('erow').addClass('comanda');
  		  }
		})
		$('#gridDetaliiComanda').flexReload();
	}
	
	function ordered( celDiv, id ) {
	    $( celDiv ).find('input[type=checkbox]').click( function() {
	    	var check = this;
	    	$.ajax({
				type: "POST",
				url: req + 'orderedDetaliu',
				data: { detaliuid: $(this).val()},
				dataType: "json",
				success: function (message) {
					if (message.err == false) {	
						$('#gridDetaliiLucrare').flexReload();
						$(check).attr('disabled',true);
				    	$('#gridComenzi').flexReload();
					}
				}					
			}); 
	    });
	}
	
	$('#Comanda_print').click(function(){		
		PrintSetup({'type':'comanda_piese'});		
	})
	