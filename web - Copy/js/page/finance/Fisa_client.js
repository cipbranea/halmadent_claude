$(document).ready(function(){
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#datachit").datepicker({dateFormat: 'dd.mm.yy'}).datepicker();

	SearchClient();
	//loadGridTratamente();
	loadGridLucrari();
	loadGridPlati();

})



	function SearchClient(){
		$("#pay_date").datepicker({dateFormat: 'dd.mm.yy'});		
				
		$( "#numeclient" ).autocomplete({		
			source: function( request, response ) {			
				$.ajax({
					type: "POST",
					//url: req + 'searchCompany',
					url: web_path + lang + '/info-clienti/ajax/searchClient',
					dataType: "json",
					data: {search_key: request.term},
					context: this,
					success: function(data) {
						//var data = jQuery.parseJSON(responseText);
						if (data.date != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.nume,
									value: item.nume,
									desc: item.clientid
								}
							}))
						};					
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {	
				$("#FisaForm").get(0).reset();
				$("#clientid").val( ui.item.desc );
				$('#gridLucrari').flexOptions({clientid:$("#clientid").val()}).flexReload();
				$('#gridPlati').flexOptions({clientid:$("#clientid").val()}).flexReload();
			},
			change: function(event,ui)	{
	        if (ui.item==null)	{
	            $(this).val('');
	            $("#clientid").val('');
	            $(this).focus();
	            }
	        }						
		});	

		
		
	}

	function loadGridTratamente() {	
		$("#gridLucrari").flexigrid({
			url: req + 'LoadLucrariGrid',
			dataType: 'json',
			colModel : [
				{display: 'Data', name : 'd.data', width : 70, sortable : true, align: 'right', hide: false},
				//{display: 'Medic', name : 'angajatid', width : 100, sortable : true, align: 'left'},
				{display: 'Lucrare', name : 'lucrareid', width : 50, sortable : true, align: 'right'},
				{display: 'Piese, materiale, manopere', name : 'denumire', width : 250, sortable : true, align: 'left'},
				{display: 'Cant.', name : 'cant', width : 50, sortable : true, align: 'right', hidden: true},
				{display: 'Pret', name : 'pret', width : 80, sortable : true, align: 'right'},
				{display: 'Valoare', name : 'd.valoare', width : 80, sortable : true, align: 'right'},
				],		
			sortname: "data",
			sortorder: "asc",
			usepager: true,
			useRp: true,
			rp: 50,		
			singleSelect: true,
			showTableToggleBtn: true,
			showToggleBtn: false,
			height: 300,
			onSubmit: function(){ 
		        $('#gridLucrari').flexOptions({params: [ 
		            {name:'clientid','value':$("#clientid").val()}, 
		        ]}); 
		        return true; 
			},
			onSuccess: function (g, data, p) {
	        	$('#total_lucrari').val(data.deplata);
	        	$('#total_achitat, #total_incasat').val(data.achitat);
		    	$('#sold').val( data.sold );
		    	if (data.sold > 0) {
		    		//$('#avans').html('Restanta');
		    	}
		    	else {
		    		//$('#avans').html('Avans');
		    	}
		    }
		})
	}
	
	function loadGridLucrari() {	
		$("#gridLucrari").flexigrid({
			url: req + 'LoadLucrariGrid',
			dataType: 'json',
			colModel : [
				{display: 'Lucrare', name : 'lucrareid', unit:'px', width : 50, sortable : true, align: 'right', hide:false},	
				{display: 'Status', name : 'status', width : 100, sortable : true, align: 'center'},
				{display: 'Contract', name : 'nrcontract', width : 50, sortable : false, align: 'left'},
				{display: 'Adresa', name : 'adresa', width : 200, sortable : true, align: 'left', },
				{display: 'Localitate', name : 'localitate', width : 200, sortable : true, align: 'left', },
				{display: 'Valoare lucrare', name : 'valoare', width : 80, sortable : true, align: 'right', },
				],		
			sortname: "lucrareid",
			sortorder: "asc",
			usepager: true,
			useRp: true,
			rp: 100,		
			singleSelect: true,
			showTableToggleBtn: true,
			showToggleBtn: false,
			height: 300,
			searchitems : [			
				{display: 'Nume', name : 'nume', isdefault: true},
				{display: 'Adresa', name : 'adresa1'},
			],
			onSubmit: function(){ 
				$('#gridLucrari').flexOptions({params: [ 
   		            {name:'clientid','value':$("#clientid").val()}, 
   		        ]}); 
   		        return true; 
    		},
    		onSuccess: function (g, data, p) {
    			$('#total_lucrari').val(data.deplata);
	        	$('#total_achitat, #total_incasat').val(data.achitat);
		    	$('#sold').val( data.sold );

		    	$('.pTotal').remove();
		    	$('div:has(#gridPlati)').next('div').find('.pDiv2').append('<div class="pGroup pTotal"><span class="pTotals">Total neexecutat: <input type="text" id="valTotal" readonly disabled style="width:100px;text-align:right;"/></span></div>');
		    	$('#valTotal').val(data.achitat);
    			  
		    	return true;
    		},
    		/*
			onSuccess: function (g, data, p) {
	        	$('#lucrari').val(data.deplata);
	        	$('#achitat, #incasat').val(data.achitat);
		    	$('#sold').val( data.sold );
		    }
		    */
		})
		$('#gridLucrari').flexReload();
	}
	
	
	function loadGridPlati() {	
		$("#gridPlati").flexigrid({
			url: req + 'LoadPlatiGrid',
			dataType: 'json',
			colModel : [
			    {display: 'chitid', name : 'chitid', width : 70, sortable : true, align: 'right', hide: true},
				{display: 'Data', name : 'datachit', width : 70, sortable : true, align: 'right', hide: false},
				{display: 'Tip', name : 'tipchit', width : 50, sortable : true, align: 'left'},
				{display: 'Document', name : 'chitanta', width : 100, sortable : true, align: 'left'},				
				{display: 'Achitat', name : 'incasat', width : 100, sortable : true, align: 'right'},
				],		
			sortname: "datachit",
			sortorder: "asc",
			usepager: false,
			useRp: false, //arata nr. de inregistrari/page
			rp: 50,		
			singleSelect: true,
			showTableToggleBtn: false,
			showToggleBtn: false, //arata coloanele pe care sa le afiseze
			height: 200,
			//height: 'auto',
			onSubmit: function(){ 
		        $('#gridPlati').flexOptions({params: [ 
		            {name:'clientid','value':$("#clientid").val()}, 
		        ]});
		        return true; 
			}, 
		}) 
	}
	
	
	$('#gridPlati').click(function(event){
		$("#ChitanteForm").find('.check-error').removeClass('check-error');
		$("#ChitanteForm").find('.error').removeClass('error');
		//$("#ChitanteForm").get(0).reset();
		
    	$('.trSelected', this).each( function(){    
    		$("#chitid").val( $('td[abbr="chitid"] >div', this).text().trim() );
    		$("#datachit").val( $('td[abbr="datachit"] >div', this).text().trim() );
    		$("#chitanta").val( $('td[abbr="chitanta"] >div', this).text().trim() ).change();
    		$("#tipchit").val( $('td[abbr="tipchit"] >div', this).text().trim() );
    		$("#incasat").val( $('td[abbr="incasat"] >div', this).text().trim() );
    	})
	});
	
	$('#ChitanteForm_save').click(function(){
		var Form = $("#ChitanteForm");
    	$.ajax({  
	        type: "POST",  
	        url: req + 'EditChitante',
	        data: Form.serialize(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridPlati').flexReload();
	        		$('#gridLucrari').flexReload();
	        	}	        	
	        }
	    });
	})

	
	$('#ChitanteForm_delete').click(function(){
		if(!$(this).hasClass("cancel")) {
			if ($('#chitid').val()){
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'DeleteChitante',
						context: this,
						data: "chitid=" + $('#chitid').val(),
						success: function(responseText){
				        	var obj = jQuery.parseJSON(responseText);
				        	if(responseText.err != true) {
				        		$("#ChitanteForm").get(0).reset();
				        		$('#gridPlati').flexReload();
				        		$('#gridLucrari').flexReload();
				        	}
				        }
					});	
				}
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
		}
	})
	


	$('#printRestante').click(function() {
		if ($("#clientid").val()) {
			PrintSetup({'type':'fisafinanciara', data:{clientid:$('#clientid').val(), numeclient:$("#numeclient").val()} });
		}
		else {
			alert('Nu ati selectat nici un client pentru tiparire.');
		}
	})