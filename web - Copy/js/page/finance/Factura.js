$(document).ready(function(){
	
	var x = "Bra\u015eOv";
	var r = /\\u([\d\w]{4})/gi;
	x = x.replace(r, function (match, grp) {
	    return String.fromCharCode(parseInt(grp, 16)); } );
	x = unescape(x);
	//alert(x);
	//alert(unescape(JSON.parse('"Bra\u015eOv"')));

	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#data_fact").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', new Date());
	
	$("#search_patient_ID").val( $('#mainpacientid').val() );
	$("#search_patient_name").val( $('#mainpacientname').val() );
	
	$("#gridTratamente").flexigrid({
    	url: req + 'getTreatmentPlan',
		dataType: 'json',
		colModel : [
			{display: 'id', name : 'id', width : 20, sortable : true, align: 'center', hide: true, showCheckbox: true},
			{display: 'fisapac_id', name : 'fisapac_id', width : 20, sortable : true, hide: true},
			{display: 'Data', name : 'data', width : 60, sortable : true, align: 'left'},	
			{display: 'trat_id', name : 'trat_id', width : 60, align: 'left', hide: true},
			{display: 'angajatid', name : 'angajatid', width : 60, align: 'left', hide: true},	
			{display: 'Medic', name : 'medic', width : 60, sortable : true, align: 'left'},
			{display: 'Tratament', name : 'den_tr', width : 250, sortable : true, align: 'left'},
			{display: 'Serv.', name : 'nr_serv', width : 30, sortable : true, align: 'center'},
			{display: 'Pret', name : 'pret', width : 60, sortable : true, align: 'right'},			
			{display: 'Valoare', name : 'valoare', width : 60, sortable : true, align: 'right'},
			],
		sortname: "lucrare_id",
		sortorder: "asc",
		//title: 'Tratamente nefacturate',
		singleSelect: false,
		showTableToggleBtn: false,
		showToggleBtn: false,
		usepager: false,
		showCheckbox: true,
		useRp: true,
		rp: 50,
		height: 200,
		width: 'auto',
		onSubmit: function(){ 
		        $('#gridTratamente').flexOptions({params: [ 
		            {name:'pacientid', value: $("#search_patient_ID").val()},
		            {name:'facturaid', value: $("#facturaid").val()},
		        ]}); 
		        return true; 
	    },
	    onSuccess: function (data, txtStatus, xhr) {	    	
			if ($('#facturaid').val() != '') {
				$('#val_fact').val(data.valoare); //doar daca este din factura
			}
        }
	})   
	$('#gridTratamente').flexReload();	

	loadPatientData();
	loadUserData();
	SearchPatient();
	SearchCompany();
	
})

	function SearchPatient(){
		$("#pay_date").datepicker({dateFormat: 'dd.mm.yy'});	
		
		$( "#search_patient_name" ).autocomplete({		
			source: function( request, response ) {			
				$.ajax({
					type: "POST",
					url: req + 'searchPatient',
					dataType: "json",
					data: {patname: request.term},
					context: this,
					success: function(data) {
						//var data = jQuery.parseJSON(responseText);
						if (data != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.nume,
									value: item.nume,
									desc: item.pacientid
								}
							}))
						};					
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {				
				$("#search_patient_ID").val( ui.item.desc );
				loadPatientData();
				$('#gridTratamente').flexReload();
				$('#gridPlati').flexReload();
			},					
		});		
	}

	function SearchCompany(){				
		$( "#company_name" ).autocomplete({		
			source: function( request, response ) {			
				$.ajax({
					type: "POST",
					url: req + 'searchCompany',
					dataType: "json",
					data: {comp_name: request.term},
					context: this,
					success: function(data) {
						//var data = jQuery.parseJSON(responseText);
						if (data != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.nume,
									value: item.nume,
									desc: item.firmaid
								}
							}))
						};					
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {				
				$("#firmaid").val( ui.item.desc );
				loadCompanyData();
			},					
		});		
	}


	function loadPatientData(){
		if ($("#search_patient_ID").val() != '') {
			$.ajax({  
				type: "POST",
				dataType: "json",  
		        url: web_path + lang +'/info-pacienti/ajax/getPatientDetail',
		        data: {pacientid: $("#search_patient_ID").val()},
		        context: this,
		        success: function (responseText){
		        	var obj = responseText;
		        	if(obj.err != true) {
		        		$("#cf").val(obj.rows[0].cnp);
		        		$("#adresa").val(obj.rows[0].adresa);
		        		$("#localitate").val(obj.rows[0].localitate);
		        		$("#judet").val(obj.rows[0].judet);
		        		$("#sold").val(obj.rows[0].sold);
		        		if ($("#sold").val() > 0) $("#sold_label").html("Avans");
						else {
							$("#sold_label").html("Restanta");
							$("#sold").val($("#sold").val() * -1);
						}
		        	}
		        }
		    }); 
		}
	}
	
	function loadCompanyData(){
		if ($("#firmaid").val() != '') {
			$.ajax({  
				type: "POST",
				dataType: "json",  
		        url: req +'getCompanyDetail',
		        data: {firmaid: $("#firmaid").val()},
		        context: this,
		        success: function (responseText){
		        	var obj = responseText;
		        	if(obj.err != true) {
		        		$("#cf").val(obj.rows[0].cf);
		        		$("#reg").val(obj.rows[0].reg);
		        		$("#adresa").val(obj.rows[0].adresa);
		        		$("#localitate").val(obj.rows[0].localitate);
		        		$("#judet").val(obj.rows[0].judet);
		        		$("#contul").val(obj.rows[0].cont);
		        		$("#banca").val(obj.rows[0].banca);
		        	}
		        }
		    }); 
		}
	}
	
	function loadUserData(){
		if ($("#intocmit").val() != '') {
			$.ajax({  
				type: "POST",
				dataType: "json",  
		        url: req +'getUserDetail',
		        data: {angajatid: $("#intocmit").val()},
		        context: this,
		        success: function (responseText){
		        	var obj = responseText;
		        	if(obj.err != true) {
		        		$("#intocmit_n").val(obj.rows[0].nume);
		        		$("#intocmit_cnp").val(obj.rows[0].cnp);
		        		$("#intocmit_id").val(obj.rows[0].id);
		        	}
		        }
		    }); 
		}
	}
	
	function getDocumentSerial(doc_type){		
		$.ajax({  
			type: "POST",
			dataType: "json",  
	        url: req + 'getDocSer',
	        data: {doc_type: doc_type},
	        context: this,
	        success: function (responseText){
	        	var obj = responseText;
	        	if(obj.err != true) {
	        		$('#nr_' + doc_type).val(obj.numar);		        		
	        	}
	        }
	    });
	}
	
	
	function loadGridTratamente() {	
		if ($("#search_patient_ID").val() != '') {			
			$('#gridTratamente').flexReload();	
		}
	}
	
	function loadGridPlati() {	
		if ($("#search_patient_ID").val() != '') {
			$('#gridPlati').flexReload();	
		}
	}

	$('#gridTratamente').click(function(event){		
		var val_fact = 0;	
		var ids = '';
	    $('.trSelected', this).each( function(){
	    	var fisa_id = $('td[abbr="fisapac_id"] >div', this).text();	   
	    	var val = $('td[abbr="valoare"] >div', this).text();
	    	val = val.replace(',', '');
	    	val_fact += parseFloat(val);
	    	ids += fisa_id + ",";
	    });
    	$('#val_fact').val(val_fact.toFixed(2));
    	$('#fact_ids').val(ids);
	});
	
	
	$('#FacturaForm_add').click(function(){
		var $Form = $("#FacturaForm");
 		$Form.find("input, textarea").not('.fix').val("");
 		$('#gridTratamente').flexReload();	
 		getDocumentSerial('factura');
 		$("#data_fact").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', new Date());
	})
	
	
	$('#FacturaForm_save').click(function(){
		if ($('#fact_ids').val() != '') {
			var Form = $("#FacturaForm");
			$.ajax({  
		        type: "POST",  
		        url: req + 'saveFactura',
		        context: this,
		        dataType: "json",
		        data: Form.serialize(),
		        success: function (responseText){
		        	if(responseText.err != true) {
		        		$("#facturaid").val(responseText.facturaid);
		        		$('#gridTratamente').flexReload();	
		        	}
		        }
		    });
		}
		else {
			alert('Nu ati selectat nici un tratament pentru facturare.');
			return;
		}
	})
	
	
	$('#FacturaForm_delete').click(function(){	
		if(!$(this).hasClass("cancel")) {
			alert('Nu puteti sterge factura');
			/*if(confirm(dictio.msgAlertDelete)) {
				var Form = $("#OrderDetailForm");
				$.ajax({  
			        type: "POST",  
			        //url: req + 'deleteFactura',
			        context: this,
			        //data: {action:"delete",luc_id:$('#luc_id').val()},
			        data: Form.serialize()+"&action=delete&facturaid="+$('#facturaid').val(),
			        success: function (responseText){
			        	//var obj = jQuery.parseJSON(responseText);
			        	if(responseText.err != true) {
			        		$('#facturaid').val('');
			        		$('#gridTratamente').flexReload();
			        	}
			        }
			    });
			}
			else {
				return;
			}*/
		}
	})
	
	
	$('#FacturaForm_print').click(function(){	
		if ($('#facturaid').val()) {
			var data = {facturaid: $('#facturaid').val(), chitanta:$('#add_chit').val()}
			PrintPreview('factura', data);
		}
		else alert('Nu ati selectat nici o factura pentru tiparire.');
	})
	
	
	$('#add_chit').click(function(){ 
       //var $checkbox = $(this).find(':checkbox');
       //$checkbox.attr('checked', !$checkbox.is(':checked'));
       $('.chitanta').toggle();       
	});
	
	