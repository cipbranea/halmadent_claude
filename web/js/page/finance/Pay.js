/*
var Pay = (function(){

  //private methods

return {
		init: function(){
			
		}
	}
})(); 
*/
$(document).ready(function(){		
	
	var ser_chit='';
	var ser_bon='';
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#pay_date").datepicker({dateFormat: 'dd.mm.yy'});	
	
	$("#PayTreatmentForm_save").removeAttr('disabled');
	
	$( "#pay_search_patient_name" ).autocomplete({		
		source: function( request, response ) {			
			$.ajax({
				type: "POST",
				url: req + 'searchPatient',
				dataType: "json",
				data: {patname: request.term},
				context: this,
				success: function(data) {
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
			$("#pay_search_patient_ID").val( ui.item.desc );
			LoadPayData();
			$('#gridTreatmentAchit').flexReload();
		},	
		search: function( event, ui ) {
			$("#PayTreatmentForm").find("input:text").not("#pay_search_patient_name, #pay_date").val('');			
		},		
	});	
	
	LoadPayData();	
	
})

	function LoadPayData() {
		var pacientid = $("#pay_search_patient_ID").val();

		if (pacientid > 0) {
			$.ajax({
				type: "POST",
				url: web_path + lang +'/restante/ajax/LoadPayData',
				data: {pacientid: pacientid}, 
				dataType: "json",
				success: function (responseText) {					
					$("#pay_debt").val(responseText.sold.toFixed(2));					
					if ($("#pay_debt").val() > 0) $("#debt_label").html("Avans");
					else {
						$("#debt_label").html("Restanta");
						$("#pay_debt").val($("#pay_debt").val() * -1);
					}
					ser_chit = responseText.ser_chit;
					ser_bon = responseText.ser_bon;
		            $('#pay_doc').val(ser_bon);
				}					
			}); 
			
			//
			
			$("#gridTreatmentAchit").flexigrid({
				url: web_path + lang +'/restante/ajax/LoadPayTreatmentData',
				dataType: 'json',
				colModel : [
					{display: 'ID', name : 'fisapac_id', width : 20, sortable : true, align: 'center', hide: false},
					{display: 'Data', name : 'data', width : 50, sortable : true},
					{display: 'Medic', name : 'medic', width : 80, sortable : true, align: 'left'},					
					{display: 'Tratament', name : 'den_tr', width : 150, sortable : true, align: 'left'},
					{display: 'De plata', name : 'deplata', width : 50, sortable : true, align: 'right'},
					{display: 'Achitat', name : 'achitat', width : 50, sortable : true, align: 'right'},
					],
				sortname: "fisapac_id",
				sortorder: "asc",
				title: 'Tratamente restante',
				singleSelect: false,
				showTableToggleBtn: true,
				usepager: true,
				useRp: true,
				rp: 10,
				height: 200,
				width: 'auto',
				onSubmit: function(){ 
				        $('#gridTreatmentAchit').flexOptions({params: [ 
				            {name:'pacientid', value: $('#pay_search_patient_ID').val()}, 
				        ]}); 
				        return true; 
			    },
			    
			})   
			$('#gridTreatmentAchit').flexReload();
		}
	}
	

	$('#pay_type').change(function(){
		if ($(this).val() == 'BON') $('#pay_doc').val(ser_bon);
		if ($(this).val() == 'CHIT') $('#pay_doc').val(ser_chit);
		if ($(this).val() == 'OP' || $(this).val() == 'CARD' || $(this).val() == 'OBS') $('#pay_doc').val('');
	})


	$('#gridTreatmentAchit').click(function(event){		
		var deachitat = 0;	
		var ids = '';
	    $('.trSelected', this).each( function(){
	    	var fisa_id = $('td[abbr="fisapac_id"] >div', this).html();	    	
	    	deachitat += parseFloat($('td[abbr="deplata"] >div', this).html().replace(',', '')) - parseFloat($('td[abbr="achitat"] >div', this).html().replace(',', ''));
	    	ids += fisa_id + ",";
	    });
    	$('#pay_amount').val(deachitat.toFixed(2));
    	$('#pay_ids').val(ids);
	});

	
	function Pay() {
		$("#pay").dialog({
	        modal: true,
	        showTitle:true,
	        title: "Achita tratamente",
	        minWidth: 500,
	        open: function(event, ui) {            
	            $('.ui-dialog-titlebar').removeClass('ui-corner-all').addClass('ui-corner-top');
	            $('#pay_date').datepicker('setDate', new Date());
	            $('#pay_search_patient_name').val($('#mainpacientname').val());
	            $('#pay_search_patient_ID').val($('#mainpacientid').val());
	            LoadPayData();
	        } ,
	        close: function(event, ui) {
		    	$("#pay").dialog("destroy");
		   		$("#PayTreatmentForm_save").unbind('click');
		   		$("#PayTreatmentForm_close").unbind('click');
		   		$("#pay").find("input,select").val("");
		   		$("#PayTreatmentForm").find('.error').removeClass('error');
		   		$("#PayTreatmentForm").find('.check-error').removeClass('check-error');
		   		$("#PayTreatmentForm_print").attr("disabled", "disabled");
	        },
	    }).show();
		
	    $("#PayTreatmentForm_close").click(function(){
	    	$("#pay").dialog('close');
	    });
	    
	    $("#PayTreatmentForm_save").click(function(){
	    	$.ajax({
				type: "POST",
				url: web_path + lang + '/restante/ajax/PayTreatment',
				data: { 
					pacientid: $("#pay_search_patient_ID").val(), 
					numepacient: $("#pay_search_patient_name").val(),
		  			pay_date: $("#pay_date").val(),
		  			pay_amount: $("#pay_amount").val(),
		  			pay_type: $("#pay_type").val(),//$("input:radio[name=pay_type]:checked").val(),//
		  			pay_ids: $("#pay_ids").val(),
		  			pay_doc: $("#pay_doc").val(),
		  			pay_avans: $("#pay_avans_chk").attr('checked'),
	  				},
				dataType: "json",
				context:this,
				success: function (response) {
					if (response.err != true) {	
						$("#PayTreatmentForm_print").removeAttr("disabled");
						$("#PayTreatmentForm_save").attr('disabled','disabled');
						//$("#pay").dialog('close');
						$('#chitid').val( response.chitid )
						if (pname == "treatment") calculPlan();
					}
				}					
			}); 
	    });
	    
	    
	    /*$('#PayTreatmentForm_print').click(function(){	
			if ($('#chitid').val()) {
				var data = {chitid: $('#chitid').val(), pacient_name: $('#pay_search_patient_name').val(), pacientid: $('#pay_search_patient_ID').val() }
				PrintPreview('bon', data);
			}
			else alert('Nu ati selectat nici o chitanta pentru tiparire.');
		})*/
	    
	    
	};

