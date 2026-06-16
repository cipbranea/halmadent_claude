	
$(document).ready(function(){		
	
	loadGridManopere();	

});


	function loadGridManopere() {	
		$("#gridManopere").flexigrid({
			url: req + 'LoadGridManopere',
			dataType: 'json',
			colModel : [
				{display: 'manopereid', name : 'manoperaid', unit:'px', width : 1, sortable : true, align: 'left', hide:true},			            
				{display: 'Denumire', name : 'denumire', width : 250, sortable : true, align: 'left'},
				{display: 'Um.', name : 'um', width : 50, sortable : true, align: 'left'},
				{display: 'Cost', name : 'cost', width : 60, sortable : true, align: 'right', },
				{display: 'Pret', name : 'pret', width : 60, sortable : true, align: 'right', },
				{display: 'Procent', name : 'procent', width : 60, sortable : true, align: 'right', },
				{display: 'Tarif', name : 'tarif', width : 60, sortable : true, align: 'right', },
				],		
			sortname: "manoperaid",
			sortorder: "asc",
			usepager: true,
			useRp: true,
			rp: 20,		
			singleSelect: true,
			showTableToggleBtn: true,
			showToggleBtn: false,
			height: $(document).height() - 250,
			searchitems : [			
				{display: 'denumire', name : 'denumire', isdefault: true},
				],
		})
	}
	
	$('#gridManopere').click(function(event){
		$("#ManoperaForm").find('.check-error').removeClass('check-error');
		$("#ManoperaForm").find('.error').removeClass('error');
    	$('.trSelected', this).each( function(){
    		$("#manoperaid").val( $('td[abbr="manoperaid"] >div', this).text().trim() );
    		$("#denumire").val( $('td[abbr="denumire"] >div', this).text().trim() );
    		$("#cost").val( $('td[abbr="cost"] >div', this).text().trim() );
    		$("#pret").val( $('td[abbr="pret"] >div', this).text().trim() );
    		$("#um").val( $('td[abbr="um"] >div', this).text().trim() );    		
    		$("#procent").val( $('td[abbr="procent"] >div', this).text().trim() );
    		$("#tarif").val( $('td[abbr="tarif"] >div', this).text().trim() );   	
    		
    	})
	});

	
	
	function editManopera(mode){		
		if (mode == 'edit') {			
			var manoperaid = $("#manoperaid").val();
			if (manoperaid) {
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}
		
		if (mode == 'delete') {
			if ($('#manoperaid').val()){				
				var content = $('#msgDelete');
				$(content).dialog({
					resizable: false,
					modal: true,
					buttons: {
						"Sterge": function() {
							$.ajax({
								type: "POST",
								url: req + 'DeleteManopera',
								dataType: "json",
								data: "manoperaid=" + $('#manoperaid').val(),
								success: function(responseText){
						        	if(responseText.err != true) {
						        		$('#gridManopere').flexReload();
						        	}
						        }
							});	
							$( this ).dialog( "close" );			
						},
						"Renunta": function() {
							$( this ).dialog( "close" );
						}
					},
					open:	function(event, ui) { 
						$('.ui-dialog-buttonpane').find('button:contains("Sterge")').addClass('btn-primary');
						$('.ui-dialog-buttonpane').find('button:contains("Renunta")').addClass('btn-danger');
			        }
				});				
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
			return false;
		}
		
		if (mode == 'add') {
			$("#ManoperaForm").get(0).reset();
			$("#ManoperaForm").find('.check-error').removeClass('check-error');
			$("#ManoperaForm").find('.error').removeClass('error');
			$('#gridManopere').find('.trSelected').removeClass('trSelected');
		}
		
		/*
		$("#ManoperaForm").dialog({
	        modal: true,
	        title: 'Editeaza inregistrare',
	        showTitle:true,
	        minWidth: 600,
	        maxWidht:600,
	        width: 700,
	        open: function(event, ui) {            
	            //$("#ManoperaForm").get(0).reset(); //reset form   
	        },
	        close: function(event, ui) {
		    	$("#ManoperaForm").dialog("destroy");
	        },
	    }).show();	
	    */
	}
	
	$('#ManoperaForm_save').click(function(){
		var Form = $("#ManoperaForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveManopera',
	        data: Form.serialize(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridManopere').flexReload();
	        		$("#manoperaid").val(obj.manoperaid);
	        	}
	        }
	    }); 
	})


