$(document).ready(function(){		
	
	var ser_chit='';
	var ser_bon='';
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#pay_date").datepicker({dateFormat: 'dd.mm.yy'});	
	$('#pay_date').datepicker('setDate', new Date());
    $('#pay_debt').val($('#sold').val());
    
    $("#pay_debt").val( $('#sold').val() );					
	if ($("#pay_debt").val() < 0) $("#debt_label").html("Avans");
	else {
		$("#debt_label").html("Restanta");
		$("#pay_debt").val($("#pay_debt").val());
	}
	
	$('#PayForm_save').click(function(){
		var Form = $("#PayForm");
		$.ajax({
			type: "POST",
			//url: web_path + lang + '/restante/ajax/PayTreatment',
			url: req + 'PayLucrare',
			data: { 
				lucrareid: $('#lucrareid').val(), 
				clientid: $('#clientid').val(),
	  			pay_date: $('#pay_date').val(),
	  			pay_amount: $('#pay_amount').val(),
	  			pay_doc: $('#pay_doc').val(),
	  			pay_type: $('#pay_type').val(),
	  			pay_ids: $('#pay_ids').val()
  				},
			dataType: "json",
			context:this,
			success: function (response) {
				if (response.err != true) {	
					//$("#PayForm_print").removeAttr("disabled");
					$("#PayForm_save").attr('disabled','disabled');
					$("#payPop").dialog('close');	
					$('#gridLucrari').flexReload();
				}
			}					
		}); 
	});
	
	$("#PayForm_close").click(function(){
    	$("#payPop").dialog('close');
    });
	
	loadGridIncasari();
});

	function loadGridIncasari() {	
		$("#gridIncasari").flexigrid({
			url: req + 'LoadGridIncasari',
			dataType: 'json',
			colModel : [
				{display: 'inc_id', name : 'inc_id', unit:'px', width : 1, sortable : true, align: 'left', hide:true},			            
				{display: 'Data', name : 'inc_data', width : 70, sortable : true, align: 'right'},
				{display: 'Suma', name : 'inc_incasat', width : 50, sortable : true, align: 'right'},
				],		
			sortname: "inc_id",
			sortorder: "asc",
			usepager: false,
			useRp: true,
			rp: 100,	
			height: 100,
			singleSelect: false,
			showTableToggleBtn: true,
			showToggleBtn: false,
			onSubmit: function(){ 
		        $('#gridIncasari').flexOptions({params: [ 
		            {name:'lucrareid', value: $('#lucrareid').val()}, 
		        ]}); 
		        return true; 
			},
		})
	}
	
	$('#gridIncasari').click(function(event){		
		var deachitat = 0;	
		var ids = '';
	    $('.trSelected', this).each( function(){
	    	var fisa_id = $('td[abbr="inc_id"] >div', this).html();	    	
	    	deachitat += parseFloat($('td[abbr="inc_incasat"] >div', this).html());
	    	ids += fisa_id + ",";
	    });

	    $('#pay_amount').val(deachitat.toFixed(2));
    	$('#pay_ids').val(ids);
	});
	